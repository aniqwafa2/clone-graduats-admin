<?php

namespace App\Livewire\Type;

use App\Models\Type;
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
        $data = Type::where('name', 'like', '%' . $this->search . '%')->get();
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'icon', 'label' => 'icon', 'class' => 'w-32'],
            ['key' => 'name', 'label' => 'Name'],
        ];

        return view('livewire.type.index', [
            'datas' => $data,
            'headers' => $header
        ]);
    }

    public function edit($id)
    {
        $data = Type::find($id);
        if ($data) {
            $this->name = $data->name;
            $this->id = $data->id;
            $this->iconPath = $data->icon;
            $this->modalEdit = true;
        }
    }

    public function save()
    {
        $data = Type::find($this->id);
        if ($data) {
            if ($this->icon) {
                $path = $this->icon->storePublicly('icons', 'public');
                $data->icon = $path;
            }
            $data->name = $this->name;
            $data->save();
            $this->reset('id','name','icon','iconPath','modalEdit');
        }
    }

    public function delete($id)
    {
        Type::destroy($id);
    }

    public function add()
    {
        $this->validate();
        if ($this->icon) {
            $path = $this->icon->storePublicly('icons', 'public');
        } else {
            $path = null;
        }
        Type::create([
            'name' => $this->name,
            'icon' => $path
        ]);

        $this->reset('name','icon','modalAdd');
    }

    public function closeModalEdit()
    {
        $this->reset('id','name','icon','iconPath','modalEdit');
    }

    public function closeModalAdd()
    {
        $this->reset('name','icon','modalAdd');
    }
}
