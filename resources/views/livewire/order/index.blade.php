<div>
    <x-header title="User Order List" subtitle="List of all Order" separator progress-indicator>
        <x-slot:middle class="!justify-end">
            <x-input icon="o-bolt" placeholder="Search..." wire:model.live="search" />
        </x-slot:middle>
    </x-header>
    <div class=" overflow-x-auto">
        <x-table :headers="$headers" :rows="$datas">

            {{-- Notice the `dot` notation for nested attribute cell's slot --}}
            @scope('cell_number', $data)
                {{ $loop->iteration }}
            @endscope

            @scope('cell_user', $data)
                <span class="font-semibold">{{ $data->users->name }}</span><br>
                <span>{{ $data->users->email }}</span>
            @endscope

            @scope('cell_price', $data)
                {{ 'Rp' . number_format($data->final_price, 0, ',', '.') }}
            @endscope

            {{-- Special `actions` slot --}}
            @scope('actions', $data)
                @if ($data->status === 'pending')
                    <div class="flex flex-row gap-2">
                        <x-button icon="m-x-circle" wire:click="" spinner class="btn-sm btn-error" />
                        <x-button icon="m-check-circle" wire:click="approve({{ $data->id }})" spinner
                            class="btn-sm btn-success" />
                    </div>
                @else
                    <span
                        class="font-semibold {{ $data->status == 'confirmed' ? 'text-success' : 'text-error' }}">{{ $data->status }}</span>
                @endif
            @endscope
        </x-table>
    </div>
</div>
