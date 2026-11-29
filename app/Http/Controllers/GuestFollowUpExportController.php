<?php

namespace App\Http\Controllers;

use App\Models\GuestFollowUp;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class GuestFollowUpExportController extends Controller
{
    public function pdf(GuestFollowUp $guestFollowUp): Response
    {
        abort_unless(auth()->user()?->canAccessMenu('guest_follow_up'), 403);

        $guestFollowUp->load(['entries' => fn ($q) => $q->orderBy('sort_order'), 'specialNotes' => fn ($q) => $q->orderBy('sort_order'), 'hotel']);

        $pdf = Pdf::loadView('guest-follow-ups.export-pdf-1cm', [
            'sheet'        => $guestFollowUp,
            'entries'      => $guestFollowUp->entries,
            'specialNotes' => $guestFollowUp->specialNotes,
        ])->setPaper('a4', 'landscape');

        $date     = $guestFollowUp->follow_up_date;
        $filename = "guest-follow-up-{$date}.pdf";

        return $pdf->download($filename);
    }
}
