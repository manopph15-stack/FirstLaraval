<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::query()
            ->latest('id')
            ->paginate(10);

        return view('Student.index', compact('students'));
    }

    public function store(Request $request): RedirectResponse
    {
        Student::create($request->validate(
            $this->validationRules(),
            $this->validationMessages(),
        ));

        return redirect()
            ->route('students.index')
            ->with('status', 'เพิ่มข้อมูลนักศึกษาเรียบร้อยแล้ว');
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->update($request->validate(
            $this->validationRules($student),
            $this->validationMessages(),
        ));

        return redirect()
            ->route('students.index')
            ->with('status', 'แก้ไขข้อมูลนักศึกษาเรียบร้อยแล้ว');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('status', 'ลบข้อมูลนักศึกษาเรียบร้อยแล้ว');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function validationRules(?Student $student = null): array
    {
        $studentIdRules = ['required', 'string', 'max:50'];
        $studentIdRules[] = $student === null
            ? Rule::unique('students', 'student_id')
            : Rule::unique('students', 'student_id')->ignore($student);

        return [
            'student_id' => $studentIdRules,
            'full_name' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'grade_level' => ['required', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'student_id.required' => 'กรุณากรอกรหัสนักศึกษา',
            'student_id.max' => 'รหัสนักศึกษาต้องไม่เกิน 50 ตัวอักษร',
            'student_id.unique' => 'รหัสนักศึกษานี้ถูกใช้แล้ว',
            'full_name.required' => 'กรุณากรอกชื่อนามสกุล',
            'full_name.max' => 'ชื่อนามสกุลต้องไม่เกิน 255 ตัวอักษร',
            'department.required' => 'กรุณากรอกแผนกวิชา',
            'department.max' => 'แผนกวิชาต้องไม่เกิน 255 ตัวอักษร',
            'grade_level.required' => 'กรุณากรอกระดับชั้น',
            'grade_level.max' => 'ระดับชั้นต้องไม่เกิน 100 ตัวอักษร',
        ];
    }
}
