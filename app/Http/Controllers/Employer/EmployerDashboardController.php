<?php

namespace App\Http\Controllers\Employer;

use App\Enums\JobStatus;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\District;
use App\Models\Job;
use App\Services\Payment\EmployerOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmployerDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        abort_unless($user && $user->isEmployer(), 403);

        $company = $user->company()->with('district')->first();
        $jobs = $company
            ? $company->jobs()->with(['category', 'district'])->latest()->get()
            : collect();

        return view('employer.dashboard', [
            'seo' => [
                'title' => 'Dashboard Perusahaan | KerjaJambi',
                'description' => 'Kelola profil perusahaan dan daftar lowongan kerja Anda di KerjaJambi.',
                'canonical' => route('employer.dashboard'),
                'robots' => 'noindex,nofollow',
            ],
            'user' => $user,
            'company' => $company,
            'jobs' => $jobs,
            'districts' => District::query()->active()->orderBy('city')->orderBy('name')->get(['id', 'city', 'name']),
        ]);
    }

    public function updateProfile(Request $request, EmployerOrderService $orderService): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user && $user->isEmployer(), 403);

        $company = $user->company;
        abort_unless($company instanceof Company, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
            'district_id' => ['required', 'integer', 'exists:districts,id'],
            'village' => ['nullable', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
            'website' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'file', 'max:2048'],
        ]);

        $logoPath = $company->logo;
        if ($request->hasFile('logo')) {
            $logoFile = $request->file('logo');
            $orderService->assertValidLogo($logoFile);
            $logoPath = $logoFile->store('company-logos', 'public');
        }

        $company->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'district_id' => (int) $validated['district_id'],
            'village' => $validated['village'] ?? null,
            'address' => $validated['address'],
            'website' => $validated['website'] ?? null,
            'instagram' => $validated['instagram'] ?? null,
            'description' => $validated['description'] ?? null,
            'logo' => $logoPath,
        ]);

        return back()->with('status', 'Profil perusahaan berhasil diperbarui.');
    }

    public function closeJob(Job $job): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user && $user->isEmployer(), 403);

        $company = $user->company;
        abort_unless($company && $job->company_id === $company->id, 403);

        if ($job->status === JobStatus::Published) {
            $job->update([
                'status' => JobStatus::Expired,
                'expires_at' => now(),
            ]);
        }

        return back()->with('status', 'Lowongan berhasil ditutup dan ditandai kedaluwarsa.');
    }
}
