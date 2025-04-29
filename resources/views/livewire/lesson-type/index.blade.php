<div>
    <x-header title="Lesson Type" subtitle="List of all lesson type, Ex: quiz, module(text), video, task or Live class"
        separator progress-indicator>
        <x-slot:middle class="!justify-end">
            <x-input icon="o-bolt" placeholder="Search..." wire:model.live="search" />
        </x-slot:middle>
        <x-slot:actions>
            <x-button icon="o-plus" class="btn-primary" @click="$wire.modalAdd = true" />
        </x-slot:actions>
    </x-header>

    <div class=" overflow-x-auto">
        <x-table :headers="$headers" :rows="$datas">

            {{-- Notice the `dot` notation for nested attribute cell's slot --}}
            @scope('cell_number', $data)
                {{ $loop->iteration }}
            @endscope

            @scope('cell_icon', $data)
                @if ($data->icon)
                    <img src="{{ asset('storage/' . $data->icon) }}" alt="" class=" size-12 object-cover">
                @else
                    <p>No image</p>
                @endif
            @endscope

            {{-- Special `actions` slot --}}
            @scope('actions', $data)
                <div class="flex flex-row">
                    <x-button icon="o-pencil" wire:click="edit({{ $data->id }})" spinner class="btn-sm" />
                    <x-button icon="o-trash" wire:click="delete({{ $data->id }})" spinner class="btn-sm" />
                </div>
            @endscope

        </x-table>
    </div>

    <x-modal wire:model="modalEdit">
        <x-form wire:submit="save" no-separator>
            <x-input label="Name" wire:model="name" />
            <x-file wire:model="icon" label="Icon" accept="image/png, image/jpeg, image/svg" />
            @if ($icon)
                <img class="size-12" src="{{ $icon->temporaryUrl() }}">
            @else
                @if ($iconPath)
                    <img class="size-12" src="{{ asset('storage/' . $iconPath) }}">
                @else
                    <p>No Image</p>
                @endif
            @endif
            <x-slot:actions>
                <x-button label="Cancel" wire:click="closeModalEdit" />
                <x-button label="Confirm" type="submit" class="btn-primary" />
            </x-slot:actions>
        </x-form>
    </x-modal>

    <x-modal wire:model="modalAdd">
        <x-form wire:submit="add" no-separator>
            <x-input label="Name" wire:model="name" required />
            <x-file wire:model="icon" label="Icon" accept="image/png, image/jpeg, image/svg" />
            @if ($icon)
                <img class="size-12" src="{{ $icon->temporaryUrl() }}">
            @endif
            <x-slot:actions>
                <x-button label="Cancel" wire:click="closeModalAdd" />
                <x-button label="Confirm" type="submit" class="btn-primary" />
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>
