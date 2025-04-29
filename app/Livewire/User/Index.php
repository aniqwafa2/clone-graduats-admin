<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;

class Index extends Component
{
    public $search = '';
    public array $expanded = [];

    public function render()
    {
        $data = User::role('user')->where('name', 'like', '%' . $this->search . '%')->with('userProfile')->paginate(10);
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'userProfile.gender', 'label' => 'Gender']
        ];
        return view('livewire.user.index', [
            'datas' => $data,
            'headers' => $header
        ]);
    }
}
