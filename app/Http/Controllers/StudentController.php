<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $query = Student::with('class.major')->latest();

        // Filters
        if (request()->filled('major_id')) {
            $majorId = request('major_id');
            $query->whereHas('class', function ($q) use ($majorId) {
                $q->where('major_id', $majorId);
            });
        }

        if (request()->filled('class_id')) {
            $query->where('class_id', request('class_id'));
        }

        $students = $query->paginate(22)->withQueryString();

        $classes = SchoolClass::with('major')->orderBy('name')->get();
        $majors = \App\Models\Major::orderBy('name')->get();

        return view('students.index', compact('students', 'classes', 'majors'));
    }

    public function create()
    {
        $classes = SchoolClass::with('major')->get();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nis' => 'required|string|unique:students,nis',
            'nisn' => 'required|string|unique:students,nisn',
            'name' => 'required|string|max:255',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        Student::create($validated);
        return redirect()->route('students.index')->with('success', 'Student berhasil ditambahkan');
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::with('major')->get();
        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nis' => 'required|string|unique:students,nis,' . $student->id,
            'nisn' => 'required|string|unique:students,nisn,' . $student->id,
            'name' => 'required|string|max:255',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student->update($validated);
        return redirect()->route('students.index')->with('success', 'Student berhasil diperbarui');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student berhasil dihapus');
    }

    // Trash / soft-deletes
    public function trash()
    {
        $students = Student::onlyTrashed()->with('class.major')->paginate(22);
        return view('students.trash', compact('students'));
    }

    public function restore($id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);
        $student->restore();
        return redirect()->route('students.trash')->with('success', 'Student berhasil direstore');
    }

    public function forceDelete($id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }
        $student->forceDelete();
        return redirect()->route('students.trash')->with('success', 'Student berhasil dihapus permanen');
    }
}
