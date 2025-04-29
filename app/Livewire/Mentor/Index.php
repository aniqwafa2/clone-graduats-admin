<?php

namespace App\Livewire\Mentor;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;

class Index extends Component
{
    public bool $modalEdit = false;
    public bool $modalAdd = false;
    public $id;
    public $search = '';
    public array $expanded = [];

    #[Validate('required')]
    public $name;

    public $picturePath;

    use WithFileUploads;

    #[Validate('image|nullable')]
    public $picture;


    public $firstName, $lastName, $email, $phone, $gender, $profession, $bio, $birth;

    public function render()
    {
        $data = User::role('mentor')->where('name', 'like', '%' . $this->search . '%')->with('userProfile')->get();
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'userProfile.profession', 'label' => 'Profession'],
            ['key' => 'userProfile.gender', 'label' => 'Gender']
        ];
        return view('livewire.mentor.index', [
            'datas' => $data,
            'headers' => $header
        ]);
    }

    public function edit($id)
    {
        $data = User::find($id);
        if ($data) {
            $this->name = $data->name;
            $this->id = $data->id;
            $this->firstName = $data->userProfile->first_name;
            $this->lastName = $data->userProfile->last_name;
            $this->email = $data->email;
            $this->phone = $data->userProfile->phone;
            $this->gender = $data->userProfile->gender;
            $this->profession = $data->userProfile->profession;
            $this->bio = $data->userProfile->bio;
            $this->picturePath = $data->userProfile->profile_picture;
            $this->birth = $data->userProfile->date_of_birth;
            $this->modalEdit = true;
        }
    }

    public function save()
    {
        $data = User::find($this->id);
        if ($data) {
            if ($this->icon) {
                $path = $this->icon->storePublicly('icons', 'public');
                $data->icon = $path;
            }
            $data->name = $this->name;
            $data->save();
            $this->id = null;
            $this->name = null;
            $this->icon = null;
            $this->iconPath = null;
            $this->birth = null;
            $this->modalEdit = false;
        }
    }

    public function delete($id)
    {
        User::destroy($id);
    }

    public function add()
    {
        $this->validate([
            'firstName' => 'required',
            'lastName' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|regex:/^\+?[\d\s-]{7,15}$/',
            'gender' => 'nullable',
            'profession' => 'nullable|string',
            'bio' => 'nullable|string',
        ]);
        if ($this->picture) {
            $path = $this->picture->storePublicly('profile_pictures', 'public');
        } else {
            $path = null;
        }

        $role1 = Role::firstOrCreate(['name' => 'mentor']);
        // Creating the user
        $user = User::create([
            'name' => $this->firstName,
            'email' => $this->email,
            'password' => Hash::make('password'),
        ]);
        $user->email_verified_at = now();
        $user->assignRole($role1);
        $user->save();
        // Creating the user profile
        $profile = UserProfile::create([
            'user_id' => $user->id,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'phone' => $this->phone,
            'gender' => $this->gender,
            'date_of_birth' => $this->birth,
            'profession' => $this->profession,
            'bio' => $this->bio,
            'profile_picture' => $path,
            'is_profile_complete' => true,
        ]);

        $this->firstName = null;
        $this->lastName = null;
        $this->email = null;
        $this->phone = null;
        $this->gender = null;
        $this->profession = null;
        $this->bio = null;
        $this->picture = null;
        $this->picturePath = null;
        $this->birth = null;
        $this->modalAdd = false;
    }

    public function closeModalEdit()
    {
        $this->id = null;
        $this->firstName = null;
        $this->lastName = null;
        $this->email = null;
        $this->phone = null;
        $this->gender = null;
        $this->profession = null;
        $this->bio = null;
        $this->picture = null;
        $this->picturePath = null;
        $this->birth = null;
        $this->modalEdit = false;
    }

    public function closeModalAdd()
    {
        $this->firstName = null;
        $this->lastName = null;
        $this->email = null;
        $this->phone = null;
        $this->gender = null;
        $this->profession = null;
        $this->bio = null;
        $this->picture = null;
        $this->picturePath = null;
        $this->birth = null;
        $this->modalAdd = false;
    }
}
