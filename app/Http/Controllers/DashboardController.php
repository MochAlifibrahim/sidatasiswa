<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $majorsCount = \App\Models\Major::count();
        $classesCount = \App\Models\SchoolClass::count();
        $studentsCount = \App\Models\Student::count();
        $teachersCount = \App\Models\Teacher::count();

        return view('dashboard', compact('majorsCount', 'classesCount', 'studentsCount', 'teachersCount'));
    }
}
