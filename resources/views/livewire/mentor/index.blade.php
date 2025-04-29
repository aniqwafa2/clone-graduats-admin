<div>
    <x-header title="Mentor List" subtitle="List of all mentor" separator progress-indicator>
        <x-slot:middle class="!justify-end">
            <x-input icon="o-bolt" placeholder="Search..." wire:model.live="search" />
        </x-slot:middle>
        <x-slot:actions>
            <x-button icon="o-plus" class="btn-primary" @click="$wire.modalAdd = true" />
        </x-slot:actions>
    </x-header>

    <div class=" overflow-x-auto">
        <x-table :headers="$headers" :rows="$datas" wire:model="expanded" expandable>

            {{-- Notice the `dot` notation for nested attribute cell's slot --}}
            @scope('cell_number', $datas)
                {{ $loop->iteration }}
            @endscope

            @scope('cell_name', $data)
                {{ $data->name }}
            @endscope

            {{-- Special `actions` slot --}}
            @scope('actions', $data)
                <div class="flex flex-row">
                    <x-button icon="o-pencil" wire:click="edit({{ $data->id }})" spinner class="btn-sm" />
                    <x-button icon="o-trash" wire:click="delete({{ $data->id }})" spinner class="btn-sm" />
                </div>
            @endscope

            {{-- Special `expansion` slot --}}
            @scope('expansion', $data)
                <div class="p-8 flex flex-row justify-between gap-24">
                    <div class=" w-36 object-cover">
                        @if ($data->userProfile->profile_picture !== null)
                            <img src="{{ asset('storage/' . $data->userProfile->profile_picture ?? 'profile_pictures/no_photo.jpg') }}"
                                alt="" class=" ">
                        @else
                            <img src="{{ asset('storage/profile_pictures/no_photo.jpg') }}" alt="" class=" ">
                        @endif
                    </div>
                    <div class="grid grid-cols-2 text-sm w-full">
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-2 font-semibold text-white">First Name</div>
                            <div class="px-4 py-2">{{ $data->userProfile->first_name ?? '-' }}</div>
                        </div>
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-2 font-semibold text-white">Last Name</div>
                            <div class="px-4 py-2">{{ $data->userProfile->last_name ?? '-' }}</div>
                        </div>
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-2 font-semibold text-white">Birth</div>
                            <div class="px-4 py-2">{{ $data->userProfile->date_of_birth ?? '-' }}</div>
                        </div>
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-2 font-semibold text-white">Contact No.</div>
                            <div class="px-4 py-2">{{ $data->userProfile->phone ?? '-' }}</div>
                        </div>
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-2 font-semibold text-white">Current Address</div>
                            <div class="px-4 py-2">{{ $data->userProfile->address ?? '-' }}</div>
                        </div>
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-2 font-semibold text-white">Bio</div>
                            <div class="px-4 py-2">{{ $data->userProfile->bio ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            @endscope

        </x-table>
    </div>

    <x-modal wire:model="modalEdit" box-class="max-w-4xl" persistent>
        <x-form wire:submit="save" no-separator>
            <div class=" grid grid-cols-2 gap-3">
                <x-input label="First Name" wire:model="firstName" />
                <x-input label="Last Name" wire:model="lastName" />
            </div>
            <div class=" grid grid-cols-1 md:grid-cols-2 gap-3">
                <x-input label="Email" wire:model="email" />
                <x-input label="Phone" wire:model="phone" />
            </div>
            <div class=" grid grid-cols-2 gap-3">
                @php
                    $genderOptions = [
                        [
                            'id' => 'male',
                            'name' => 'Male',
                        ],
                        [
                            'id' => 'female',
                            'name' => 'Female',
                        ],
                    ];
                @endphp

                <x-select label="Gender" :options="$genderOptions" wire:model="gender" placeholder="Select a gender" />
                <x-datetime label="Birth" wire:model="birth" icon="o-calendar" />
            </div>
            <x-input label="Profession" wire:model="profession" />
            <x-textarea label="Bio" wire:model="bio" placeholder="Your bio ..." hint="Max 1000 chars"
                rows="3" />
            <x-file wire:model="picture" label="Picture" accept="image/png, image/jpeg, image/svg" />
            @if ($picture)
                <img class="w-32" src="{{ $picture->temporaryUrl() }}">
            @else
                @if ($picturePath)
                    <img class="w-32" src="{{ asset('storage/' . $picturePath) }}">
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

    <x-modal wire:model="modalAdd" box-class="max-w-4xl" persistent>
        <x-form wire:submit="add" no-separator>
            <div class=" grid grid-cols-2 gap-3">
                <x-input label="First Name" wire:model="firstName" />
                <x-input label="Last Name" wire:model="lastName" />
            </div>
            <div class=" grid grid-cols-1 md:grid-cols-2 gap-3">
                <x-input label="Email" wire:model="email" />
                <x-input label="Phone" wire:model="phone" />
            </div>
            <div class=" grid grid-cols-2 gap-3">
                @php
                    $genderOptions = [
                        [
                            'id' => 'male',
                            'name' => 'Male',
                        ],
                        [
                            'id' => 'female',
                            'name' => 'Female',
                        ],
                    ];
                @endphp

                <x-select label="Gender" :options="$genderOptions" wire:model="gender" placeholder="Select a gender" />
                <x-datetime label="Birth" wire:model="birth" icon="o-calendar" />
            </div>
            <x-input label="Profession" wire:model="profession" />
            <x-textarea label="Bio" wire:model="bio" placeholder="Your bio ..." hint="Max 1000 chars"
                rows="3" />
            <x-file wire:model="picture" label="Picture" accept="image/png, image/jpeg, image/svg" />
            @if ($picture)
                <img class=" w-32" src="{{ $picture->temporaryUrl() }}">
            @endif
            <x-slot:actions>
                <x-button label="Cancel" wire:click="closeModalAdd" />
                <x-button label="Confirm" type="submit" class="btn-primary" />
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>
