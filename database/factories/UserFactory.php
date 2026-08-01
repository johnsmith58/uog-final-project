<?php

namespace Database\Factories;

use App\Enums\EmploymentStatusEnum;
use App\Enums\EmploymentTypeEnum;
use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;
    protected static ?string $staff_id;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-2 years', 'now');
        $endDate = fake()->dateTimeBetween($startDate, '+2 years');

        return [
            'staff_id' => User::generateNextId(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'phone_number' => fake()->phoneNumber(),
            'dob' => fake()->date(),
            'nationality' => fake()->country(),
            'gender' => 'male',
            'identification_number' => fake()->randomNumber(5),
            
            'emergency_contact_name' => fake()->name(),
            'emergency_contact_phone' => fake()->phoneNumber(),
            'residential_address' => fake()->address(),
            
            'position_id' => Position::all()->random()->id,
            'department_id' => Department::all()->random()->id,
            'employment_type' => fake()->randomElement(EmploymentTypeEnum::cases()),
            'employment_status' => fake()->randomElement(EmploymentStatusEnum::cases()),
            'joined_date' => $startDate,
            'end_date' => $endDate,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
