<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LedgerController;

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect('/login');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/reports', [ReportController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('reports');

    Route::get('/invoice', [InvoiceController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('invoice');


// Route::get('/invoice', function () {
//     return view('invoice');
// })->middleware(['auth', 'verified'])->name('invoice');

// Route::get('/ledgers', function () {
//     return view('ledger');
// })->middleware(['auth', 'verified'])->name('ledgers');

Route::get('/company', function () {
    return view('company');
})->middleware(['auth', 'verified'])->name('company');

Route::get('/openreportform', function () {
    return view('create_report');
})->middleware(['auth', 'verified'])->name('openreportform');
Route::get('/openinvoiceform', function () {
    return view('create_invoice');
})->middleware(['auth', 'verified'])->name('openinvoiceform');
Route::get('/openledgerform', function () {
    return view('create_ledger');
})->middleware(['auth', 'verified'])->name('openledgerform');
Route::get('/openCompanyform', function () {
    return view('create_company');
})->middleware(['auth', 'verified'])->name('openCompanyform');

Route::post('report/savereport',[ReportController::class,'savereport'])->middleware(['auth', 'verified'])->name('report.save');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/download-report-pdf{id}', [ReportController::class, 'downloadPdf'])->name('download.report.pdf');
Route::delete('/report/delete/{id}', [ReportController::class, 'destroy'])->name('report.delete');
Route::post('/reports/send-email', [ReportController::class, 'sendEmail'])->name('send.report.email');
Route::get('/reports/{id}', [ReportController::class, 'getReport'])->name('reports.get');


Route::post('/invoice/saveinvoice', [InvoiceController::class, 'saveinvoice'])->name('save.invoice');
Route::get('/invoice/{id}', [InvoiceController::class, 'getInvoice'])->name('invoice.get');
Route::delete('/invoice/delete/{id}', [InvoiceController::class, 'destroy'])->name('invoice.delete');
Route::get('/invoice/{id}/edit', [InvoiceController::class, 'edit'])->name('invoice.edit');
Route::put('/invoice/update/{id}', [InvoiceController::class, 'update'])->name('invoice.update');
Route::post('/invoice/send-email', [InvoiceController::class, 'sendEmail'])->name('send.invoice.email');
Route::get('/download-invoice-pdf{id}', [InvoiceController::class, 'downloadPdf'])->name('download.invoice.pdf');

Route::get('/ledgers/create', [LedgerController::class, 'create']);
Route::post('/ledgers', [LedgerController::class, 'store'])->name('ledgers.store');
Route::get('/ledgers/{id}/edit', [LedgerController::class, 'edit']);
Route::put('/ledgers/{id}', [LedgerController::class, 'update'])->name('ledger.update');
Route::delete('/ledgers/{id}', [LedgerController::class, 'destroy']);
Route::get('/ledgers/{id}', [LedgerController::class, 'getLedger'])->name('ledger.get');
Route::get('/ledgers', [LedgerController::class, 'index'])->name('ledgers');
Route::post('/ledgers/send-email', [LedgerController::class, 'sendEmail'])->name('send.ledgers.email');
Route::get('/download-ledger-pdf{id}', [LedgerController::class, 'downloadPdf'])->name('download.ledger.pdf');
Route::delete('/ledger/delete/{id}', [LedgerController::class, 'destroy'])->name('ledger.delete');



Route::get('/send-test-mail', function () {
    $data = ['message' => 'This is a test from Laravel 11 mail system.'];
    Mail::to('vaishnavibadabe2001@gmail.com')->send(new TestMail($data));

    return 'Test mail sent!';
});

require __DIR__.'/auth.php';

