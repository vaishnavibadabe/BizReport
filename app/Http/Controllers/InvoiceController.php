<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\InvoiceModel;
use App\Models\InvoiceItemModel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\MailPortal;
use Illuminate\Support\Facades\Mail;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = InvoiceModel::query();
    
        if ($request->filled('user')) {
            $search = $request->user;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('generated_by', 'like', "%{$search}%");
            });
        }
    
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
    
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
    
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
    
        $invoicelist = $query->orderBy('created_at', 'desc')->get();
        // dd($invoicelist);
        return view('invoice', compact('invoicelist'));
    }
    
    public function saveinvoice(Request $request)
    {
        // dd($request);
        $validate = $request->validate([
            'invoice_title'=>'required',
            'invoice_no'=>'required',
            'invoice_date'=>'required',
            'client_details'=>'required',
            'subtotal'=>'required',
            'cgst'=>'required',
            'sgst'=>'required',
            'grand_total'=>'required',
            'amount_in_words'=>'required',
            'bank_name'=>'required',
            'account_no'=>'required',
            'ifsc_code'=>'required',
            'gst_no'=>'required',
            'bank_address'=>'required',
            'status'=>'required',
            'generated_by'=>'required',
        ]);

        $invoice = InvoiceModel::create([
            'title'=>$validate['invoice_title'],
            'invoice_no'=>$validate['invoice_no'],
            'invoice_date'=>$validate['invoice_date'],
            'client_details'=>$validate['client_details'],
            'total_before_tax'=>$validate['subtotal'],
            'sgst'=>$validate['sgst'],
            'cgst'=>$validate['cgst'],
            'total_after_tax'=>$validate['grand_total'],
            'amount_in_words'=>$validate['amount_in_words'],
            'bank_name'=>$validate['bank_name'],
            'ifsc_code'=>$validate['ifsc_code'],
            'gst_no'=>$validate['gst_no'],
            'account_no'=>$validate['account_no'],
            'bank_address'=>$validate['bank_address'],
            'generated_by'=>$validate['generated_by'],
            'status'=>$validate['status']
        ]);
        // dd($invoice->id);
        $descriptions = $request->item_desc;
        $quantities = $request->item_qty;
        $rates = $request->item_rate;
        $amounts = $request->item_amount;
        foreach ($descriptions as $index => $desc) {
            InvoiceItemModel::create([
                'invoice_id' => $invoice->id,
                'description' => $desc,
                'quantity' => $quantities[$index],
                'rate' => $rates[$index],
                'total' => $amounts[$index],
            ]);
        }
        if(true)
        {
            return redirect()->route('invoice')->with('success', 'Invoice and items added successfully!');
        }
        else
        {
            return redirect()->route('invoice')->with('success','Invoice creation falied');
        }

    }
    public function getInvoice($id)
    {
        $invoice = InvoiceModel::with('invoiceItems')->findOrFail($id);
        // dd($invoice);
        return response()->json($invoice);
    }
    public function destroy($id, Request $request)
    {
        if ($request->ajax()) {
            $invoice = InvoiceModel::with('items')->find($id);

            if (!$invoice) {
                return response()->json(['message' => 'Invoice not found.'], 404);
            }

            try {
                // First delete related invoice items
                $invoice->items()->delete();

                // Then delete the invoice
                $invoice->delete();

                return response()->json(['message' => 'Invoice and items deleted successfully.']);
            } catch (\Exception $e) {
                return response()->json(['message' => 'Failed to delete invoice.'], 500);
            }
        }

        return response()->json(['message' => 'Invalid request.'], 400);
    }

    public function edit($id)
    {
        $invoice = InvoiceModel::with('invoiceItems')->findOrFail($id);

        return view('edit_invoice', compact('invoice'));
    }
    public function update(Request $request, $id)
    {
        $validate = $request->validate([
            'invoice_title' => 'required',
            'invoice_no' => 'required',
            'invoice_date' => 'required',
            'client_details' => 'required',
            'subtotal' => 'required',
            'cgst' => 'required',
            'sgst' => 'required',
            'grand_total' => 'required',
            'amount_in_words' => 'required',
            'bank_name' => 'required',
            'account_no' => 'required',
            'ifsc_code' => 'required',
            'gst_no' => 'required',
            'bank_address' => 'required',
            'status' => 'required',
            'generated_by' => 'required',
        ]);
    
        $invoice = InvoiceModel::findOrFail($id);
        $invoice->title = $validate['invoice_title'];
        $invoice->invoice_no = $validate['invoice_no'];
        $invoice->invoice_date = $validate['invoice_date'];
        $invoice->client_details = $validate['client_details'];
        $invoice->total_before_tax = $validate['subtotal'];
        $invoice->sgst = $validate['sgst'];
        $invoice->cgst = $validate['cgst'];
        $invoice->total_after_tax = $validate['grand_total'];
        $invoice->amount_in_words = $validate['amount_in_words'];
        $invoice->bank_name = $validate['bank_name'];
        $invoice->ifsc_code = $validate['ifsc_code'];
        $invoice->gst_no = $validate['gst_no'];
        $invoice->account_no = $validate['account_no'];
        $invoice->bank_address = $validate['bank_address'];
        $invoice->generated_by = $validate['generated_by'];
        $invoice->status = $validate['status'];
        $invoice->save();
    
        InvoiceItemModel::where('invoice_id', $id)->delete();
    
        foreach ($request->item_desc as $index => $desc) {
            InvoiceItemModel::create([
                'invoice_id' => $id,
                'description' => $desc,
                'quantity' => $request->item_qty[$index],
                'rate' => $request->item_rate[$index],
                'total' => $request->item_amount[$index],
            ]);
        }
    
        return redirect()->route('invoice')->with('success', 'Invoice updated successfully.');
    }
    public function sendEmail(Request $request)
    {
        $request->validate([
            'to_email' => 'required|email',
            'subject' => 'required',
            'content'=>'required'
        ]);
        $type = isset($request->type)?$request->type:'Invoice';
        $data = [
            'subject' => $request->subject,
            'body' => $request->content,
            'name'=>$request->to_name,
            'content'=>$request->content,
            'type'=>$type,
            'attachment' => $request->hasFile('attachment') ? $request->file('attachment') : null,

        ];

        $attachment = $request->hasFile('attachment') ? $request->file('attachment') : null;

        Mail::to($request->to_email)->send(new MailPortal($data));
        return redirect()->route('invoice')->with('success', 'Email sent successfully.');

    }

    public function downloadPdf($id)
    {
        $invoice = InvoiceModel::with('invoiceItems')->findOrFail($id);

        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'));

        return $pdf->download('invoice_summary.pdf');
    }
    
}
