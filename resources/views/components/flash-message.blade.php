@foreach (['danger', 'warning', 'success', 'info'] as $msg)
    @if (Session::has('alert-' . $msg))
        <p style="margin-bottom: 2rem !important;" class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }}</p>
    @endif
@endforeach
