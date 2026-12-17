<?php

namespace App\Http\Controllers;

use App\Models\PpdbAccount;
use App\Models\PpdbRegistration;
use App\Models\PpdbSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PpdbAuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('ppdb_account_id')) {
            return redirect()->route('ppdb.account');
        }

        return view('pages.ppdb.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identity' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string'],
        ], [
            'identity.required' => 'Masukkan nomor WhatsApp atau email yang terdaftar.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identity = trim($credentials['identity']);

        $account = PpdbAccount::query()
            ->where('no_hp', $identity)
            ->orWhere('email', $identity)
            ->first();

        if (! $account || ! Hash::check($credentials['password'], $account->password)) {
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Nomor WhatsApp / email atau password tidak sesuai.']);
        }

        $request->session()->put('ppdb_account_id', $account->id);
        $request->session()->regenerate();

        return redirect()
            ->intended(route('ppdb.account'))
            ->with('ppdb_success', 'Selamat datang kembali, ' . $account->nama_wali . '.');
    }

    public function showRegister(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('ppdb_account_id')) {
            return redirect()->route('ppdb.account');
        }

        return view('pages.ppdb.account-register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_wali' => ['required', 'string', 'max:120'],
            'no_hp' => ['required', 'string', 'max:30', 'unique:ppdb_accounts,no_hp'],
            'email' => ['nullable', 'email', 'max:120', 'unique:ppdb_accounts,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nama_wali.required' => 'Nama orang tua / wali wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'no_hp.unique' => 'Nomor WhatsApp ini sudah terdaftar. Silakan masuk ke akun Anda.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk ke akun Anda.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $setting = PpdbSetting::current();

        $account = PpdbAccount::create([
            'nama_wali' => $validated['nama_wali'],
            'no_hp' => trim($validated['no_hp']),
            'email' => $validated['email'] ?: null,
            'password' => $validated['password'],
            'tahun_ajaran' => $setting->academic_year ?: '2026/2027',
        ]);

        $request->session()->put('ppdb_account_id', $account->id);
        $request->session()->regenerate();

        return redirect()
            ->route('ppdb.index')
            ->with('ppdb_success', 'Akun wali murid berhasil dibuat (' . $account->nomor_akun . '). Silakan pilih jenjang untuk mendaftarkan anak.');
    }

    public function account(Request $request): View|RedirectResponse
    {
        $accountId = $request->session()->get('ppdb_account_id');
        if (! $accountId) {
            return redirect()->route('ppdb.login');
        }

        $account = PpdbAccount::with('students')->find($accountId);
        if (! $account) {
            $request->session()->forget('ppdb_account_id');

            return redirect()->route('ppdb.login');
        }

        $registrations = PpdbRegistration::query()
            ->where(function ($query) use ($account) {
                $query->where('ppdb_account_id', $account->id)
                    ->orWhere('parent_phone', $account->no_hp);
            })
            ->latest()
            ->get();

        return view('pages.ppdb.account', compact('account', 'registrations'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('ppdb_account_id');

        return redirect()
            ->route('ppdb.index')
            ->with('ppdb_success', 'Anda telah keluar dari akun wali murid.');
    }
}
