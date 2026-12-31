<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;

class DocumentController extends Controller
{
    public function pdf(Document $document)
    {
        File::ensureDirectoryExists(storage_path('fonts'));

        $document->load(['items', 'client']);

        $view = $document->type === 'bill' ? 'pdf.bill' : 'pdf.quote';
        $pdf = Pdf::loadView($view, compact('document'));

        return $pdf->stream("Documento_{$document->doc_number}.pdf");
    }
}
