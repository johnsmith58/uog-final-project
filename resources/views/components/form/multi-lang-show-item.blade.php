@foreach (config('langs') as $key => $val)
    <div class="row mb-7">
        <label class="col-lg-4 fw-semibold text-muted">{{ $inputTitle }} [{{ $val }}]</label>
        <div class="col-lg-8">
            <span class="fw-bold fs-6 text-gray-800">{{ isset($model) ? $model->{$key . '_' . $inputName} : '---' }}</span>
        </div>
    </div>
@endforeach
