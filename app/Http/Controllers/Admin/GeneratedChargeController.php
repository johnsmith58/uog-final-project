<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChargeStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GenerateChargesRequest;
use App\Http\Services\Admin\ChargeGenerationService;
use App\Models\Charge;
use App\Models\ChargeType;

class GeneratedChargeController extends Controller
{
    public function __construct(private readonly ChargeGenerationService $chargeGenerationService) {}

    public function index()
    {
        $selectedStatus = request('status');
        $perPage = in_array((int) request('per_page', 15), [15, 30, 50], true) ? (int) request('per_page', 15) : 15;
        $charges = Charge::query()
            ->with(['chargeType', 'unit', 'user', 'payments.invoice'])
            ->when($selectedStatus, fn ($query) => $query->where('status', $selectedStatus))
            ->latest('billing_month')
            ->paginate($perPage)
            ->withQueryString();
        $chargeTypes = ChargeType::query()->where('is_active', true)->orderBy('name')->get();
        $summary = [
            'total' => Charge::query()->count(),
            'pending' => Charge::query()->where('status', ChargeStatusEnum::PENDING)->count(),
            'under_review' => Charge::query()->whereHas('payments', fn ($query) => $query->where('status', 'pending'))->count(),
            'invoiced' => Charge::query()->whereHas('payments.invoice')->count(),
        ];

        return view('admin.generated-charges.index', compact('charges', 'chargeTypes', 'summary', 'selectedStatus', 'perPage'));
    }

    public function store(GenerateChargesRequest $request)
    {
        $count = $this->chargeGenerationService->generate($request->billing_month, $request->charge_type_ids);

        return redirect()->route('admin.generated-charges.index')
            ->with('alert-success', "{$count} charges generated. Existing charges for the same billing period were skipped.");
    }
}
