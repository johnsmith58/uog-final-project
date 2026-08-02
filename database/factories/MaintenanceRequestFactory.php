<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\MaintenanceRequestCategory;
use App\Models\Unit;
use App\Enums\MaintenanceRequestStatusEnum;
use App\Enums\MaintenanceRequestPriorityEnum;
use App\Models\Role;
use App\Models\User;

/**
 * @extends Factory<\App\Models\MaintenanceRequest>
 */
class MaintenanceRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-1 years', 'now');
        $endDate = fake()->dateTimeBetween($startDate, '+1 years');

        return [
            'request_user_id' => User::whereHas('roles', function ($q) {
                $q->where('name', Role::$propertyOwner);
            })->inRandomOrder()->value('id'),
            
            'assigned_user_id' => User::whereHas('roles', function ($q) {
                $q->whereNotIn('name', [Role::$tenant, Role::$propertyOwner]);
            })->inRandomOrder()->value('id'),

            'unit_id' => Unit::all()->random()->id,
            'title' => fake()->sentence(),
            'maintenance_request_category_id' => MaintenanceRequestCategory::all()->random()->id,
            'description' => fake()->paragraph(),
            'priority' => fake()->randomElement(MaintenanceRequestPriorityEnum::cases()),
            'status' => fake()->randomElement(MaintenanceRequestStatusEnum::cases()),
            'request_date' => $startDate,
            'completed_date' => $endDate,
            'remark' => fake()->sentence(),

            'created_by' => User::whereHas('roles', function ($q) {
                $q->where('name', Role::$propertyOwner);
            })->inRandomOrder()->value('id'),

            'updated_by' => User::whereHas('roles', function ($q) {
                $q->where('name', Role::$systemAdmin);
            })->inRandomOrder()->value('id')
        ];
    }
}
