<div>
    <x-header title="{{ $data->title }}" subtitle="{{ $data->source_type }}" separator progress-indicator>
        <x-slot:actions>
            <x-button icon="o-arrow-uturn-left" class="btn-primary" link="/course/{{ $id }}/module/{{ $moduleId}}" />
        </x-slot:actions>
    </x-header>
    <x-form wire:submit="save">
        <x-input label="Title" wire:model="title" placeholder="" />
        <x-input label="Duration in Minute" wire:model="duration" placeholder="Ex: 5" />
        <x-datetime label="Schedule" wire:model="schedule" icon="o-calendar" type="datetime-local" />
        <x-button label="Save" class="btn-primary btn-block mt-10" type="submit" spinner="save" />
    </x-form>
</div>
