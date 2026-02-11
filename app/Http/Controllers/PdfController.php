<?php

namespace App\Http\Controllers;

use App\Helper\HelperRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    protected $helper;

    public function __construct(HelperRepository $helper)
    {
        $this->helper = $helper;
    }

    public function index(Request $request)
    {
        return view('index', [
            'invoices' => $this->helper->dummy_invoice(),
            'allPermissions' => $this->helper->pdf_permissions()
        ]);
    }
    public function downloadInvoice_api(Request $request, $id)
    {
        $invoice = $this->showInvoice($id);
        $pdf = Pdf::loadHTML($this->helper->loadPdfApiHtml($invoice->id,$invoice->customer_name,$invoice->total));
        return $pdf->stream('invoice-'.$invoice->id.'.pdf');
       
    }
    public function downloadInvoice(Request $request, $id)
    {
        $invoice = $this->showInvoice($id);
    
        $selectedPermissions = $request->input("permissions.$id", []);
        $user = config('pdfpassword');

        $pdf = Pdf::loadHTML($this->helper->loadPdfApiHtml($invoice->id,$invoice->customer_name,$invoice->total));

        $pdf->setEncryption(
            $user['user_password'],
            $user['owner_password'],
            $selectedPermissions
        );

        return $pdf->stream('invoice-'.$invoice->id.'.pdf');
    }
    public function showInvoice($id)
    {
       $invoice = collect($this->helper->dummy_invoice())->firstWhere('id', (int) $id);
        if (!$invoice) abort(404, 'Invoice not found');
        return (object) $invoice;
    }
}
