<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\School;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identity = trim($request->identity);

        // Siswa login menggunakan NISN
        if (preg_match('/^\d+$/', $identity)) {
            $studentProfile = StudentProfile::where('nisn', $identity)
                ->first();

            $user = $studentProfile
                ? User::find($studentProfile->user_id)
                : null;
        } else {
            // Guru dan admin login menggunakan email
            $user = User::where('email', $identity)
                ->whereIn('role', ['teacher', 'admin'])
                ->first();
        }

        // Periksa akun dan password
        if (
            !$user ||
            !Hash::check($request->password, $user->password)
        ) {
            throw ValidationException::withMessages([
                'identity' => 'Identitas atau password tidak sesuai.',
            ]);
        }

        // Periksa status akun
        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'identity' => 'Akun belum aktif. Silakan hubungi admin.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        // Arahkan sesuai role
        return $this->redirectByRole($user->role);
    }

    // Menampilkan halaman pendaftaran
    public function showRegister()
    {
        $schools = School::where('is_active', true)
            ->orderBy('school_name')
            ->get();

        return view('auth.register', compact('schools'));
    }

    // Proses pendaftaran
    public function register(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', 'in:student,teacher'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'school_id' => ['required', 'exists:schools,id'],
            'gender' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            // Data siswa
            'nis' => ['required_if:role,student', 'nullable', 'string', 'max:30', 'unique:student_profiles,nis'],
            'nisn' => ['required_if:role,student', 'nullable', 'digits_between:5,20', 'unique:student_profiles,nisn'],
            'class_name' => ['required_if:role,student', 'nullable', 'string', 'max:50'],
            'major' => ['required_if:role,student', 'nullable', 'string', 'max:100'],
            'school_year' => ['required_if:role,student', 'nullable', 'string', 'max:20'],

            // Data guru
            'nip' => ['nullable', 'string', 'max:30', 'unique:teacher_profiles,nip'],
        ]);

        // Pastikan sekolah masih aktif
        $school = School::where('id', $data['school_id'])
            ->where('is_active', true)
            ->first();

        if (!$school) {
            throw ValidationException::withMessages([
                'school_id' => 'Sekolah tidak ditemukan atau sudah tidak aktif.',
            ]);
        }

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],

                // Akun guru menunggu aktivasi admin.
                'is_active' => $data['role'] === 'student',
            ]);

            if ($data['role'] === 'student') {
                StudentProfile::create([
                    'user_id' => $user->id,
                    'nis' => $data['nis'],
                    'nisn' => $data['nisn'],
                    'full_name' => $data['name'],
                    'gender' => $data['gender'],
                    'class_name' => $data['class_name'],
                    'major' => $data['major'],
                    'school_id' => $data['school_id'],
                    'school_year' => $data['school_year'],
                ]);
            }

            if ($data['role'] === 'teacher') {
                TeacherProfile::create([
                    'user_id' => $user->id,
                    'school_id' => $data['school_id'],
                    'nip' => $data['nip'] ?: null,
                    'full_name' => $data['name'],
                    'gender' => $data['gender'],
                ]);
            }
        });

        return redirect()
            ->route('login')
            ->with(
                'success',
                $data['role'] === 'teacher'
                    ? 'Pendaftaran berhasil. Akun guru menunggu aktivasi admin.'
                    : 'Pendaftaran berhasil. Silakan login menggunakan NISN.'
            );
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil logout.');
    }

    // Pengalihan berdasarkan role
    private function redirectByRole($role)
    {
        return match ($role) {
            'admin' => redirect('/admin/dashboard'),
            'teacher' => redirect('/teacher/dashboard'),
            'student' => redirect('/student/dashboard'),
            default => redirect()->route('login'),
        };
    }
}
