<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChargeStatusEnum;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;
use App\Enums\PaymentStatusEnum;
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
use App\Models\Admin;
use App\Models\Department;
use App\Models\Lease;
use App\Models\Position;
use App\Models\Property;
use App\Models\Role;
use App\Models\UnitOwner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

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

        $charges = $admin->charges()
            ->with(['unit', 'payments'])
            ->orderByDesc('billing_month')
            ->get();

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

    public function updatePayment(Request $request, string $propertyOwnerId)
    {
        DB::transaction(function () use ($request) {

            $payment = Payment::with('charge')->findOrFail($request->payment_id);

            $status = $request->status == 'verify'
                ? PaymentStatusEnum::VERIFIED
                : PaymentStatusEnum::REJECTED;

            $payment->update([
                'status' => $status,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);

            // Only create invoice when payment is verified
            if ($status == PaymentStatusEnum::VERIFIED) {

                Invoice::firstOrCreate(
                    [
                        'payment_id' => $payment->id,
                    ],
                    [
                        'invoice_no' => Invoice::generateNextInvoiceNo(),
                        'user_id' => $payment->user_id,
                        'unit_id' => $payment->charge->unit_id,
                        'amount' => $payment->amount,
                        'issued_at' => now(),
                        'invoice_file_path' => null,
                        'remark' => 'Invoice generated after payment verification.',
                    ]
                );

                // Update charge
                $charge = $payment->charge;

                $paidAmount = $charge->payments()
                    ->where('status', PaymentStatusEnum::VERIFIED)
                    ->sum('amount');

                $balance = max($charge->amount - $paidAmount, 0);

                $charge->update([
                    'paid_amount' => $paidAmount,
                    'balance_amount' => $balance,
                    'status' => $balance <= 0
                        ? 'paid'
                        : 'partially_paid',
                ]);
            }
        });

        return response()->json([
            'status' => true,
            'message' => 'The operation was completed successfully.',
        ]);
    }
}
