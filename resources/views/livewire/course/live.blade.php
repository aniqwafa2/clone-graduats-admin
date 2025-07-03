<div>
    <x-header title="{{ $data->title }}" subtitle="{{ $data->source_type }}" separator progress-indicator>
        <x-slot:actions>
            <x-button icon="o-arrow-uturn-left" class="btn-primary"
                link="/course/{{ $id }}/module/{{ $moduleId }}" />
        </x-slot:actions>
    </x-header>
    <x-form wire:submit="save">
        <x-input label="Title" wire:model="title" placeholder="" />
        <x-input label="Duration in Minute" wire:model="duration" placeholder="Ex: 5" />
        <x-datetime label="Schedule" wire:model="schedule" icon="o-calendar" type="datetime-local" />
        <x-button label="Save" class="btn-primary btn-block mt-10" type="submit" spinner="save" />
    </x-form>
    <div class="my-10">
        <h1 class="text-xl font-extrabold">Live Event Status</h1>
        @if ($liveEvent->count() > 0)
            <x-table :headers="$headers" :rows="$liveEvent" striped>
                @scope('cell_number', $liveEvent)
                    {{ $loop->iteration }}
                @endscope
                @scope('cell_start_time', $liveEvent)
                    {{ $liveEvent->start_time->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s T')}}
                @endscope
                @scope('actions', $liveEvent)
                    <x-button icon="o-trash" wire:click="deleteMeeting({{ $liveEvent->id }})" spinner class="btn-sm" />
                @endscope
            </x-table>
        @else
            <div class="flex justify-between">
                <div class="flex justify-center items-center">
                    <p class="bg-red-500 px-2 text-white rounded-md text-center">Not Triggered</p>
                </div>
                <x-button label="Create" class="btn-primary" @click="$wire.modalTrigger = true" />

            </div>
        @endif
    </div>

    <x-modal wire:model="modalTrigger" class="backdrop-blur">
        <h1 class="font-bold mb-4">Trigger Zoom Meeting</h1>
        <x-form wire:submit="triggerEvent">
            <x-input label="Topic" wire:model="title" readonly required/>
            <x-input label="Agenda" wire:model="agenda" required/>
            <x-datetime label="Start Time" wire:model="schedule" icon="o-calendar" type="datetime-local" readonly required/>
            <x-input label="Duration in Minute" wire:model="duration" readonly required/>
            <x-input label="Passcode" wire:model="passcode" hint="can be empty, if empty we will generate it for you"/>
            <x-slot:actions>
                <x-button label="Cancel" @click="$wire.modalTrigger = false" />
                <x-button label="Confirm" type="submit" class="btn-primary" spinner="triggerEvent"/>
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>
