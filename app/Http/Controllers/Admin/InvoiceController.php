<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function download(Booking $booking)
    {
        $booking->load(['room', 'ratePlan']);

        $pdf = Pdf::loadView('backend.invoice.pdf', compact('booking'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Invoice-' . $booking->booking_ref . '.pdf');
    }

    public function preview(Booking $booking)
    {
        $booking->load(['room', 'ratePlan']);
        return view('backend.invoice.preview', compact('booking'));
    }
}