<div class="{{ $className }}">
    <div class="form-group">
        <label class="col-form-label fw-bold fs-6 @if($isRequired) required @endif">{{ $inputTitle }}</label>
        <div class="fv-row fv-plugins-icon-container">
            <select 
                name="{{ $inputName }}"
                class="form-select form-select-solid form-control-lg"
                data-control="select2"
                data-placeholder="Select an option"
                @if($isRequired) required @endif
            >
                <option></option>
                @foreach ($options as $item)
                    <option
                        @if(old($inputName) == ($isPlainText ? $item : $item['id']))
                            selected
                        @elseif(!old($inputName) && isset($inputValue) && (($isPlainText ? $item : $item['id']) == $inputValue))
                            selected
                        @endif
                        value="{{ $isPlainText ? $item : $item['id'] }}"
                    >
                        {{-- {{ ucfirst($isPlainText ? $item : $item[$optionKey]) }} --}}
                        {{ ucwords(str_replace('_', ' ', $isPlainText ? $item : $item[$optionKey])) }}
                    </option>
                @endforeach
            </select>
            <div class="fv-plugins-message-container invalid-feedback">
                @error($inputName)
                    {{ $message }}
                @enderror
            </div>
        </div>
    </div>
</div>