<div class="{{ $className }}">
    <div class="form-group">
        <label class="col-form-label required fw-bold fs-6">{{ $inputTitle }}</label>
        <div class="fv-row fv-plugins-icon-container">

            <textarea name="{{ $inputName }}" id="editor" class="all-initial">
                {!! old($inputName) ?? $inputValue !!}
            </textarea>

            <div class="fv-plugins-message-container invalid-feedback">
                @error($inputName)
                    {{ $message }}
                @enderror
            </div>
        </div>
    </div>
</div>

@push('style')
@endpush
@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/35.1.0/classic/ckeditor.js"></script>

    <script>
        let theEditor;

        function CustomUploadAdapterPlugin(editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                return new CustomUploadAdapter(loader);
            };
        }

        class CustomUploadAdapter {
            constructor(loader) {
                this.loader = loader;
            }

            upload() {
                return this.loader.file
                    .then(file => new Promise((resolve, reject) => {
                        const reader = new FileReader();
                        reader.readAsDataURL(file);
                        reader.onload = () => {
                            resolve({
                                default: reader.result
                            });
                        };
                        reader.onerror = (error) => {
                            reject(error);
                        };
                    }));
            }

            abort() {
                // This method can be left empty.
            }
        }

        ClassicEditor
            .create(document.querySelector('#editor'), {
                extraPlugins: [CustomUploadAdapterPlugin],
                toolbar: [
                    'undo', 'redo', '|',
                    'heading',
                    'imageUpload',
                    'bulletedList',
                    'numberedList',
                    'blockQuote',
                    'bold',
                    'italic',
                    'link',
                    'undo',
                    'redo',
                    'insertTable',
                ],
                table: {
                    contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
                },
                image: {
                    toolbar: [
                        'imageTextAlternative',
                        'toggleImageCaption',
                        'imageStyle:breakText',
                        'imageStyle:wrapText',
                    ]
                },
                placeholder: 'Content of the editor.',
            })
            .then(editor => {
                theEditor = editor;

            })
            .catch(error => {
                console.error(error);
            });


        // function getDataFromTheEditor() {
        //     return theEditor.getData();
        // }

        // document.getElementById('getdata').addEventListener('click', () => {
        //     alert(getDataFromTheEditor());
        // });
    </script>
@endpush
