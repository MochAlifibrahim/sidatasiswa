<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\SchoolClass;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:student,teacher'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'student',
        ]);

        event(new Registered($user));

        // attempt to create a related profile record depending on role
        try {
            if (($request->role ?? 'student') === 'teacher') {
                // generate a unique placeholder NIP
                $nip = 'TREG-' . $user->id . '-' . time();
                Teacher::create([
                    'user_id' => $user->id,
                    'nip' => $nip,
                    'name' => $user->name,
                    'subject' => 'Umum',
                ]);
            } else {
                // student: only create if at least one class exists to satisfy FK
                $firstClass = SchoolClass::first();
                if ($firstClass) {
                    $nis = 'SREG-' . $user->id . '-' . rand(1000, 9999);
                    $nisn = 'NREG-' . $user->id . '-' . rand(1000, 9999);
                    Student::create([
                        'user_id' => $user->id,
                        'nis' => $nis,
                        'nisn' => $nisn,
                        'name' => $user->name,
                        'class_id' => $firstClass->id,
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // don't break registration if profile creation fails; log or ignore
            report($e);
        }

        Auth::login($user);

        // decide whether user should complete profile (placeholder or missing)
        $shouldComplete = false;
        if (($user->role ?? 'student') === 'teacher') {
            $teacher = $user->teacher;
            if (! $teacher) {
                $shouldComplete = true;
            } else {
                $nip = $teacher->nip ?? '';
                if (str_starts_with($nip, 'TREG-') || empty($teacher->subject)) {
                    $shouldComplete = true;
                }
            }
        } else {
            $student = $user->student;
            if (! $student) {
                $shouldComplete = true;
            } else {
                $nis = $student->nis ?? '';
                $nisn = $student->nisn ?? '';
                if (str_starts_with($nis, 'SREG-') || str_starts_with($nisn, 'NREG-')) {
                    $shouldComplete = true;
                }
            }
        }

        if ($shouldComplete) {
            return redirect()->route('profile.complete')->with('info', 'Silakan lengkapi profil Anda untuk melanjutkan.');
        }

        return redirect(route('dashboard', absolute: false));
    }
}
