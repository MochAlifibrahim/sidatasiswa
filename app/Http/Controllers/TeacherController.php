<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::orderBy('name')->paginate(15);
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
        ]);

        Teacher::create($data);
        return redirect()->route('teachers.index')->with('success', 'Teacher created');
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
        ]);

        $teacher->update($data);
        return redirect()->route('teachers.index')->with('success', 'Teacher updated');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted');
    }
}
