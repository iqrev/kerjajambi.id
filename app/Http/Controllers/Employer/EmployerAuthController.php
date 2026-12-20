<?php

namespace App\Http\Controllers\Employer;

use App\Enums\CompanyVerificationStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\District;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class EmployerAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isEmployer()) {
            return redirect()->route('employer.dashboard');
        }

        return view('employer.auth.login', [
            'seo' => [
                'title' => 'Masuk Akun Perusahaan | KerjaJambi',
                'description' => 'Masuk ke akun perusahaan KerjaJambi untuk mengelola lowongan kerja dan mengisi profil perusahaan secara otomatis.',
                'canonical' => route('employer.login'),
            ],
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => UserRole::Employer->value,
            'is_active' => true,
        ], $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi akun perusahaan tidak sesuai.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('employer.dashboard'));
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isEmployer()) {
            return redirect()->route('employer.dashboard');
        }

        return view('employer.auth.register', [
            'seo' => [
                'title' => 'Daftar Akun Perusahaan | KerjaJambi',
                'description' => 'Buat akun perusahaan gratis di KerjaJambi agar profil usaha tersimpan dan lowongan lebih mudah dikelola.',
                'canonical' => route('employer.register'),
            ],
            'districts' => District::query()->active()->orderBy('city')->orderBy('name')->get(['id', 'city', 'name']),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'company_name' => ['required', 'string', 'max:160'],
            'company_phone' => ['required', 'string', 'max:30'],
            'district_id' => ['required', 'integer', 'exists:districts,id'],
            'company_address' => ['required', 'string', 'max:500'],
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $user = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => UserRole::Employer,
                'is_active' => true,
            ]);

            $baseSlug = Str::slug($validated['company_name']) ?: 'perusahaan';
            $slug = $baseSlug;
            $counter = 2;
            while (Company::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$counter++;
            }

            Company::query()->create([
                'user_id' => $user->id,
                'name' => $validated['company_name'],
                'slug' => $slug,
                'email' => $validated['email'],
                'phone' => $validated['company_phone'],
                'district_id' => (int) $validated['district_id'],
                'address' => $validated['company_address'],
                'verification_status' => CompanyVerificationStatus::Unverified,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('employer.dashboard')
            ->with('status', 'Akun perusahaan berhasil dibuat. Profil perusahaan kamu otomatis siap dipakai saat pasang loker.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
