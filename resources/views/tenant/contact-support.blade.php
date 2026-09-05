@extends('layouts.master')

@section('title', 'Contact & Support')
@section('breadcrumb', 'Tenant Portal')
@section('breadcrumb-info', 'Contact & Support')

@section('content')
    @php
        $emergencyContacts = config('system.support.emergency', []);
    @endphp
    <div class="container">
        <x-tenant-portal-menu />
        <h2 class="mb-6 fs-3 fw-bold">{{ __('default.contact_information') }}</h2>

        <div class="row g-2">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="mt-3">
                            <h3 class="card-title">{{ $property?->name ?? 'Property Management' }}</h3>
                            @if($unit)
                            <div class="text-muted fs-7 mt-1">Unit {{ $unit->code }}</div>@endif
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($property)
                            <div class="d-flex align-items-center gap-4 mb-5"><span class="symbol symbol-40px"><span
                                        class="symbol-label bg-light"><i class="bi bi-telephone text-primary"></i></span></span>
                                <div>
                                    <div class="text-muted fs-7">{{ __('default.hotline') }}</div>
                                    <div class="fw-semibold">@if($property->hotline)<a
                                    href="tel:{{ $property->hotline }}">{{ $property->hotline }}</a>@else — @endif</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-4 mb-5"><span class="symbol symbol-40px"><span
                                        class="symbol-label bg-light"><i class="bi bi-envelope text-primary"></i></span></span>
                                <div>
                                    <div class="text-muted fs-7">{{ __('default.email') }}</div>
                                    <div class="fw-semibold">@if($property->email)<a
                                    href="mailto:{{ $property->email }}">{{ $property->email }}</a>@else — @endif</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-4 mb-5"><span class="symbol symbol-40px"><span
                                        class="symbol-label bg-light"><i class="bi bi-geo-alt text-primary"></i></span></span>
                                <div>
                                    <div class="text-muted fs-7">{{ __('default.office') }}</div>
                                    <div class="fw-semibold">{{ $property->office ?: $property->address ?: '—' }}</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-4"><span class="symbol symbol-40px"><span
                                        class="symbol-label bg-light"><i class="bi bi-clock text-primary"></i></span></span>
                                <div>
                                    <div class="text-muted fs-7">{{ __('default.hours') }}</div>
                                    <div class="fw-semibold">{{ $property->hours ?: '—' }}</div>
                                </div>
                            </div>
                        @else
                            <div class="text-center text-muted py-8"><i class="bi bi-building-exclamation fs-2x"></i>
                                <p class="mt-3 mb-0">No active lease property was found for your account.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('default.emergency_contacts') }}</h3>
                    </div>
                    <div class="card-body">
                        @foreach($emergencyContacts as $contact)
                            <div
                                class="d-flex justify-content-between align-items-center rounded bg-light-{{ $contact['style'] ?? 'secondary' }} p-4 mb-3">
                                <span
                                    class="fw-semibold text-{{ $contact['style'] ?? 'secondary' }}">{{ $contact['label'] }}</span>
                                <span
                                    class="fw-bold text-{{ $contact['style'] ?? 'secondary' }}">{{ $contact['number'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection