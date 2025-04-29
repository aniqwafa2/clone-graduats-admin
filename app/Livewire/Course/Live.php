<?php

namespace App\Livewire\Course;

use App\Models\ModuleResource;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Live extends Component
{
    public $id, $moduleId, $scId;

    public $data, $dataTable;
    public $title, $duration, $schedule;

    public function mount()
    {
        $data = ModuleResource::find(decrypt($this->scId));
        $this->data = $data;
        $this->content = $data->content;
        $this->title = $data->title;
        $this->duration = $data->duration_in_minute;
        $this->schedule = $data->event_date;
    }


    public function render()
    {
        $this->data = ModuleResource::find(decrypt($this->scId));
        return view('livewire.course.live');
    }

    public function save()
    {
        DB::beginTransaction();
        try {
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
