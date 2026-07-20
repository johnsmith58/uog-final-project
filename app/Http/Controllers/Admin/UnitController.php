<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UnitStatusEnum;
use App\Enums\UnitTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Interfaces\Repositories\Admin\UnitRepositoryInterface;
use App\Http\Interfaces\Services\Admin\UnitServiceInterface;
use App\Http\Requests\Admin\UnitRequest;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Traits\SessionFlashTrait;
use App\Http\Requests\Admin\ListParamRequest;
use App\Models\Building;
use App\Models\Property;

class UnitController extends Controller
{
    private $repository, $service;

    protected $model = Unit::class;
    use SessionFlashTrait;

    public function __construct(UnitRepositoryInterface $repository, UnitServiceInterface $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function index(ListParamRequest $request)
    {
        $lists = $this->repository->getAllByRequest($request);
        $tbHeaders = $this->getListHeaders();
        return view('admin.units.index', compact(['lists', 'tbHeaders']));
    }

    private function getListHeaders(): array
    {
        return [
            [
                "title" => __("default.code"),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __("default.property"),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __("default.building"),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __("default.floor"),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __("default.unit_type"),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __("default.area"),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __("default.unit_status"),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __('default.created_at'),
                "is_sort" => true,
                "column" => "created_at"
            ],
        ];
    }

    public function create()
    {
        $properties = Property::all()->toArray();
        $buildings = Building::all()->toArray();
        $unitTypes = UnitTypeEnum::values();
        $unitStatus = UnitStatusEnum::values();

        return view('admin.units.create', compact([
            'properties',
            'buildings',
            'unitTypes',
            'unitStatus'
        ]));
    }

    public function store(UnitRequest $request)
    {
        $unit = $this->service->store($request->validated());
        
        $this->createFlash();

        return redirect()->route("admin.units.show", $unit->id);
    }

    public function show(Unit $unit)
    {
        return view('admin.units.show', compact(['unit']));
    }

    public function edit(Unit $unit)
    {
        $properties = Property::all()->toArray();
        $buildings = Building::all()->toArray();
        $unitTypes = UnitTypeEnum::values();
        $unitStatus = UnitStatusEnum::values();

        return view('admin.units.edit', compact([
            'properties',
            'buildings',
            'unitTypes',
            'unitStatus',
            'unit'
        ]));
    }

    public function update(UnitRequest $request, Unit $unit)
    {
        $unit = $this->service->update($unit, $request->validated());
        
        $this->updateFlash();

        return redirect()->route("admin.units.show", $unit->id);
    }

    public function destroy(Unit $unit)
    {
        $this->service->destroy($unit);

        $this->destroyFlash();

        return redirect()->back();
    }
}
