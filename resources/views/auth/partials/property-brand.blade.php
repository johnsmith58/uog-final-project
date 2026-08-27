<section class="auth-brand" aria-label="{{ config('app.name') }} overview">
    <div class="auth-brand__logo">
        {{-- <span class="auth-brand__logo-mark"><i class="bi bi-buildings" aria-hidden="true"></i></span> --}}
        <img class="auth-brand__logo-mark" src="{{ asset('backend/media/logos/new/logo-2.png') }}" alt="">
        <span><strong>{{ config('app.name') }}</strong><small>Property Management Suite</small></span>
    </div>
    <div class="auth-brand__content">
        <span class="auth-brand__eyebrow"><i aria-hidden="true"></i> One place for every property</span>
        <h1>Manage every property,<br><span>from one place.</span></h1>
        <p>Streamline leases, maintenance, payments, and tenant communication across your entire portfolio.</p>
    </div>
    {{-- <div class="auth-brand__features" aria-label="Platform features">
        <div><i class="bi bi-buildings"></i><span><strong>Properties</strong><small>Organized portfolios</small></span>
        </div>
        <div><i class="bi bi-house-door"></i><span><strong>Units</strong><small>Occupancy tracking</small></span></div>
        <div><i class="bi bi-people"></i><span><strong>Tenants</strong><small>Connected communication</small></span>
        </div>
        <div><i class="bi bi-receipt"></i><span><strong>Payments</strong><small>Clear financial records</small></span>
        </div>
    </div> --}}
    <p class="auth-brand__footer">&copy; {{ now()->year }} {{ config('app.name') }}. All rights reserved.</p>
</section>