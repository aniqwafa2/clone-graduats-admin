<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class MentorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create the role and permission if they don't exist
        $role2 = Role::firstOrCreate(['name' => 'mentor']);
        // Create the user with profile
        User::factory()->count(5)->create()->each(function ($user) use ($role2) {
            $user->assignRole($role2);
            $user->userProfile()->create(
                [
                    'first_name' => fake()->firstName(),
                    'last_name' => fake()->lastName(),
                    'gender' => fake()->randomElement(['male', 'female']),
                    'profession' => fake()->jobTitle(),
                    'is_profile_complete' => true,
                    'address' => fake()->address(),
                    'date_of_birth' => fake()->date(),
                    'phone' => fake()->phoneNumber(),
                    'city' => fake()->city(),
                    'state' => fake()->state(),
                    'country' => fake()->country(),
                    'postal_code' => fake()->postcode(),
                    'profile_picture' => 'https://i.pravatar.cc/300?u=' . $user->id,
                    'bio' => fake()->sentence(5)
                ]
            );
        });
    }
}
