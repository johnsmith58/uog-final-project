<span class="badge @if ($status) badge-success @else badge-danger @endif">
    {{ strtoupper($status ? $value[0] : $value[1]) }}
</span>
