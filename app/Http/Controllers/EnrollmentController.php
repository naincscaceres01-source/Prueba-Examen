<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'course'])->get();

        return Inertia::render('Enrollments/Index', [
            'enrollments' => $enrollments,
        ]);
    }

    public function create()
    {
        $students = Student::all();
        $courses  = Course::all();

        return Inertia::render('Enrollments/Create', [
            'students' => $students,
            'courses'  => $courses,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'      => 'required|exists:students,id',
            'course_id'       => 'required|exists:courses,id',
            'status'          => 'required|in:Active,Inactive,Completed',
            'enrollment_date' => 'required|date',
            'grade'           => 'nullable|numeric|min:0|max:100',
        ]);

        Enrollment::create($request->all());

        return redirect()->route('enrollments.index')
            ->with('success', 'Inscripción creada correctamente.');
    }

    public function edit(Enrollment $enrollment)
    {
        $students = Student::all();
        $courses  = Course::all();

        return Inertia::render('Enrollments/Edit', [
            'enrollment' => $enrollment,
            'students'   => $students,
            'courses'    => $courses,
        ]);
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'student_id'      => 'required|exists:students,id',
            'course_id'       => 'required|exists:courses,id',
            'status'          => 'required|in:Active,Inactive,Completed',
            'enrollment_date' => 'required|date',
            'grade'           => 'nullable|numeric|min:0|max:100',
        ]);

        $enrollment->update($request->all());

        return redirect()->route('enrollments.index')
            ->with('success', 'Inscripción actualizada correctamente.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Inscripción eliminada correctamente.');
    }
}