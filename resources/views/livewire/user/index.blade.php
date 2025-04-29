<div>
    <x-header title="User List" subtitle="List of all User" separator progress-indicator>
        <x-slot:middle class="!justify-end">
            <x-input icon="o-bolt" placeholder="Search..." wire:model.live="search" />
        </x-slot:middle>
    </x-header>

    <div class=" overflow-x-auto">
        <x-table :headers="$headers" :rows="$datas" wire:model="expanded" expandable with-pagination>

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
                    <x-button icon="o-pencil" wire:click="" spinner class="btn-sm" />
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

</div>
