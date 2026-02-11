<?php

namespace App\Helper;

use Barryvdh\DomPDF\Facade\Pdf;
use Faker\Provider\Base;
use Illuminate\Http\Request;

class HelperRepository extends Base
{
    public function loadPdfApiHtml($id, $customer_name, $total)
    {
        $pdf = '<html>
            <head>
                <style>
                    body { font-family: DejaVu Sans, sans-serif; }
                    .invoice { border: 1px solid #ccc; padding: 20px; width: 500px; margin: 0 auto; }
                </style>
            </head>
            <body>
                <div class="invoice">
                    <h2>Invoice # '. $id .'</h2>
                    <p>Customer: '. $customer_name .'</p>
                    <p>Total: $'. number_format($total,2) .'</p>
                </div>
            </body>
            </html>
        ';

    
        return $pdf;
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