<div wire:ignore>

    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">

    <textarea wire:model="value" id="summernote-{{$char}}">
        {!! $value !!}
    </textarea>

    <x-modal wire:model="loadingModal" persistent>
        <div>Processing ...</div>
    </x-modal>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
        integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>

    @script
        <script>
            $('#summernote-{{$char}}').summernote({
                height: 300,
                callbacks: {
                    onImageUpload: function(files) {
                        $wire.loadingModal = true;
                        uploadImage(files);
                    },
                    onBlur: function()
                    {
                        @this.set('value', $('#summernote-{{$char}}').summernote('code'))
                    }
                }
            });

            function uploadImage(files) {
                @this.upload(
                    'files',
                    files[0],
                    function(uploadedURL) {
                        const imageUploadCompletedEvent = `image-upload-completed:${btoa(uploadedURL)}`;
                        const imageUploadCompletedListener = function(event) {
                            console.log(event);
                            let imgNode = document.createElement('img');
                            imgNode.src = event.url;
                            $('#summernote-{{$char}}').summernote('insertNode', imgNode);
                            $wire.loadingModal = false;
                        }

                        Livewire.on(imageUploadCompletedEvent, imageUploadCompletedListener);

                        @this.call('uploadImages', uploadedURL, imageUploadCompletedEvent);
                    },
                    function() {

                    },
                    function(event) {
                        @this.uploadProgress = event.detail.progress;
                    }
                )
            }
        </script>
    @endscript


</div>
