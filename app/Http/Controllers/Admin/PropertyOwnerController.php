<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChargeStatusEnum;
use App\Models\Payment;
use App\Enums\EmploymentStatusEnum;
use Exception;
use App\Enums\MaintenanceRequestPriorityEnum;
use App\Models\MaintenanceRequestCategory;
use App\Models\Unit;
use App\Models\MaintenanceRequest;
use App\Enums\EmploymentTypeEnum;
use App\Enums\GenderEnum;
use App\Enums\MaintenanceFeeStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\SessionFlashTrait;
use App\Http\Interfaces\Repositories\Admin\AdminRepositoryInterface;
use App\Http\Interfaces\Services\Admin\AdminServiceInterface;
use App\Http\Requests\Admin\AdminRequest;
use App\Http\Requests\Admin\ListParamRequest;
use App\Http\Requests\Admin\MaintenanceRequestRequest;
use App\Http\Requests\Admin\SubmitOwnerPaymentRequest;
use App\Models\Admin;
use App\Models\Department;
use App\Models\Lease;
use App\Models\Position;
use App\Models\Property;
use App\Models\Role;
use App\Models\UnitOwner;
use App\Models\User;
use App\Http\Services\Admin\PaymentVerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PropertyOwnerController extends Controller
{
    private $repository, $service;

    protected $model = User::class;
    use SessionFlashTrait;

    public function __construct(AdminRepositoryInterface $repository, AdminServiceInterface $service)
    {
        $this->repository = $repository;
        $this->service = $service;

        $this->middleware('can:create_admin')->only(['store', 'create']);
        $this->middleware('can:update_admin')->only(['edit', 'update']);
        $this->middleware('can:del_admin', ['only' => 'destroy']);
        $this->middleware('can:view_admin')->only(['index', 'show']);
    }

    public function index(ListParamRequest $request)
    {
        $lists = $this->repository->getAllByRequest($request);
        $tbHeaders = $this->getListHeaders();
        return view('admin.property-owners.index', compact(['lists', 'tbHeaders']));
    }

    private function getListHeaders(): array
    {
        return [
            [
                "title" => __('default.id'),
                "is_sort" => true,
                "column" => "staff_id"
            ],
            [
                "title" => __('default.name'),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __('default.email'),
                "is_sort" => true,
                "column" => "email"
            ],
            [
                "title" => __('default.role'),
                "is_sort" => false
            ],
            [
                "title" => __('default.created_at'),
                "is_sort" => true,
                "column" => "created_at"
            ],
            [
                "title" => __('default.status'),
                "is_sort" => false
            ],
            [
                "title" => __('default.activate'),
                "is_sort" => false,
                "permission" => "activate_admin"
            ]
        ];
    }

    public function create()
    {
        $roles = $this->getAllRoles();
        $genders = GenderEnum::values();

        $positions = Position::all()->toArray();
        $departments = Department::all()->toArray();
        $employeeStatus = EmploymentStatusEnum::values();
        $employeeTypes = EmploymentTypeEnum::values();

        return view('admin.property-owners.create', compact([
            'roles',
            'genders',
            'positions',
            'departments',
            'employeeStatus',
            'employeeTypes'
        ]));
    }

    private function getAllRoles()
    {
        return Role::whereNotIn('name', [
            Role::$tenant,
            Role::$propertyOwner
        ])->get();
    }

    public function store(AdminRequest $request)
    {
        $role = $this->service->store($request->validated());

        Session::flash('alert-success', __('dashboard.create_success', ['attribute' => 'Property Owner']));

        return redirect()->route("admin.property-owners.show", $role->id);
    }

    public function show(string $id)
    {
        $admin = User::with(['charges'])->findOrFail($id);

        $unitOwners = UnitOwner::with([
            'property',
            'building',
            'unit',
            'propertyOwner',
        ])
            ->where('user_id', $id)
            ->get()
            ->sortBy(fn($item) => $item->property->code)
            ->groupBy('property_id')
            ->map(function ($propertyGroup) {
                return $propertyGroup
                    ->sortBy(fn($item) => $item->building->code)
                    ->groupBy('building_id')
                    ->map(function ($buildingGroup) {
                        return $buildingGroup->sortBy(fn($item) => $item->unit->floor);
                    });
            });

        $tenantLeases = Lease::query()
            ->whereHas('unit.unitOwners', function ($query) use ($id) {
                $query->where('user_id', $id);
            })
            ->with(['tenant', 'unit'])
            ->get();

        $maintenanceRequests = MaintenanceRequest::where('request_user_id', $id)
            ->with(['unit', 'assignedUser'])
            ->orderByDesc('created_at')
            ->get();

        $units = Unit::whereHas('unitOwners', function ($query) use ($id) {
            $query->where('user_id', $id);
        })->get()->toArray();

        $chargeYear = (int) request('charges_year', now()->year);
        $chargeMonth = (int) request('charges_month', now()->month);
        $chargeYear = $chargeYear >= 2000 && $chargeYear <= now()->year + 1 ? $chargeYear : now()->year;
        $chargeMonth = $chargeMonth >= 1 && $chargeMonth <= 12 ? $chargeMonth : now()->month;
        $chargeQuery = $admin->charges()
            ->with(['chargeType', 'unit', 'payments.invoice', 'payments.evidences'])
            ->whereYear('billing_month', $chargeYear)
            ->whereMonth('billing_month', $chargeMonth);
        $chargeSummary = (clone $chargeQuery)->get();
        $charges = $chargeQuery->orderByDesc('billing_month')
            ->paginate(10, ['*'], 'charges_page')
            ->withQueryString();
        $chargeStats = [
            'total' => $chargeSummary->count(),
            'pending' => $chargeSummary->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::OVERDUE, ChargeStatusEnum::PARTIALLY_PAID])->count(),
            'under_review' => $chargeSummary->filter(fn ($charge) => $charge->payments->contains('status', \App\Enums\PaymentStatusEnum::PENDING))->count(),
            'amount_due' => $chargeSummary->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::OVERDUE, ChargeStatusEnum::PARTIALLY_PAID])->sum('balance_amount'),
        ];
        $payableCharges = $admin->charges()->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::OVERDUE, ChargeStatusEnum::PARTIALLY_PAID])->orderBy('due_date')->get();
        $paymentHistory = Payment::query()->where('user_id', $id)->with(['charge.unit', 'evidences', 'invoice'])->latest('paid_at')->paginate(10, ['*'], 'payments_page')->withQueryString();
        $rentInvoices = \App\Models\Invoice::query()->where('user_id', $id)->with(['unit', 'payment.charge'])->latest('issued_at')->paginate(10, ['*'], 'invoices_page')->withQueryString();

        $maintenanceRequestCategories = MaintenanceRequestCategory::all()->toArray();
        $priorities = MaintenanceRequestPriorityEnum::values();

        $totalPendingAmount = $admin->charges()
            ->whereNot('status', ChargeStatusEnum::PAID)
            ->sum('balance_amount');

        return view('admin.property-owners.show', compact([
            'admin',
            'unitOwners',
            'tenantLeases',
            'maintenanceRequests',
            'units',
            'charges',
            'totalPendingAmount',
            'chargeYear',
            'chargeMonth',
            'chargeStats',
            'payableCharges',
            'paymentHistory',
            'rentInvoices',
            'maintenanceRequestCategories',
            'priorities'
        ]));
    }

    public function edit(string $id)
    {
        $admin = User::find($id);
        $roles = $this->getAllRoles();
        $genders = GenderEnum::values();

        $positions = Position::all()->toArray();
        $departments = Department::all()->toArray();
        $employeeStatus = EmploymentStatusEnum::values();
        $employeeTypes = EmploymentTypeEnum::values();

        return view('admin.property-owners.edit', compact([
            'admin',
            'roles',
            'genders',
            'positions',
            'departments',
            'employeeStatus',
            'employeeTypes'
        ]));
    }

    public function update(AdminRequest $request, string $id)
    {
        $admin = User::find($id);
        $admin = $this->service->update($admin, $request->validated());

        Session::flash('alert-success', __('dashboard.update_success', ['attribute' => 'Property Owner']));

        return redirect()->route("admin.property-owners.show", $admin->id);
    }

    public function destroy(string $id)
    {
        $admin = User::find($id);
        $this->service->destroy($admin);

        Session::flash('alert-success', __('dashboard.destroy_success', ['attribute' => 'Property Owner']));

        return redirect()->back();
    }

    public function storeMaintenanceRequest(MaintenanceRequestRequest $request, string $propertyOwnerId)
    {
        try {
            $validatedData = $request->validated();
            $validatedData['request_user_id'] = $propertyOwnerId;
            $validatedData['request_date'] = now();

            MaintenanceRequest::create($validatedData);

            return response()->json([
                'status' => true,
                'message' => __('dashboard.create_success', ['attribute' => 'Maintenance Request'])
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updatePayment(Request $request, string $propertyOwnerId, PaymentVerificationService $paymentVerificationService)
    {
        $request->validate([
            'payment_id' => ['required', 'exists:payments,id'],
            'status' => ['required', 'in:verify,reject'],
        ]);

        $paymentVerificationService->process(Payment::findOrFail($request->payment_id), $request->status);

        return response()->json([
            'status' => true,
            'message' => 'The operation was completed successfully.',
        ]);
    }

    public function submitPayment(SubmitOwnerPaymentRequest $request, string $propertyOwnerId)
    {
        $charge = Charge::query()->where('id', $request->charge_id)->where('user_id', $propertyOwnerId)->firstOrFail();
        abort_if($charge->balance_amount <= 0, 422, 'This charge has no amount due.');

        DB::transaction(function () use ($request, $charge, $propertyOwnerId): void {
            $file = $request->file('evidence');
            $path = $file->store('payment-evidence', 'public');
            $payment = Payment::create([
                'payment_no' => 'PAY-'.now()->format('Ym').'-'.strtoupper(Str::random(8)),
                'charge_id' => $charge->id, 'user_id' => $propertyOwnerId,
                'amount' => $charge->balance_amount, 'payment_method_type' => $request->payment_method_type,
                'reference_no' => $request->reference_no, 'paid_at' => $request->paid_at,
                'status' => \App\Enums\PaymentStatusEnum::PENDING, 'remark' => $request->remark,
            ]);
            $payment->evidences()->create(['file_path' => $path, 'original_name' => $file->getClientOriginalName(), 'file_size' => $file->getSize(), 'remark' => $request->remark]);
        });

        return redirect()->route('admin.property-owners.show', $propertyOwnerId)->with('alert-success', 'Payment evidence submitted for verification.');
    }
}
