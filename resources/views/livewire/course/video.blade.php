<div>
    <x-header title="{{ $data->title }}" subtitle="{{ $data->source_type}}" separator progress-indicator>
        <x-slot:actions>
            <x-button icon="o-arrow-uturn-left" class="btn-primary" link="/course/{{ $id }}/module/{{ $moduleId}}" />
        </x-slot:actions>
    </x-header>
    <x-form wire:submit="save">
        <x-input label="Title" wire:model="title" placeholder="" />
        <x-input label="Duration in Minute" wire:model="duration" placeholder="Ex: 5" />
        <x-input label="Link Video" wire:model="linkVideo" placeholder="http://youtube.com" />



        <x-button label="Save" class="btn-primary btn-block mt-10" type="submit" spinner="save"/>
    </x-form>
    <div class="my-10">
        <x-header title="Video Segments" size="text-xl" separator>
            <x-slot:actions>
                <x-button icon="o-plus" class="btn-primary" @click="$wire.modalAdd = true" />
            </x-slot:actions>
        </x-header>
        <x-table :headers="$headers" :rows="$dataTable" striped>
            @scope('cell_number', $dataRow)
                {{ $loop->iteration }}
            @endscope
        </x-table>
    </div>
    <x-modal wire:model="modalAdd" box-class="max-w-4xl" persistent>
        <x-form wire:submit="add" no-separator>
            <x-input label="Title" wire:model="titleTime" required/>
            <div class=" grid grid-cols-2 gap-3">
                <x-input label="Start Time" hint="Time in Second, Ex: 60"  wire:model="startTime" type="number" required/>
                <x-input label="End Time" hint="Time in Second, Ex: 60" wire:model="endTime" type="number" required/>
            </div>
            <x-slot:actions>
                <x-button label="Cancel" wire:click="closeModalAdd" />
                <x-button label="Confirm" type="submit" class="btn-primary" />
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>
