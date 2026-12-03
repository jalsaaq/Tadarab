<?php

namespace App\Http\Controllers;

use App\Models\FinalEvaluation;
use Spatie\LaravelPdf\Enums\Format;

use function Spatie\LaravelPdf\Support\pdf;

/**
 * Official Tadarab Final Evaluation PDF (Browsershot; dompdf cannot shape Arabic/Cairo or CSS grid).
 * Scoped to the trainee, submitting supervisor, or approving manager on the record.
 */
class FinalEvaluationPdfController extends Controller
{
    public function show(FinalEvaluation $finalEvaluation)
    {
        $user = auth()->user();

        $isParticipant = in_array($user->id, [
            $finalEvaluation->trainee_id,
            $finalEvaluation->supervisor_id,
            $finalEvaluation->manager_id,
        ], strict: true);

        abort_unless($isParticipant, 403);

        // Trainees may export only a manager-approved evaluation.
        if ($user->id === $finalEvaluation->trainee_id) {
            abort_unless($finalEvaluation->isApproved(), 403);
        }

        $finalEvaluation->loadMissing(['trainee', 'supervisor', 'manager']);

        // Arabic names cannot go in Content-Disposition filenames.
        $documentRef = 'TDRB-' . now()->format('Y') . '-' . str_pad((string) $finalEvaluation->id, 5, '0', STR_PAD_LEFT);

        return pdf('pdf.final-evaluation', ['evaluation' => $finalEvaluation])
            ->format(Format::A4)
            ->margins(10, 10, 10, 10)
            ->name("{$documentRef}.pdf")
            ->download();
    }
}
