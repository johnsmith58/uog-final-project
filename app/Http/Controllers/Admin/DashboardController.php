<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\User;
use App\Models\Unit;
use App\Models\Property;
use App\Models\Charge;
use App\Models\Payment;
use App\Models\MaintenanceRequest;
use App\Enums\UnitStatusEnum;
use App\Enums\ChargeStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\MaintenanceRequestStatusEnum;
use App\Enums\MaintenanceRequestPriorityEnum;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboardView()
    {
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $totalUnits = Unit::count();
        $occupiedUnits = Unit::where('unit_status', UnitStatusEnum::Occupied)->count();
        $availableUnits = Unit::where('unit_status', UnitStatusEnum::Available)->count();
        $openStatuses = [MaintenanceRequestStatusEnum::PENDING, MaintenanceRequestStatusEnum::ASSIGNED, MaintenanceRequestStatusEnum::IN_PROGRESS];
        $openMaintenance = MaintenanceRequest::query()->whereIn('status', $openStatuses);

        $dashboard = [
            'totalUnits' => $totalUnits,
            'occupiedUnits' => $occupiedUnits,
            'availableUnits' => $availableUnits,
            'revenueCollected' => Payment::query()->where('status', PaymentStatusEnum::VERIFIED)->whereBetween('verified_at', [$monthStart, $monthEnd])->sum('amount'),
            'pendingPayments' => Charge::query()->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::OVERDUE, ChargeStatusEnum::PARTIALLY_PAID])->sum('balance_amount'),
            'overduePayments' => Charge::query()->where('status', ChargeStatusEnum::OVERDUE)->count(),
            'propertyCount' => Property::count(),
            'buildingCount' => \App\Models\Building::count(),
            'openMaintenanceCount' => (clone $openMaintenance)->count(),
            'urgentMaintenanceCount' => (clone $openMaintenance)->where('priority', MaintenanceRequestPriorityEnum::URGENT)->count(),
        ];
        $maintenanceRequests = $openMaintenance->with('unit')->latest('request_date')->limit(5)->get();
        $recentInvoices = Invoice::query()->with(['unit', 'payment.charge'])->latest('issued_at')->limit(6)->get();
        $properties = Property::query()->with('units')->orderBy('name')->get();

        return view('welcome', compact('dashboard', 'maintenanceRequests', 'recentInvoices', 'properties'));

        // //patient
        // $totalPatientCount = User::count();

        // $newPatient = User::whereMonth('created_at', Carbon::now()->month)
        //     ->whereYear('created_at', Carbon::now()->year)
        //     ->get();

        // $newPatientThisMonth = $newPatient->count();

        // //booking
        // $totalBookingCount = Booking::count();

        // //Patient Gender
        // $patientGenders = User::select('gender', DB::raw('count(*) as total'))
        //     ->groupBy('gender')
        //     ->get()
        //     ->toArray();

        // //Patient Age
        // $patientAges = $this->getUserAge();

        // //Consultation Method
        // $bookingCountByConsultationMethods = Booking::with('consultationMethod:id,name')
        //     ->select('consultation_method_id', DB::raw('count(*) as total'))
        //     ->groupBy('consultation_method_id')
        //     ->get()
        //     ->map(function ($booking) {
        //         return [
        //             'name' => $booking->consultationMethod->name ?? 'Unknown',
        //             'total' => $booking->total,
        //         ];
        //     })
        //     ->values();


        // // Patient Age & Gender
        // $usersByAgeGender = $this->getUserAgeByGender();

        // //Booking Record
        // $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        // $endOfMonth = Carbon::now()->endOfMonth()->toDateString();
        // $bookingByDateAndService = $this->bookingByDateAndService($startOfMonth, $endOfMonth);

        // // Sale By Doctor
        // $saleByDoctor = $this->saleByDoctor($startOfMonth, $endOfMonth);

        // $invoices = Invoice::with(['user', 'practitioner'])
        //     ->whereMonth('date', Carbon::now()->month)
        //     ->whereYear('date', Carbon::now()->year)
        //     ->latest()
        //     ->get();

        // $totalOrders = $invoices->count();
        // $daysInMonth = Carbon::now()->daysInMonth;
        // $avgOrdersPerDay = $daysInMonth > 0 ? round($totalOrders / $daysInMonth, 2) : 0;
        // $bookings = Booking::whereYear('created_at', Carbon::now()->year)->get();


        // $events = $bookings->map(function ($booking) {
        //     return [
        //         'title' => '#' . $booking->booking_sequence . ", " . $booking->title,
        //         'start' => Carbon::parse(Carbon::parse($booking->appt_date->format('Y-m-d H:i:s'), 'UTC')->format("Y-m-d") . $booking->start_time->format("h:i:s")),
        //         'end' => Carbon::parse(Carbon::parse($booking->appt_date->format('Y-m-d H:i:s'), 'UTC')->format("Y-m-d") . $booking->end_time->format("h:i:s")),
        //         'url' => route('admin.bookings.show', $booking->id),
        //     ];
        // });


        // return view('dashboard', compact(
        //     'newPatientThisMonth',
        //     'newPatient',
        //     'invoices',
        //     'avgOrdersPerDay',
        //     'events',
        //     'totalPatientCount',

        //     'totalBookingCount',

        //     'patientGenders',
        //     'patientAges',
        //     'bookingCountByConsultationMethods',
        //     'usersByAgeGender',
        //     'bookingByDateAndService',
        //     'saleByDoctor'
        // ));
    }

    protected function saleByDoctor($startOfMonth, $endOfMonth)
    {
        return Invoice::with('practitioner:id,name')
            ->select(
                DB::raw('DATE(date) as date'),
                'practitioner_id',
                DB::raw('SUM(total) as total_amount')
            )
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->groupBy(DB::raw('DATE(date)'), 'practitioner_id')
            ->get()
            ->groupBy('date')
            ->map(function ($groupedByDate) {
                return $groupedByDate->mapWithKeys(function ($invoice) {
                    return [
                        $invoice->practitioner->name ?? 'Unknown' => $invoice->total_amount,
                    ];
                });
            })
            ->toArray();
    }

    protected function bookingByDateAndService($startOfMonth, $endOfMonth)
    {
        return Booking::with('service:id,name')
            ->select(DB::raw('DATE(appt_date) as date'), 'service_id', DB::raw('count(*) as total'))
            ->whereBetween('appt_date', [$startOfMonth, $endOfMonth])
            ->groupBy(DB::raw('DATE(appt_date)'), 'service_id')
            ->get()
            ->groupBy('date') // group by date
            ->map(function ($groupedByDate) {
                return $groupedByDate->mapWithKeys(function ($booking) {
                    return [
                        $booking->service->name ?? 'Unknown' => $booking->total,
                    ];
                });
            })
            ->toArray();
    }

    protected function getUserAge()
    {
        $ageCounts = User::select(
            DB::raw('YEAR(CURDATE()) - YEAR(dob) - (DATE_FORMAT(CURDATE(), "%m%d") < DATE_FORMAT(dob, "%m%d")) AS age'),
            DB::raw('count(*) as total')
        )
            ->whereNotNull('dob')
            ->groupBy('age')
            ->orderBy('age')
            ->get()
            ->pluck('total', 'age')
            ->toArray();

        return $ageCounts;
    }

    protected function getUserAgeByGender()
    {
        $usersByAgeGender = DB::table('users')
            ->selectRaw('TIMESTAMPDIFF(YEAR, dob, CURDATE()) as age, gender, COUNT(*) as count')
            ->groupBy('age', 'gender')
            ->get();

        $data = [];

        foreach ($usersByAgeGender as $row) {
            $age = $row->age;
            $gender = strtolower($row->gender); // ensure keys are lower case
            $count = $row->count;

            if (!isset($data[$age])) {
                $data[$age] = ['male' => 0, 'female' => 0];
            }

            $data[$age][$gender] = $count;
        }

        return $data;
    }

    public function getBarChartDataByFilter(string $filter, string $type)
    {
        $endDate = Carbon::today();  // Today as the end date
        $startDate = null;

        switch ($filter) {
            case 'this_month':
                // Start of current month to today
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;

            case 'past_7_days':
                $startDate = Carbon::now()->subDays(7);
                break;

            case 'past_14_days':
                $startDate = Carbon::now()->subDays(14);
                break;

            case 'past_1_month':
                $startDate = Carbon::now()->subMonth();
                break;

            case 'past_6_month':
                $startDate = Carbon::now()->subMonths(6);
                break;

            case 'past_1_year':
                $startDate = Carbon::now()->subYear();
                break;

            default:
                // Default to last 7 days if filter is invalid
                $startDate = Carbon::now()->subDays(7);
                break;
        }

        if($type == 'bookingRecord')
        {
            return response()->json(['data' => $this->bookingByDateAndService($startDate->toDateString(), $endDate->toDateString())], 200);
        } else if ($type == 'saleByDoctor')
        {
            return response()->json(['data' => $this->saleByDoctor($startDate->toDateString(), $endDate->toDateString())], 200);
        }
    }
}
