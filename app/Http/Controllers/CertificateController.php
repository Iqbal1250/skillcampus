<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Harus login
    }

    /**
     * Download sertifikat PDF
     */
    public function download($id)
    {
        $certificate = Certificate::findOrFail($id);

        // Cek user memiliki sertifikat ini
        if (auth()->id() !== $certificate->user_id) {
            abort(403, 'Unauthorized');
        }

        // Generate PDF dari view
        $pdf = Pdf::loadView('certificates.template', compact('certificate'));

        // Unduh dengan nama file sesuai course
        return $pdf->download("Certificate_{$certificate->course->title}.pdf");
    }
}
