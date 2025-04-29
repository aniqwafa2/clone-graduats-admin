<?php

namespace App\Livewire\Course;

use App\Models\CourseModule;
use App\Models\ModuleResource;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Module extends Component
{
    public $id, $moduleId;

    public $data, $type;

    public bool $modalAdd = false;

    public $title, $duration, $sourceType;

    public function mount()
    {
        $this->data = CourseModule::with(['moduleResources' => function ($query) {
            $query->orderBy('sort_order');
        }])->find(decrypt($this->moduleId));

        $this->type = [
            ['id' => 'text', 'name' => 'Text'],
            ['id' => 'video', 'name' => 'Video'],
            ['id' => 'assignment', 'name' => 'Assignment'],
            ['id' => 'quiz', 'name' => 'Quiz'],
            ['id' => 'live', 'name' => 'Live'],
        ];
    }


    public function render()
    {
        $header = [
            ['key' => 'sort_order', 'label' => 'Number', 'class' => 'w-1'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'source_type', 'label' => 'Type'],
            ['key' => 'duration_in_minute', 'label' => 'Duration']
        ];
        return view('livewire.course.module', [
            'headers' => $header
        ]);
    }

    public function add()
    {
        $this->validate([
            'duration' => 'numeric',
            'sourceType' => 'required',
        ]);

        $modId = decrypt($this->moduleId);
        $sum = ModuleResource::where('course_module_id', $modId)->count();

        DB::beginTransaction();
        try {
            ModuleResource::create([
                'course_module_id' => $modId,
                'source_type' => $this->sourceType,
                'sort_order' => $sum > 0 ? $sum + 1 : 1,
                'title' => $this->title,
                'duration_in_minute' => $this->duration,
            ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }


        $this->sourceType = null;
        $this->title = null;
        $this->duration = null;
        $this->modalAdd = false;
    }

    public function closeModalAdd()
    {
        $this->sourceType = null;
        $this->title = null;
        $this->duration = null;
        $this->modalAdd = false;
    }

    public function viewDetail($id)
    {
        $data = ModuleResource::find($id);

        switch ($data->source_type) {
            case 'text':
                 $this->redirect('/course/'.$this->id.'/module/'.$this->moduleId.'/text/'.encrypt($id));
                break;

            case 'video':
                 $this->redirect('/course/'.$this->id.'/module/'.$this->moduleId.'/video/'.encrypt($id));
                break;

            case 'assignment':
                 $this->redirect('/course/'.$this->id.'/module/'.$this->moduleId.'/assignment/'.encrypt($id));
                break;

            case 'quiz':
                 $this->redirect('/course/'.$this->id.'/module/'.$this->moduleId.'/quiz/'.encrypt($id));
                break;

            case 'live':
                 $this->redirect('/course/'.$this->id.'/module/'.$this->moduleId.'/live/'.encrypt($id));
                break;

            default:
                 $this->redirect('/course/'.$this->id.'/module/'.$this->moduleId);
                break;
        }
    }
}
