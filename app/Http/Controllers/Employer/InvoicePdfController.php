<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\EmployerOrder;
use App\Services\Pdf\InvoicePdfService;
use Illuminate\Http\Response;

class InvoicePdfController extends Controller
{
    public function __construct(
        private readonly InvoicePdfService $invoicePdfService,
    ) {}

    public function download(string $code): Response
    {
        $order = EmployerOrder::query()
            ->with(['company', 'job', 'package'])
            ->where('tracking_code', $code)
            ->firstOrFail();

        return $this->invoicePdfService->streamOrderInvoice($order);
    }
}
