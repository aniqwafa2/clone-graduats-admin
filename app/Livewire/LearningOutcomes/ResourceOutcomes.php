<?php

namespace App\Livewire\LearningOutcomes;

use App\Models\QuizHistory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ResourceOutcomes extends Component
{
    public $id;
    public $scId;
    public function render()
    {
        $data = QuizHistory::with('quizUser')->where('module_resource_id', decrypt($this->scId))
            ->whereIn('id', function ($query) {
                $query->select(DB::raw('MAX(id)'))
                    ->from('quiz_histories')
                    ->where('module_resource_id', decrypt($this->scId))
                    ->groupBy('user_id');
            })
            ->get();
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'username', 'label' => 'email'],
            ['key' => 'score', 'label' => 'Lates Score'],
            ['key' => 'updated_at', 'label' => 'Updated at'],
        ];
        return view('livewire.learning-outcomes.resource-outcomes', [
            'datas' => $data,
            'headers' => $header
        ]);
    }
}
