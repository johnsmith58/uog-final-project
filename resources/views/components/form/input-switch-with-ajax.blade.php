@can("activate_$permission")
    <div class="form-check form-switch">
        <input class="form-check-input" id="switcher_checkbox_{{ $id }}"
            type="checkbox"
            onclick="statusChange('{{ $id }}', '{{ $url }}')"
            name="status{{ $id }}" {{ $checked ? 'checked' : '' }}>
    </div>
@endcan