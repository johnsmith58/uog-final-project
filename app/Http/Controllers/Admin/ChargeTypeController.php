<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChargeAppliesToEnum;
use App\Enums\ChargeBasisEnum;
use App\Enums\ChargeFrequencyEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChargeTypeRequest;
use App\Models\ChargeType;

class ChargeTypeController extends Controller
{
    public function index()
    {
        $chargeTypes = ChargeType::query()->withCount('charges')->latest()->paginate(12);
        $frequencies = ChargeFrequencyEnum::cases();
        $bases = ChargeBasisEnum::cases();
        $appliesToOptions = ChargeAppliesToEnum::cases();
        $categories = ['Parking', 'Maintenance', 'Utility', 'Insurance', 'Service', 'Rent', 'Penalty', 'Other'];

        return view('admin.charge-types.index', compact('chargeTypes', 'frequencies', 'bases', 'appliesToOptions', 'categories'));
    }

    public function store(ChargeTypeRequest $request)
    {
        ChargeType::create($request->validated());

        return redirect()->route('admin.charge-types.index')
            ->with('alert-success', __('dashboard.create_success', ['attribute' => 'Charge Type']));
    }
}
