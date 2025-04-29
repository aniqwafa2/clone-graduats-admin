<div>
    <x-header title="{{ $data->title }}" subtitle="{{ $data->source_type }}" separator progress-indicator>
        <x-slot:actions>
            <x-button icon="o-arrow-uturn-left" class="btn-primary" link="/course/{{ $id }}/module/{{ $moduleId}}" />
        </x-slot:actions>
    </x-header>
    <x-form wire:submit="save">
        <x-input label="Title" wire:model="title" placeholder="" />
        <x-input label="Duration in Minute" wire:model="duration" placeholder="Ex: 5" />
        <div class="block mb-5">

            @php
                $config = [
                    'min_height' => 500,
                    'toolbar' =>
                        'undo redo| styles | bold italic | alignleft aligncenter alignright alignjustify| forecolor backcolor| align bullist numlist | outdent indent | quickimage quicktable',
                ];
            @endphp
            <x-editor wire:model="content" label="Instruction" disk="public" folder="module_resources" :config="$config" />

        </div>
        <x-datetime label="Deadline" wire:model="deadline" icon="o-calendar" type="datetime-local" />
        <x-file wire:model="file" label="Upload File" accept="application/pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx" />
        <x-button label="Save" class="btn-primary btn-block mt-10" type="submit" spinner="save" />
    </x-form>
    <div class="my-10">
        <x-header title="Files Uploaded" size="text-xl" separator>
        </x-header>
        <x-table :headers="$headers" :rows="$dataTable" striped>
            @scope('cell_number', $dataRow)
                {{ $loop->iteration }}
            @endscope
            @scope('actions', $dataRow)
                <x-button icon="o-trash" wire:click="deleteFile({{ $dataRow->id }})" spinner class="btn-sm" />
            @endscope
        </x-table>
    </div>
</div>
