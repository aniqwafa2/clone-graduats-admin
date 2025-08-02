<?php

namespace App\Livewire\LearningOutcomes;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    public $search = '';
    public function render()
    {
        $data = Course::where('title', 'like', '%' . $this->search . '%')->with('userEnrollments', 'type', 'learningMode')->paginate(5);
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'type.name', 'label' => 'Type'],
            ['key' => 'learningMode.name', 'label' => 'Learning Mode'],
            ['key' => 'user_count', 'label' => 'Total Participants'],
        ];
        return view('livewire.learning-outcomes.index', [
            'datas' => $data,
            'headers' => $header
        ]);
    }

    public function viewDetail($id)
    {
        $this->redirect('/learning-outcomes/' . encrypt($id));
    }
}
