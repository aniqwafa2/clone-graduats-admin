<div>
    <x-header title="Course List" subtitle="List of all Course" separator progress-indicator>
        <x-slot:middle class="!justify-end">
            <x-input icon="o-bolt" placeholder="Search..." wire:model.live="search" />
        </x-slot:middle>
        <x-slot:actions>
            <x-button icon="o-plus" class="btn-primary" @click="$wire.modalAdd = true" />
        </x-slot:actions>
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

            {{-- Special `actions` slot --}}
            @scope('actions', $data)
                <div class="flex flex-row">
                    <x-button icon="gmdi.crop-free-s" wire:click="viewDetail({{ $data->id }})" spinner class="btn-sm" />
                </div>
            @endscope


        </x-table>
    </div>

    <x-modal wire:model="modalAdd" box-class="max-w-4xl" persistent>
        <x-form wire:submit="add" no-separator>
            <x-input label="Title" wire:model="title" />
            <x-choices label="Mentor" wire:model="mentor" :options="$mentors" single>
                {{-- Item slot --}}
                @scope('item', $user)
                    <x-list-item :item="$user" sub-value="userProfile.profession">
                        <x-slot:avatar>
                            <x-icon name="o-user" class="bg-orange-100 p-2 w-8 h8 rounded-full" />
                        </x-slot:avatar>
                        <x-slot:actions>
                            <x-badge :value="$user->email" />
                        </x-slot:actions>
                    </x-list-item>
                @endscope
            </x-choices>
            <div class=" grid grid-cols-2 gap-3">
                <x-input label="Default Price" wire:model="price" prefix="RP" money locale="id-ID" />
                <x-input label="Dicount" wire:model="discount" prefix="RP" money locale="id-ID" />
            </div>
            <x-textarea label="Decription" wire:model="description" placeholder="Write here..." hint="Max 1000 chars"
                rows="3" />
            <x-file wire:model="picture" label="Picture" accept="image/png, image/jpeg, image/svg" />
            @if ($picture)
                <img class=" w-32" src="{{ $picture->temporaryUrl() }}">
            @endif
            <x-input label="Link Video" wire:model="linkVideo" />
            <x-input label="Place" wire:model="place" />
            <div class=" grid grid-cols-2 gap-3">
                <x-select label="Type" :options="$courseTypes" wire:model="typeId" placeholder="Select a type" />
                <x-select label="Learning Mode" :options="$courseLearningModes" wire:model="learningModeId"
                    placeholder="Select learning mode" />
            </div>
            <x-choices-offline label="Category" wire:model="categoryIds" :options="$courseCategories" placeholder="Search ..."
                searchable />
            <x-choices-offline label="Benefit" wire:model="benefitIds" :options="$courseBenefits" placeholder="Search ..."
                searchable />
            <div class="flex">
                <x-toggle label="Limited Quota" wire:model.live="isQuotaLimited" right />
            </div>
            @if ($isQuotaLimited)
                <x-input label="Max Participant" wire:model="quota" />
            @endif
            <div class="flex">
                <x-toggle label="Limited Registration" wire:model.live="isRegistrationLimited" right />
            </div>
            @if ($isRegistrationLimited)
                <div class=" grid grid-cols-2 gap-3">
                    <x-datetime label="Start Date" wire:model="registrationStart" icon="o-calendar" />
                    <x-datetime label="End Date" wire:model="registrationEnd" icon="o-calendar" />
                </div>
            @endif
            <div class="flex">
                <x-toggle label="Limited Access" wire:model.live="isAccessLimited" right />
            </div>
            @if ($isAccessLimited)
                <div class=" grid grid-cols-2 gap-3">
                    <x-datetime label="Start Date" wire:model="accessStart" icon="o-calendar" />
                    <x-datetime label="End Date" wire:model="accessEnd" icon="o-calendar" />
                </div>
            @endif
            <x-slot:actions>
                <x-button label="Cancel" wire:click="closeModalAdd" />
                <x-button label="Confirm" type="submit" class="btn-primary" />
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>
