<div>
    <x-header title="{{$data->title}}" subtitle="{{$data->sub_title}}" separator progress-indicator>
        <x-slot:actions>
            <x-button icon="o-plus" class="btn-primary" @click="$wire.modalAdd = true" />
            <x-button icon="o-arrow-uturn-left" class="btn-primary" link="/course/{{$id}}" />
        </x-slot:actions>
    </x-header>

    <x-table :headers="$headers" :rows="$data->moduleResources">
        {{-- Special `actions` slot --}}
        @scope('actions', $data)
            <div class="flex flex-row">
                <x-button icon="o-pencil-square" wire:click="viewDetail({{ $data->id }})" spinner class="btn-xl" />
            </div>
        @endscope
    </x-table>


    <x-modal wire:model="modalAdd" box-class="max-w-4xl" persistent>
        <x-form wire:submit="add" no-separator>
            <x-input label="Title" wire:model="title" />
            <x-select label="Type" :options="$type" wire:model="sourceType" placeholder="Select a type" />
            <x-input label="Duration in Minute" wire:model="duration" placeholder="Ex: 5" />
            <x-slot:actions>
                <x-button label="Cancel" wire:click="closeModalAdd" />
                <x-button label="Confirm" type="submit" class="btn-primary" />
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>
