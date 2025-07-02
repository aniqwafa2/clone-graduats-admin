<?php

namespace App\Livewire\Course;

use App\Models\Benefit;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseBenefit;
use App\Models\CourseCategory;
use App\Models\CourseMentor;
use App\Models\LearningMode;
use App\Models\Type;
use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    public $search = '';
    public bool $modalAdd = false;

    public $title, $description, $price, $discount, $mentor, $linkVideo, $isQuotaLimited, $quota, $isRegistrationLimited, $registrationStart, $registrationEnd, $isAccessLimited, $accessStart, $accessEnd, $typeId, $learningModeId, $place;
    public array $categoryIds, $benefitIds;

    use WithFileUploads;

    #[Validate('image|nullable')]
    public $picture;

    public function render()
    {
        $data = Course::where('title', 'like', '%' . $this->search . '%')->with('type', 'learningMode')->paginate(5);
        $courseTypes = Type::all();
        $courseCategories = Category::all();
        $courseLearningModes = LearningMode::all();
        $courseBenefits = Benefit::all();
        $mentors = User::with('userProfile')->role('mentor')->get();
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'type.name', 'label' => 'Type'],
            ['key' => 'learningMode.name', 'label' => 'Learning Mode']
        ];


        return view('livewire.course.index', [
            'datas' => $data,
            'headers' => $header,
            'courseTypes' => $courseTypes,
            'courseLearningModes' => $courseLearningModes,
            'courseCategories' => $courseCategories,
            'courseBenefits' => $courseBenefits,
            'mentors' => $mentors,
        ]);
    }

    public function add()
    {
        $this->validate(
            [
                'quota' => 'numeric|nullable',
                'title' => 'required',
                'description' => 'required',
                'price' => 'required|integer|max:2147483647',
                'mentor' => 'required',
                'picture' => 'required',
                'place' => 'required',
                'typeId' => 'required',
                'learningModeId' => 'required',
            ],

        );
        if ($this->isRegistrationLimited) {
            $this->validate([
                'registration_start_date' => 'required|date',
                'registration_end_date' => 'required|date|after_or_equal:registration_start_date',
            ]);
        }

        if ($this->isAccessLimited) {
            $this->validate([
                'access_start_date' => 'required|date',
                'access_end_date' => 'required|date|after_or_equal:access_start_date',
            ]);
        }

        // Image Checking
        if ($this->picture) {
            $path = $this->picture->storePublicly('course_thumbnail_images', 'public');
        } else {
            $path = null;
        }

        $new = Course::create([
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'discount' => $this->discount,
            'thumbnail_image' => $path,
            'thumbnail_video' => $this->linkVideo,
            'place' => $this->place,
            'is_quota_limited' => $this->isQuotaLimited ?? false,
            'quota_amount' => $this->quota,
            'is_registration_limited' => $this->isRegistrationLimited ?? false,
            'registration_start_date' => $this->registrationStart,
            'registration_end_date' => $this->registrationEnd,
            'is_access_limited' => $this->isAccessLimited ?? false,
            'access_start_date' => $this->accessStart,
            'access_end_date' => $this->accessEnd,
            'type_id' => $this->typeId,
            'learning_mode_id' => $this->learningModeId
        ]);

        if (count($this->categoryIds) > 0) {
            foreach ($this->categoryIds as $cId) {
                CourseCategory::create([
                    'course_id' => $new->id,
                    'category_id' => $cId,
                ]);
            }
        }

        if (count($this->benefitIds) > 0) {
            foreach ($this->benefitIds as $bId) {
                CourseBenefit::create([
                    'course_id' => $new->id,
                    'benefit_id' => $bId
                ]);
            }
        }

        if ($this->mentor) {
            CourseMentor::create([
                'course_id' => $new->id,
                'user_id' => $this->mentor
            ]);
        }

        $this->reset(
            'title',
            'description',
            'price',
            'mentor',
            'discount',
            'picture',
            'linkVideo',
            'place',
            'isQuotaLimited',
            'quota',
            'isRegistrationLimited',
            'registrationStart',
            'registrationEnd',
            'isAccessLimited',
            'accessStart',
            'accessEnd',
            'typeId',
            'learningModeId',
            'categoryIds',
            'benefitIds',
            'modalAdd'
        );

        $this->resetPage();
    }

    public function closeModalAdd()
    {
        $this->reset(
            'title',
            'description',
            'price',
            'mentor',
            'discount',
            'picture',
            'linkVideo',
            'place',
            'isQuotaLimited',
            'quota',
            'isRegistrationLimited',
            'registrationStart',
            'registrationEnd',
            'isAccessLimited',
            'accessStart',
            'accessEnd',
            'typeId',
            'learningModeId',
            'categoryIds',
            'benefitIds',
            'modalAdd'
        );
    }

    public function viewDetail($id)
    {
        $this->redirect('/course/' . encrypt($id));
    }
}
