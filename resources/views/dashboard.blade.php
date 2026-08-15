@extends('layouts.master')
@section('title', 'Dashboard')
@section('breadcrumb', 'Admin Dashboard')
@section('breadcrumb-info', 'Admin Dashboard')
@section('content')
    @php
        function formatShortNumber($number)
        {
            if ($number >= 1000) {
                return number_format($number / 1000, 1) . 'k';
            }
            return $number;
        }
    @endphp
    <!--begin::Content-->
    <div id="kt_content_container" class="container-xxl py-5">
        <div class="row gy-5 g-xl-12 mb-12">
            <div class="col-12">
                <booking-calendar :events='@json($events)'></booking-calendar>
            </div>
        </div>

        <div class="row gy-5 g-xl-12 mb-12">
            <div class="col-12">
                <div class="card card-flush h-xl-100">
                    <!--begin::Card header-->
                    <div class="card-header pt-7">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bolder text-gray-800">Invoices Orders</span>
                            <span class="text-gray-400 mt-1 fw-bold fs-6">
                                Avg. {{ $avgOrdersPerDay }} orders per day
                            </span>
                        </h3>
                        <!--end::Title-->
                        <!--begin::Actions-->
                        <!--end::Actions-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body pt-2">
                        <!--begin::Table-->
                        <div id="kt_table_widget_4_table_wrapper"
                            class="dataTables_wrapper dt-bootstrap4 no-footer max-h-[480px] overflow-scroll">
                            <div class="table-responsive">
                                <table class="table align-middle table-row-dashed fs-6 gy-3 dataTable no-footer"
                                    id="kt_table_widget_4_table">
                                    <!--begin::Table head-->
                                    <thead>
                                        <!--begin::Table row-->
                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                                            <th class="min-w-100px sorting_disabled" rowspan="1" colspan="1"
                                                style="width: 100px;">Order ID</th>
                                            <th class="text-end min-w-100px sorting_disabled" rowspan="1" colspan="1"
                                                style="width: 100px;">Created</th>
                                            <th class="text-end min-w-125px sorting_disabled" rowspan="1" colspan="1"
                                                style="width: 125px;">Practitioner</th>
                                            <th class="text-end min-w-125px sorting_disabled" rowspan="1" colspan="1"
                                                style="width: 125px;">Patient</th>
                                            <th class="text-end min-w-100px sorting_disabled" rowspan="1" colspan="1"
                                                style="width: 100px;">{{ __('ui.total') }}</th>
                                        </tr>
                                        <!--end::Table row-->
                                    </thead>
                                    <!--end::Table head-->
                                    <!--begin::Table body-->
                                    <tbody class="fw-bolder text-gray-600">
                                        @forelse ($invoices as $invoice)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('admin.invoices.show', $invoice->id) }}"
                                                        class="text-gray-800 text-hover-primary">
                                                        #{{ $invoice->invoice_plato_number_prefix }}{{ $invoice->invoice_plato_number }}
                                                    </a>
                                                </td>
                                                <td class="text-end">{{ $invoice->created_at->diffForHumans() }}</td>
                                                <td class="text-end">
                                                    <a href="{{ route('admin.practitioners.show', $invoice->practitioner->id) }}"
                                                        class="text-gray-600 text-hover-primary">
                                                        {{ $invoice->practitioner->name ?? 'N/A' }}
                                                    </a>
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('admin.users.show', $invoice->user->id) }}"
                                                        class="text-gray-600 text-hover-primary">
                                                        {{ $invoice->user->name ?? 'N/A' }}
                                                    </a>
                                                </td>
                                                <td class="text-end">${{ number_format($invoice->total, 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-gray-500">No invoices found this
                                                    month.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                    <!--end::Table body-->
                                </table>
                            </div>
                            <div class="row">
                                <div
                                    class="col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start">
                                </div>
                                <div
                                    class="col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end">
                                </div>
                            </div>
                        </div>
                        <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>
            </div>
        </div>

        <div class="row gy-5 g-xl-12 mb-12">
            <div class="col-6">
                <div class="card card-flush" style="height: 100%;">
                    <!--begin::Header-->
                    <div class="card-header pt-5">
                        <!--begin::Title-->
                        <div class="card-title d-flex flex-column">
                            <!--begin::Amount-->
                            <span class="fs-2hx fw-bolder text-dark me-2 lh-1 ls-n2">
                                {{ number_format($totalPatientCount) }}
                            </span>
                            {{-- <span class="fs-2hx fw-bolder text-dark me-2 lh-1 ls-n2">6.3k</span> --}}
                            <!--end::Amount-->
                            <!--begin::Subtitle-->
                            <span class="text-gray-400 pt-1 fw-bold fs-6">Total Patients Count</span>
                            <!--end::Subtitle-->
                        </div>
                        <!--end::Title-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Card body-->
                    <div class="card-body d-flex flex-column justify-content-end pe-0" style="min-height: unset;">
                        <!--begin::Title-->
                        <span class="fs-6 fw-boldest text-gray-800 d-block mb-2">This Month's Registered Patient</span>
                        <!--end::Title-->
                        <!--begin::Users group-->
                        <div class="symbol-group symbol-hover flex-nowrap">
                            @foreach ($newPatient->take(6) as $user)
                                <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip"
                                    title="{{ $user->name }}">

                                    @if ($user->profile_img_src)
                                        <img alt="{{ $user->name }}" src="{{ asset($user->profile_img_src) }}">
                                    @else
                                        <span class="symbol-label bg-primary text-inverse-primary fw-bolder">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                    @endif
                                </div>
                            @endforeach

                            @if ($newPatient->count() > 6)
                                <a href="#" class="symbol symbol-35px symbol-circle" data-bs-toggle="modal"
                                    data-bs-target="#kt_modal_view_users">
                                    <span class="symbol-label bg-light text-gray-400 fs-8 fw-bolder">
                                        +{{ $newPatient->count() - 6 }}
                                    </span>
                                </a>
                            @endif
                        </div>
                        <!--end::Users group-->
                    </div>
                    <!--end::Card body-->
                </div>
            </div>
            <div class="col-6">
                <div class="card card-flush" style="height: 100%;">
                    <!--begin::Body-->
                    <div class="card-body d-flex justify-content-between align-items-start flex-column"
                        style="min-height: unset;">
                        <!--begin::Icon-->
                        <div class="m-0">
                            <!--begin::Svg Icon | path: icons/duotune/maps/map004.svg-->
                            <span>
                                <i class="bi bi-calendar2-check-fill fs-2tx"></i>
                            </span>
                            <!--end::Svg Icon-->
                        </div>
                        <!--end::Icon-->
                        <!--begin::Section-->
                        <div class="d-flex flex-column my-7">
                            <!--begin::Number-->
                            <span class="fw-bold fs-3x text-gray-800 lh-1 ls-n2">{{ $totalBookingCount }}</span>
                            <!--end::Number-->
                            <!--begin::Follower-->
                            <div class="m-0">
                                <span class="fw-bold fs-6 text-gray-400">Total Booking Count</span>
                            </div>
                            <!--end::Follower-->
                        </div>
                        <!--end::Section-->
                    </div>
                    <!--end::Body-->
                </div>
            </div>
        </div>
        <div class="row gy-5 g-xl-12 gap-6">
            <div class="col-12">
                <div class="card card-flush">
                    <div class="card-header pt-5">
                        <div class="card-title">
                            <span>Patient Gender</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="patientGenderPieChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card card-flush">
                    <div class="card-header pt-5">
                        <div class="card-title">
                            <span>Patient Age</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="patientAgePieChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card card-flush">
                    <div class="card-header pt-5">
                        <div class="card-title">
                            <span>Booking By Consultation Method</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="consultationMethodPieChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card card-flush">
                    <div class="card-header pt-5">
                        <div class="card-title">
                            <span>Patient Age & Gender</span>
                        </div>
                    </div>
                    <div class="card-body bar-chart">
                        <canvas id="patientAgeGenderChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card card-flush">
                    <div class="card-header pt-5">
                        <div class="card-title">
                            <span>Booking Record <span
                                    class="text-xs text-gray-500">({{ Carbon\Carbon::now()->format('Y-m-d') }})</span></span>
                        </div>
                        <div class="card-toolbar">
                            <select class="form-select form-select-solid" data-control="select2"
                                data-placeholder="Select an option" data-hide-search="true"
                                onchange="selectChange(this, 'bookingRecord')">
                                <option></option>
                                <option value="this_month" selected>{{ __('default.this_month') }}</option>
                                <option value="past_7_days">Past 7 Days</option>
                                <option value="past_14_days">Past 14 Days</option>
                                <option value="past_1_month">Past 1 Month</option>
                                <option value="past_6_month">Past 6 Months</option>
                                <option value="past_1_year">Past 1 Year</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body bar-chart">
                        <canvas id="bookingRecordChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card card-flush">
                    <div class="card-header pt-5">
                        <div class="card-title">
                            <span>Sale by Doctor <span
                                    class="text-xs text-gray-500">({{ Carbon\Carbon::now()->format('Y-m-d') }})</span></span>
                        </div>
                        <div class="card-toolbar">
                            <select class="form-select form-select-solid" data-control="select2"
                                data-placeholder="Select an option" data-hide-search="true"
                                onchange="selectChange(this, 'saleByDoctor')">
                                <option></option>
                                <option value="this_month" selected>{{ __('default.this_month') }}</option>
                                <option value="past_7_days">Past 7 Days</option>
                                <option value="past_14_days">Past 14 Days</option>
                                <option value="past_1_month">Past 1 Month</option>
                                <option value="past_6_month">Past 6 Months</option>
                                <option value="past_1_year">Past 1 Year</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body bar-chart">
                        <canvas id="saleByDoctorChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="row gy-5 g-xl-12  mb-12">
            <div class="col-6">
                <div class="card card-flush">
                    <div class="card-header pt-5">
                        <div class="card-title">
                            <span>Sale By Service</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="saleByServiceChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-6">
            </div>
        </div> --}}

    </div>
@endsection
@push('scripts')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/chart.js/dist/chart.umd.min.js"></script>

    <script>
        let bookingRecordChart = null;
        let saleByDoctorChart = null;

        $(document).ready(function() {

            function generateDeepColors(length) {
                const baseColors = [
                    [255, 99, 132], // red
                    [54, 162, 235], // blue
                    [255, 206, 86], // yellow
                    [75, 192, 192], // teal
                    [153, 102, 255], // purple
                    [255, 159, 64] // orange
                ];

                const backgroundColors = [];
                const borderColors = [];

                for (let i = 0; i < length; i++) {
                    const color = baseColors[i % baseColors.length];
                    backgroundColors.push(`rgba(${color[0]}, ${color[1]}, ${color[2]}, 0.85)`); // deeper opacity
                    borderColors.push(`rgba(${color[0]}, ${color[1]}, ${color[2]}, 1)`);
                }

                return {
                    backgroundColors,
                    borderColors
                };
            }

            //custom plugin
            const customDataLabels = {
                id: 'customDataLabels',
                afterDatasetsDraw(chart, args, pluginOptions) {
                    const {
                        ctx,
                        data,
                        chartArea: {
                            top,
                            left,
                            width,
                            height
                        }
                    } = chart;

                    ctx.save();

                    const centerX = left + width / 2;
                    const centerY = top + height / 2;

                    const meta = chart.getDatasetMeta(0);

                    data.datasets[0].data.forEach((datapoint, index) => {
                        const arc = meta.data[index];

                        // Calculate mid angle of slice
                        const midAngle = (arc.startAngle + arc.endAngle) / 2;

                        // Starting point on outer border of pie slice
                        const startX = arc.x + Math.cos(midAngle) * arc.outerRadius;
                        const startY = arc.y + Math.sin(midAngle) * arc.outerRadius;

                        // Vector from center to start point (same as midAngle direction)
                        const dx = startX - centerX;
                        const dy = startY - centerY;

                        // Normalize vector
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        const ux = dx / dist;
                        const uy = dy / dist;

                        // Ending point: extend line further outside pie border (e.g., +30 px)
                        const lineEndX = centerX + ux * (arc.outerRadius + 30);
                        const lineEndY = centerY + uy * (arc.outerRadius + 30);

                        // Horizontal offset for label
                        const horizontalOffset = ux >= 0 ? 20 : -20;
                        const labelX = lineEndX + horizontalOffset;
                        const labelY = lineEndY;

                        ctx.font = 'bold 12px sans-serif';
                        ctx.fillStyle = data.datasets[0].borderColor[index];
                        ctx.textAlign = ux >= 0 ? 'left' : 'right';
                        ctx.textBaseline = 'middle';

                        // if(datapoint >= 4)
                        // {
                        // ctx.fillText(`${data.labels[index]}: ${datapoint}`, labelX, labelY);
                        // } else {
                        ctx.strokeStyle = data.datasets[0].borderColor[index];
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(startX, startY);
                        ctx.lineTo(lineEndX, lineEndY);
                        ctx.lineTo(labelX, labelY);
                        ctx.stroke();
                        ctx.fillText(`${data.labels[index]}: ${datapoint}`, labelX, labelY);
                        // }

                    });

                    ctx.restore();
                }
            }

            const legendMarginRight = {
                id: 'legendMarginRight',
                afterInit(chart, args, options) {
                    const fitValue = chart.legend.fit;
                    chart.legend.fit = function fit() {
                        fitValue.bind(chart.legend)();
                        let width = this.width += 100;
                        return width;
                    }
                }
            }

            const sumDataLabel = {
                id: "sumDataLabel",
                afterDatasetsDraw(chart, args, plugins) {
                    const {
                        ctx,
                        scales: {
                            y
                        }
                    } = chart;

                    const metasets = chart._metasets;
                    if(metasets.length)
                    {
                        const firstMeta = metasets[0];

                        firstMeta.data.forEach((datapoint, index) => {
                            // Collect all dataset y-values for this index
                            const yValues = metasets.map(meta => {
                                return meta.hidden ? null : meta.data[index]?.y;
                            }).filter(v => v !== null);

                            if (yValues.length > 0) {
                                // Choose the smallest (closest to top) y position
                                const valueY = yValues.reduce((a, b) => Math.min(a, b));

                                ctx.save();
                                ctx.font = 'bold 12px sans-serif';
                                ctx.textAlign = 'center';
                                ctx.fillStyle = 'gray';

                                ctx.fillText(
                                    (plugins.prefix || '') + y.getValueForPixel(valueY).toFixed(0),
                                    datapoint.x,
                                    valueY - 12
                                );
                                ctx.restore();
                            }
                        });
                    }
                }
            };

            // const topLine = {
            //     id: "topLine",
            //     afterDatasetsDraw(chart, args, plugins) {
            //         const {ctx, data} = chart;

            //         ctx.save();
            //         chart.getDatasetMeta(0).data.forEach((datapoint, index) => {
            //             ctx.beginPath();
            //             console.log(datapoint, 'data.datasetsdata.datasets')
            //             ctx.strokeStyle = 'black';
            //             ctx.lineWidth = 3;
            //             const halfWidth = datapoint.width / 2;
            //             ctx.moveTo(datapoint.x - halfWidth, datapoint.y - 6);
            //             ctx.lineTo(datapoint.x + halfWidth, datapoint.y - 6);
            //             ctx.stroke();

            //             ctx.font = 'bold 12px sans-serif';
            //             ctx.fillStyle = 'black';
            //             ctx.textAlign = 'center';
            //             ctx.fillText(data.datasets[0].data[index], datapoint.x, datapoint.y - 15);
            //         })
            //     }
            // }


            // config
            const config = {
                type: 'pie',
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    // radius: 40,
                    layout: {
                        padding: 50
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'right',
                            // align: 'start',
                            // rtl: true,
                            labels: {
                                boxWidth: 5
                                // textAlign: 'left'
                            }
                        }
                    }
                },
                plugins: [
                    customDataLabels,
                    // legendMarginRight
                ]
            };

            // Patient Gender
            const patientGenderPieChart = document.getElementById('patientGenderPieChart');
            const genderData = @json($patientGenders);
            const genderDataLabels = genderData.map(item => {
                return item?.gender?.charAt(0)?.toUpperCase() + item?.gender?.slice(1);
            });
            const genderChartData = genderData.map(item => item.total);
            var {
                backgroundColors,
                borderColors
            } = generateDeepColors(genderChartData.length);

            new Chart(patientGenderPieChart, {
                data: {
                    labels: genderDataLabels,
                    datasets: [{
                        label: 'Gender Distribution',
                        data: genderChartData,
                        backgroundColor: [
                            'rgb(80 177 238)',
                            'rgb(249 213 116)',
                            'rgb(245 124 152)'
                        ],
                        borderColor: [
                            'rgb(80 177 238)',
                            'rgb(249 213 116)',
                            'rgb(245 124 152)'
                        ],
                        borderWidth: 2,
                        hoverOffset: 10
                    }]
                },
                ...config
            });

            // Patient Age
            const ageData = @json($patientAges);
            const ageDataLabels = Object.keys(ageData).map(age => age === "0" ? "Unknown" : age + " yrs");
            const ageChartData = Object.values(ageData);
            const patientAgePieChart = document.getElementById('patientAgePieChart');
            var {
                backgroundColors,
                borderColors
            } = generateDeepColors(ageChartData.length);

            new Chart(patientAgePieChart, {
                data: {
                    labels: ageDataLabels,
                    datasets: [{
                        label: 'User Age Distribution',
                        data: ageChartData,
                        backgroundColor: backgroundColors,
                        borderColor: borderColors,
                        borderWidth: 1
                    }]
                },
                ...config
            });

            // Consultation Method
            const consultationData = @json($bookingCountByConsultationMethods);
            const consultationDataLabels = consultationData.map(item => {
                return item.name.charAt(0).toUpperCase() + item.name.slice(1);
            });
            const consultationChartData = consultationData.map(item => item.total);
            const consultationMethodPieChart = document.getElementById('consultationMethodPieChart');
            var {
                backgroundColors,
                borderColors
            } = generateDeepColors(consultationChartData.length);

            new Chart(consultationMethodPieChart, {
                data: {
                    labels: consultationDataLabels,
                    datasets: [{
                        label: 'Consultations by Method',
                        data: consultationChartData,
                        backgroundColor: backgroundColors,
                        borderColor: borderColors,
                        borderWidth: 1
                    }]
                },
                ...config
            });

            // Patient Age & Gender
            const usersByAgeGenderData = @json($usersByAgeGender);
            const ageLabels = Object.keys(usersByAgeGenderData).sort((a, b) => parseInt(a) - parseInt(b));
            const maleData = ageLabels.map(age => usersByAgeGenderData[age].male || 0);
            const femaleData = ageLabels.map(age => usersByAgeGenderData[age].female || 0);
            const unspecifiedData = ageLabels.map(age => usersByAgeGenderData[age].unspecified || 0);
            const patientAgeGenderChart = document.getElementById('patientAgeGenderChart');

            new Chart(patientAgeGenderChart, {
                type: 'bar',
                data: {
                    labels: ageLabels,
                    datasets: [{
                            label: 'Male',
                            data: maleData,
                            backgroundColor: 'rgb(80 177 238)'
                        },
                        {
                            label: 'Female',
                            data: femaleData,
                            backgroundColor: 'rgb(249 213 116)'
                        },
                        {
                            label: 'Unspecified',
                            data: unspecifiedData,
                            backgroundColor: 'rgb(245 124 152)',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right'
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Age'
                            },
                            beginAtZero: true,
                            stacked: true,
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Count'
                            },
                            stacked: true,
                            grace: 2,
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                },
                plugins: [
                    sumDataLabel
                ]
            });

            // Booking Record
            const bookingByDateAndServiceData = @json($bookingByDateAndService);
            const bookingLabels = Object.keys(bookingByDateAndServiceData).sort();
            const allServices = new Set();
            Object.values(bookingByDateAndServiceData).forEach(dateData => {
                Object.keys(dateData).forEach(service => {
                    allServices.add(service);
                });
            });
            const serviceLabels = Array.from(allServices);
            const serviceDatasets = serviceLabels.map((service, index) => {
                const data = bookingLabels.map(date => bookingByDateAndServiceData[date][service] || 0);

                // Distinct HSL color
                const hue = (index * 47) % 360;
                const backgroundColor = `hsl(${hue}, 65%, 60%)`;

                return {
                    label: service,
                    data: data,
                    barThickness: 30,
                    backgroundColor: backgroundColor
                };
            });

            bookingRecordChart = new Chart(document.getElementById('bookingRecordChart'), {
                type: 'bar',
                data: {
                    labels: bookingLabels,
                    datasets: serviceDatasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right'
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Date'
                            },
                            stacked: true
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Bookings'
                            },
                            stacked: true,
                            beginAtZero: true,
                            grace: 2,
                            ticks: {
                                callback: function(value) {
                                    return Number.isInteger(value) ? value : '';
                                }
                            }
                            // ticks: {
                            //     stepSize: 1
                            // }
                        }
                    }
                },
                plugins: [
                    sumDataLabel
                ]
            });

            // saleByDoctor
            const saleByDoctorData = @json($saleByDoctor);

            const saleLabels = Object.keys(saleByDoctorData)
                .sort()
                .map(dateStr => dateStr.split(' ')[0]);

            // Collect unique practitioner names
            const allPractitioners = new Set();
            Object.values(saleByDoctorData).forEach(dayData => {
                Object.keys(dayData).forEach(name => allPractitioners.add(name));
            });
            const practitionerLabels = Array.from(allPractitioners);

            // Create datasets for each practitioner
            const practitionerDatasets = practitionerLabels.map((name, index) => {
                const data = Object.keys(saleByDoctorData)
                    .sort()
                    .map(dateStr => saleByDoctorData[dateStr][name] || 0);
                const hue = (index * 47) % 360;
                const backgroundColor = `hsl(${hue}, 70%, 50%)`;

                return {
                    label: name,
                    data: data,
                    barThickness: 30,
                    backgroundColor: backgroundColor
                };
            });

            saleByDoctorChart = new Chart(document.getElementById('saleByDoctorChart'), {
                type: 'bar',
                data: {
                    labels: saleLabels,
                    datasets: practitionerDatasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        },
                        sumDataLabel: {
                            prefix: '$'
                        }
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Date'
                            },
                            stacked: true,
                            ticks: {
                                maxRotation: 45,
                                minRotation: 45
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Sales Amount'
                            },
                            grace: 100,
                            ticks: {
                                // Include a dollar sign in the ticks
                                callback: function(value, index, ticks) {
                                    return '$' + value;
                                }
                            },
                            beginAtZero: true,
                            stacked: true
                        }
                    }
                },
                plugins: [
                    sumDataLabel
                ]
            });

            // const saleByServiceChart = document.getElementById('saleByServiceChart');
            // new Chart(saleByServiceChart, {
            //     type: 'bar',
            //     data: {
            //         labels: ['Jan', 'Feb', 'Mar', 'Apr'],
            //         datasets: [{
            //                 label: 'Sales',
            //                 data: [20, 40, 60, 80],
            //                 backgroundColor: 'rgba(54, 162, 235, 0.6)'
            //             },
            //             {
            //                 label: 'Visitors',
            //                 data: [10, 30, 50, 70],
            //                 backgroundColor: 'rgba(255, 99, 132, 0.6)'
            //             }
            //         ]
            //     },

            // });

        })

        //selectChange
        function selectChange(selectElement, type) {
            const filter = selectElement.value;

            let urlTemplate =
                '{{ route('admin.barchar-data-by-filter', ['filter' => 'FILTER_PLACEHOLDER', 'type' => 'TYPE_PLACEHOLDER']) }}';
            let url = urlTemplate.replace('FILTER_PLACEHOLDER', filter).replace('TYPE_PLACEHOLDER', type);

            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                success: function(newData) {

                    if (type == 'bookingRecord') {
                        const bookingByDateAndServiceData = newData.data;
                        const bookingLabels = Object.keys(bookingByDateAndServiceData).sort();
                        const allServices = new Set();
                        Object.values(bookingByDateAndServiceData).forEach(dateData => {
                            Object.keys(dateData).forEach(service => {
                                allServices.add(service);
                            });
                        });
                        const serviceLabels = Array.from(allServices);
                        const serviceDatasets = serviceLabels.map((service, index) => {
                            const data = bookingLabels.map(date => bookingByDateAndServiceData[date][
                                service
                            ] || 0);

                            // Distinct HSL color
                            const hue = (index * 47) % 360;
                            const backgroundColor = `hsl(${hue}, 65%, 60%)`;

                            return {
                                label: service,
                                data: data,
                                barThickness: 30,
                                backgroundColor: backgroundColor
                            };
                        });
                        bookingRecordChart.data.labels = bookingLabels;
                        bookingRecordChart.data.datasets = serviceDatasets;
                        bookingRecordChart.update()
                    } else if (type == 'saleByDoctor') {
                        const saleByDoctorData = newData.data;

                        const saleLabels = Object.keys(saleByDoctorData)
                            .sort()
                            .map(dateStr => dateStr.split(' ')[0]);

                        // Collect unique practitioner names
                        const allPractitioners = new Set();
                        Object.values(saleByDoctorData).forEach(dayData => {
                            Object.keys(dayData).forEach(name => allPractitioners.add(name));
                        });
                        const practitionerLabels = Array.from(allPractitioners);

                        // Create datasets for each practitioner
                        const practitionerDatasets = practitionerLabels.map((name, index) => {
                            const data = Object.keys(saleByDoctorData)
                                .sort()
                                .map(dateStr => saleByDoctorData[dateStr][name] || 0);
                            const hue = (index * 47) % 360;
                            const backgroundColor = `hsl(${hue}, 70%, 50%)`;

                            return {
                                label: name,
                                data: data,
                                barThickness: 30,
                                backgroundColor: backgroundColor
                            };
                        });

                        saleByDoctorChart.data.labels = saleLabels;
                        saleByDoctorChart.data.datasets = practitionerDatasets;
                        saleByDoctorChart.update()
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Failed to fetch updated data:', error);
                }
            });
        }
    </script>
@endpush
@push('style')
    <style>
        .card-body.bar-chart {
            height: 500px;
        }
    </style>
@endpush
