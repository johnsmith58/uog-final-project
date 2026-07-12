@if (Session::has('com-errors'))
    <p class="alert alert-danger">{{ Session::get('com-errors') }}!</p>
@endif
