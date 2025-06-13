<?php

namespace App\Livewire\Course;

use App\Models\Benefit;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseBenefit;
use App\Models\CourseCategory;
use App\Models\CourseMentor;
use App\Models\CourseModule;
use App\Models\LearningMode;
use App\Models\Type;
use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class Detail extends Component
{

    public $id;
    public bool $modalAdd = false;
    public bool $modalEdit = false;
    public bool $modalAddModule = false;
    public bool $modalEditModule = false;

    public $title, $description, $price, $discount, $mentor, $linkVideo, $isQuotaLimited, $quota, $isRegistrationLimited, $registrationStart, $registrationEnd, $isAccessLimited, $accessStart, $accessEnd, $typeId, $learningModeId, $place;
    public array $categoryIds, $benefitIds;

    public $moduleTitle, $moduleSubTitle, $moduleDescription, $moduleOrder, $moduleId, $moduleSum;

    use WithFileUploads;

    public $linkPicture;

    #[Validate('image|nullable')]
    public $picture;

    public $course;

    public function mount()
    {
        $this->course = Course::with('modules', 'type', 'mentors.userProfile', 'learningMode', 'benefits', 'modules.moduleResources')->find(decrypt($this->id));
    }

    public function render()
    {

        $courseTypes = Type::all();
        $courseCategories = Category::all();
        $courseLearningModes = LearningMode::all();
        $courseBenefits = Benefit::all();
        $mentors = User::role('mentor')->with('userProfile')->get();

        $headers = [
            ['key' => 'sort_order', 'label' => 'No'],
            ['key' => 'detail', 'label' => 'Detail'],
            ['key' => 'source', 'label' => 'Module Source'],
        ];

        return view('livewire.course.detail', [
            'courseTypes' => $courseTypes,
            'courseLearningModes' => $courseLearningModes,
            'courseCategories' => $courseCategories,
            'courseBenefits' => $courseBenefits,
            'mentors' => $mentors,
            'headers' => $headers,
        ]);
    }

    public function openModalEdit()
    {
        $data = Course::find(decrypt($this->id));

        $this->title = $data->title;
        $this->description = $data->description;
        $this->price = $data->price;
        $this->discount = $data->discount;
        $this->linkPicture = $data->thumbnail_image;
        $this->linkVideo = $data->thumbnail_video;
        $this->place = $data->place;
        $this->mentor = $data->mentors ? $data->mentors->first()->id : null;
        $this->isQuotaLimited = (bool)$data->is_quota_limited;
        $this->quota = $data->quota_amount;
        $this->isRegistrationLimited = (bool)$data->is_registration_limited;
        $this->registrationStart = $data->registration_start_date;
        $this->registrationEnd = $data->registration_end_date;
        $this->isAccessLimited = (bool)$data->is_access_limited;
        $this->accessStart = $data->access_start_date;
        $this->accessEnd = $data->access_end_date;
        $this->typeId = $data->type_id;
        $this->learningModeId = $data->learning_mode_id;

        $this->categoryIds = $data->categories->pluck('id')->toArray();
        $this->benefitIds = $data->benefits->pluck('id')->toArray();

        $this->modalEdit = true;
    }

    public function closeModalEdit()
    {
        $this->reset([
            'title',
            'description',
            'price',
            'discount',
            'linkPicture',
            'linkVideo',
            'picture',
            'place',
            'isQuotaLimited',
            'mentor',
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
            'modalEdit'
        ]);
    }

    public function saveEdit()
    {
        // Upload Image
        if ($this->picture) {
            $path = $this->picture->storePublicly('course_thumbnail_images', 'public');
        } else {
            $path = $this->linkPicture;
        }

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

        Course::where('id', decrypt($this->id))->update([
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'discount' => $this->discount,
            'thumbnail_image' => $path,
            'thumbnail_video' => $this->linkVideo,
            'place' => $this->place,
            'is_quota_limited' => $this->isQuotaLimited,
            'quota_amount' => $this->quota,
            'is_registration_limited' => $this->isRegistrationLimited,
            'registration_start_date' => $this->registrationStart,
            'registration_end_date' => $this->registrationEnd,
            'is_access_limited' => $this->isAccessLimited,
            'access_start_date' => $this->accessStart,
            'access_end_date' => $this->accessEnd,
            'type_id' => $this->typeId,
            'learning_mode_id' => $this->learningModeId
        ]);

        CourseCategory::where('course_id', decrypt($this->id))->delete();
        if (count($this->categoryIds) > 0) {
            foreach ($this->categoryIds as $cId) {
                CourseCategory::create([
                    'course_id' => decrypt($this->id),
                    'category_id' => $cId,
                ]);
            }
        }

        CourseBenefit::where('course_id', decrypt($this->id))->delete();
        if (count($this->benefitIds) > 0) {
            foreach ($this->benefitIds as $bId) {
                CourseBenefit::create([
                    'course_id' => decrypt($this->id),
                    'benefit_id' => $bId
                ]);
            }
        }

        CourseMentor::where('course_id', decrypt($this->id))->delete();
        if ($this->mentor) {
            CourseMentor::create([
                'course_id' => decrypt($this->id),
                'user_id' => $this->mentor
            ]);
        }

        $this->modalEdit = false;
    }

    public function addModule()
    {
        $sum = CourseModule::where('course_id', decrypt($this->id))->count();
        $new = CourseModule::create([
            'course_id' => decrypt($this->id),
            'title' => $this->moduleTitle,
            'sub_title' => $this->moduleSubTitle,
            'description' => $this->moduleDescription,
            'sort_order' => $sum > 0 ? $sum + 1 : 1,
        ]);

        $this->reset('moduleTitle', 'moduleSubTitle', 'moduleDescription', 'moduleOrder', 'modalAddModule');
    }

    public function closeModalAddModule()
    {
        $this->reset('moduleTitle', 'moduleSubtitle', 'moduleDescription', 'moduleOrder', 'modalAddModule');
    }

    public function openModalEditModule($i)
    {
        $data = CourseModule::find($i);

        $this->moduleTitle = $data->title;
        $this->moduleSubTitle = $data->sub_title;
        $this->moduleDescription = $data->description;
        $this->moduleOrder = $data->sort_order;
        $this->moduleId = $i;
        $this->moduleSum = CourseModule::where('course_id', decrypt($this->id))->count();

        $this->modalEditModule = true;
    }

    public function closeModalEditModule()
    {
        $this->reset('moduleTitle', 'moduleSubtitle', 'moduleDescription', 'moduleOrder', 'modalSum', 'modalEditModule');
    }

    public function saveEditModule()
    {
        $target = CourseModule::where('sort_order', $this->moduleOrder)->where('course_id', decrypt($this->id))->first();
        if ($target->id == $this->moduleId) {
            $target->title = $this->moduleTitle;
            $target->sub_title = $this->moduleSubTitle;
            $target->description = $this->moduleDescription;
            $target->sort_order = $this->moduleOrder;
            $target->save();
        } else {
            $update = CourseModule::find($this->moduleId);

            $target->sort_order = $update->sort_order;
            $target->save();

            $update->title = $this->moduleTitle;
            $update->sub_title = $this->moduleSubTitle;
            $update->description = $this->moduleDescription;
            $update->sort_order = $this->moduleOrder;
            $update->save();
        }

        $new = CourseModule::create([
            'course_id' => decrypt($this->id),
            'title' => $this->moduleTitle,
            'sub_title' => $this->moduleSubTitle,
            'description' => $this->moduleDescription,
            'sort_order' => $sum > 0 ? $sum + 1 : 1,
        ]);

        $this->moduleTitle = null;
        $this->moduleSubTitle = null;
        $this->moduleDescription = null;
        $this->moduleOrder = null;
    }

    public function viewDetail($i)
    {
        $this->redirect('/course/' . $this->id . '/module/' . encrypt($i));
    }
}
