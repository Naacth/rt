<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Household;
use App\Models\Tenancy;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TenancyService
{
    public function refreshStatuses(): int
    {
        $updated = 0;

        Tenancy::query()
            ->where('status', '!=', Tenancy::STATUS_ENDED)
            ->whereNotNull('end_date')
            ->chunkById(100, function ($tenancies) use (&$updated) {
                foreach ($tenancies as $tenancy) {
                    $computed = $tenancy->refreshComputedStatus();
                    if ($tenancy->status !== $computed) {
                        $tenancy->update(['status' => $computed]);
                        $updated++;
                    }
                }
            });

        return $updated;
    }

    public function changeOccupancy(Household $household, string $newStatus, array $tenancyData, User $actor): Household
    {
        $oldStatus = $household->occupancy_status;

        DB::transaction(function () use ($household, $newStatus, $tenancyData, $actor, $oldStatus) {
            if ($oldStatus !== $newStatus) {
                $household->update(['occupancy_status' => $newStatus]);

                if ($newStatus === Household::OCCUPANCY_MENETAP) {
                    $household->tenancies()
                        ->whereIn('status', [Tenancy::STATUS_ACTIVE, Tenancy::STATUS_EXPIRING])
                        ->update(['status' => Tenancy::STATUS_ENDED]);
                }

                ActivityLog::record('household.occupancy_changed', $household, [
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'address' => $household->address_label,
                ], $actor->id);
            }

            if ($newStatus === Household::OCCUPANCY_KONTRAK && ! empty($tenancyData['tenant_name'])) {
                $household->tenancies()
                    ->whereIn('status', [Tenancy::STATUS_ACTIVE, Tenancy::STATUS_EXPIRING])
                    ->update(['status' => Tenancy::STATUS_ENDED]);

                $tenancy = $household->tenancies()->create([
                    'tenant_name' => $tenancyData['tenant_name'],
                    'tenant_phone' => $tenancyData['tenant_phone'] ?? $household->phone,
                    'owner_name' => $tenancyData['owner_name'] ?? '-',
                    'owner_phone' => $tenancyData['owner_phone'] ?? null,
                    'start_date' => $tenancyData['start_date'] ?? now()->toDateString(),
                    'end_date' => $tenancyData['end_date'] ?? null,
                    'status' => Tenancy::STATUS_ACTIVE,
                    'notes' => $tenancyData['notes'] ?? null,
                ]);

                $computed = $tenancy->refreshComputedStatus();
                if ($tenancy->status !== $computed) {
                    $tenancy->update(['status' => $computed]);
                }
            }
        });

        return $household->fresh(['activeTenancy']);
    }
}

