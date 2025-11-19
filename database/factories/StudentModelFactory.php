<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\StudentModel;
use App\Models\Classes;

class StudentModelFactory extends Factory
{
    protected $model = StudentModel::class;

    public function definition(): array
    {
        return [
            'namestd' => $this->faker->name(),
            'datestd' => $this->faker->date(),
            'codestd' => $this->faker->unique()->numerify('STD###'),
            'image_path' => $this->faker->imageUrl(200, 200, 'people'),
            'class_id' => Classes::factory()->create()->class_id, // 🔹 fix lỗi integer
        ];
    }
}
