<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\SessionFlashTrait;
use App\Http\Interfaces\Repositories\Admin\BuildingRepositoryInterface;
use App\Http\Interfaces\Services\Admin\BuildingServiceInterface;
use App\Http\Requests\Admin\BuildingRequest;
use App\Http\Requests\Admin\ListParamRequest;
use App\Models\Building;
use App\Models\Property;

class BuildingController extends Controller
{
    private $repository;

    private $service;

    protected $model = Building::class;

    use SessionFlashTrait;

    public function __construct(BuildingRepositoryInterface $repository, BuildingServiceInterface $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function index(ListParamRequest $request)
    {
        $lists = $this->repository->getAllByRequest($request);
        $tbHeaders = $this->getListHeaders();
        $properties = Property::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.buildings.index', compact(['lists', 'tbHeaders', 'properties']));
    }

    private function getListHeaders(): array
    {
        return [
            [
                'title' => __('default.code'),
                'is_sort' => true,
                'column' => 'code',
            ],
            [
                'title' => __('default.name'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.property_name'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.total_floor'),
                'is_sort' => true,
                'column' => 'address',
            ],
            [
                'title' => __('default.units_per_floor'),
                'is_sort' => true,
                'column' => 'address',
            ],
            [
                'title' => __('default.created_at'),
                'is_sort' => true,
                'column' => 'created_at',
            ],
        ];
    }

    public function create()
    {
        $properties = Property::all()->toArray();

        return view('admin.buildings.create', compact([
            'properties',
        ]));
    }

    public function store(BuildingRequest $request)
    {
        $building = $this->service->store($request->validated());

        $this->createFlash();

        return redirect()->route('admin.buildings.show', $building->id);
    }

    public function show(Building $building)
    {
        return view('admin.buildings.show', compact(['building']));
    }

    public function edit(Building $building)
    {
        $properties = Property::all()->toArray();

        return view('admin.buildings.edit', compact([
            'properties',
            'building',
        ]));
    }

    public function update(BuildingRequest $request, Building $building)
    {
        $building = $this->service->update($building, $request->validated());

        $this->updateFlash();

        return redirect()->route('admin.buildings.show', $building->id);
    }

    public function destroy(Building $building)
    {
        $this->service->destroy($building);

        $this->destroyFlash();

        return redirect()->back();
    }
}
