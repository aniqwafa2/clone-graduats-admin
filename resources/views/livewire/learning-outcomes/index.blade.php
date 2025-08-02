<div>
    <x-header title="Learning Outcomes" subtitle="Detail of User Outcomes" separator progress-indicator>
        <x-slot:middle class="!justify-end">
            <x-input icon="o-bolt" placeholder="Search..." wire:model.live="search" />
        </x-slot:middle>
    </x-header>
    <div class=" overflow-x-auto">
        <x-table :headers="$headers" :rows="$datas" with-pagination>

            {{-- Notice the `dot` notation for nested attribute cell's slot --}}
            @scope('cell_number', $datas)
                {{ $loop->iteration }}
            @endscope

            @scope('cell_name', $data)
                {{ $data->name }}
            @endscope

            @scope('cell_user_count', $data)
            {{ $data->userEnrollments->count() }}
            @endscope

            {{-- Special `actions` slot --}}
            @scope('actions', $data)
                <div class="flex flex-row">
                    <x-button icon="gmdi.crop-free-s" wire:click="viewDetail({{ $data->id }})" spinner class="btn-sm" />
                </div>
            @endscope


        </x-table>
    </div>
</div>
