<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\CashCategory;
use App\Models\CashPeriod;
use App\Models\CashTransaction;
use App\Models\FeeRate;
use App\Models\Household;
use App\Models\Invoice;
use App\Models\SiteSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class CashService
{
    public function isPeriodLocked(string $period): bool
    {
        return CashPeriod::query()
            ->where('period', $period)
            ->whereNotNull('locked_at')
            ->exists();
    }

    public function getExpenseApprovalThreshold(): int
    {
        return (int) SiteSetting::getValue('expense_approval_threshold', 500000);
    }

    public function getBalanceBeforePeriod(string $period): int
    {
        $income = (int) CashTransaction::query()
            ->where('status', CashTransaction::STATUS_APPROVED)
            ->where('type', CashTransaction::TYPE_INCOME)
            ->where('period', '<', $period)
            ->sum('amount');

        $expense = (int) CashTransaction::query()
            ->where('status', CashTransaction::STATUS_APPROVED)
            ->where('type', CashTransaction::TYPE_EXPENSE)
            ->where('period', '<', $period)
            ->sum('amount');

        return $income - $expense;
    }

    public function getCurrentTotalBalance(): int
    {
        $income = (int) CashTransaction::query()
            ->where('status', CashTransaction::STATUS_APPROVED)
            ->where('type', CashTransaction::TYPE_INCOME)
            ->sum('amount');

        $expense = (int) CashTransaction::query()
            ->where('status', CashTransaction::STATUS_APPROVED)
            ->where('type', CashTransaction::TYPE_EXPENSE)
            ->sum('amount');

        return $income - $expense;
    }

    public function getPeriodSummary(?string $period = null): array
    {
        $period ??= now()->format('Y-m');
        $openingBalance = $this->getBalanceBeforePeriod($period);

        $income = (int) CashTransaction::query()
            ->where('status', CashTransaction::STATUS_APPROVED)
            ->where('type', CashTransaction::TYPE_INCOME)
            ->where('period', $period)
            ->sum('amount');

        $expense = (int) CashTransaction::query()
            ->where('status', CashTransaction::STATUS_APPROVED)
            ->where('type', CashTransaction::TYPE_EXPENSE)
            ->where('period', $period)
            ->sum('amount');

        $pendingCount = CashTransaction::query()
            ->where('status', CashTransaction::STATUS_PENDING)
            ->where('period', $period)
            ->count();

        $pendingTotal = (int) CashTransaction::query()
            ->where('status', CashTransaction::STATUS_PENDING)
            ->where('period', $period)
            ->sum('amount');

        $expenseByCategory = CashTransaction::query()
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->with('category:id,name')
            ->where('status', CashTransaction::STATUS_APPROVED)
            ->where('type', CashTransaction::TYPE_EXPENSE)
            ->where('period', $period)
            ->groupBy('category_id')
            ->get()
            ->map(fn ($row) => [
                'category_id' => $row->category_id,
                'category_name' => $row->category?->name ?? 'Lainnya',
                'total' => (int) $row->total,
            ])
            ->values();

        return [
            'period' => $period,
            'opening_balance' => $openingBalance,
            'total_income' => $income,
            'total_expense' => $expense,
            'closing_balance' => $openingBalance + $income - $expense,
            'pending_count' => $pendingCount,
            'pending_total' => $pendingTotal,
            'is_locked' => $this->isPeriodLocked($period),
            'expense_by_category' => $expenseByCategory,
        ];
    }

    public function getLedger(
        ?string $period = null,
        ?int $categoryId = null,
        ?string $type = null,
        bool $onlyApproved = true
    ): array {
        $openingBalance = $period ? $this->getBalanceBeforePeriod($period) : 0;

        $query = CashTransaction::query()
            ->with(['category', 'household', 'creator', 'approver'])
            ->when($onlyApproved, fn ($q) => $q->where('status', CashTransaction::STATUS_APPROVED))
            ->when($period, fn ($q) => $q->where('period', $period))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($type, fn ($q) => $q->where('type', $type))
            ->orderBy('trx_date')
            ->orderBy('id');

        $transactions = $query->get();
        $running = $openingBalance;

        $rows = $transactions->map(function (CashTransaction $trx) use (&$running) {
            if ($trx->status === CashTransaction::STATUS_APPROVED) {
                $running += $trx->type === CashTransaction::TYPE_INCOME
                    ? (int) $trx->amount
                    : -(int) $trx->amount;
            }

            return [
                'transaction' => $trx,
                'running_balance' => $running,
            ];
        });

        return [
            'opening_balance' => $openingBalance,
            'closing_balance' => $running,
            'rows' => $rows,
        ];
    }

    public function generateMonthlyInvoices(string $period): array
    {
        if (! preg_match('/^\d{4}-\d{2}$/', $period)) {
            throw new InvalidArgumentException('Format periode harus YYYY-MM.');
        }

        $periodStart = Carbon::createFromFormat('Y-m', $period)->startOfMonth();
        $dueDate = $periodStart->copy()->day(10)->toDateString();

        $households = Household::query()->where('is_active', true)->get();
        $rates = FeeRate::query()
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', $periodStart->toDateString())
            ->where(function ($q) use ($periodStart) {
                $q->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $periodStart->toDateString());
            })
            ->get();

        $created = 0;

        DB::transaction(function () use ($households, $rates, $period, $dueDate, &$created) {
            foreach ($households as $household) {
                $applicableRates = $rates->filter(function (FeeRate $rate) use ($household) {
                    return $rate->occupancy_status === null
                        || $rate->occupancy_status === $household->occupancy_status;
                });

                foreach ($applicableRates as $rate) {
                    $invoice = Invoice::query()->firstOrCreate(
                        [
                            'household_id' => $household->id,
                            'fee_rate_id' => $rate->id,
                            'period' => $period,
                        ],
                        [
                            'amount' => (int) $rate->amount,
                            'paid_amount' => 0,
                            'status' => Invoice::STATUS_UNPAID,
                            'due_date' => $dueDate,
                        ]
                    );

                    if ($invoice->wasRecentlyCreated) {
                        $created++;
                    }
                }
            }
        });

        return [
            'period' => $period,
            'created' => $created,
        ];
    }

    /**
     * Record iuran payment and automatically allocate excess to subsequent monthly invoices.
     */
    public function recordIuranPayment(array $data, User $actor): array
    {
        $trxDate = Carbon::parse($data['trx_date'] ?? now());
        $trxPeriod = $trxDate->format('Y-m');

        if ($this->isPeriodLocked($trxPeriod)) {
            throw new RuntimeException("Periode {$trxPeriod} sudah dikunci dan tidak dapat menerima transaksi baru.");
        }

        $amount = (int) $data['amount'];
        if ($amount <= 0) {
            throw new InvalidArgumentException('Nominal pembayaran harus lebih dari 0.');
        }

        $household = Household::findOrFail($data['household_id']);

        return DB::transaction(function () use ($data, $actor, $household, $trxDate, $trxPeriod, $amount) {
            $remaining = $amount;
            $allocatedInvoices = [];
            $primaryInvoice = null;
            $categoryId = $data['category_id'] ?? null;

            $invoicesQuery = Invoice::query()
                ->with('feeRate.category')
                ->where('household_id', $household->id)
                ->whereIn('status', [Invoice::STATUS_UNPAID, Invoice::STATUS_PARTIAL])
                ->orderBy('period')
                ->orderBy('id');

            if (! empty($data['invoice_id'])) {
                $targetInvoice = Invoice::with('feeRate.category')
                    ->where('household_id', $household->id)
                    ->findOrFail($data['invoice_id']);
                $invoices = collect([$targetInvoice])
                    ->merge($invoicesQuery->where('id', '!=', $targetInvoice->id)->get());
            } else {
                $invoices = $invoicesQuery->get();
            }

            foreach ($invoices as $invoice) {
                if ($remaining <= 0) {
                    break;
                }
                $due = $invoice->remaining_amount;
                if ($due <= 0) {
                    continue;
                }

                $apply = min($remaining, $due);
                $invoice->paid_amount = (int) $invoice->paid_amount + $apply;
                $invoice->status = $invoice->paid_amount >= $invoice->amount
                    ? Invoice::STATUS_PAID
                    : Invoice::STATUS_PARTIAL;
                $invoice->save();

                $remaining -= $apply;
                $primaryInvoice ??= $invoice;
                $categoryId ??= $invoice->feeRate?->category_id;
                $allocatedInvoices[] = [
                    'invoice_id' => $invoice->id,
                    'period' => $invoice->period,
                    'allocated' => $apply,
                    'status' => $invoice->status,
                ];
            }

            // Excess payment automatically generates and allocates to future monthly invoices
            if ($remaining > 0) {
                $lastPeriod = $invoices->max('period') ?? $trxPeriod;
                $cursor = Carbon::createFromFormat('Y-m', $lastPeriod)->startOfMonth();

                for ($i = 0; $i < 24 && $remaining > 0; $i++) {
                    $cursor->addMonth();
                    $nextPeriod = $cursor->format('Y-m');
                    $this->generateMonthlyInvoicesForHousehold($household, $nextPeriod);

                    $futureInvoices = Invoice::query()
                        ->with('feeRate.category')
                        ->where('household_id', $household->id)
                        ->where('period', $nextPeriod)
                        ->whereIn('status', [Invoice::STATUS_UNPAID, Invoice::STATUS_PARTIAL])
                        ->get();

                    if ($futureInvoices->isEmpty()) {
                        break;
                    }

                    foreach ($futureInvoices as $futureInvoice) {
                        if ($remaining <= 0) {
                            break;
                        }
                        $due = $futureInvoice->remaining_amount;
                        if ($due <= 0) {
                            continue;
                        }

                        $apply = min($remaining, $due);
                        $futureInvoice->paid_amount = (int) $futureInvoice->paid_amount + $apply;
                        $futureInvoice->status = $futureInvoice->paid_amount >= $futureInvoice->amount
                            ? Invoice::STATUS_PAID
                            : Invoice::STATUS_PARTIAL;
                        $futureInvoice->save();

                        $remaining -= $apply;
                        $primaryInvoice ??= $futureInvoice;
                        $categoryId ??= $futureInvoice->feeRate?->category_id;
                        $allocatedInvoices[] = [
                            'invoice_id' => $futureInvoice->id,
                            'period' => $futureInvoice->period,
                            'allocated' => $apply,
                            'status' => $futureInvoice->status,
                        ];
                    }
                }
            }

            if (! $categoryId) {
                $categoryId = CashCategory::query()
                    ->where('type', CashTransaction::TYPE_INCOME)
                    ->where('is_iuran', true)
                    ->value('id')
                    ?? CashCategory::query()->where('type', CashTransaction::TYPE_INCOME)->value('id');
            }

            if (! $categoryId) {
                throw new RuntimeException('Kategori pemasukan iuran belum tersedia.');
            }

            $periodsLabel = collect($allocatedInvoices)->pluck('period')->unique()->implode(', ');
            $description = trim(($data['description'] ?? 'Pembayaran iuran '.$household->address_label).($periodsLabel ? " (Periode: {$periodsLabel})" : ''));

            $transaction = CashTransaction::create([
                'type' => CashTransaction::TYPE_INCOME,
                'category_id' => $categoryId,
                'household_id' => $household->id,
                'invoice_id' => $primaryInvoice?->id,
                'amount' => $amount,
                'trx_date' => $trxDate->toDateString(),
                'method' => $data['method'] ?? 'tunai',
                'description' => $description,
                'receipt_path' => $data['receipt_path'] ?? null,
                'status' => CashTransaction::STATUS_APPROVED,
                'created_by' => $actor->id,
                'approved_by' => $actor->id,
                'approved_at' => now(),
                'period' => $trxPeriod,
            ]);

            ActivityLog::record('cash.payment_recorded', $transaction, [
                'household_id' => $household->id,
                'amount' => $amount,
                'allocations' => $allocatedInvoices,
            ], $actor->id);

            return [
                'transaction' => $transaction,
                'allocations' => $allocatedInvoices,
                'unallocated_advance' => $remaining,
            ];
        });
    }

    protected function generateMonthlyInvoicesForHousehold(Household $household, string $period): void
    {
        $periodStart = Carbon::createFromFormat('Y-m', $period)->startOfMonth();
        $dueDate = $periodStart->copy()->day(10)->toDateString();

        $rates = FeeRate::query()
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', $periodStart->toDateString())
            ->where(function ($q) use ($periodStart) {
                $q->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $periodStart->toDateString());
            })
            ->get()
            ->filter(fn (FeeRate $rate) => $rate->occupancy_status === null || $rate->occupancy_status === $household->occupancy_status);

        foreach ($rates as $rate) {
            Invoice::query()->firstOrCreate(
                [
                    'household_id' => $household->id,
                    'fee_rate_id' => $rate->id,
                    'period' => $period,
                ],
                [
                    'amount' => (int) $rate->amount,
                    'paid_amount' => 0,
                    'status' => Invoice::STATUS_UNPAID,
                    'due_date' => $dueDate,
                ]
            );
        }
    }

    public function recordTransaction(array $data, User $actor): CashTransaction
    {
        $trxDate = Carbon::parse($data['trx_date'] ?? now());
        $period = $trxDate->format('Y-m');

        if ($this->isPeriodLocked($period)) {
            throw new RuntimeException("Periode {$period} sudah dikunci. Tidak bisa mencatat transaksi pada periode tersebut.");
        }

        $type = $data['type'];
        $amount = (int) $data['amount'];
        if ($amount <= 0) {
            throw new InvalidArgumentException('Nominal transaksi harus lebih dari 0.');
        }

        $threshold = $this->getExpenseApprovalThreshold();
        $needsApproval = $type === CashTransaction::TYPE_EXPENSE
            && $amount > $threshold
            && ! $actor->canApproveCash();

        $status = $needsApproval
            ? CashTransaction::STATUS_PENDING
            : CashTransaction::STATUS_APPROVED;

        $transaction = CashTransaction::create([
            'type' => $type,
            'category_id' => $data['category_id'],
            'household_id' => $data['household_id'] ?? null,
            'invoice_id' => $data['invoice_id'] ?? null,
            'amount' => $amount,
            'trx_date' => $trxDate->toDateString(),
            'method' => $data['method'] ?? 'tunai',
            'recipient' => $data['recipient'] ?? null,
            'description' => $data['description'] ?? null,
            'receipt_path' => $data['receipt_path'] ?? null,
            'status' => $status,
            'created_by' => $actor->id,
            'approved_by' => $status === CashTransaction::STATUS_APPROVED ? $actor->id : null,
            'approved_at' => $status === CashTransaction::STATUS_APPROVED ? now() : null,
            'period' => $period,
        ]);

        ActivityLog::record('cash.transaction_created', $transaction, [
            'type' => $type,
            'amount' => $amount,
            'status' => $status,
            'period' => $period,
        ], $actor->id);

        return $transaction;
    }

    public function approveTransaction(CashTransaction $transaction, User $actor): CashTransaction
    {
        if (! $actor->canApproveCash()) {
            throw new RuntimeException('Hanya Ketua RT atau Super Admin yang berwenang menyetujui pengeluaran.');
        }

        if ($this->isPeriodLocked($transaction->period)) {
            throw new RuntimeException("Periode {$transaction->period} sudah dikunci.");
        }

        if ($transaction->status !== CashTransaction::STATUS_PENDING) {
            throw new RuntimeException('Hanya transaksi berstatus pending yang dapat disetujui.');
        }

        $oldStatus = $transaction->status;
        $transaction->update([
            'status' => CashTransaction::STATUS_APPROVED,
            'approved_by' => $actor->id,
            'approved_at' => now(),
        ]);

        ActivityLog::record('cash.transaction_approved', $transaction, [
            'old_status' => $oldStatus,
            'new_status' => CashTransaction::STATUS_APPROVED,
            'amount' => $transaction->amount,
        ], $actor->id);

        return $transaction;
    }

    public function rejectTransaction(CashTransaction $transaction, User $actor, ?string $reason = null): CashTransaction
    {
        if (! $actor->canApproveCash()) {
            throw new RuntimeException('Hanya Ketua RT atau Super Admin yang berwenang menolak pengeluaran.');
        }

        if ($transaction->status !== CashTransaction::STATUS_PENDING) {
            throw new RuntimeException('Hanya transaksi berstatus pending yang dapat ditolak.');
        }

        $oldStatus = $transaction->status;
        $desc = $transaction->description;
        if ($reason) {
            $desc = trim(($desc ? $desc.' | ' : '').'Ditolak: '.$reason);
        }

        $transaction->update([
            'status' => CashTransaction::STATUS_REJECTED,
            'approved_by' => $actor->id,
            'approved_at' => now(),
            'description' => $desc,
        ]);

        ActivityLog::record('cash.transaction_rejected', $transaction, [
            'old_status' => $oldStatus,
            'new_status' => CashTransaction::STATUS_REJECTED,
            'reason' => $reason,
        ], $actor->id);

        return $transaction;
    }

    public function reverseTransaction(CashTransaction $transaction, User $actor, string $reason): CashTransaction
    {
        if ($transaction->status !== CashTransaction::STATUS_APPROVED) {
            throw new RuntimeException('Hanya transaksi yang sudah disetujui yang memerlukan transaksi pembalik.');
        }

        if ($transaction->reversals()->exists()) {
            throw new RuntimeException('Transaksi ini sudah pernah dibalik sebelumnya.');
        }

        $targetPeriod = $this->isPeriodLocked($transaction->period)
            ? now()->format('Y-m')
            : $transaction->period;

        if ($this->isPeriodLocked($targetPeriod)) {
            throw new RuntimeException("Periode {$targetPeriod} juga sudah dikunci.");
        }

        $reversalType = $transaction->type === CashTransaction::TYPE_INCOME
            ? CashTransaction::TYPE_EXPENSE
            : CashTransaction::TYPE_INCOME;

        return DB::transaction(function () use ($transaction, $actor, $reason, $targetPeriod, $reversalType) {
            $reversal = CashTransaction::create([
                'type' => $reversalType,
                'category_id' => $transaction->category_id,
                'household_id' => $transaction->household_id,
                'invoice_id' => $transaction->invoice_id,
                'amount' => $transaction->amount,
                'trx_date' => now()->toDateString(),
                'method' => $transaction->method,
                'recipient' => $transaction->recipient,
                'description' => "Koreksi/Pembalik TRX #{$transaction->id}: {$reason}",
                'status' => CashTransaction::STATUS_APPROVED,
                'created_by' => $actor->id,
                'approved_by' => $actor->id,
                'approved_at' => now(),
                'reversed_of_id' => $transaction->id,
                'period' => $targetPeriod,
            ]);

            if ($transaction->invoice_id && $transaction->invoice) {
                $invoice = $transaction->invoice;
                $newPaid = max(0, (int) $invoice->paid_amount - (int) $transaction->amount);
                $invoice->update([
                    'paid_amount' => $newPaid,
                    'status' => $newPaid === 0
                        ? Invoice::STATUS_UNPAID
                        : ($newPaid >= $invoice->amount ? Invoice::STATUS_PAID : Invoice::STATUS_PARTIAL),
                ]);
            }

            ActivityLog::record('cash.transaction_reversed', $reversal, [
                'reversed_of_id' => $transaction->id,
                'amount' => $transaction->amount,
                'reason' => $reason,
            ], $actor->id);

            return $reversal;
        });
    }

    public function lockPeriod(string $period, User $actor): CashPeriod
    {
        if (! preg_match('/^\d{4}-\d{2}$/', $period)) {
            throw new InvalidArgumentException('Format periode harus YYYY-MM.');
        }

        $existing = CashPeriod::where('period', $period)->first();
        if ($existing && $existing->isLocked()) {
            throw new RuntimeException("Periode {$period} sudah dikunci sebelumnya.");
        }

        $summary = $this->getPeriodSummary($period);

        $cashPeriod = CashPeriod::updateOrCreate(
            ['period' => $period],
            [
                'opening_balance' => $summary['opening_balance'],
                'closing_balance' => $summary['closing_balance'],
                'locked_at' => now(),
                'locked_by' => $actor->id,
            ]
        );

        ActivityLog::record('cash.period_locked', $cashPeriod, [
            'period' => $period,
            'opening_balance' => $summary['opening_balance'],
            'closing_balance' => $summary['closing_balance'],
        ], $actor->id);

        return $cashPeriod;
    }

    public function getArrearsReport(): Collection
    {
        return Household::query()
            ->where('is_active', true)
            ->with(['invoices' => function ($q) {
                $q->whereIn('status', [Invoice::STATUS_UNPAID, Invoice::STATUS_PARTIAL])
                    ->with('feeRate.category')
                    ->orderBy('period');
            }])
            ->get()
            ->map(function (Household $household) {
                $unpaidTotal = $household->invoices->sum(fn (Invoice $inv) => $inv->remaining_amount);

                return [
                    'household' => $household,
                    'unpaid_count' => $household->invoices->count(),
                    'unpaid_total' => (int) $unpaidTotal,
                    'periods' => $household->invoices->pluck('period')->unique()->values(),
                ];
            })
            ->filter(fn ($row) => $row['unpaid_total'] > 0)
            ->values();
    }
}

