<?php

namespace App\Livewire\Course;

use App\Models\ModuleResource;
use App\Models\ZoomMeeting;
use App\Traits\ZoomApiTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Mary\Traits\Toast;

class Live extends Component
{
    use ZoomApiTrait;

    use Toast;

    public $id, $moduleId, $scId;

    public $data, $dataTable;
    public $title,  $schedule, $agenda, $passcode;
    public $duration = 60;
    public $liveEvent;
    public $modalTrigger = false;

    public function mount()
    {
        $data = ModuleResource::find(decrypt($this->scId));
        if(!$data){
            return $this->redirect('home');
        }
        $this->data = $data;
        $this->content = $data->content;
        $this->title = $data->title;
        $this->duration = $data->duration_in_minute;
        $this->schedule = $data->event_date;
    }


    public function render()
    {
        $this->liveEvent = ZoomMeeting::where('module_resource_id', decrypt($this->scId))->get();
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1 text-black'],
            ['key' => 'topic', 'label' => 'Topic', 'class' => 'text-black'],
            ['key' => 'agenda', 'label' => 'Agenda', 'class' => 'text-black'],
            ['key' => 'zoom_id', 'label' => 'Zoom Id', 'class' => 'text-black'],
            ['key' => 'passcode', 'label' => 'Passcode', 'class' => 'text-black'],
            ['key' => 'start_time', 'label' => 'Schedule', 'class' => 'text-black'],
        ];
        return view('livewire.course.live', [
            'headers' => $header
        ]);
    }

    public function save()
    {
        $data = ModuleResource::find(decrypt($this->scId));
        DB::beginTransaction();
        try {
            $data->title = $this->title;
            $data->duration_in_minute = $this->duration;
            $data->event_date = $this->schedule;
            $data->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
        $this->data = $data;
        $this->success('Data Saved');
    }

    public function deleteMeeting($id)
    {
        $zoom = ZoomMeeting::find($id);
        if (!$zoom) {
            return false;
        }
        DB::beginTransaction();
        try {

            $this->deleteZoomMeeting($zoom->zoom_id);
            $zoom->delete();
            DB::commit();
            $this->success('Zoom meeting deleted!');
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function triggerEvent()
    {
        $this->validate([
            'schedule' => 'required|required|date|after_or_equal:now',
            'title' => 'required',
            'duration' => 'required'
        ]);
        $meetingData = [
            'topic'      => $this->title,
            'agenda'     => $this->agenda,
            'start_time' => Carbon::parse($this->schedule)->format('Y-m-d\TH:i:s'),
            'duration'   => $this->duration,
            'password'   => $this->passcode,
            'type'       => 2, // Scheduled Meeting
            'settings'   => [
                'waiting_room' => true, // Example setting
            ],
        ];

        $response = $this->createZoomMeeting($meetingData); // This calls the trait method

        if ($response['success']) {
            $zoomMeetingData = $response['data'];
            try {
                $meeting = ZoomMeeting::create([
                    'zoom_id'       => $zoomMeetingData['id'],
                    'topic'         => $zoomMeetingData['topic'],
                    'agenda'        => $zoomMeetingData['agenda'] ?? null,
                    'start_time'    => Carbon::parse($zoomMeetingData['start_time'])->setTimezone('Asia/Jakarta'),
                    'duration'      => $zoomMeetingData['duration'],
                    'passcode'      => $zoomMeetingData['password'] ?? null,
                    'host_url'      => $zoomMeetingData['start_url'],
                    'join_url'      => $zoomMeetingData['join_url'],
                    'status'        => 'pending',
                    'type'          => $zoomMeetingData['type'],
                    'settings'      => $zoomMeetingData['settings'] ?? [],
                    'module_resource_id' => decrypt($this->scId),
                    'host_user_id'  => Auth::id(),
                    'created_by'    => Auth::id(),
                ]);
                $this->success('Zoom meeting created and saved successfully! Meeting ID: ' . $meeting->zoom_id);
                $this->modalTrigger = false;
            } catch (\Exception $e) {
                session()->flash('error', 'Zoom meeting created, but failed to save to database. Please contact support.');
                $this->error("Failed to save Zoom meeting to database: " . $e->getMessage());
            }
        } else {
            $this->error('Failed to create Zoom meeting: ' . ($response['message']['message'] ?? 'Unknown error'));
        }
    }
}
