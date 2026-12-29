<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fee Receipt — {{ $fee->receipt_number }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #212529; margin: 0; padding: 20px; font-size: 13px; background: #f5f7f6; }
        .receipt { max-width: 720px; margin: 0 auto; background: #ffffff; border: 2px solid #198754; padding: 28px 32px; }
        .header { display: table; width: 100%; border-bottom: 2px solid #198754; padding-bottom: 14px; margin-bottom: 20px; }
        .logo-cell { display: table-cell; width: 65px; vertical-align: middle; }
        .logo-box { width: 52px; height: 52px; background: #198754; color: #fff; text-align: center; line-height: 52px; font-size: 20px; font-weight: bold; border-radius: 10px; }
        .title-cell { display: table-cell; vertical-align: middle; padding-left: 12px; }
        .school-name { font-size: 20px; font-weight: bold; color: #198754; margin: 0; }
        .badge { display: inline-block; background: #e8f5e9; color: #146c43; border: 1px solid #198754; padding: 3px 10px; font-size: 11px; font-weight: bold; border-radius: 4px; margin-top: 4px; }
        table.meta, table.amounts { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        table.meta td { border: 1px solid #d7e2dc; padding: 7px 10px; }
        table.meta td.lbl { width: 24%; background: #f5f7f6; font-weight: bold; }
        table.amounts th { background: #198754; color: #fff; text-align: left; padding: 8px 10px; }
        table.amounts td { border: 1px solid #d7e2dc; padding: 8px 10px; }
        .text-right { text-align: right; }
        .total-row td { background: #e8f5e9; font-weight: bold; }
        .no-print { text-align: center; margin-bottom: 16px; }
        .btn { display: inline-block; padding: 8px 18px; background: #198754; color: #fff; text-decoration: none; border-radius: 6px; border: none; cursor: pointer; font-size: 13px; margin: 0 4px; }
        .btn-dark { background: #212529; }
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    @if(empty($isPdf))
        <div class="no-print">
            <button onclick="window.print()" class="btn">Print Receipt</button>
            <a href="{{ route('fees.receipt-pdf', $fee) }}" class="btn btn-dark">Download PDF</a>
            <a href="{{ route('fees.show', $fee) }}" class="btn" style="background:#6c757d;">Back</a>
        </div>
    @endif

    <div class="receipt">
        <div class="header">
            <div class="logo-cell"><div class="logo-box">GS</div></div>
            <div class="title-cell">
                <h1 class="school-name">Greenwood International School</h1>
                <div style="font-size: 11px; color: #555;">Main Campus, Greenwood Road &bull; +92 300 1112233</div>
                <span class="badge">OFFICIAL FEE RECEIPT</span>
            </div>
        </div>

        <table class="meta">
            <tr>
                <td class="lbl">Receipt Number</td>
                <td><strong>{{ $fee->receipt_number }}</strong></td>
                <td class="lbl">Payment Date</td>
                <td>{{ $fee->payment_date?->format('d M Y') ?? 'Pending' }}</td>
            </tr>
            <tr>
                <td class="lbl">Student Name</td>
                <td>{{ $fee->student?->student_name ?? 'N/A' }}</td>
                <td class="lbl">Admission No</td>
                <td>{{ $fee->admission_number }}</td>
            </tr>
            <tr>
                <td class="lbl">Class</td>
                <td>{{ $fee->schoolClass?->display_name ?? 'N/A' }}</td>
                <td class="lbl">Fee Month</td>
                <td>{{ $fee->fee_month }} ({{ $fee->academic_year }})</td>
            </tr>
            <tr>
                <td class="lbl">Payment Method</td>
                <td>{{ $fee->payment_method ?: 'N/A' }}</td>
                <td class="lbl">Status</td>
                <td><strong>{{ $fee->payment_status }}</strong></td>
            </tr>
        </table>

        <table class="amounts">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Amount (Rs.)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Monthly Tuition Fee</td>
                    <td class="text-right">{{ number_format((float) $fee->total_fee, 2) }}</td>
                </tr>
                <tr>
                    <td>Late Fee</td>
                    <td class="text-right">+ {{ number_format((float) $fee->late_fee, 2) }}</td>
                </tr>
                <tr>
                    <td>Discount</td>
                    <td class="text-right">- {{ number_format((float) $fee->discount, 2) }}</td>
                </tr>
                <tr>
                    <td><strong>Paid Amount</strong></td>
                    <td class="text-right" style="color:#198754;"><strong>{{ number_format((float) $fee->paid_amount, 2) }}</strong></td>
                </tr>
                <tr class="total-row">
                    <td>Remaining Balance</td>
                    <td class="text-right">{{ number_format((float) $fee->remaining_amount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top: 40px; display: table; width: 100%;">
            <div style="display: table-cell; width: 50%; font-size: 11px; color: #555;">
                Thank you for your timely fee payment.<br>
                Printed: {{ date('d M Y, h:i A') }}
            </div>
            <div style="display: table-cell; width: 50%; text-align: center;">
                <div style="border-top: 1px solid #212529; padding-top: 6px; margin-left: 40px; font-weight: bold; font-size: 12px;">
                    Accounts Officer / Authorized Signature
                </div>
            </div>
        </div>
    </div>
</body>
</html>
