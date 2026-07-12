<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            {{ $inputTitle }}
        </h3>
    </div>
    <div class="card-body">
        <div>
            <img class="w-full h-56 rounded-t-md" id="preview-img" src="{{ asset($inputValue ?? '/backend/media/svg/avatars/placeholder.webp') }}" alt="">
        </div>
        <input hidden id="thumbnail" class="form-control rounded-t-none" value="{{ $inputValue ? asset($inputValue) : "" }}" type="text" name="{{ $inputName }}">
        <button id="lfm" data-input="thumbnail" class="btn btn-primary btn-sm w-full mt-3">Click to Upload</button>
    </div>
</div>
@push('scripts')
    <script>
        $(document).ready(function() {
            var route_prefix = "/filemanager";

            // Define function to open filemanager window
            var lfm = function(options, cb) {
                var route_prefix = (options && options.prefix) ? options.prefix : '/filemanager';
                window.open(route_prefix + '?type=' + options.type || 'file', 'FileManager',
                    'width=900,height=600');
                window.SetUrl = cb;
            };

            $('#lfm').filemanager('image', {
                prefix: route_prefix
            });

            $('#thumbnail').on('change', function(){
                $('#preview-img').attr('src', $(this).val())
                $('input[id="thumbnail"]').val($(this).val()) //add src to input
            });
        });
    </script>
@endpush
