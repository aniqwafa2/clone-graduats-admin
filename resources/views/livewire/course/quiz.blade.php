<div>
    <x-header title="{{ $data->title }}" subtitle="{{ $data->source_type }}" separator progress-indicator>
        <x-slot:actions>
            <x-button icon="o-arrow-uturn-left" class="btn-primary"
                link="/course/{{ $id }}/module/{{ $moduleId }}" />
        </x-slot:actions>
    </x-header>
    <x-form wire:submit="save">
        <div class="flex items-end space-x-5">
            <div class="flex space-x-5">
                <x-input label="Title" wire:model="title" placeholder="" />
                <x-input label="Duration in Minute" wire:model="duration" placeholder="Ex: 5" />
            </div>
            <x-button label="Save" class="btn-primary btn-wide " type="submit" spinner="save" />
        </div>
    </x-form>
    <div class="flex w-full overflow-x-auto p-2 my-5">
        @foreach ($data->quizQuestions as $item)
            <div class="relative inline-block p-4">
                <x-button wire:click="changeQuestion({{$item->number}})"
                    class="btn-square {{ $item->number === $currentQuestionNumber ? 'btn-secondary' : 'btn-primary' }}">
                    {{ $item->number }}
                </x-button>

                <x-button icon="s-trash" class="btn-circle absolute top-0 right-0 btn-sm btn-error" />
            </div>
        @endforeach
        <div class="relative inline-block p-4">
            <x-button icon="c-plus" class="btn-circle btn-warning" wire:click="addQuestion"></x-button>
        </div>
    </div>
    @if ($selectedQuestionData)
        <x-form wire:submit="saveQuestion">
            <div class="block mb-10">

                @php
                    $config = [
                        'min_height' => 500,
                        'toolbar' =>
                            'undo redo| styles | bold italic | alignleft aligncenter alignright alignjustify| forecolor backcolor| align bullist numlist | outdent indent | quickimage quicktable',
                    ];
                @endphp
                <x-editor wire:model="question" label="Question" disk="public" folder="quiz_resources"
                    :config="$config" />

            </div>


            <div class="flex gap-2">
                @php
                    $configOption = [
                        'toolbar' =>
                            'undo redo| styles | bold italic | alignleft aligncenter alignright alignjustify| forecolor backcolor| align bullist numlist | outdent indent | quickimage quicktable',
                    ];
                @endphp

                @foreach (range('A', 'D') as $char)
                    <x-editor wire:model="answerOptions.{{$char}}" label="Option {{ $char }}" disk="public"
                        folder="quiz_resources" :config="$configOption" />
                @endforeach

            </div>
            <label class="form-control my-5">
                <div class="label">
                    <span class="label-text font-semibold">Answer Key</span>
                </div>
                <select class="select select-primary w-full" wire:model="answerKey">
                    <option disabled selected value=null>Select The Answer Key</option>
                    @foreach (range('A', 'D') as $optionChar)
                        <option value="{{ $optionChar }}">
                            {{ $optionChar }}</option>
                    @endforeach
                </select>
            </label>
            <x-button label="Save" class="btn-primary btn-block mt-10" type="submit" spinner="saveQuestion" />
        </x-form>
    @endif

</div>
