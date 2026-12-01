<?php

namespace App\Http\Controllers;

use App\Models\UserAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('auth_user')) {
            return $this->redirectByRole(session('auth_user')['RoleUser']);
        }
        $demoUsers = UserAccount::orderBy('UserID')->get();
        return view('auth.login', compact('demoUsers'));
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'Email' => 'required|email',
            'Password' => 'nullable|string',
        ]);

        $user = UserAccount::where('Email', trim($data['Email']))->first();
        if (!$user) {
            return back()->withInput()->with('error', 'Email tidak ditemukan.');
        }
        if (!empty($user->Password)) {
            if (empty($data['Password']) || !Hash::check($data['Password'], $user->Password)) {
                return back()->withInput()->with('error', 'Password salah.');
            }
        }

        session([
            'auth_user' => [
                'UserID' => (int) $user->UserID,
                'NamaLengkap' => $user->NamaLengkap,
                'Email' => $user->Email,
                'RoleUser' => $user->RoleUser,
            ],
        ]);

        return $this->redirectByRole($user->RoleUser)
            ->with('success', 'Selamat datang, ' . $user->NamaLengkap . ' (' . $user->RoleUser . ')!');
    }

    public function showRegister()
    {
        if (session('auth_user')) {
            return $this->redirectByRole(session('auth_user')['RoleUser']);
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'NamaLengkap' => 'required|string|max:100',
            'Email' => 'required|email|max:150|unique:Users,Email',
            'NoHP' => 'nullable|string|max:20',
            'Password' => 'required|string|min:4|confirmed',
        ]);

        $user = UserAccount::create([
            'NamaLengkap' => $data['NamaLengkap'],
            'Email' => trim($data['Email']),
            'NoHP' => $data['NoHP'] ?? null,
            'Password' => Hash::make($data['Password']),
            'RoleUser' => 'PENONTON',
        ]);

        session([
            'auth_user' => [
                'UserID' => (int) $user->UserID,
                'NamaLengkap' => $user->NamaLengkap,
                'Email' => $user->Email,
                'RoleUser' => $user->RoleUser,
            ],
        ]);

        return redirect()->route('penonton.index')
            ->with('success', 'Registrasi berhasil! Akun PENONTON Anda sudah aktif.');
    }

    public function logout()
    {
        session()->forget('auth_user');
        return redirect()->route('home')->with('success', 'Anda telah logout.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'ADMIN' => redirect()->route('dashboard'),
            'CREW' => redirect()->route('crew.index'),
            default => redirect()->route('penonton.index'),
        };
    }
}
