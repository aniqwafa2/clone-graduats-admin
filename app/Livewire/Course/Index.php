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

class Index extends Component
{
    public $search = '';
    public bool $modalAdd = false;

    public $title, $description, $price, $discount, $mentor, $linkVideo, $isQuotaLimited, $quota, $isRegistrationLimited, $registrationStart, $registrationEnd, $isAccessLimited, $accessStart, $accessEnd, $typeId, $learningModeId, $place;
    public array $categoryIds, $benefitIds;

    use WithFileUploads;

    #[Validate('image|nullable')]
    public $picture;

    public function render()
    {
        $data = Course::where('title', 'like', '%' . $this->search . '%')->with('type', 'learningMode')->paginate(10);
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
                'price' => 'required',
                'mentor' => 'required',
                'picture' => 'required',
                'place' => 'required',
                'typeId' => 'required',
                'learningModeId' => 'required',
                'linkVideo' => 'required',
            ],

        );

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

        $this->title = null;
        $this->description = null;
        $this->price = null;
        $this->discount = null;
        $this->mentor = null;
        $this->picture = null;
        $this->linkVideo = null;
        $this->place = null;
        $this->isQuotaLimited = null;
        $this->quota = null;
        $this->isRegistrationLimited = null;
        $this->registrationStart = null;
        $this->registrationEnd = null;
        $this->isAccessLimited = null;
        $this->accessStart = null;
        $this->accessEnd = null;
        $this->typeId = null;
        $this->learningModeId = null;

        $this->categoryIds = [];
        $this->benefitIds = [];

        $this->modalAdd = false;
    }

    public function closeModalAdd()
    {
        $this->title = null;
        $this->description = null;
        $this->price = null;
        $this->mentor = null;
        $this->discount = null;
        $this->picture = null;
        $this->linkVideo = null;
        $this->place = null;
        $this->isQuotaLimited = null;
        $this->quota = null;
        $this->isRegistrationLimited = null;
        $this->registrationStart = null;
        $this->registrationEnd = null;
        $this->isAccessLimited = null;
        $this->accessStart = null;
        $this->accessEnd = null;
        $this->typeId = null;
        $this->learningModeId = null;

        $this->categoryIds = [];
        $this->benefitIds = [];

        $this->modalAdd = false;
    }

    public function viewDetail($id)
    {
        $this->redirect('/course/' . encrypt($id));
    }
}
