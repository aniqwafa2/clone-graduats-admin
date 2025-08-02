<div>
    <x-header title="Detail" subtitle="Learning Outcomes Detail Information" separator progress-indicator>
    </x-header>
    <h1>Total Participants: {{$datas->count()}}</h1>
    <div class=" overflow-x-auto">
        <x-table :headers="$headers" :rows="$datas" >

            {{-- Notice the `dot` notation for nested attribute cell's slot --}}
            @scope('cell_number', $datas)
                {{ $loop->iteration }}
            @endscope

            @scope('cell_username', $data)
                {{ $data->quizUser->email}}
            @endscope


        </x-table>
    </div>
</div>
