<?php

namespace App\Livewire\Course;

use App\Models\ModuleResource;
use App\Models\ResourceFile;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Assignment extends Component
{
    public $id, $moduleId, $scId;

    public $data, $dataTable;
    public $content, $title, $duration, $deadline;

    use WithFileUploads;
    public $file;

    public function mount()
    {
        $data = ModuleResource::find(decrypt($this->scId));
        $this->data = $data;
        $this->content = $data->content;
        $this->title = $data->title;
        $this->duration = $data->duration_in_minute;
        $this->deadline = $data->due_date;
    }

    public function render()
    {
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1 text-black'],
            ['key' => 'title', 'label' => 'File Name', 'class' => ' text-black'],
        ];

        $this->dataTable = ResourceFile::where('module_resource_id', decrypt($this->scId))->get();
        return view('livewire.course.assignment', [
            'headers' => $header
        ]);
    }

    public function save()
    {
        DB::beginTransaction();
        try {
            $data = ModuleResource::find(decrypt($this->scId));
            $data->title = $this->title;
            $data->content = $this->content;
            $data->duration_in_minute = $this->duration;
            $data->due_date = $this->deadline;
            $data->save();

            if ($this->file) {
                $fileName = $this->file->getClientOriginalName();
                $path = $this->file->storePublicly('file_resources', 'public');
                ResourceFile::create([
                    'module_resource_id' => $data->id,
                    'title' => $fileName,
                    'file' => $path,
                ]);
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function deleteFile($id)
    {
        DB::beginTransaction();
        try {
            ResourceFile::destroy($id);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    #[On('update-value-from-editor')]
    public function updateValueFromEditor($value, $type, $char)
    {
        $this->content = $value;
    }
}
