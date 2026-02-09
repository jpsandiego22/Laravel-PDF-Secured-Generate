<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function index(Request $request)
    {
        return view('index', [
            'invoices' => $this->dummy_invoice(),
            'allPermissions' => $this->pdf_permissions()
        ]);
    }
    public function downloadInvoice(Request $request, $id)
    {
        $invoice = $this->showInvoice($id);

        $invoice = (object) $invoice; // convert array to object for Blade

        $selectedPermissions = $request->input("permissions.$id", []);

        $user = config('pdfpassword');

        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'));

        $pdf->setEncryption(
            $user['user_password'],
            $user['owner_password'],
            $selectedPermissions
        );

        return $pdf->stream('invoice-'.$invoice->id.'.pdf');
    }
    public function showInvoice($id)
    {
       $invoice = collect($this->dummy_invoice())->firstWhere('id', (int) $id);
        if (!$invoice) abort(404, 'Invoice not found');
        return $invoice;
    }
    public function dummy_invoice()
    {
        $invoices = [
            [
                'id' => 1006,
                'customer_name' => 'John Doe',
                'total' => 250.00,
            ],
            [
                'id' => 1002,
                'customer_name' => 'Jane Smith',
                'total' => 480.75,
            ],
            [
                'id' => 1003,
                'customer_name' => 'Michael Johnson',
                'total' => 1200.00,
            ],
            [
                'id' => 1004,
                'customer_name' => 'Emily Davis',
                'total' => 89.99,
            ],
            [
                'id' => 1005,
                'customer_name' => 'Chris Brown',
                'total' => 670.40,
            ],
        ];

        
        return $invoices;
    }
    public function pdf_permissions()
    {
        $allPermissions = [
            'print' => 'Print (low-res)',
            'print-highres' => 'Print (high-res)',
            'copy' => 'Copy text/images',
            'modify' => 'Modify document',
            'annot-forms' => 'Annotations/Comments',
            'fill-forms' => 'Fill Forms',
            'extract' => 'Extract content',
            'assemble' => 'Assemble pages'
        ];
        return $allPermissions;
    }
    
}
