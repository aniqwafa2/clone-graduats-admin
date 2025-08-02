<?php

namespace App\Livewire\LearningOutcomes;

use App\Models\Course;
use App\Models\CourseModule;
use Livewire\Component;

class Detail extends Component
{
    public $id;
    public array $expanded = [];

    public function render()
    {

        $data = CourseModule::where('course_id', decrypt($this->id))->with('moduleResources')->get();
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'title', 'label' => 'Title'],
        ];
        return view('livewire.learning-outcomes.detail', [
            'datas' => $data,
            'headers' => $header
        ]);
    }

    public function goto($scId)
    {
        $this->redirect('/learning-outcomes/' . encrypt($this->id).'/resource/'.encrypt($scId));
    }
}
