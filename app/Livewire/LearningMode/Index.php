<?php

namespace App\Livewire\LearningMode;

use App\Models\LearningMode;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    public bool $modalEdit = false;
    public bool $modalAdd = false;
    public $id;
    public $search = '';

    #[Validate('required')]
    public $name;

    public $iconPath;

    use WithFileUploads;

    #[Validate('image|nullable')]
    public $icon;

    public function render()
    {
        $data = LearningMode::where('name', 'like', '%' . $this->search . '%')->get();
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'icon', 'label' => 'icon', 'class' => 'w-32'],
            ['key' => 'name', 'label' => 'Name'],
        ];
        return view('livewire.learning-mode.index', [
            'datas' => $data,
            'headers' => $header
        ]);
    }

    public function edit($id)
    {
        $data = LearningMode::find($id);
        if ($data) {
            $this->name = $data->name;
            $this->id = $data->id;
            $this->iconPath = $data->icon;
            $this->modalEdit = true;
        }
    }

    public function save()
    {
        $data = LearningMode::find($this->id);
        if ($data) {
            if ($this->icon) {
                $path = $this->icon->storePublicly('icons', 'public');
                $data->icon = $path;
            }
            $data->name = $this->name;
            $data->save();
            $this->id = null;
            $this->name = null;
            $this->icon = null;
            $this->iconPath = null;
            $this->modalEdit = false;
        }
    }

    public function delete($id)
    {
        LearningMode::destroy($id);
    }

    public function add()
    {
        $this->validate();
        if ($this->icon) {
            $path = $this->icon->storePublicly('icons', 'public');
        } else {
            $path = null;
        }
        LearningMode::create([
            'name' => $this->name,
            'icon' => $path
        ]);

        $this->name = null;
        $this->icon = null;
        $this->modalAdd = false;
    }

    public function closeModalEdit()
    {
        $this->name = null;
        $this->icon = null;
        $this->id = null;
        $this->iconPath = null;
        $this->modalEdit = false;
    }

    public function closeModalAdd()
    {
        $this->name = null;
        $this->icon = null;
        $this->modalAdd = false;
    }
}
