<?php

namespace App\Livewire\Components;

use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Summernote extends Component
{
    use WithFileUploads;

    public $type;
    public $files = [];
    public $value;
    public $char;
    public $key;

    public bool $loadingModal = false;

    public function mount($value, $type, $char)
    {
        $this->value = $value;
        $this->type = $type;
        $this->char = $char;
    }

    public function render()
    {
        return view('livewire.components.summernote');
    }

    public function updatedValue()
    {
        $this->dispatch('update-value-from-editor', $this->value, $this->type, $this->char);
    }

    public function uploadImages(string $uploadedUrl, string $imageUploadCompletedEvent)
    {
        foreach ($this->files as $photo) {
            if ($photo->getFilename() == $uploadedUrl) {

                $newFilename = $photo->storePublicly(path:'quiz_resource', options: 'public');

                $url = asset('storage/' . $newFilename);
                $this->dispatch(
                    $imageUploadCompletedEvent,
                    url: $url,
                    href: $url,
                    id:$this->char
                );

                return;
            }
        }
    }

}
