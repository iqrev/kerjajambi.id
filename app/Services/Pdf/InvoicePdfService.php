<?php

namespace App\Services\Pdf;

use App\Models\EmployerOrder;
use App\Services\Promo\EcosystemPromoService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class InvoicePdfService
{
    public function __construct(
        private readonly EcosystemPromoService $promoService,
    ) {}

    public function streamOrderInvoice(EmployerOrder $order): Response
    {
        $order->loadMissing(['company', 'job', 'package']);
        $promoEnabled = $this->promoService->isEnabled();

        $pdf = Pdf::loadView('pdf.invoice', [
            'order' => $order,
            'promoEnabled' => $promoEnabled,
            'promoOffer' => $promoEnabled ? $this->promoService->resolveEmployerOffer($order, 'invoice_pdf') : null,
            'promoUrl' => $promoEnabled ? $this->promoService->buildWebsiteUrl('invoice_pdf') : null,
        ])->setPaper('a4', 'portrait');

        $filename = 'invoice-'.$order->invoice_number.'.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }
}
