<?php

namespace App\Livewire\Course;

use App\Models\ModuleResource;
use App\Models\VideoSegment;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Video extends Component
{
    public $id, $moduleId, $scId;

    public $data, $dataTable;

    public bool $modalAdd = false;

    public $content, $duration, $title, $startTime, $endTime, $titleTime, $linkVideo;

    public function mount()
    {
        $data = ModuleResource::find(decrypt($this->scId));
        $this->dataTable = VideoSegment::where('module_resource_id', decrypt($this->scId))->get();
        $this->data = $data;
        $this->duration = $data->duration_in_minute;
        $this->content = $data->content;
        $this->title = $data->title;
        $this->linkVideo = $data->video_link;
    }

    public function render()
    {
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'start_time', 'label' => 'Start Time'],
            ['key' => 'end_time', 'label' => 'End Time']
        ];
        return view('livewire.course.video', [
            'headers' => $header
        ]);
    }

    public function add()
    {
        $validated = $this->validate([
            'startTime' => 'required|integer|min:0',
            'endTime' => 'required|integer|min:0|gt:startTime',
        ]);

        DB::beginTransaction();
        try {
            VideoSegment::create([
                'module_resource_id' => decrypt($this->scId),
                'title' => $this->titleTime,
                'start_time' => gmdate('H:i:s', $this->startTime),
                'end_time' =>  gmdate('H:i:s', $this->endTime),
            ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        $this->dataTable = VideoSegment::where('module_resource_id', decrypt($this->scId))->get();
        $this->reset('titleTime');
        $this->reset('startTime');
        $this->reset('endTime');
        $this->reset('modalAdd');
    }

    public function save()
    {
        DB::beginTransaction();
        try {
            $data = ModuleResource::find(decrypt($this->scId));
            $data->duration_in_minute = $this->duration;
            $data->video_link = $this->linkVideo;
            $data->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw $th;
        }
        $this->data = ModuleResource::find(decrypt($this->scId));
    }

    public function closeModalAdd()
    {
        $this->reset('modalAdd');
        $this->reset('titleTime');
        $this->reset('startTime');
        $this->reset('endTime');
    }
}
