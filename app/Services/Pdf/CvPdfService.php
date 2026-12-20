<?php

namespace App\Services\Pdf;

use App\Models\CvGeneration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CvPdfService
{
    /**
     * Render single-column ATS CV PDF onto private_cv storage and return relative path.
     *
     * @param  array<string, mixed>  $cvData
     */
    public function generateToPrivateDisk(CvGeneration $cv, array $cvData): string
    {
        $pdf = Pdf::loadView('pdf.cv-ats', [
            'cvData' => $cvData,
        ])->setPaper('a4', 'portrait');

        $relativePath = 'outputs/'.$cv->tracking_code.'.pdf';
        Storage::disk('private_cv')->put($relativePath, $pdf->output());

        return $relativePath;
    }
}
