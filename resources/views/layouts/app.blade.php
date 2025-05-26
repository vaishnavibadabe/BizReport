<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function confirmDelete(id) {
                const csrfToken = $('meta[name="csrf-token"]').attr('content');
        
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/report/delete/${id}`,
                            type: 'POST',
                            data: {
                                _method: 'DELETE',
                                _token: csrfToken,
                            },
                            success: function (response) {
                                Swal.fire("Deleted!", "The report has been deleted.", "success").then(() => {
                                    location.reload();
                                });
                            },
                            error: function (xhr) {
                                Swal.fire("Error!", xhr.responseJSON.message || "Something went wrong.", "error");
                            }
                        });
                    } else {
                        Swal.fire('Cancelled', 'Your report is safe.', 'info');
                    }
                });
            }
            function InvoiceconfirmDelete(id) {
                const csrfToken = $('meta[name="csrf-token"]').attr('content');
        
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/invoice/delete/${id}`,
                            type: 'POST',
                            data: {
                                _method: 'DELETE',
                                _token: csrfToken,
                            },
                            success: function (response) {
                                Swal.fire("Deleted!", "The invoice has been deleted.", "success").then(() => {
                                    location.reload();
                                });
                            },
                            error: function (xhr) {
                                Swal.fire("Error!", xhr.responseJSON.message || "Something went wrong.", "error");
                            }
                        });
                    } else {
                        Swal.fire('Cancelled', 'Your invoice is safe.', 'info');
                    }
                });
            }
            function LedgerconfirmDelete(id) {
                const csrfToken = $('meta[name="csrf-token"]').attr('content');
        
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/ledger/delete/${id}`,
                            type: 'POST',
                            data: {
                                _method: 'DELETE',
                                _token: csrfToken,
                            },
                            success: function (response) {
                                Swal.fire("Deleted!", "The Ledger has been deleted.", "success").then(() => {
                                    location.reload();
                                });
                            },
                            error: function (xhr) {
                                Swal.fire("Error!", xhr.responseJSON.message || "Something went wrong.", "error");
                            }
                        });
                    } else {
                        Swal.fire('Cancelled', 'Your Ledger is safe.', 'info');
                    }
                });
            }
            function openReportEmailModal(reportId) {

                $('#modal_report_id').val(reportId);
                $('#emailModal').modal('show');
                
            }
            function openEmailModal(id)
            {
                  $('#modal_invoice_id').val(id);
                  $('#emailModal').modal('show');
            }
            function openLedgerEmailModal(ledgerId)
            {
                $('#modal_invoice_id').val(ledgerId);
                $('#LedgeremailModal').modal('show');
            }
            function openInvoiceEmailModal(invoiceId) {
                $('#modal_invoice_id').val(invoiceId);
                $('#emailModal').modal('show');
            }
            function openLedgerViewModal(ledgerId) {
                const csrfToken = $('meta[name="csrf-token"]').attr('content');
                $('#modal_invoice_id').val(ledgerId);

                $.ajax({
                    url: `/ledgers/${ledgerId}`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    success: function (response) {
                        $('#viewLedgerModal .modal-body').html(`
                            <div class="px-3 pt-2 pb-1">
                                <h5 class="mb-4 border-bottom pb-2 text-primary">
                                    <i class="fas fa-book-open me-1"></i>Ledger Information
                                </h5>

                                <div class="row mb-3">
                                    <div class="col-md-6 mb-2">
                                        <label class="fw-semibold">Party Name:</label>
                                        <div class="text-muted">${response.party_name || '-'}</div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="fw-semibold">Account Type:</label>
                                        <div class="text-muted">${response.account_type || '-'}</div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6 mb-2">
                                        <label class="fw-semibold">Transaction Date:</label>
                                        <div class="text-muted">${response.transaction_date || '-'}</div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="fw-semibold">Reference No:</label>
                                        <div class="text-muted">${response.reference_no || '-'}</div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4 mb-2">
                                        <label class="fw-semibold">Opening Balance:</label>
                                        <div class="text-success">₹ ${response.opening_balance || '0.00'}</div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="fw-semibold">Transaction Amount:</label>
                                        <div class="text-warning">₹ ${response.transaction_amount || '0.00'}</div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="fw-semibold">Closing Balance:</label>
                                        <div class="text-danger">₹ ${response.closing_balance || '0.00'}</div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-semibold">Notes:</label>
                                    <div class="text-muted">${response.notes || 'No notes available.'}</div>
                                </div>
                            </div>
                        `);
                        $('#viewLedgerModal').modal('show');
                    },
                    error: function () {
                        Swal.fire("Error", "Failed to load ledger details.", "error");
                    }
                });
            }

            function openReportViewModal(reportId) {
                $('#modal_report_id').val(reportId);
        
                const csrfToken = $('meta[name="csrf-token"]').attr('content');
        
                $.ajax({
                    url: `reports/${reportId}`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    success: function (response) {
                        $('#viewReportModal .modal-body').html(`
                            <div class="modal-body px-4 py-3">
                                <h5 class="mb-3 border-bottom pb-2">Report Details</h5>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Report Title:</strong>
                                        <p class="mb-1 text-muted">${response.title}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Report No:</strong>
                                        <p class="mb-1 text-muted">${response.reportno}</p>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Client Name:</strong>
                                        <p class="mb-1 text-muted">${response.clientname}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Client Address:</strong>
                                        <p class="mb-1 text-muted">${response.clientaddress}</p>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Job Name:</strong>
                                        <p class="mb-1 text-muted">${response.jobname}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Job No:</strong>
                                        <p class="mb-1 text-muted">${response.jobno}</p>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Date of Report:</strong>
                                        <p class="mb-1 text-muted">${response.date_of_rt}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Type:</strong>
                                        <p class="mb-1 text-muted">${response.type}</p>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Reported By:</strong>
                                        <p class="mb-1 text-muted">${response.reported_by}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Status:</strong>
                                        <p class="mb-1">
                                            <span class="badge bg-${response.status === 'Approved' ? 'success' : 'warning'}">${response.status}</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <strong>Description:</strong>
                                    <p class="text-muted">${response.description}</p>
                                </div>
                            </div>
                        `);

                        $('#viewReportModal').modal('show');
                    },
                    error: function () {
                        Swal.fire("Error", "Failed to load report.", "error");
                    }
                });
        
                $('#viewReportModal').modal('show');
            }
        
            function openInvoiceViewModal(invoiceId) {
                $('#modal_invoice_id').val(invoiceId);
                const csrfToken = $('meta[name="csrf-token"]').attr('content');
        
                $.ajax({
                    url: `invoice/${invoiceId}`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    success: function (response) {
                        $('#viewInvoiceModal .modal-body').html(`
                            <div class="container-fluid px-4 py-3">
                                <h4 class="mb-4 border-bottom pb-2">Invoice Details</h4>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Invoice No:</strong>
                                        <p class="text-muted mb-0">${response.invoice_no}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Invoice Title:</strong>
                                        <p class="text-muted mb-0">${response.title}</p>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Invoice Date:</strong>
                                        <p class="text-muted mb-0">${response.invoice_date}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Client Details:</strong>
                                        <p class="text-muted mb-0">${response.client_details}</p>
                                    </div>
                                </div>

                                <h5 class="mt-4 mb-3 border-bottom pb-2">Financial Summary</h5>
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <strong>Subtotal:</strong>
                                        <p class="text-muted mb-0">₹${response.total_before_tax}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>CGST:</strong>
                                        <p class="text-muted mb-0">₹${response.cgst}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>SGST:</strong>
                                        <p class="text-muted mb-0">₹${response.sgst}</p>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Total After Tax:</strong>
                                        <p class="text-muted mb-0 fw-bold fs-5">₹${response.total_after_tax}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Amount in Words:</strong>
                                        <p class="text-muted mb-0 fst-italic">${response.amount_in_words}</p>
                                    </div>
                                </div>

                                <h5 class="mt-4 mb-3 border-bottom pb-2">Bank Details</h5>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Bank Name:</strong>
                                        <p class="text-muted mb-0">${response.bank_name}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Account No:</strong>
                                        <p class="text-muted mb-0">${response.account_no}</p>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>IFSC Code:</strong>
                                        <p class="text-muted mb-0">${response.ifsc_code}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>GST No:</strong>
                                        <p class="text-muted mb-0">${response.gst_no}</p>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <strong>Bank Address:</strong>
                                    <p class="text-muted mb-0">${response.bank_address}</p>
                                </div>

                                <h5 class="mt-4 mb-3 border-bottom pb-2">Miscellaneous</h5>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Generated By:</strong>
                                        <p class="text-muted mb-0">${response.generated_by}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Status:</strong>
                                        <p class="mb-0">
                                            <span class="badge bg-${response.status === 'Completed' ? 'success' : 'warning'}">
                                                ${response.status}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        $('#viewInvoiceModal').modal('show');
                    },
                    error: function () {
                        Swal.fire("Error", "Failed to load report.", "error");
                    }
                });
        
                $('#viewInvoiceModal').modal('show');
            }
        
            function openPrintModal(reportId) {
                $('#modal_report_id').val(reportId);
                $('#printPdfModal').modal('show');
            }
        
            function CalculateTotal()
            {
                let totalbeforetax = 0;
               $('.item-row').each(function(){
                let qty = parseFloat($(this).find('.item_qty').val()) || 0;
                let rate = parseFloat($(this).find('.item_rate').val()) || 0;
                let amount = qty * rate;
                $(this).find('.item_amount').val(amount.toFixed(2));
                totalbeforetax += amount;

            })
                let sgst = totalbeforetax * 0.09;
                let cgst = totalbeforetax * 0.09;
                let totalWithGst = totalbeforetax  + sgst + cgst;
                $('#subtotal').val(totalbeforetax.toFixed(2));
                $('#sgst').val(sgst.toFixed(2));
                $('#cgst').val(cgst.toFixed(2));
                $('#grand_total').val(totalWithGst.toFixed(2));
                let amountInWords = numberToWords(Math.floor(totalWithGst));
                $('#amount_in_words').val(amountInWords);
            }
            function printSelectedContent() {
                const selectedItem = $('input[name="printItem"]:checked');
        
                if (selectedItem.length === 0) {
                    Swal.fire('No Item Selected', 'Please select an item to print.', 'warning');
                    return;
                }
        
                const itemName = selectedItem.val();
        
                const content = `
                    <div style="padding: 30px; font-family: Arial;">
                        <h2 style="text-align: center;">${itemName}</h2>
                        <p>This is a sample print preview of <strong>${itemName}</strong>.</p>
                        <p><em>Date:</em> ${new Date().toLocaleDateString()}</p>
                        <hr>
                        <p>This section will contain the detailed layout of the report or invoice.</p>
                    </div>
                `;
        
                const printWindow = window.open('', '', 'width=900,height=650');
                printWindow.document.write('<html><head><title>Print Preview</title>');
                printWindow.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">');
                printWindow.document.write('</head><body>');
                printWindow.document.write(content);
                printWindow.document.write('</body></html>');
                printWindow.document.close();
                printWindow.print();
            }
        
            function numberToWords(num) {
            const ones = ["", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine",
                        "Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen",
                        "Seventeen", "Eighteen", "Nineteen"];
            const tens = ["", "", "Twenty", "Thirty", "Forty", "Fifty", "Sixty", "Seventy", "Eighty", "Ninety"];

            function convertSegment(n) {
                let word = "";
                if (n > 19) {
                    word += tens[Math.floor(n / 10)] + (n % 10 ? " " + ones[n % 10] : "");
                } else {
                    word += ones[n];
                }
                return word;
            }

            function segment(num) {
                let output = "";

                const crore = Math.floor(num / 10000000);
                const lakh = Math.floor((num % 10000000) / 100000);
                const thousand = Math.floor((num % 100000) / 1000);
                const hundred = Math.floor((num % 1000) / 100);
                const rest = num % 100;

                if (crore) output += convertSegment(crore) + " Crore ";
                if (lakh) output += convertSegment(lakh) + " Lakh ";
                if (thousand) output += convertSegment(thousand) + " Thousand ";
                if (hundred) output += ones[hundred] + " Hundred ";
                if (rest) output += (output ? "and " : "") + convertSegment(rest);

                return output.trim();
            }

            if (num === 0) return "Zero Rupees Only";

            return segment(num) + " Rupees Only";
        }

            // ✅ EMAIL FORM SUBMISSION — DOM ready block
            $(document).ready(function () {
                $('#emailForm').on('submit', function (e) {
                    e.preventDefault();
        
                    const formData = new FormData(this);
        
                    $.ajax({
                        url: "{{ route('send.report.email') }}",
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        },
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            Swal.fire('Success!', response.message || 'Email sent successfully.', 'success');
                            $('#emailModal').modal('hide');
                        },
                        error: function () {
                            Swal.fire('Error!', 'Something went wrong while sending the email.', 'error');
                        }
                    });
                });
            });
        </script>
        
        
    </body>

    
</html>
