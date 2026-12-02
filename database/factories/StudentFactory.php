<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => fake()->unique()->numerify('STU-#####'),
            'full_name' => fake()->randomElement([
                'กิตติพงษ์ ใจดี',
                'พิมพ์ชนก แสงทอง',
                'ธนกร วัฒนชัย',
                'ณัฐธิดา ใจงาม',
            ]),
            'department' => fake()->randomElement([
                'เทคโนโลยีสารสนเทศ',
                'การบัญชี',
                'ช่างไฟฟ้ากำลัง',
            ]),
            'grade_level' => fake()->randomElement([
                'ปวช. 1/1',
                'ปวช. 2/1',
                'ปวส. 1/1',
            ]),
        ];
    }
}
