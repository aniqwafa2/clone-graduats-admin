<?php

namespace App\Livewire\Components;

use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Trix extends Component
{
    use WithFileUploads;

    public $trixId;
    public $value;
    public $type;
    public $photos = [];

    public function mount($value, $type)
    {
        $this->value = $value;
        $this->type = $type;
        $this->trixId = 'trix-' . uniqid();
    }

    public function render()
    {
        return view('livewire.components.trix');
    }

    public function updatedValue()
    {
        $this->dispatch('update-value-from-editor', $this->value, $this->type);
    }

    public function completeUpload(string $uploadedUrl, string $trixUploadCompletedEvent)
    {

        foreach ($this->photos as $photo) {
            if ($photo->getFilename() == $uploadedUrl) {
                // store in the public/photos location
                $newFilename = $photo->storePublicly(path:'quiz_resource', options: 'public');

                // get the public URL of the newly uploaded file
                $url = asset('storage/' . $newFilename);
                $this->dispatch(
                    $trixUploadCompletedEvent,
                    url: $url,
                    href: $url,
                );

                return;
            }
        }
    }
}
