<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\View\View;

class StaticPageController extends Controller
{
    public function about(): View
    {
        return view('pages.about', [
            'seo' => [
                'title' => 'Tentang KerjaJambi | Portal Lowongan Kerja Lokal Jambi',
                'description' => 'Mengenal KerjaJambi, direktori lowongan kerja terstruktur dan terkurasi untuk pencari kerja serta perusahaan dan pemilik usaha di Provinsi Jambi.',
                'canonical' => route('pages.about'),
            ],
        ]);
    }

    public function guide(): View
    {
        return view('pages.guide', [
            'seo' => [
                'title' => 'Panduan Melamar Kerja di Jambi | KerjaJambi',
                'description' => 'Panduan praktis menyiapkan CV, mengirim pesan lamaran via WhatsApp atau email, dan mengenali ciri lowongan penipuan.',
                'canonical' => route('pages.guide'),
            ],
            'amertaUrl' => (string) Setting::getValue('ecosystem_amerta_url', config('kerjajambi.ecosystem.amerta_url')),
        ]);
    }

    public function tips(): View
    {
        return view('pages.tips', [
            'seo' => [
                'title' => 'Tips Karier Lokal Kota Jambi | KerjaJambi',
                'description' => 'Tips melamar kerja di perusahaan, toko retail, kafe, dan berbagai usaha lokal di Provinsi Jambi bagi lulusan baru maupun berpengalaman.',
                'canonical' => route('pages.tips'),
            ],
        ]);
    }

    public function privacy(): View
    {
        return view('pages.privacy', [
            'seo' => [
                'title' => 'Kebijakan Privasi dan Retensi Data CV | KerjaJambi',
                'description' => 'Kebijakan privasi KerjaJambi sesuai UU Pelindungan Data Pribadi Indonesia, termasuk retensi 24 jam file CV dan enkripsi data.',
                'canonical' => route('pages.privacy'),
            ],
            'retentionHours' => (int) Setting::getValue('cv_download_expiry', config('kerjajambi.cv.retention_hours', 24)),
        ]);
    }

    public function terms(): View
    {
        return view('pages.terms', [
            'seo' => [
                'title' => 'Syarat dan Ketentuan Layanan | KerjaJambi',
                'description' => 'Ketentuan penggunaan layanan KerjaJambi bagi pencari kerja, perusahaan pengirim lowongan, dan pengguna AI CV Tailor.',
                'canonical' => route('pages.terms'),
            ],
        ]);
    }

    public function faq(): View
    {
        return view('pages.faq', [
            'seo' => [
                'title' => 'FAQ (Pertanyaan Umum) | KerjaJambi',
                'description' => 'Jawaban atas pertanyaan yang sering diajukan seputar cara melamar kerja, pasang lowongan, keamanan, dan verifikasi di KerjaJambi.',
                'canonical' => route('pages.faq'),
            ],
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'seo' => [
                'title' => 'Kontak Resmi KerjaJambi | Hubungi Tim Kami',
                'description' => 'Informasi kontak resmi KerjaJambi oleh PT Swarnatech Solutions Indonesia untuk pertanyaan lowongan, kemitraan, dan pelaporan.',
                'canonical' => route('pages.contact'),
            ],
            'contactEmail' => (string) Setting::getValue('contact_email', 'halo@kerjajambi.com'),
            'contactWhatsapp' => (string) Setting::getValue('contact_whatsapp', '6281270001234'),
            'contactAddress' => (string) Setting::getValue('contact_address', 'Kota Jambi, Provinsi Jambi'),
        ]);
    }
}
