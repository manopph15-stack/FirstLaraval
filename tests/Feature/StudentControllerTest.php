<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_the_student_list(): void
    {
        $this->get(route('students.index'))
            ->assertRedirectToRoute('login');
    }

    public function test_student_list_displays_saved_data_and_escapes_html(): void
    {
        $student = Student::factory()->create([
            'student_id' => 'STU-65001',
            'full_name' => '<script>alert("xss")</script>',
            'department' => 'เทคโนโลยีสารสนเทศ',
            'grade_level' => 'ปวช. 1/1',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee($student->student_id)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee($student->department)
            ->assertSee($student->grade_level);
    }

    public function test_most_recent_student_is_visible_on_the_first_page(): void
    {
        Student::factory()->count(10)->create();
        $newestStudent = Student::factory()->create(['student_id' => 'ZZZ-NEWEST']);

        $this->actingAs(User::factory()->create())
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee($newestStudent->student_id);
    }

    public function test_student_can_be_created_with_valid_data(): void
    {
        $studentAttributes = [
            'student_id' => 'STU-65002',
            'full_name' => 'สมชาย ใจดี',
            'department' => 'การบัญชี',
            'grade_level' => 'ปวช. 2/1',
            'id' => 999,
        ];

        $this->actingAs(User::factory()->create())
            ->post(route('students.store'), $studentAttributes)
            ->assertRedirectToRoute('students.index')
            ->assertSessionHas('status', 'เพิ่มข้อมูลนักศึกษาเรียบร้อยแล้ว');

        $this->assertDatabaseHas('students', [
            'student_id' => 'STU-65002',
            'full_name' => 'สมชาย ใจดี',
            'department' => 'การบัญชี',
            'grade_level' => 'ปวช. 2/1',
        ]);
        $this->assertDatabaseMissing('students', ['id' => 999]);
    }

    public function test_student_creation_requires_all_fields(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('students.index'))
            ->post(route('students.store'), [])
            ->assertRedirectBackWithErrors([
                'student_id' => 'กรุณากรอกรหัสนักศึกษา',
                'full_name' => 'กรุณากรอกชื่อนามสกุล',
                'department' => 'กรุณากรอกแผนกวิชา',
                'grade_level' => 'กรุณากรอกระดับชั้น',
            ]);

        $this->assertDatabaseMissing('students', ['student_id' => '']);
    }

    public function test_duplicate_student_id_is_rejected_when_creating_a_student(): void
    {
        Student::factory()->create(['student_id' => 'STU-65003']);

        $this->actingAs(User::factory()->create())
            ->from(route('students.index'))
            ->post(route('students.store'), [
                'student_id' => 'STU-65003',
                'full_name' => 'สมหญิง ใจดี',
                'department' => 'การบัญชี',
                'grade_level' => 'ปวช. 1/1',
            ])
            ->assertRedirectBackWithErrors([
                'student_id' => 'รหัสนักศึกษานี้ถูกใช้แล้ว',
            ]);

        $this->assertDatabaseHas('students', ['student_id' => 'STU-65003']);
    }

    public function test_student_can_be_updated_without_changing_its_unique_id(): void
    {
        $student = Student::factory()->create([
            'student_id' => 'STU-65004',
            'full_name' => 'สมชาย ใจดี',
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('students.update', $student), [
                'student_id' => 'STU-65004',
                'full_name' => 'สมชาย ใจใหม่',
                'department' => 'เทคโนโลยีสารสนเทศ',
                'grade_level' => 'ปวส. 1/1',
                'student_record' => $student->getKey(),
            ])
            ->assertRedirectToRoute('students.index')
            ->assertSessionHas('status', 'แก้ไขข้อมูลนักศึกษาเรียบร้อยแล้ว');

        $this->assertDatabaseHas('students', [
            'id' => $student->getKey(),
            'student_id' => 'STU-65004',
            'full_name' => 'สมชาย ใจใหม่',
            'department' => 'เทคโนโลยีสารสนเทศ',
            'grade_level' => 'ปวส. 1/1',
        ]);
    }

    public function test_student_update_rejects_an_id_already_used_by_another_student(): void
    {
        $student = Student::factory()->create(['student_id' => 'STU-65005']);
        Student::factory()->create(['student_id' => 'STU-65006']);

        $this->actingAs(User::factory()->create())
            ->from(route('students.index'))
            ->put(route('students.update', $student), [
                'student_id' => 'STU-65006',
                'full_name' => $student->full_name,
                'department' => $student->department,
                'grade_level' => $student->grade_level,
                'student_record' => $student->getKey(),
            ])
            ->assertRedirectBackWithErrors([
                'student_id' => 'รหัสนักศึกษานี้ถูกใช้แล้ว',
            ]);

        $this->assertDatabaseHas('students', [
            'id' => $student->getKey(),
            'student_id' => 'STU-65005',
        ]);
    }

    public function test_student_can_be_deleted(): void
    {
        $student = Student::factory()->create(['student_id' => 'STU-65007']);

        $this->actingAs(User::factory()->create())
            ->delete(route('students.destroy', $student))
            ->assertRedirectToRoute('students.index')
            ->assertSessionHas('status', 'ลบข้อมูลนักศึกษาเรียบร้อยแล้ว');

        $this->assertDatabaseMissing('students', ['id' => $student->getKey()]);
    }
}
