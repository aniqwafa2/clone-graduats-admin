<div>
    <x-header title="Detail" subtitle="Learning Outcomes Detail Information" separator progress-indicator>
    </x-header>
    <div class=" overflow-x-auto">
        <x-table :headers="$headers" :rows="$datas" wire:model="expanded" expandable>

            {{-- Notice the `dot` notation for nested attribute cell's slot --}}
            @scope('cell_number', $datas)
                {{ $loop->iteration }}
            @endscope

            {{-- Special `expansion` slot --}}
            @scope('expansion', $data)
                <div class="flex w-full">
                    <table class="table-auto w-full">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>type</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data->moduleResources as $item)
                                @if ($item->source_type !== 'live' && $item->source_type !== 'text')
                                    <tr>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->source_type }}</td>
                                        <td><span wire:click='goto({{ $item->id }})' class="font-bold text-red-500  cursor-pointer" >Detail</span></td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endscope

        </x-table>
    </div>
</div>
