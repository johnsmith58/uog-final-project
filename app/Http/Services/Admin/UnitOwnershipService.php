<?php

namespace App\Http\Services\Admin;

use App\Models\Unit;
use App\Models\UnitOwner;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class UnitOwnershipService
{
    public function store(array $data, UploadedFile $ownershipDocument): UnitOwner
    {
        $unit = Unit::query()->findOrFail($data['unit_id']);
        $documentPath = Storage::disk('public')->putFile('ownership-documents', $ownershipDocument);

        try {
            return DB::transaction(function () use ($data, $unit, $documentPath): UnitOwner {
                if (UnitOwner::query()->where('unit_id', $unit->id)->exists()) {
                    throw ValidationException::withMessages([
                        'unit_id' => 'This unit already has a registered owner.',
                    ]);
                }

                return UnitOwner::create([
                    'property_id' => $unit->property_id,
                    'building_id' => $unit->building_id,
                    'unit_id' => $unit->id,
                    'user_id' => $data['user_id'],
                    'ownership_document' => $documentPath,
                    'ownership_date' => $data['ownership_date'],
                    'remark' => $data['remark'] ?? null,
                ]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($documentPath);

            throw $exception;
        }
    }
}
