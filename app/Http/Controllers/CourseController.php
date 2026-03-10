<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('teacher')->get();

        return Inertia::render('Courses/Index', [
            'courses' => $courses,
        ]);
    }

    public function create()
    {
        $teachers = Teacher::all();

        return Inertia::render('Courses/Create', [
            'teachers' => $teachers,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'code'            => 'required|string|unique:courses,code',
            'description'     => 'nullable|string',
            'credits'         => 'required|integer|min:1',
            'teacher_id'      => 'required|exists:teachers,id',
            'academic_period' => 'required|string',
            'capacity'        => 'required|integer|min:1',
            'status'          => 'required|in:Active,Inactive',
        ]);

        Course::create($request->all());

        return redirect()->route('courses.index')
            ->with('success', 'Curso creado correctamente.');
    }

    public function edit(Course $course)
    {
        $teachers = Teacher::all();

        return Inertia::render('Courses/Edit', [
            'course'   => $course,
            'teachers' => $teachers,
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'code'            => 'required|string|unique:courses,code,' . $course->id,
            'description'     => 'nullable|string',
            'credits'         => 'required|integer|min:1',
            'teacher_id'      => 'required|exists:teachers,id',
            'academic_period' => 'required|string',
            'capacity'        => 'required|integer|min:1',
            'status'          => 'required|in:Active,Inactive',
        ]);

        $course->update($request->all());

        return redirect()->route('courses.index')
            ->with('success', 'Curso actualizado correctamente.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Curso eliminado correctamente.');
    }
}