<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Invoice is Ready</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f8;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #2c3e50;
        }
        .content {
            padding: 25px 0;
            font-size: 15px;
            line-height: 1.7;
        }
        .content p {
            margin: 15px 0;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            margin-top: 20px;
            background-color: #1b7ee1;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
        }
        .button:hover {
            background-color: #1a252f;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #888;
            border-top: 1px solid #e0e0e0;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Invoice Notification</h1>
        </div>
        <div class="content">
            <p>Dear {{ $data['name'] }},</p>

            <p>We hope this message finds you well. Please find attached your invoice for the recent services provided.</p>

            <p>{{ $data['content'] }}</p>

            <a href="https://example.com/invoices/INV-2025-03-001.pdf" class="">Download Invoice</a>

            <p>Should you have any queries regarding this invoice, feel free to contact us. We’re here to assist you.</p>

            <p>Best regards,<br><strong>InnovaCraft Pvt Ltd</strong></p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} InnovaCraft Pvt Ltd. All rights reserved.
        </div>
    </div>
</body>
</html>
