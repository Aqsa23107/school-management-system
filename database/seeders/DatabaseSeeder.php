<?php

namespace Database\Seeders;

use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@school.com'],
            [
                'name' => 'School Administrator',
                'role' => 'admin',
                'phone' => '+92 300 1112233',
                'address' => 'Main Campus, Greenwood Road',
                'status' => 'active',
                'password' => Hash::make('admin123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@school.com'],
            [
                'name' => 'Staff Member',
                'role' => 'user',
                'phone' => '+92 301 4445566',
                'address' => 'Block B, Greenwood Campus',
                'status' => 'active',
                'password' => Hash::make('user123'),
            ]
        );

        $teacherData = [
            ['TCH-0001', 'Ahmed Raza', 'Muhammad Raza', 'Male', '1988-03-12', 'ahmed.raza@school.com', '0300-2233441', 'Model Town, Lahore', 'M.Sc Mathematics', 'Mathematics', '8 Years', '2018-08-01', 65000, 'Active'],
            ['TCH-0002', 'Ayesha Siddiqui', 'Tariq Siddiqui', 'Female', '1991-07-24', 'ayesha.s@school.com', '0321-3344552', 'Gulberg III, Lahore', 'M.A English', 'English Literature', '6 Years', '2020-02-15', 58000, 'Active'],
            ['TCH-0003', 'Imran Khalid', 'Khalid Mehmood', 'Male', '1985-11-05', 'imran.k@school.com', '0333-4455663', 'Johar Town, Lahore', 'M.Sc Physics', 'Science & Physics', '10 Years', '2016-09-01', 72000, 'Active'],
            ['TCH-0004', 'Sana Fatima', 'Nadeem Akram', 'Female', '1993-01-19', 'sana.f@school.com', '0345-5566774', 'Faisal Town, Lahore', 'B.Ed / BS CS', 'Computer Science', '4 Years', '2022-04-10', 55000, 'Active'],
            ['TCH-0005', 'Bilal Hassan', 'Hassan Ali', 'Male', '1990-09-28', 'bilal.h@school.com', '0302-6677885', 'DHA Phase 4, Lahore', 'M.A Urdu', 'Urdu & Islamiyat', '5 Years', '2021-01-05', 50000, 'Inactive'],
        ];

        $teachers = [];
        foreach ($teacherData as $row) {
            $teachers[] = Teacher::updateOrCreate(
                ['teacher_id' => $row[0]],
                [
                    'full_name' => $row[1],
                    'father_name' => $row[2],
                    'gender' => $row[3],
                    'date_of_birth' => $row[4],
                    'email' => $row[5],
                    'phone_number' => $row[6],
                    'address' => $row[7],
                    'qualification' => $row[8],
                    'specialization' => $row[9],
                    'experience' => $row[10],
                    'joining_date' => $row[11],
                    'salary' => $row[12],
                    'status' => $row[13],
                ]
            );
        }

        $classData = [
            ['Nursery', 'A', '2026-2027', $teachers[1]->id, 'Room 101', 3000, 30, 1, 'Active'],
            ['Prep', 'A', '2026-2027', $teachers[1]->id, 'Room 102', 3200, 30, 2, 'Active'],
            ['1st', 'A', '2026-2027', $teachers[3]->id, 'Room 103', 3500, 35, 3, 'Active'],
            ['2nd', 'A', '2026-2027', $teachers[3]->id, 'Room 104', 3800, 35, 4, 'Active'],
            ['5th', 'A', '2026-2027', $teachers[0]->id, 'Room 201', 4500, 40, 5, 'Active'],
            ['8th', 'A', '2026-2027', $teachers[2]->id, 'Room 204', 5200, 40, 6, 'Active'],
            ['10th', 'A', '2026-2027', $teachers[2]->id, 'Room 301', 6000, 40, 7, 'Active'],
        ];

        $classes = [];
        foreach ($classData as $row) {
            $classes[] = SchoolClass::updateOrCreate(
                ['class_name' => $row[0], 'section' => $row[1], 'academic_year' => $row[2]],
                [
                    'teacher_id' => $row[3],
                    'room_number' => $row[4],
                    'monthly_fee' => $row[5],
                    'class_capacity' => $row[6],
                    'sort_order' => $row[7],
                    'status' => $row[8],
                ]
            );
        }

        $studentData = [
            ['ADM-2026-0001', 'Ali Hamza', 'Salman Ahmed', 'Male', '2019-05-10', 'ali@student.edu', '0300-1110001', '0300-1110002', 'House 12, Street 4, Model Town', '2026-04-01', $classes[0]->id, null, 'A', 'None', 'Active'],
            ['ADM-2026-0002', 'Zara Noor', 'Kamran Malik', 'Female', '2018-09-14', 'zara@student.edu', '0300-1110003', '0300-1110004', 'Block C, Johar Town', '2026-04-02', $classes[1]->id, 'Nursery', 'A', 'Little Stars School', 'Active'],
            ['ADM-2026-0003', 'Usman Tariq', 'Tariq Mahmood', 'Male', '2017-02-20', 'usman@student.edu', '0300-1110005', '0300-1110006', 'Garden Town, Lahore', '2026-04-03', $classes[2]->id, 'Prep', 'A', 'Bright Future Academy', 'Active'],
            ['ADM-2026-0004', 'Hira Fatima', 'Asif Iqbal', 'Female', '2016-11-08', 'hira@student.edu', '0300-1110007', '0300-1110008', 'Iqbal Town, Lahore', '2026-04-04', $classes[3]->id, '1st', 'A', 'City Public School', 'Active'],
            ['ADM-2026-0005', 'Hamza Riaz', 'Riaz Hussain', 'Male', '2014-06-30', 'hamza@student.edu', '0300-1110009', '0300-1110010', 'Faisal Town, Lahore', '2026-04-05', $classes[4]->id, '4th', 'A', 'Beacon School', 'Active'],
            ['ADM-2026-0006', 'Maryam Khan', 'Faisal Khan', 'Female', '2014-01-12', 'maryam@student.edu', '0300-1110011', '0300-1110012', 'Gulberg II, Lahore', '2026-04-06', $classes[4]->id, '4th', 'A', 'Greenwood Primary', 'Active'],
            ['ADM-2026-0007', 'Saadullah Umar', 'Umar Farooq', 'Male', '2012-08-22', 'saad@student.edu', '0300-1110013', '0300-1110014', 'Wapda Town, Lahore', '2026-04-07', $classes[5]->id, '7th', 'A', 'Al-Noor High', 'Active'],
            ['ADM-2026-0008', 'Amina Bibi', 'Muhammad Sharif', 'Female', '2012-12-03', 'amina@student.edu', '0300-1110015', '0300-1110016', 'Shadman, Lahore', '2026-04-08', $classes[5]->id, '7th', 'A', 'National School', 'Active'],
            ['ADM-2026-0009', 'Danish Ali', 'Zafar Ali', 'Male', '2010-04-17', 'danish@student.edu', '0300-1110017', '0300-1110018', 'DHA Phase 3, Lahore', '2026-04-09', $classes[6]->id, '9th', 'A', 'Pak Grammar', 'Active'],
            ['ADM-2026-0010', 'Sadia Perveen', 'Rashid Ahmed', 'Female', '2009-10-01', 'sadia@student.edu', '0300-1110019', '0300-1110020', 'Valencia Town, Lahore', '2025-04-01', $classes[6]->id, '9th', 'A', 'Greenwood High', 'Passed Out'],
        ];

        $students = [];
        foreach ($studentData as $row) {
            $students[] = Student::updateOrCreate(
                ['admission_number' => $row[0]],
                [
                    'student_name' => $row[1],
                    'father_name' => $row[2],
                    'gender' => $row[3],
                    'date_of_birth' => $row[4],
                    'student_email' => $row[5],
                    'contact_number' => $row[6],
                    'guardian_contact' => $row[7],
                    'address' => $row[8],
                    'admission_date' => $row[9],
                    'class_id' => $row[10],
                    'previous_class' => $row[11],
                    'section' => $row[12],
                    'previous_school' => $row[13],
                    'status' => $row[14],
                ]
            );
        }

        // Sample fees across months for dynamic dashboard charts
        $feeRows = [
            ['RCP-2026-0001', $students[0], 'October 2026', 3000, 0, 0, 3000, '2026-10-05', 'Cash'],
            ['RCP-2026-0002', $students[1], 'October 2026', 3200, 200, 0, 3000, '2026-10-08', 'Bank Transfer'],
            ['RCP-2026-0003', $students[4], 'November 2026', 4500, 0, 0, 4500, '2026-11-04', 'Online'],
            ['RCP-2026-0004', $students[6], 'November 2026', 5200, 0, 200, 3000, '2026-11-12', 'Cash'],
            ['RCP-2026-0005', $students[0], 'December 2026', 3000, 0, 0, 3000, '2026-12-03', 'Cash'],
            ['RCP-2026-0006', $students[2], 'December 2026', 3500, 0, 0, 2000, '2026-12-06', 'Online'],
            ['RCP-2026-0007', $students[3], 'December 2026', 3800, 300, 0, 3500, '2026-12-07', 'Bank Transfer'],
            ['RCP-2026-0008', $students[5], 'December 2026', 4500, 0, 0, 0, null, null],
            ['RCP-2026-0009', $students[7], 'December 2026', 5200, 0, 100, 0, null, null],
            ['RCP-2026-0010', $students[8], 'December 2026', 6000, 500, 0, 5500, '2026-12-10', 'Bank Transfer'],
        ];

        foreach ($feeRows as $item) {
            [$receipt, $student, $month, $total, $discount, $late, $paid, $payDate, $method] = $item;
            $fee = Fee::firstOrNew(['receipt_number' => $receipt]);
            $fee->student_id = $student->id;
            $fee->admission_number = $student->admission_number;
            $fee->class_id = $student->class_id;
            $fee->fee_month = $month;
            $fee->academic_year = '2026-2027';
            $fee->total_fee = $total;
            $fee->discount = $discount;
            $fee->late_fee = $late;
            $fee->paid_amount = $paid;
            $fee->payment_date = $payDate;
            $fee->payment_method = $method;
            $fee->recalculateBalance();
            $fee->save();

            if ($paid > 0 && $payDate && $fee->payments()->count() === 0) {
                FeePayment::create([
                    'fee_id' => $fee->id,
                    'receipt_number' => $receipt . '-P1',
                    'amount' => $paid,
                    'payment_date' => $payDate,
                    'payment_method' => $method ?? 'Cash',
                    'notes' => 'Initial seeded fee payment',
                    'recorded_by' => $admin->id,
                ]);
            }
        }
    }
}
