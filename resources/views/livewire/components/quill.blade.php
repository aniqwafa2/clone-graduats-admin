<div>
    @livewire('livewire-quill', [
        'quillId' => $quillid,
        'data' => $content,
        'placeholder' => 'Type something...',
        'classes' => 'bg-white text-primary', // optional classes that can be added to the editor, that are added for this instance only
        'toolbar' => [
            [
                [
                    'header' => [1, 2, 3, 4, 5, 6, false],
                ],
            ],
            ['bold', 'italic', 'underline'],
            [
                [
                    'list' => 'ordered',
                ],
                [
                    'list' => 'bullet',
                ],
            ],
            ['link'],
            ['image'],
        ],
        'mergeToolbar' => true, // optional, if you want to merge the toolbar with the default toolbar configuration
    ])
    <x-modal wire:model="true" persistent wire:loading>
        <div>Processing ...</div>
    </x-modal>
</div>
