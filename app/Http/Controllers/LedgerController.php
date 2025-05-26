<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LedgerModel;
use App\Models\InvoiceModel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\MailPortal;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class LedgerController extends Controller
{
    public function index(Request $request)
    {
        $query = LedgerModel::query();

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('party_name', 'like', "%{$search}%")
              ->orWhere('reference_no', 'like', "%{$search}%");
        });
    }

    if ($request->filled('status')) {
        $query->where('account_type', $request->status); // assuming account_type is status
    }

    if ($request->filled('start_date')) {
        $query->whereDate('transaction_date', '>=', $request->start_date);
    }

    if ($request->filled('end_date')) {
        $query->whereDate('transaction_date', '<=', $request->end_date);
    }

    $ledgers = $query->orderBy('transaction_date', 'desc')->get();
    // dd(view()->exists('ledger'));
    return view('ledger', compact('ledgers'));

}

    public function create()
    {
        return view('ledgers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'party_name' => 'required|string|max:255',
            'account_type' => 'required|in:Credit,Debit',
            'transaction_date' => 'required|date',
            'reference_no' => 'nullable|string|max:100',
            'amount' => 'required|numeric',
            'notes' => 'nullable|string',
        ]);

        LedgerModel::create([
            'party_name' => $request->party_name,
            'account_type' => $request->account_type,
            'transaction_date' => $request->transaction_date,
            'reference_no' => $request->reference_no,
            'transaction_amount' => $request->amount,
            'opening_balance' => 0,
            'closing_balance' => 0,
            'notes' => $request->notes,
        ]);

        return redirect()->route('ledgers.create')->with('success', 'Ledger entry created successfully!');
    }

    public function edit($id)
    {
        $ledger = LedgerModel::findOrFail($id);
        return view('ledgers.edit', compact('ledger'));
    }

    public function update(Request $request, $id)
    {
        $ledger = LedgerModel::findOrFail($id);

        $request->validate([
            'party_name' => 'required|string|max:255',
            'account_type' => 'required|in:Credit,Debit',
            'transaction_date' => 'required|date',
            'reference_no' => 'nullable|string|max:100',
            'amount' => 'required|numeric',
            'notes' => 'nullable|string',
        ]);

        $ledger->update([
            'party_name' => $request->party_name,
            'account_type' => $request->account_type,
            'transaction_date' => $request->transaction_date,
            'reference_no' => $request->reference_no,
            'transaction_amount' => $request->amount,
            'notes' => $request->notes,
        ]);

        return redirect()->route('ledgers.edit', $id)->with('success', 'Ledger updated successfully!');
    }

    public function destroy($id)
    {
        $ledger = LedgerModel::findOrFail($id);
        $ledger->delete();

        return redirect()->back()->with('success', 'Ledger deleted successfully!');
    }

    public function getLedger($id)
    {
        $ledger = LedgerModel::findOrFail($id);
        return response()->json($ledger);
    }

     public function sendEmail(Request $request)
    {
        $request->validate([
            'to_email' => 'required|email',
            'subject' => 'required',
            'content'=>'required'
        ]);
        $type = isset($request->type)?$request->type:'Ledger';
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
        return redirect()->route('ledger')->with('success', 'Email sent successfully.');

    }
    public function downloadPdf($id)
    {
        $ledger = LedgerModel::findOrFail($id);

        $pdf = Pdf::loadView('pdf.ledger', compact('ledger'));

        return $pdf->download('ledger_summary.pdf');
    }

}
