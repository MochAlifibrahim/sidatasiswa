<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Major;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index()
    {
        $query = SchoolClass::with('major')->orderBy('name');

        if (request()->filled('major_id')) {
            $query->where('major_id', request('major_id'));
        }

        $classes = $query->paginate(22)->withQueryString();

        $majors = Major::orderBy('name')->get();

        return view('classes.index', compact('classes', 'majors'));
    }

    public function create()
    {
        $majors = Major::orderBy('name')->get();
        return view('classes.create', compact('majors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'major_id' => 'nullable|exists:majors,id',
            'academic_year' => 'nullable|string|max:20',
        ]);

        SchoolClass::create($data);
        return redirect()->route('classes.index')->with('success', 'Class created');
    }

    public function edit(SchoolClass $class)
    {
        $majors = Major::orderBy('name')->get();
        return view('classes.edit', ['class' => $class, 'majors' => $majors]);
    }

    public function update(Request $request, SchoolClass $class)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'major_id' => 'nullable|exists:majors,id',
            'academic_year' => 'nullable|string|max:20',
        ]);

        $class->update($data);
        return redirect()->route('classes.index')->with('success', 'Class updated');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();
        return redirect()->route('classes.index')->with('success', 'Class deleted');
    }
}
