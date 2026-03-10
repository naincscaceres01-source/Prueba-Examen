<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::withCount('students')->get();

        return Inertia::render('Faculties/Index', [
            'faculties' => $faculties,
        ]);
    }

    public function create()
    {
        return Inertia::render('Faculties/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'dean'  => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:faculties,email',
        ]);

        Faculty::create($request->all());

        return redirect()->route('faculties.index')
            ->with('success', 'Facultad creada correctamente.');
    }

    public function edit(Faculty $faculty)
    {
        return Inertia::render('Faculties/Edit', [
            'faculty' => $faculty,
        ]);
    }

    public function update(Request $request, Faculty $faculty)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'dean'  => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:faculties,email,' . $faculty->id,
        ]);

        $faculty->update($request->all());

        return redirect()->route('faculties.index')
            ->with('success', 'Facultad actualizada correctamente.');
    }

    public function destroy(Faculty $faculty)
    {
        $faculty->delete();

        return redirect()->route('faculties.index')
            ->with('success', 'Facultad eliminada correctamente.');
    }
}