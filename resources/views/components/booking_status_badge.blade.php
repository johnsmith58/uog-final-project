@props(['status'])

@php
    $badgeClasses = [
        'Pending' => 'badge-warning',
        'Confirmed' => 'badge-success',
        'Unconfirmed' => 'badge-danger',
        'Cancelled' => 'badge-secondary',
        'Running Late' => 'badge-danger',
        'No Show' => 'badge-dark'
    ];
@endphp

<span class="badge {{ $badgeClasses[$status] ?? 'badge-warning' }}">
    {{ strtoupper($status) }}
</span>
