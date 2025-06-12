<div>
    <x-header title="Detail" subtitle="Course Detail Information" separator progress-indicator>
        <x-slot:actions>
            <x-button icon="o-pencil-square" class="btn-primary" wire:click="openModalEdit" />
            <x-button icon="o-arrow-uturn-left" class="btn-primary" link="/course" />
        </x-slot:actions>
    </x-header>

    <div class="flex items-start mb-20">
        <div class="w-1/3 object-cover">
            <img src="{{ asset('storage/' . $course->thumbnail_image ?? 'profile_pictures/no_photo.jpg') }}"
                alt="" class=" ">
        </div>
        <div class="lg:ml-8 md:ml-6 w-2/3">
            <div class="pb-6">
                <p class="text-sm leading-none capitalize font-semibold">title</p>
                <h1 class="lg:text-2xl text-xl font-semibold lg:leading-6 leading-7 text-gray-800  mt-2">
                    {{ $course->title }}</h1>
            </div>

            <div class="pb-6">
                <p class="text-sm leading-none capitalize font-semibold">thumbnail video</p>
                <h1 class=" text-gray-800  mt-2">
                    {{ $course->thumbnail_video ?? '-' }}</h1>
            </div>

            <div class="pb-6">
                @php
                    $mentor = $course->mentors->first();
                @endphp
                <p class="text-sm leading-none capitalize mb-2 font-semibold">Mentor</p>
                <div class="flex items-center gap-3">
                    <img class="w-9 h-9 rounded-full"
                        src="https://ui-avatars.com/api/?name={{ $mentor ? $mentor->name : '' }}" alt="">
                    <div class="">
                        <div class=" font-semibold">{{ $mentor ? $mentor->name : '-' }}
                        </div>
                        <div class="text-sm">{{ $mentor ? $mentor->userProfile->profession : '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="text-gray-800 mb-10 ">
                <p>
                    {{$course->description}}
                </p>
            </div>
            <div class="grid grid-flow-row grid-cols-2">
                <div class="space-y-1 pb-4">
                    <p class="text-sm leading-4 capitalize font-semibold">Price:</p>
                    <p class="text-base leading-4 text-gray-800  capitalize">
                        {{ number_format($course->price, 0, ',', '.') }}</p>
                </div>
                <div class="space-y-1 pb-4 ">
                    <p class="text-sm leading-4  capitalize font-semibold">Discount:</p>
                    <p class="text-base leading-4 text-gray-800  capitalize">
                        {{ number_format($course->discount, 0, ',', '.') }}</p>
                </div>
                <div class="space-y-1 pb-4">
                    <p class="text-sm leading-4 capitalize font-semibold">type:</p>
                    <p class="text-base leading-4 text-gray-800  capitalize">{{ $course->type->name }}</p>
                </div>
                <div class="space-y-1 pb-4">
                    <p class="text-sm leading-4 capitalize font-semibold">Learning mode:</p>
                    <p class="text-base leading-4 text-gray-800  capitalize">
                        {{ $course->learningMode->name }}</p>
                </div>
                <div class="space-y-1 pb-4">
                    <p class="text-sm leading-4 capitalize font-semibold">Place:</p>
                    <p class="text-base leading-4 text-gray-800  capitalize">{{ $course->place ?? '-' }}
                    </p>
                </div>
                <div class="space-y-1 pb-4">
                    <p class="text-sm leading-4 capitalize font-semibold">Quota:</p>
                    <p class="text-base leading-4 text-gray-800  capitalize">
                        {{ $course->is_quota_limited ? $course->quota_amount : 'Unlimited' }}</p>
                </div>
                <div class="space-y-1 pb-4">
                    @php
                        $startDate = date_create($course->registration_start_date);
                        $endDate = date_create($course->registration_end_date);
                    @endphp
                    <p class="text-sm leading-4  capitalize font-semibold">Registration Date:</p>
                    <p class="text-base leading-4 text-gray-800  capitalize">
                        {{ $course->is_registration_limited ? date_format($startDate, 'd M Y') . ' - ' . date_format($endDate, 'd M Y') : 'Unlimited' }}
                    </p>
                </div>
                <div class="space-y-1 pb-4">
                    @php
                        $startAccess = date_create($course->access_start_date);
                        $endAccess = date_create($course->access_end_date);
                    @endphp
                    <p class="text-sm leading-4 capitalize font-semibold">Accessible Date:</p>
                    <p class="text-base leading-4 text-gray-800  capitalize">
                        {{ $course->is_access_limited ? date_format($startAccess, 'd M Y') . ' - ' . date_format($endAccess, 'd M Y') : 'Unlimited' }}
                    </p>
                </div>
                <div class="space-y-1 pb-4">
                    <p class="text-sm leading-4  capitalize font-semibold">Categories:</p>
                    <p class="text-base leading-4 text-gray-800 capitalize">
                        @foreach ($course->categories as $category)
                            #{{$category->name}},
                        @endforeach
                    </p>
                </div>
            </div>


            <div class="mt-5">
                <p class="text-sm font-semibold leading-none capitalize">Benefits:</p>
                <ul class="text-gray-800 ml-5">
                    @foreach ($course->benefits as $benefit)
                        <li class="list-decimal">
                            {{$benefit->name}}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- Lesson & Modul --}}

    <x-header title="Modules" size="text-xl" separator progress-indicator>
        <x-slot:actions>
            <x-button icon="o-plus" class="btn-primary btn-sm" @click="$wire.modalAddModule = true" />
        </x-slot:actions>
    </x-header>
    <x-table :headers="$headers" :rows="$course->modules">
        @scope('cell_detail', $row)
            <div class="flex flex-col gap-x-2">
                <div class=" font-semibold text-black">Title</div>
                <div class="flex">{{ $row->title ?? '-' }}</div>
            </div>
            <div class="flex flex-col gap-x-2">
                <div class=" font-semibold text-black">Sub Title</div>
                <div class="flex">{{ $row->sub_title ?? '-' }}</div>
            </div>
            <div class="flex flex-col gap-x-2">
                <div class=" font-semibold text-black">Description</div>
                <div class="flex">{{ $row->description }}</div>
            </div>
        @endscope

        @scope('cell_source', $row)
            <div class="flex gap-x-2">
                <div class=" font-semibold text-black">Text :</div>
                <div class="flex">
                    {{ $row->moduleResources ? $row->moduleResources->where('source_type', 'text')->count() : 0 }}
                </div>
            </div>
            <div class="flex gap-x-2">
                <div class=" font-semibold text-black">Video :</div>
                <div class="flex">
                    {{ $row->moduleResources ? $row->moduleResources->where('source_type', 'video')->count() : 0 }}
                </div>
            </div>
            <div class="flex gap-x-2">
                <div class=" font-semibold text-black">Assignment :</div>
                <div class="flex">
                    {{ $row->moduleResources ? $row->moduleResources->where('source_type', 'assignment')->count() : 0 }}
                </div>
            </div>
            <div class="flex gap-x-2">
                <div class=" font-semibold text-black">Live Class :</div>
                <div class="flex">
                    {{ $row->moduleResources ? $row->moduleResources->where('source_type', 'live')->count() : 0 }}
                </div>
            </div>
            <div class="flex gap-x-2">
                <div class=" font-semibold text-black">Quiz :</div>
                <div class="flex">
                    {{ $row->moduleResources ? $row->moduleResources->where('source_type', 'live')->count() : 0 }}
                </div>
            </div>
        @endscope

        {{-- Special `actions` slot --}}
        @scope('actions', $course)
            <div class="flex flex-row">
                <x-button icon="gmdi.crop-free-s" wire:click="viewDetail({{ $course->id }})" spinner class="btn-xl" />
                <x-button icon="o-pencil" wire:click="openModalEditModule({{ $course->id }})" spinner class="btn-xl" />
            </div>
        @endscope
    </x-table>

    {{-- Modal Edit --}}
    <x-modal wire:model="modalEdit" box-class="max-w-4xl" persistent>
        <x-form wire:submit="saveEdit" no-separator>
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
            <x-textarea label="Decription" wire:model="description" placeholder="Write here..."
                hint="Max 1000 chars" rows="3" />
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
                <x-button label="Cancel" wire:click="closeModalEdit" />
                <x-button label="Confirm" type="submit" class="btn-primary" />
            </x-slot:actions>
        </x-form>
    </x-modal>

    {{-- Modal Add Module --}}
    <x-modal wire:model="modalAddModule" box-class="max-w-4xl" persistent>
        <x-form wire:submit="addModule" no-separator>
            <x-input label="Title" wire:model="moduleTitle" placeholder="Ex: Quantum" />
            <x-input label="Sub Title" wire:model="moduleSubTitle" placeholder="Ex: Understanding quantum theory" />
            <x-textarea label="Decription" wire:model="moduleDescription" placeholder="Write here..."
                hint="Max 1000 chars" rows="3" />
            <x-slot:actions>
                <x-button label="Cancel" wire:click="closeModalAddModule" />
                <x-button label="Confirm" type="submit" class="btn-primary" />
            </x-slot:actions>
        </x-form>
    </x-modal>

    {{-- Modal Edit Module --}}
    <x-modal wire:model="modalEditModule" box-class="max-w-4xl" persistent>
        <x-form wire:submit="saveEditModule" no-separator>
            <x-input label="Title" wire:model="moduleTitle" placeholder="Ex: Quantum" />
            <x-input label="Sub Title" wire:model="moduleSubTitle" placeholder="Ex: Understanding quantum theory" />
            @php
                $option = [];
                for ($i = 1; $i <= $moduleSum; $i++) {
                    array_push($option, [
                        'id' => $i,
                        'name' => $i,
                    ]);
                }
            @endphp
            <x-select label="Sort Order" :options="$option" wire:model="moduleOrder" />
            <x-textarea label="Decription" wire:model="moduleDescription" placeholder="Write here..."
                hint="Max 1000 chars" rows="3" />
            <x-slot:actions>
                <x-button label="Cancel" wire:click="closeModalEditModule" />
                <x-button label="Confirm" type="submit" class="btn-primary" />
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>
