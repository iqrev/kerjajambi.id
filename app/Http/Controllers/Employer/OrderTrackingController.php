<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\EmployerOrder;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    public function create(): View
    {
        return view('employer.create', [
            'seo' => [
                'title' => 'Pasang Loker di Jambi | KerjaJambi',
                'description' => 'Ajukan lowongan kerja usaha atau perusahaan kamu di Kota Jambi secara mandiri melalui 5 langkah ringkas.',
                'canonical' => route('employer.create'),
            ],
            'websiteJambiUrl' => (string) Setting::getValue('ecosystem_websitejambi_url', config('kerjajambi.ecosystem.websitejambi_url')),
        ]);
    }

    public function success(Request $request): View
    {
        $code = trim((string) $request->query('code', ''));
        $order = EmployerOrder::query()
            ->with(['company', 'job', 'package'])
            ->where('tracking_code', $code)
            ->firstOrFail();

        return view('employer.success', [
            'seo' => [
                'title' => "Pengajuan {$order->tracking_code} Diterima | KerjaJambi",
                'description' => 'Simpan kode tracking pengajuan lowongan kerja kamu di KerjaJambi.',
                'canonical' => route('employer.success', ['code' => $order->tracking_code]),
                'robots' => 'noindex, nofollow',
            ],
            'order' => $order,
            'paymentUrl' => session('payment_url'),
            'websiteJambiUrl' => (string) Setting::getValue('ecosystem_websitejambi_url', config('kerjajambi.ecosystem.websitejambi_url')),
        ]);
    }

    public function show(string $code): View
    {
        $order = EmployerOrder::query()
            ->with(['company', 'job', 'package'])
            ->where('tracking_code', $code)
            ->firstOrFail();

        return view('employer.tracking', [
            'seo' => [
                'title' => "Status Pengajuan {$order->tracking_code} | KerjaJambi",
                'description' => 'Pantau status pembayaran dan moderasi pengajuan lowongan KerjaJambi.',
                'canonical' => route('employer.tracking', $order->tracking_code),
                'robots' => 'noindex, nofollow',
            ],
            'order' => $order,
        ]);
    }
}
