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
use App\Support\ActivityLogger;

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

        ActivityLogger::log(
            'user_login',
            'Login ke sistem sebagai ' . $user->role . '.'
        );

        // Arahkan sesuai role
        return $this->redirectByRole($user->role);
    }

    // Menampilkan halaman pendaftaran
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses pendaftaran
    public function register(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', 'in:student,teacher'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'gender' => ['required', 'string', 'in:male,female'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            // Data siswa
            'nisn' => [
                'required_if:role,student',
                'nullable',
                'digits_between:5,20',
                'unique:student_profiles,nisn'
            ],
            'class_name' => [
                'required_if:role,student',
                'nullable',
                'string',
                'max:50'
            ],
            'major' => [
                'required_if:role,student',
                'nullable',
                'string',
                'max:100'
            ],
            'school_year' => [
                'required_if:role,student',
                'nullable',
                'string',
                'max:20'
            ],

            // Data guru
            'nip' => [
                'nullable',
                'string',
                'max:30',
                'unique:teacher_profiles,nip'
            ],
        ]);

        // Ambil sekolah aktif secara otomatis
        $school = School::where('is_active', true)->first();

        if (!$school) {
            throw ValidationException::withMessages([
                'role' => 'Data sekolah belum tersedia atau tidak aktif.',
            ]);
        }

        DB::transaction(function () use ($data, $school) {

            // Membuat akun pengguna
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],

                // Akun guru menunggu aktivasi admin
                'is_active' => $data['role'] === 'student',
            ]);

            // Membuat profil siswa
            if ($data['role'] === 'student') {
                StudentProfile::create([
                    'user_id' => $user->id,
                    'nisn' => $data['nisn'],
                    'full_name' => $data['name'],
                    'gender' => $data['gender'],
                    'class_name' => $data['class_name'],
                    'major' => $data['major'],
                    'school_id' => $school->id,
                    'school_year' => $data['school_year'],
                ]);
            }

            // Membuat profil guru
            if ($data['role'] === 'teacher') {
                TeacherProfile::create([
                    'user_id' => $user->id,
                    'school_id' => $school->id,
                    'nip' => $data['nip'] ?: null,
                    'full_name' => $data['name'],
                    'gender' => $data['gender'],
                ]);
            }
        });

        ActivityLogger::log(
            $data['role'] === 'student' ? 'student_registered' : 'teacher_registered',
            ($data['role'] === 'student' ? 'Siswa' : 'Guru') .
            ' baru mendaftar: ' . $data['name']
        );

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
        ActivityLogger::log(
            'user_logout',
            'Logout dari sistem.'
        );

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
