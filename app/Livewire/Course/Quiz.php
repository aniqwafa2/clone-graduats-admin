<?php

namespace App\Livewire\Course;

use App\Models\ModuleResource;
use App\Models\QuizQuestion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;

class Quiz extends Component
{
    public $id, $moduleId, $scId;

    public $data, $selectedQuestionData;
    public $title, $duration;

    public $question, $answerKey, $answerOptions;
    public $currentQuestionNumber = 1;

    public $content;

    private function initializeOptions()
    {
        return array_combine(range('A', 'D'), array_fill(0, 4, ''));
    }

    public function mount()
    {
        $data = ModuleResource::find(decrypt($this->scId));
        $this->data = $data;
        $this->title = $data->title;
        $this->duration = $data->duration_in_minute;
        $this->selectedQuestionData = $data->quizQuestions->where('number', $this->currentQuestionNumber)->first();

        if (!$this->selectedQuestionData) {
            $this->answerOptions = $this->initializeOptions();
            return;
        }

        $this->question = $this->selectedQuestionData->question;
        $this->answerKey = $this->selectedQuestionData->answer_key;
        $this->answerOptions = $this->selectedQuestionData->answer_options !== null
            ? json_decode($this->selectedQuestionData->answer_options, true)
            : $this->initializeOptions();
    }


    public function render()
    {
        return view('livewire.course.quiz');
    }

    #[On('update-value-from-editor')]
    public function updateValueFromEditor($value, $type, $char)
    {
        $this->content = $value;
        if($type=="question"){
            $this->question = $value;
        }else{
            $this->answerOptions[$char] = $value;
        }
    }

    public function save()
    {
        $this->validate([
            'duration' => 'numeric',
        ]);

        DB::beginTransaction();
        try {
            $data = ModuleResource::find(decrypt($this->scId));
            $data->title = $this->title;
            $data->duration_in_minute = $this->duration;
            $data->save();
            DB::commit();
            $this->data = $data;
        } catch (\Throwable $th) {
            DB::rollBack();
        }
    }

    public function addQuestion()
    {
        DB::beginTransaction();
        try {
            QuizQuestion::create([
                'module_resource_id' => decrypt($this->scId),
                'number' => $this->data->quizQuestions->count() + 1,
            ]);
            DB::commit();
            $this->data = ModuleResource::find(decrypt($this->scId));
        } catch (\Throwable $th) {
            DB::rollBack();
        }
    }

    public function changeQuestion($questionNumber)
    {
        $this->currentQuestionNumber = $questionNumber;
        $this->selectedQuestionData = $this->data->quizQuestions->where('number', $this->currentQuestionNumber)->first();

        if (!$this->selectedQuestionData) {
            $this->answerOptions = $this->initializeOptions();
            return;
        }

        $this->question = $this->selectedQuestionData->question;
        $this->answerKey = $this->selectedQuestionData->answer_key;
        $this->answerOptions = $this->selectedQuestionData->answer_options !== null
            ? json_decode($this->selectedQuestionData->answer_options, true)
            : $this->initializeOptions();
    }


    public function saveQuestion()
    {

        //dd($this->question, $this->content, $this->answerOptions);
        DB::beginTransaction();
        try {
            $quizQuestion = QuizQuestion::find($this->selectedQuestionData->id);
            $quizQuestion->question = $this->question;
            $quizQuestion->answer_options = json_encode($this->answerOptions);
            $quizQuestion->answer_key = $this->answerKey;
            $quizQuestion->save();
            DB::commit();

            $this->selectedQuestionData = $quizQuestion;
            $this->question = $quizQuestion->question;
            $this->answerOptions = json_decode($quizQuestion->answer_options);
            $this->answerKey = $quizQuestion->answer_key;
        } catch (\Throwable $th) {
            DB::rollBack();
        }

        $this->render();
    }
}
