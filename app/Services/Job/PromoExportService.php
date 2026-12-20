<?php

namespace App\Services\Job;

use App\Models\Job;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PromoExportService
{
    public function formatWhatsApp(Job $job): string
    {
        $job->loadMissing(['company', 'district', 'category']);

        $companyName = $job->company?->name ?? 'Perusahaan Jambi';
        $location = $job->shortLocation();
        $education = $job->education?->label() ?? 'Semua Jenjang';
        $jobType = $job->job_type->label();
        $salary = $job->formattedSalary();
        $deadline = $job->expires_at
            ? $job->expires_at->timezone('Asia/Jakarta')->format('d M Y')
            : 'Secepatnya';
        $url = route('jobs.show', $job->slug);

        $lines = [
            '*LOKER JAMBI TERBARU*',
            '',
            "*Posisi:* {$job->title}",
            "*Perusahaan:* {$companyName}",
            "*Lokasi:* {$location}",
            "*Jenis Kerja:* {$jobType} | Pendidikan: {$education}",
        ];

        if ($salary !== null) {
            $lines[] = "*Gaji:* {$salary}";
        }

        $lines[] = "*Batas Lamaran:* {$deadline}";
        $lines[] = '';
        $lines[] = 'Lihat syarat lengkap & kontak resmi lamaran di sini:';
        $lines[] = $url;
        $lines[] = '';
        $lines[] = 'Cari loker terkurasi lainnya se-Provinsi Jambi di '.route('home');

        return $this->sanitizeText(implode("\n", $lines));
    }

    public function formatInstagram(Job $job): string
    {
        $job->loadMissing(['company', 'district', 'category']);

        $companyName = $job->company?->name ?? 'Perusahaan Jambi';
        $location = $job->shortLocation();
        $education = $job->education?->label() ?? 'Semua Jenjang';
        $jobType = $job->job_type->label();
        $salary = $job->formattedSalary();
        $url = route('jobs.show', $job->slug);

        $cityTag = $job->district?->city
            ? '#loker'.Str::studly(Str::slug($job->district->city, ' '))
            : '#lokerjambi';

        $lines = [
            "LOWONGAN KERJA: {$job->title}",
            "Perusahaan: {$companyName}",
            "Lokasi Penempatan: {$location}",
            '',
            "Tipe: {$jobType}",
            "Minimal Pendidikan: {$education}",
        ];

        if ($salary !== null) {
            $lines[] = "Estimasi Gaji: {$salary}";
        }

        $lines[] = '';
        $lines[] = 'Detail persyaratan dan cara melamar resmi tersedia di:';
        $lines[] = $url;
        $lines[] = '';
        $lines[] = 'Cek lowongan terkurasi lainnya di KerjaJambi.id (link di bio).';
        $lines[] = '';
        $lines[] = trim("#lokerjambi #lowongankerjajambi #kerjajambi {$cityTag} #infokerjajambi");

        return $this->sanitizeText(implode("\n", $lines));
    }

    /**
     * @param  Collection<int, Job>  $jobs
     */
    public function formatDailyDigest(Collection $jobs, string $channel = 'whatsapp'): string
    {
        if ($jobs->isEmpty()) {
            return 'Belum ada lowongan aktif untuk dibagikan.';
        }

        $header = $channel === 'instagram'
            ? "RANGKUMAN LOKER JAMBI HARI INI\n"
            : "*RANGKUMAN LOKER PROVINSI JAMBI HARI INI*\n";

        $items = [];
        foreach ($jobs->values() as $index => $job) {
            $job->loadMissing(['company', 'district']);
            $num = $index + 1;
            $company = $job->company?->name ?? 'Perusahaan Jambi';
            $location = $job->shortLocation();
            $salary = $job->formattedSalary();
            $url = route('jobs.show', $job->slug);

            $block = "{$num}. {$job->title} ({$company})\n   Lokasi: {$location}";
            if ($salary !== null) {
                $block .= "\n   Gaji: {$salary}";
            }
            $block .= "\n   Detail & Lamar: {$url}";
            $items[] = $block;
        }

        $footer = $channel === 'instagram'
            ? "\nTelusuri semua lowongan aktif di ".route('jobs.index')."\n#lokerjambi #lowongankerjajambi #kerjajambi"
            : "\nTelusuri seluruh lowongan aktif lainnya di:\n".route('jobs.index');

        return $this->sanitizeText($header."\n".implode("\n\n", $items)."\n".$footer);
    }

    private function sanitizeText(string $text): string
    {
        return str_replace(['—', '–'], ['-', '-'], $text);
    }
}
