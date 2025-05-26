<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ledger Summary</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            background-color: #fff;
            color: #333;
            font-size: 12px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header img {
            width: 120px;
        }

        .header .ledger-title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #4dbfba;
            margin: 0;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #4dbfba;
            margin-top: 30px;
            margin-bottom: 10px;
            border-bottom: 1px solid #4dbfba;
            padding-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 11px;
        }

        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #f9f9f9;
            color: #333;
        }

        td {
            color: #555;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 10px;
            color: #777;
        }

        .footer p {
            margin: 0;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="container d-flex justify-content-center align-items-center">
            <!-- Logo Text -->
            <a class="navbar-brand fw-bold fs-3 text-primary" href="#" style="letter-spacing: 1px;">
                <span style="color: #0d6efd;font-size: 24px !important;font-weight:bold;">Biz</span><span style="color: #000;font-size: 24px !important;font-weight:bold;">Reports</span>
            </a>
        </div>
        <div class="ledger-title">Ledger Summary</div>
    </div>

    <!-- Ledger Details -->
    <div class="section-title">Ledger Details</div>
    <table>
        <tbody>
            <tr>
                <th>Party Name</th>
                <td>{{ $ledger->party_name }}</td>
            </tr>
            <tr>
                <th>Account Type</th>
                <td>{{ $ledger->account_type }}</td>
            </tr>
            <tr>
                <th>Transaction Date</th>
                <td>{{ \Carbon\Carbon::parse($ledger->transaction_date)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Reference No</th>
                <td>{{ $ledger->reference_no }}</td>
            </tr>
            <tr>
                <th>Opening Balance</th>
                <td>{{ number_format($ledger->opening_balance, 2) }}</td>
            </tr>
            <tr>
                <th>Transaction Amount</th>
                <td>{{ number_format($ledger->transaction_amount, 2) }}</td>
            </tr>
            <tr>
                <th>Closing Balance</th>
                <td>{{ number_format($ledger->closing_balance, 2) }}</td>
            </tr>
            <tr>
                <th>Notes</th>
                <td>{{ $ledger->notes ?? 'N/A' }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; {{ date('Y') }} Your Company Name. All Rights Reserved. | Contact us: support@yourcompany.com</p>
    </div>

</body>
</html>
