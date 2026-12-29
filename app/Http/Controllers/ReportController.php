<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->buildReportData($request);
        $data['classes'] = SchoolClass::orderBy('sort_order')->orderBy('class_name')->get();
        $data['months'] = Fee::select('fee_month')->distinct()->orderBy('fee_month')->pluck('fee_month');

        return view('reports.index', $data);
    }

    public function print(Request $request)
    {
        $data = $this->buildReportData($request);
        $data['isPdf'] = false;

        return view('reports.print', $data);
    }

    public function pdf(Request $request)
    {
        $data = $this->buildReportData($request);
        $data['isPdf'] = true;

        $pdf = Pdf::loadView('reports.print', $data)->setPaper('a4', 'landscape');

        return $pdf->download('report-' . $data['type'] . '-' . date('Y-m-d') . '.pdf');
    }

    private function buildReportData(Request $request): array
    {
        $type = $request->get('type', 'students');
        $classId = $request->get('class_id');
        $status = $request->get('status');
        $feeMonth = $request->get('fee_month');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $title = 'Total Students Report';
        $rows = collect();
        $summary = [];

        switch ($type) {
            case 'active_students':
                $title = 'Active Students Report';
                $q = Student::with('schoolClass')->where('status', 'Active');
                if ($classId) {
                    $q->where('class_id', $classId);
                }
                if ($dateFrom) {
                    $q->whereDate('admission_date', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $q->whereDate('admission_date', '<=', $dateTo);
                }
                $rows = $q->orderBy('student_name')->get();
                $summary = ['Total Active Students' => $rows->count()];
                break;

            case 'passed_out':
                $title = 'Passed-Out Students Report';
                $q = Student::with('schoolClass')->where('status', 'Passed Out');
                if ($classId) {
                    $q->where('class_id', $classId);
                }
                $rows = $q->orderBy('student_name')->get();
                $summary = ['Total Passed-Out Students' => $rows->count()];
                break;

            case 'teachers':
                $title = 'Teachers Report';
                $q = Teacher::withCount('classes');
                if ($status) {
                    $q->where('status', $status);
                }
                if ($dateFrom) {
                    $q->whereDate('joining_date', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $q->whereDate('joining_date', '<=', $dateTo);
                }
                $rows = $q->orderBy('full_name')->get();
                $summary = [
                    'Total Teachers' => $rows->count(),
                    'Total Monthly Salaries' => 'Rs. ' . number_format((float) $rows->sum('salary'), 2),
                ];
                break;

            case 'class_wise':
                $title = 'Class-wise Students Report';
                $q = SchoolClass::with('teacher')->withCount([
                    'students',
                    'students as active_students_count' => fn ($sq) => $sq->where('status', 'Active'),
                    'students as passed_out_count' => fn ($sq) => $sq->where('status', 'Passed Out'),
                ]);
                if ($classId) {
                    $q->where('id', $classId);
                }
                $rows = $q->orderBy('sort_order')->orderBy('class_name')->get();
                $summary = [
                    'Total Classes' => $rows->count(),
                    'Total Students' => $rows->sum('students_count'),
                ];
                break;

            case 'monthly_fees':
                $title = 'Monthly Fee Collection Report';
                $q = Fee::with(['student', 'schoolClass']);
                if ($classId) {
                    $q->where('class_id', $classId);
                }
                if ($feeMonth) {
                    $q->where('fee_month', $feeMonth);
                }
                if ($status) {
                    $q->where('payment_status', $status);
                }
                if ($dateFrom) {
                    $q->whereDate('payment_date', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $q->whereDate('payment_date', '<=', $dateTo);
                }
                $rows = $q->latest()->get();
                $summary = [
                    'Records' => $rows->count(),
                    'Total Collected' => 'Rs. ' . number_format((float) $rows->sum('paid_amount'), 2),
                    'Total Remaining' => 'Rs. ' . number_format((float) $rows->sum('remaining_amount'), 2),
                ];
                break;

            case 'pending_fees':
                $title = 'Pending Fee Report';
                $q = Fee::with(['student', 'schoolClass'])->whereIn('payment_status', ['Unpaid', 'Partial']);
                if ($classId) {
                    $q->where('class_id', $classId);
                }
                if ($feeMonth) {
                    $q->where('fee_month', $feeMonth);
                }
                $rows = $q->latest()->get();
                $summary = [
                    'Pending Records' => $rows->count(),
                    'Total Pending Balance' => 'Rs. ' . number_format((float) $rows->sum('remaining_amount'), 2),
                ];
                break;

            default:
                $type = 'students';
                $title = 'Total Students Report';
                $q = Student::with('schoolClass');
                if ($classId) {
                    $q->where('class_id', $classId);
                }
                if ($status) {
                    $q->where('status', $status);
                }
                if ($dateFrom) {
                    $q->whereDate('admission_date', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $q->whereDate('admission_date', '<=', $dateTo);
                }
                $rows = $q->orderBy('student_name')->get();
                $summary = [
                    'Total Students' => $rows->count(),
                    'Active' => $rows->where('status', 'Active')->count(),
                    'Passed Out' => $rows->where('status', 'Passed Out')->count(),
                ];
                break;
        }

        return compact('type', 'title', 'rows', 'summary', 'classId', 'status', 'feeMonth', 'dateFrom', 'dateTo');
    }
}
