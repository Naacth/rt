<?php

namespace App\Console\Commands;

use App\Services\CashService;
use App\Services\TenancyService;
use Illuminate\Console\Command;

class GenerateMonthlyInvoicesCommand extends Command
{
    protected $signature = 'cash:generate-invoices {period? : Periode tagihan format YYYY-MM}';

    protected $description = 'Buat tagihan iuran bulanan otomatis untuk seluruh rumah aktif dan perbarui status kontrak';

    public function handle(CashService $cashService, TenancyService $tenancyService): int
    {
        $period = $this->argument('period') ?? now()->format('Y-m');
        $result = $cashService->generateMonthlyInvoices($period);
        $updatedTenancies = $tenancyService->refreshStatuses();

        $this->info("Periode {$result['period']}: {$result['created']} tagihan baru dibuat. {$updatedTenancies} kontrak diperbarui.");

        return self::SUCCESS;
    }
}

