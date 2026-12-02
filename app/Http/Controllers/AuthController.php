<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|max:100', 'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed', 'role' => 'required|in:siswa,guru',
            'kelas' => 'nullable|max:30',
            'kode_guru' => 'required_if:role,guru',
        ], ['kode_guru.required_if' => 'Guru wajib mengisi kode guru.']);

        if ($d['role'] === 'guru' && $d['kode_guru'] !== config('karyaku.kode_guru')) {
            return back()->withErrors(['kode_guru' => 'Kode guru salah.'])->withInput();
        }
        Auth::login(User::create(collect($d)->only(['name', 'email', 'password', 'role', 'kelas'])->all()));
        return redirect()->route('dashboard');
    }

    public function login(Request $r)
    {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($c, $r->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }
        $r->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $r)
    {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('home');
    }
}
