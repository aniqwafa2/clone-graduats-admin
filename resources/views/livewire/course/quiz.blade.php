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
                <x-button wire:click="changeQuestion({{ $item->number }})"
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
        <label for="question-fields my-5">
            <div class="label">
                <span class="label-text font-semibold">Question</span>
            </div>
            @livewire('components.summernote', ['value' => $question, 'type' => 'question', 'char' => null])
        </label>
        <br>
        <label for="option-fields mb-5 mt-10">
            <div class="label">
                <span class="label-text font-semibold">Options</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
                @foreach ($answerOptions as $char => $option)
                    <div>
                        <div class="label">
                            <span class="label-text font-semibold">{{ $char }}.</span>
                        </div>
                        <livewire:components.summernote :value="$option" :type="'type'" :char="$char"
                            :key="$char" />
                    </div>
                @endforeach
            </div>
        </label>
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
        <div wire:loading.remove wire:target.except="saveQuestion">
            <x-button label="Save" class="btn-primary btn-block mt-10" wire:click="saveQuestion"
                spinner="saveQuestion" />
        </div>
    @endif
</div>
