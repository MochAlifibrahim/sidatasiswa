<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Show complete profile form for new users.
     */
    public function completeForm(Request $request): View
    {
        $user = $request->user();
        $role = $user->role ?? 'student';

        $classes = SchoolClass::with('major')->orderBy('name')->get();

        $student = $user->student;
        $teacher = $user->teacher;

        return view('profile.complete', compact('user', 'role', 'classes', 'student', 'teacher'));
    }

    /**
     * Handle complete profile submission.
     */
    public function complete(Request $request)
    {
        $user = $request->user();
        $role = $user->role ?? 'student';

        if ($role === 'teacher') {
            $rules = [
                'nip' => 'required|string|max:100|unique:teachers,nip,' . ($user->teacher->id ?? 'NULL') . ',id',
                'subject' => 'nullable|string|max:255',
                'phone' => 'nullable|string|max:30',
            ];

            $data = $request->validate($rules);

            if ($user->teacher) {
                $user->teacher->update($data);
            } else {
                $data['user_id'] = $user->id;
                $data['name'] = $user->name;
                Teacher::create($data);
            }

        } else {
            $rules = [
                'nis' => 'required|string|max:100|unique:students,nis,' . ($user->student->id ?? 'NULL') . ',id',
                'nisn' => 'required|string|max:100|unique:students,nisn,' . ($user->student->id ?? 'NULL') . ',id',
                'class_id' => 'required|exists:classes,id',
                'birth_date' => 'nullable|date',
                'gender' => 'nullable|in:male,female',
                'address' => 'nullable|string',
                'phone' => 'nullable|string',
            ];

            $data = $request->validate($rules);

            if ($user->student) {
                $user->student->update($data);
            } else {
                $data['user_id'] = $user->id;
                $data['name'] = $user->name;
                Student::create($data);
            }
        }

        return redirect()->route('dashboard')->with('success', 'Profil berhasil dilengkapi');
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
