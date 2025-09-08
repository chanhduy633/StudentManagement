<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Hiển thị danh sách sinh viên
    public function index()
    {
        $students = Student::paginate(10);
        return view('students.index', compact('students'));
    }

    // Hiển thị form tạo sinh viên mới
    public function create()
    {
        return view('students.create');
    }

    // Lưu sinh viên mới
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Sinh viên đã được tạo thành công!');
    }

    // Hiển thị chi tiết sinh viên
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // Hiển thị form chỉnh sửa
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Cập nhật thông tin sinh viên
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500'
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Sinh viên đã được cập nhật thành công!');
    }

    // Xóa sinh viên
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Sinh viên đã được xóa thành công!');
    }
}