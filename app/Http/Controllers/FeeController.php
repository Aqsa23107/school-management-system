<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\SchoolClass;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Fee::with(['student', 'schoolClass']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                  ->orWhere('admission_number', 'like', "%{$search}%")
                  ->orWhereHas('student', fn ($sq) => $sq->where('student_name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('fee_month')) {
            $query->where('fee_month', $request->fee_month);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $summary = [
            'total_collected' => (float) Fee::sum('paid_amount'),
            'total_pending' => (float) Fee::sum('remaining_amount'),
            'paid_count' => Fee::where('payment_status', 'Paid')->count(),
            'partial_count' => Fee::where('payment_status', 'Partial')->count(),
            'unpaid_count' => Fee::where('payment_status', 'Unpaid')->count(),
        ];

        $fees = $query->latest()->paginate(10)->withQueryString();
        $classes = SchoolClass::orderBy('sort_order')->orderBy('class_name')->get();
        $months = Fee::select('fee_month')->distinct()->orderBy('fee_month')->pluck('fee_month');

        return view('fees.index', compact('fees', 'classes', 'months', 'summary'));
    }

    public function create()
    {
        $students = Student::with('schoolClass')
            ->where('status', 'Active')
            ->orderBy('student_name')
            ->get();
        $classes = SchoolClass::orderBy('sort_order')->orderBy('class_name')->get();

        return view('fees.create', compact('students', 'classes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'fee_month' => ['required', 'string', 'max:50'],
            'academic_year' => ['required', 'string', 'max:30'],
            'total_fee' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'late_fee' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'payment_method' => ['nullable', Rule::in(['Cash', 'Bank Transfer', 'Online'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $student = Student::findOrFail($data['student_id']);

        $fee = new Fee([
            'receipt_number' => Fee::generateReceiptNumber(),
            'student_id' => $student->id,
            'admission_number' => $student->admission_number,
            'class_id' => $student->class_id,
            'fee_month' => $data['fee_month'],
            'academic_year' => $data['academic_year'],
            'total_fee' => $data['total_fee'],
            'discount' => $data['discount'] ?? 0,
            'late_fee' => $data['late_fee'] ?? 0,
            'paid_amount' => $data['paid_amount'] ?? 0,
            'payment_date' => $data['payment_date'] ?? null,
            'payment_method' => $data['payment_method'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        $fee->recalculateBalance();
        $fee->save();

        if ((float) $fee->paid_amount > 0) {
            FeePayment::create([
                'fee_id' => $fee->id,
                'receipt_number' => $fee->receipt_number . '-P1',
                'amount' => $fee->paid_amount,
                'payment_date' => $fee->payment_date ?? now()->toDateString(),
                'payment_method' => $fee->payment_method ?? 'Cash',
                'notes' => $fee->notes ?? 'Initial fee payment',
                'recorded_by' => auth()->id(),
            ]);
        }

        return redirect()->route('fees.show', $fee)
            ->with('success', 'Fee record created successfully! Receipt: ' . $fee->receipt_number);
    }

    public function generateMonthly(Request $request)
    {
        $data = $request->validate([
            'fee_month' => ['required', 'string', 'max:50'],
            'academic_year' => ['required', 'string', 'max:30'],
            'class_id' => ['nullable', 'exists:classes,id'],
        ]);

        $query = Student::with('schoolClass')->where('status', 'Active')->whereNotNull('class_id');
        if (!empty($data['class_id'])) {
            $query->where('class_id', $data['class_id']);
        }

        $students = $query->get();
        $created = 0;

        foreach ($students as $student) {
            $exists = Fee::where('student_id', $student->id)
                ->where('fee_month', $data['fee_month'])
                ->where('academic_year', $data['academic_year'])
                ->exists();

            if ($exists) {
                continue;
            }

            $fee = new Fee([
                'receipt_number' => Fee::generateReceiptNumber(),
                'student_id' => $student->id,
                'admission_number' => $student->admission_number,
                'class_id' => $student->class_id,
                'fee_month' => $data['fee_month'],
                'academic_year' => $data['academic_year'],
                'total_fee' => $student->schoolClass?->monthly_fee ?? 0,
                'discount' => 0,
                'late_fee' => 0,
                'paid_amount' => 0,
            ]);
            $fee->recalculateBalance();
            $fee->save();
            $created++;
        }

        return redirect()->route('fees.index')
            ->with('success', $created . ' monthly fee record(s) generated for ' . $data['fee_month'] . '.');
    }

    public function show(Fee $fee)
    {
        $fee->load(['student', 'schoolClass', 'payments.recorder']);

        return view('fees.show', compact('fee'));
    }

    public function edit(Fee $fee)
    {
        $students = Student::orderBy('student_name')->get();
        $classes = SchoolClass::orderBy('sort_order')->orderBy('class_name')->get();

        return view('fees.edit', compact('fee', 'students', 'classes'));
    }

    public function update(Request $request, Fee $fee)
    {
        $data = $request->validate([
            'fee_month' => ['required', 'string', 'max:50'],
            'academic_year' => ['required', 'string', 'max:30'],
            'total_fee' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'late_fee' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'payment_method' => ['nullable', Rule::in(['Cash', 'Bank Transfer', 'Online'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $fee->fill([
            'fee_month' => $data['fee_month'],
            'academic_year' => $data['academic_year'],
            'total_fee' => $data['total_fee'],
            'discount' => $data['discount'] ?? 0,
            'late_fee' => $data['late_fee'] ?? 0,
            'paid_amount' => $data['paid_amount'] ?? 0,
            'payment_date' => $data['payment_date'] ?? null,
            'payment_method' => $data['payment_method'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        $fee->recalculateBalance();
        $fee->save();

        return redirect()->route('fees.show', $fee)
            ->with('success', 'Fee record updated successfully.');
    }

    public function addPayment(Request $request, Fee $fee)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', Rule::in(['Cash', 'Bank Transfer', 'Online'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $paymentNumber = $fee->payments()->count() + 1;

        FeePayment::create([
            'fee_id' => $fee->id,
            'receipt_number' => $fee->receipt_number . '-P' . $paymentNumber,
            'amount' => $data['amount'],
            'payment_date' => $data['payment_date'],
            'payment_method' => $data['payment_method'],
            'notes' => $data['notes'] ?? null,
            'recorded_by' => auth()->id(),
        ]);

        $fee->paid_amount = (float) $fee->paid_amount + (float) $data['amount'];
        $fee->payment_date = $data['payment_date'];
        $fee->payment_method = $data['payment_method'];
        $fee->recalculateBalance();
        $fee->save();

        return back()->with('success', 'Payment of Rs. ' . number_format((float) $data['amount'], 2) . ' recorded successfully.');
    }

    public function destroy(Fee $fee)
    {
        $fee->delete();

        return redirect()->route('fees.index')->with('success', 'Fee record deleted successfully.');
    }

    public function receipt(Fee $fee)
    {
        $fee->load(['student', 'schoolClass', 'payments']);

        return view('fees.receipt', ['fee' => $fee, 'isPdf' => false]);
    }

    public function receiptPdf(Fee $fee)
    {
        $fee->load(['student', 'schoolClass', 'payments']);

        $pdf = Pdf::loadView('fees.receipt', [
            'fee' => $fee,
            'isPdf' => true,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('fee-receipt-' . $fee->receipt_number . '.pdf');
    }
}
