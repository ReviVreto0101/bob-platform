<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    private $model;

    public function __construct(Invoice $model)
    {
        $this->model = $model;
    }


    public function index()
    {

        $invoices = $this->model::paginate(getPaginate(20));

        return view('admin.invoices.index', compact('invoices'));
    }

    public function show($id){

        $invoice = $this->model::find($id);

        return view('admin.invoices.show',compact('invoice'));
    }


    public function generateInvoice($id)
    {
        $data = $this->model::find($id);


        $pdf = Pdf::loadView('components.invoice', ['data' => $data]);
        $invoiceNumber = $data->invoice_number ?? 'invoice';
        return $pdf->download("invoice_{$invoiceNumber}.pdf");
    }
}
