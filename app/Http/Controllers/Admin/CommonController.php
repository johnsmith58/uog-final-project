<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ModelStatusEnum;
use App\Enums\ServiceStatusEnum;
use App\Exports\Building\BuildingExport;
use App\Exports\Building\BuildingImportSampleExport;
use App\Exports\Lease\LeaseExport;
use App\Exports\Lease\LeaseImportSampleExport;
use App\Exports\Property\PropertyExport;
use App\Exports\Property\PropertyImportSampleExport;
use App\Exports\PropertyOwner\PropertyOwnerExport;
use App\Exports\PropertyOwner\PropertyOwnerImportSampleExport;
use App\Exports\Tenant\TenantExport;
use App\Exports\Unit\UnitExport;
use App\Exports\Unit\UnitImportSampleExport;
use App\Exports\User\UserExport;
use App\Exports\User\UserImportSampleExport;
use App\Http\Controllers\Controller;
use App\Imports\Building\BuildingImport;
use App\Imports\Lease\LeaseImport;
use App\Imports\Property\PropertyImport;
use App\Imports\Unit\UnitImport;
use App\Imports\User\UserImport;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class CommonController extends Controller
{
    public function switchActive(string $modelName, string $modelId, string $colName)
    {
        $modelClass = 'App\\Models\\'.$modelName;
        $modelClass = new $modelClass;

        $model = $modelClass->find($modelId);

        $response = [
            'status' => true,
        ];

        // is_active, model_status
        if ($colName == 'model_status') {
            // $model_status = $model->model_status != ModelStatusEnum::Publish ? ($model->model_status == ModelStatusEnum::UnPublish ? ModelStatusEnum::Publish : ModelStatusEnum::UnPublish) : ModelStatusEnum::UnPublish;
            $model_status = match ($model->model_status) {
                ModelStatusEnum::Publish => ModelStatusEnum::UnPublish,
                ModelStatusEnum::UnPublish => ModelStatusEnum::Publish,
                // ModelStatusEnum::Pending => ModelStatusEnum::Publish,
            };

            $model->update(['model_status' => $model_status]);
            $response['model_status'] = $model->model_status->value;
        } elseif ($colName == 'status') {
            $status = match ($model->status) {
                ServiceStatusEnum::ACTIVE => ServiceStatusEnum::INACTIVE,
                ServiceStatusEnum::INACTIVE => ServiceStatusEnum::ACTIVE,
            };

            $model->update(['status' => $status]);
            $response['active_status'] = $model->status->value;
        } elseif ($colName == 'is_active') {
            $model->update(['is_active' => ! $model->is_active]);
            $response['is_active'] = $model->is_active;
        } else {
            return response()->json([
                'status' => false,
            ]);
        }

        return response()->json($response);
    }

    public function getIds(string $modelName)
    {
        if ($modelName === 'User' && auth()->user()->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager])) {
            $path = parse_url((string) request()->header('referer'), PHP_URL_PATH);
            $propertyIds = auth()->user()->assignedProperties()->pluck('properties.id');
            $ids = match (true) {
                str_contains($path, 'property-owners') => User::role(Role::$propertyOwner)->whereIn('assigned_property_id', $propertyIds)->get(['id']),
                str_contains($path, 'admins') => User::query()->whereHas('assignedProperties', fn ($query) => $query->whereIn('properties.id', $propertyIds))->get(['id']),
                default => User::role(Role::$tenant)->whereIn('assigned_property_id', $propertyIds)->get(['id']),
            };

            return response()->json(['status' => true, 'data' => $ids]);
        }

        $modelClass = 'App\\Models\\'.$modelName;
        $model = new $modelClass;

        $ids = $model->select('id')->get();

        return response()->json([
            'status' => true,
            'data' => $ids,
        ]);
    }

    public function bulkActions(Request $request)
    {
        $modelName = $request->model_name;

        $modelClass = 'App\\Models\\'.$modelName;
        $model = new $modelClass;

        $ids = $request->id;

        // check relation
        $query = $model->query();

        if ($request->relations) {
            foreach ($request->relations as $relation) {
                $query->whereDoesntHave($relation);
            }
        }

        $query->whereIn('id', $ids);
        $hasNotRelation = $query->pluck('id')->toArray();
        $failIds = array_diff($ids, $hasNotRelation);

        if ($request->type == 'delete_all') {
            $query->whereIn('id', $ids)->delete();
        }

        // return message
        if (count($hasNotRelation)) {
            Session::flash('alert-success', __('dashboard.record_detete_success', ['record' => count($hasNotRelation)]));
        }

        if (count($failIds)) {
            Session::flash('alert-danger', __('dashboard.record_detete_fail', ['record' => count($failIds), 'relation' => implode(', ', $request->relations)]));
        }

        return redirect()->back();
    }

    public function exportExcel(Request $request, string $modelName)
    {
        $fileName = 'null.xlsx';
        $filePath = 'null';
        $directory = 'exports';

        $timestamp = Carbon::now()->format('Ymd_His');

        $request->query->add(['is_export' => true]);
        $fileName = $modelName.'_'.$timestamp.'.xlsx';
        $filePath = $directory.'/'.$fileName;

        $path = parse_url(Request()->header('referer'), PHP_URL_PATH);

        $exportClass = match ($modelName) {
            'User' => match ($path) {
                '/property-owners' => PropertyOwnerExport::class,
                '/tenants' => TenantExport::class,
                default => UserExport::class,
            },

            'Property' => PropertyExport::class,
            'Building' => BuildingExport::class,
            'Unit' => UnitExport::class,
            'Lease' => LeaseExport::class,
            default => throw new \InvalidArgumentException("Invalid model: {$modelName}"),
        };

        (new $exportClass(
            ids: $request->input('ids', []),
            url: $request,
        ))->store($filePath, 'public');

        return response()->json([
            'status' => true,
            'message' => 'Excel file exported successfully.',
            'filename' => $fileName,
            'file_path' => Storage::disk('public')->url($filePath),
        ]);
    }

    public function downloadImportSampleExcel(string $modelName)
    {
        $path = parse_url(Request()->header('referer'), PHP_URL_PATH);
        if ($modelName == 'User') {
            if ($path == '/property-owners') {
                return Excel::download(
                    new PropertyOwnerImportSampleExport,
                    $modelName.'_import_sample.xlsx'
                );
            } else {
                return Excel::download(
                    new UserImportSampleExport,
                    $modelName.'_import_sample.xlsx'
                );
            }
        } elseif ($modelName == 'Property') {
            return Excel::download(
                new PropertyImportSampleExport,
                $modelName.'_import_sample.xlsx'
            );
        } elseif ($modelName == 'Building') {
            return Excel::download(
                new BuildingImportSampleExport,
                $modelName.'_import_sample.xlsx'
            );
        } elseif ($modelName == 'Unit') {
            return Excel::download(
                new UnitImportSampleExport,
                $modelName.'_import_sample.xlsx'
            );
        } elseif ($modelName == 'Lease') {
            return Excel::download(
                new LeaseImportSampleExport,
                $modelName.'_import_sample.xlsx'
            );
        }
    }

    public function importExcel(Request $request, string $modelName)
    {
        $request->validate([
            'file' => 'required|file|mimetypes:application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv|max:5120',
        ]);

        try {
            $path = $request->file('file')->store('tmp_import', 'public');

            if ($modelName == 'User') {
                Excel::import(
                    new UserImport,
                    storage_path('app/public/'.$path)
                );
            } elseif ($modelName == 'Property') {
                Excel::import(
                    new PropertyImport,
                    storage_path('app/public/'.$path)
                );
            } elseif ($modelName == 'Building') {
                Excel::import(
                    new BuildingImport,
                    storage_path('app/public/'.$path)
                );
            } elseif ($modelName == 'Unit') {
                Excel::import(
                    new UnitImport,
                    storage_path('app/public/'.$path)
                );
            } elseif ($modelName == 'Lease') {
                Excel::import(
                    new LeaseImport,
                    storage_path('app/public/'.$path)
                );
            }

            return response()->json([
                'status' => true,
                'message' => 'Your Excel file has been successfully imported.',
            ]);
        } catch (Exception $e) {
            sleep(2);
            throw new Exception($e->getMessage());
        }
    }

    public function updateLocale(Request $request)
    {
        $request->validate([
            'lang' => 'required|in:en,mm,jp',
        ]);

        $lang = $request->input('lang');

        // Set the locale in the session
        $request->session()->put('locale', $lang);

        // Optionally, you can also set the locale for the current request
        app()->setLocale($lang);

        return redirect()->back();
    }
}
