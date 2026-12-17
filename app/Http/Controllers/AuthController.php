<?php

namespace App\Http\Controllers;

use App\Models\Mua;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

// Controller autentikasi tiga role: Pelanggan, Admin, dan MUA.
// Login memakai session manual (menyimpan id ke session),
// bukan fitur Auth bawaan Laravel.
class AuthController extends Controller
{
    // Menampilkan form login pelanggan.
    public function formLoginPelanggan(): View
    {
        return view('auth.login_pelanggan');
    }

    // Memproses login pelanggan dari form (field password di form bernama pswd).
    public function loginPelanggan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Validasi isian form: email wajib dan formatnya harus email,
            // password minimal 6 karakter. Bila gagal, Laravel otomatis kembali
            // ke form beserta pesan errornya.
            'email' => 'required|email|max:100',
            'pswd' => 'required|min:6',
        ], [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'max' => ':attribute maksimal :max karakter.',
            'min' => ':attribute minimal :min karakter.',
        ]);

        // Cari data pelanggan berdasarkan email; first() mengambil satu data pertama,
        // atau null bila email tidak terdaftar.
        $pelanggan = Pelanggan::where('email', $validated['email'])->first();

        // Syarat gagal login memakai ! (tidak) dan || (ATAU): gagal bila pelanggan
        // tidak ditemukan ATAU password tidak cocok dengan hash di database.
        // Hash::check membandingkan password ketikan dengan password ter-hash.
        // withErrors mengirim pesan error, withInput mengembalikan isian form sebelumnya.
        if (! $pelanggan || ! Hash::check($validated['pswd'], $pelanggan->password)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        // Login berhasil: id dan nama pelanggan disimpan ke session sebagai tanda login.
        // Session inilah yang dicek controller lain untuk tahu siapa yang sedang masuk.
        $request->session()->put('pelanggan_id', $pelanggan->id);
        $request->session()->put('pelanggan_nama', $pelanggan->nama_lengkap);

        // Arahkan ke route bernama beranda dengan pesan sukses.
        return redirect()->route('beranda')->with('success', 'Berhasil masuk sebagai Pelanggan!');
    }

    // Menampilkan form register pelanggan.
    public function formRegisterPelanggan(): View
    {
        return view('auth.register_pelanggan');
    }

    // Memproses pendaftaran pelanggan baru.
    public function registerPelanggan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Validasi: nama hanya boleh huruf/spasi/titik/koma/strip (regex),
            // email harus unik di tabel pelanggan (unique:pelanggan,email),
            // nomor HP wajib, password minimal 6 karakter.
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

        // Simpan pelanggan baru. Password ditulis apa adanya di sini karena
        // otomatis di-hash oleh cast 'hashed' di Model Pelanggan,
        // bukan Hash::make di Controller.
        Pelanggan::create([
            'nama_lengkap' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['phone'],
            'password' => $validated['pswd'],
        ]);

        return redirect()->route('login_pelanggan')->with('success', 'Registrasi berhasil! Silakan masuk.');
    }

    // Menampilkan form login admin.
    public function formLoginAdmin(): View
    {
        return view('auth.login_admin');
    }

    // Memproses login admin. Akun admin tersimpan di tabel users (Model User),
    // polanya sama dengan login pelanggan.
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

        // Gagal bila admin tidak ditemukan ATAU password salah (memakai ! dan ||).
        if (! $admin || ! Hash::check($validated['pswd'], $admin->password)) {
            return back()->withErrors(['email' => 'Email atau password Admin salah.'])->withInput();
        }

        // Tanda login admin: simpan admin_id ke session, lalu ke dashboard admin.
        $request->session()->put('admin_id', $admin->id);

        return redirect()->route('admin_dashboard')->with('success', 'Berhasil masuk sebagai Admin!');
    }

    // Menampilkan form login MUA.
    public function formLoginMua(): View
    {
        return view('auth.login_mua');
    }

    // Memproses login MUA dari tabel mua.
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

        // Gagal bila MUA tidak ditemukan ATAU password salah (memakai ! dan ||).
        if (! $mua || ! Hash::check($validated['pswd'], $mua->password)) {
            return back()->withErrors(['email' => 'Email atau password MUA salah.'])->withInput();
        }

        // Tanda login MUA: simpan mua_id ke session, lalu ke dashboard MUA.
        $request->session()->put('mua_id', $mua->id);

        return redirect()->route('mua_dashboard')->with('success', 'Berhasil masuk sebagai MUA!');
    }

    // Logout: hapus semua kunci session ketiga role sekaligus,
    // lalu kembali ke beranda.
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['pelanggan_id', 'pelanggan_nama', 'admin_id', 'mua_id']);

        return redirect()->route('beranda')->with('success', 'Anda telah keluar.');
    }
}
