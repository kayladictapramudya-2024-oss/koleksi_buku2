<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    // VIEW SERTIFIKAT
    public function sertifikat()
    {
        $data = [
            'nama' => 'Karen',
            'tanggal' => date('d F Y')
        ];

        $pdf = Pdf::loadView('pdf.sertifikat', $data)
                ->setPaper('a4', 'landscape');

        return $pdf->stream('sertifikat.pdf');
    }

    // DOWNLOAD SERTIFIKAT
    public function downloadSertifikat()
    {
        $data = [
            'nama' => 'Karen',
            'tanggal' => date('d F Y')
        ];

        $pdf = Pdf::loadView('pdf.sertifikat', $data)
                ->setPaper('a4', 'landscape');

        return $pdf->download('sertifikat.pdf');
    }

    // VIEW SURAT
    public function surat()
    {
        $data = [
            'tanggal' => date('d F Y')
        ];

        $pdf = Pdf::loadView('pdf.surat', $data)
                ->setPaper('a4', 'portrait');

        return $pdf->stream('surat.pdf');
    }

    // DOWNLOAD SURAT
    public function downloadSurat()
    {
        $data = [
            'tanggal' => date('d F Y')
        ];

        $pdf = Pdf::loadView('pdf.surat', $data)
                ->setPaper('a4', 'portrait');

        return $pdf->download('surat.pdf');
    }
}