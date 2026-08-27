<?php

namespace App\Http\Services\Admin;

use App\Enums\LeaseStatusEnum;
use App\Enums\UnitStatusEnum;
use App\Http\Interfaces\Repositories\Admin\LeaseRepositoryInterface;
use App\Http\Interfaces\Services\Admin\LeaseServiceInterface;
use App\Models\Lease;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LeaseService implements LeaseServiceInterface
{
    public function __construct(private readonly LeaseRepositoryInterface $repository) {}

    public function store(array $data): Model
    {
        unset($data['property_id'], $data['building_id']);

        return DB::transaction(function () use ($data): Lease {
            $this->ensureUnitCanBeLeased($data['unit_id'], $data['lease_status']);
            $lease = $this->repository->store($data);
            $this->syncUnitStatus($lease->unit_id);

            return $lease;
        });
    }

    public function update(Model $model, array $data): Model
    {
        unset($data['property_id'], $data['building_id']);

        return DB::transaction(function () use ($model, $data): Lease {
            $previousUnitId = $model->unit_id;
            $this->ensureUnitCanBeLeased($data['unit_id'], $data['lease_status'], $model->id);
            $lease = $this->repository->update($model, $data);
            $this->syncUnitStatus($previousUnitId);

            if ($lease->unit_id !== $previousUnitId) {
                $this->syncUnitStatus($lease->unit_id);
            }

            return $lease;
        });
    }

    public function destroy(Model $model): bool
    {
        return DB::transaction(function () use ($model): bool {
            $unitId = $model->unit_id;
            $deleted = $model->delete();
            $this->syncUnitStatus($unitId);

            return $deleted;
        });
    }

    private function ensureUnitCanBeLeased(string $unitId, string $leaseStatus, ?string $ignoreLeaseId = null): void
    {
        if ($leaseStatus !== LeaseStatusEnum::ACTIVE->value) {
            return;
        }

        Unit::query()->lockForUpdate()->findOrFail($unitId);

        $hasActiveLease = Lease::query()
            ->where('unit_id', $unitId)
            ->where('lease_status', LeaseStatusEnum::ACTIVE)
            ->when($ignoreLeaseId, fn ($query) => $query->where('id', '!=', $ignoreLeaseId))
            ->exists();

        if ($hasActiveLease) {
            throw ValidationException::withMessages([
                'unit_id' => 'The selected unit already has an active lease.',
            ]);
        }
    }

    private function syncUnitStatus(string $unitId): void
    {
        $unit = Unit::query()->lockForUpdate()->findOrFail($unitId);
        $hasActiveLease = Lease::query()
            ->where('unit_id', $unitId)
            ->where('lease_status', LeaseStatusEnum::ACTIVE)
            ->exists();

        if ($hasActiveLease && $unit->unit_status !== UnitStatusEnum::Occupied) {
            $unit->update(['unit_status' => UnitStatusEnum::Occupied]);
        }

        if (! $hasActiveLease && $unit->unit_status === UnitStatusEnum::Occupied) {
            $unit->update(['unit_status' => UnitStatusEnum::Available]);
        }
    }
}
