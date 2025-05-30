<?php

namespace App\Livewire\Components;

use Joelwmale\LivewireQuill\Traits\HasQuillEditor;
use Livewire\Component;
use Livewire\WithFileUploads;

class Quill extends Component
{
    use WithFileUploads;
    use HasQuillEditor;

    public $content;
    public $quillid;


    public function contentChanged($editorId, $content)
    {
        $this->content = $content;
    }

    public function mount($quilid, $content)
    {
        $this->content = $content;
        $this->quillid = $quilid;
    }
    public function render()
    {
        return view('livewire.components.quill');
    }
}
