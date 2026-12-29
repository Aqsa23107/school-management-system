<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admission Form — {{ $student->admission_number }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #212529; margin: 0; padding: 20px; font-size: 13px; background: #f5f7f6; }
        .sheet { max-width: 780px; margin: 0 auto; background: #ffffff; border: 2px solid #198754; padding: 28px 34px; }
        .header { border-bottom: 2px solid #198754; padding-bottom: 14px; margin-bottom: 20px; display: table; width: 100%; }
        .logo-cell { display: table-cell; width: 70px; vertical-align: middle; }
        .logo-box { width: 56px; height: 56px; background: #198754; color: #ffffff; text-align: center; line-height: 56px; font-size: 22px; font-weight: bold; border-radius: 10px; }
        .title-cell { display: table-cell; vertical-align: middle; padding-left: 12px; }
        .school-name { font-size: 22px; font-weight: bold; color: #198754; margin: 0; }
        .school-sub { font-size: 11px; color: #555; margin: 2px 0 0; }
        .form-badge { display: inline-block; background: #e8f5e9; color: #146c43; border: 1px solid #198754; padding: 4px 12px; font-weight: bold; font-size: 12px; border-radius: 4px; margin-top: 6px; }
        .section-title { background: #198754; color: #ffffff; padding: 6px 10px; font-size: 12px; font-weight: bold; margin: 18px 0 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.info td { border: 1px solid #d7e2dc; padding: 7px 10px; vertical-align: top; }
        table.info td.label { width: 24%; background: #f5f7f6; font-weight: bold; color: #212529; }
        .signatures { width: 100%; border-collapse: collapse; margin-top: 48px; }
        .signatures td { width: 50%; text-align: center; padding: 10px 24px; }
        .sig-line { border-top: 1px solid #212529; padding-top: 6px; font-weight: bold; font-size: 12px; }
        .no-print { text-align: center; margin-bottom: 16px; }
        .btn { display: inline-block; padding: 8px 18px; background: #198754; color: #fff; text-decoration: none; border-radius: 6px; border: none; cursor: pointer; font-size: 13px; margin: 0 4px; }
        .btn-dark { background: #212529; }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { border: 1px solid #198754; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    @if(empty($isPdf))
        <div class="no-print">
            <button onclick="window.print()" class="btn">Print Admission Form</button>
            <a href="{{ route('students.admission-pdf', $student) }}" class="btn btn-dark">Download PDF</a>
            <a href="{{ route('students.show', $student) }}" class="btn" style="background:#6c757d;">Back</a>
        </div>
    @endif

    <div class="sheet">
        <div class="header">
            <div class="logo-cell">
                <div class="logo-box">GS</div>
            </div>
            <div class="title-cell">
                <h1 class="school-name">Greenwood International School</h1>
                <p class="school-sub">Main Campus, Greenwood Road &bull; Phone: +92 300 1112233 &bull; admin@school.com</p>
                <span class="form-badge">OFFICIAL STUDENT ADMISSION FORM</span>
            </div>
        </div>

        <table class="info">
            <tr>
                <td class="label">Admission Number</td>
                <td><strong>{{ $student->admission_number }}</strong></td>
                <td class="label">Admission Date</td>
                <td>{{ $student->admission_date->format('d M Y') }}</td>
            </tr>
            <tr>
                <td class="label">Academic Status</td>
                <td>{{ $student->status }}</td>
                <td class="label">Session</td>
                <td>{{ $student->schoolClass?->academic_year ?? '2026-2027' }}</td>
            </tr>
        </table>

        <div class="section-title">1. Student Information</div>
        <table class="info">
            <tr>
                <td class="label">Full Name</td>
                <td>{{ $student->student_name }}</td>
                <td class="label">Gender</td>
                <td>{{ $student->gender }}</td>
            </tr>
            <tr>
                <td class="label">Date of Birth</td>
                <td>{{ $student->date_of_birth->format('d M Y') }}</td>
                <td class="label">Student Email</td>
                <td>{{ $student->student_email ?: 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Contact Number</td>
                <td>{{ $student->contact_number ?: 'N/A' }}</td>
                <td class="label">Previous School</td>
                <td>{{ $student->previous_school ?: 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Address</td>
                <td colspan="3">{{ $student->address }}</td>
            </tr>
        </table>

        <div class="section-title">2. Guardian Information</div>
        <table class="info">
            <tr>
                <td class="label">Father / Guardian Name</td>
                <td>{{ $student->father_name }}</td>
                <td class="label">Guardian Contact</td>
                <td>{{ $student->guardian_contact }}</td>
            </tr>
        </table>

        <div class="section-title">3. Class &amp; Admission Details</div>
        <table class="info">
            <tr>
                <td class="label">Admitted Class</td>
                <td>{{ $student->schoolClass?->class_name ?? 'Unassigned' }}</td>
                <td class="label">Section</td>
                <td>{{ $student->section ?: ($student->schoolClass?->section ?? 'N/A') }}</td>
            </tr>
            <tr>
                <td class="label">Class Teacher</td>
                <td>{{ $student->schoolClass?->teacher?->full_name ?? 'N/A' }}</td>
                <td class="label">Monthly Tuition Fee</td>
                <td>Rs. {{ number_format((float) ($student->schoolClass?->monthly_fee ?? 0), 2) }}</td>
            </tr>
            <tr>
                <td class="label">Previous Class</td>
                <td colspan="3">{{ $student->previous_class ?: 'N/A' }}</td>
            </tr>
        </table>

        <table class="signatures">
            <tr>
                <td>
                    <div class="sig-line">Parent / Guardian Signature</div>
                </td>
                <td>
                    <div class="sig-line">School Administration / Principal</div>
                </td>
            </tr>
        </table>

        <p style="font-size: 10px; color: #6c757d; text-align: center; margin-top: 28px;">
            Generated on {{ date('d M Y, h:i A') }} &bull; Greenwood International School Management System
        </p>
    </div>
</body>
</html>
