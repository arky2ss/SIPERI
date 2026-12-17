<?php

namespace App\Http\Controllers;

use App\Models\Mua;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function formLoginPelanggan(): View
    {
        return view('auth.login_pelanggan');
    }

    public function loginPelanggan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:100',
            'pswd' => 'required|min:6',
        ], [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'max' => ':attribute maksimal :max karakter.',
            'min' => ':attribute minimal :min karakter.',
        ]);

        $pelanggan = Pelanggan::where('email', $validated['email'])->first();

        if (! $pelanggan || ! Hash::check($validated['pswd'], $pelanggan->password)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        $request->session()->put('pelanggan_id', $pelanggan->id);
        $request->session()->put('pelanggan_nama', $pelanggan->nama_lengkap);

        return redirect()->route('beranda')->with('success', 'Berhasil masuk sebagai Pelanggan!');
    }

    public function formRegisterPelanggan(): View
    {
        return view('auth.register_pelanggan');
    }

    public function registerPelanggan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:100|regex:/^[a-zA-Z\s.,-]+$/',
            'email' => 'required|email|max:100|unique:pelanggan,email',
            'phone' => 'required|max:20',
            'pswd' => 'required|min:6',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'min' => ':attribute minimal :min karakter.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
            'regex' => ':attribute hanya boleh berisi huruf.',
        ]);

        Pelanggan::create([
            'nama_lengkap' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['phone'],
            'password' => $validated['pswd'],
        ]);

        return redirect()->route('login_pelanggan')->with('success', 'Registrasi berhasil! Silakan masuk.');
    }

    public function formLoginAdmin(): View
    {
        return view('auth.login_admin');
    }

    public function loginAdmin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:100',
            'pswd' => 'required|min:6',
        ], [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'max' => ':attribute maksimal :max karakter.',
            'min' => ':attribute minimal :min karakter.',
        ]);

        $admin = User::where('email', $validated['email'])->first();

        if (! $admin || ! Hash::check($validated['pswd'], $admin->password)) {
            return back()->withErrors(['email' => 'Email atau password Admin salah.'])->withInput();
        }

        $request->session()->put('admin_id', $admin->id);

        return redirect()->route('admin_dashboard')->with('success', 'Berhasil masuk sebagai Admin!');
    }

    public function formLoginMua(): View
    {
        return view('auth.login_mua');
    }

    public function loginMua(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:100',
            'pswd' => 'required|min:6',
        ], [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'max' => ':attribute maksimal :max karakter.',
            'min' => ':attribute minimal :min karakter.',
        ]);

        $mua = Mua::where('email', $validated['email'])->first();

        if (! $mua || ! Hash::check($validated['pswd'], $mua->password)) {
            return back()->withErrors(['email' => 'Email atau password MUA salah.'])->withInput();
        }

        $request->session()->put('mua_id', $mua->id);

        return redirect()->route('mua_dashboard')->with('success', 'Berhasil masuk sebagai MUA!');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['pelanggan_id', 'pelanggan_nama', 'admin_id', 'mua_id']);

        return redirect()->route('beranda')->with('success', 'Anda telah keluar.');
    }
}
