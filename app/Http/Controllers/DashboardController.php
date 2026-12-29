<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_students' => Student::count(),
            'active_students' => Student::where('status', 'Active')->count(),
            'total_teachers' => Teacher::count(),
            'total_classes' => SchoolClass::count(),
            'total_users' => User::count(),
            'total_fees_collected' => (float) Fee::sum('paid_amount'),
            'pending_fees' => (float) Fee::sum('remaining_amount'),
        ];

        $recentAdmissions = Student::with('schoolClass')
            ->latest('admission_date')
            ->latest('id')
            ->take(5)
            ->get();

        $recentPayments = FeePayment::with(['fee.student'])
            ->latest('payment_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'recentAdmissions',
            'recentPayments'
        ));
    }
}
