<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('faculty')->get();

        return Inertia::render('Students/Index', [
            'students' => $students,
        ]);
    }

    public function create()
    {
        return Inertia::render('Students/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:students,email',
            'phone'          => 'required|string|max:20',
            'address'        => 'required|string|max:255',
            'status'         => 'required|in:Active,Inactive,Finished',
            'acc_number'     => 'required|string|max:50',
            'admission_type' => 'required|in:Exam,Transfer,Scholarship,Other',
            'faculty_id'     => 'required|exists:faculties,id',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Estudiante creado correctamente.');
    }

    public function edit(Student $student)
    {
        return Inertia::render('Students/Edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:students,email,' . $student->id,
            'phone'          => 'required|string|max:20',
            'address'        => 'required|string|max:255',
            'status'         => 'required|in:Active,Inactive,Finished',
            'acc_number'     => 'required|string|max:50',
            'admission_type' => 'required|in:Exam,Transfer,Scholarship,Other',
            'faculty_id'     => 'required|exists:faculties,id',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Estudiante actualizado correctamente.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Estudiante eliminado correctamente.');
    }
}