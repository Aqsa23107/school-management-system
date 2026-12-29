<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('schoolClass');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('admission_number', 'like', "%{$search}%")
                  ->orWhere('father_name', 'like', "%{$search}%")
                  ->orWhere('guardian_contact', 'like', "%{$search}%");
            });
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->latest()->paginate(10)->withQueryString();
        $classes = SchoolClass::orderBy('sort_order')->orderBy('class_name')->get();

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = SchoolClass::where('status', 'Active')
            ->orderBy('sort_order')
            ->orderBy('class_name')
            ->get();

        $nextAdmissionNumber = Student::generateAdmissionNumber();

        return view('students.create', compact('classes', 'nextAdmissionNumber'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::in(['Male', 'Female', 'Other'])],
            'date_of_birth' => ['required', 'date'],
            'student_email' => ['nullable', 'email', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'guardian_contact' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'admission_date' => ['required', 'date'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'section' => ['nullable', 'string', 'max:50'],
            'previous_school' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['Active', 'Inactive', 'Passed Out'])],
        ]);

        $data['admission_number'] = Student::generateAdmissionNumber();

        if (!empty($data['class_id']) && empty($data['section'])) {
            $class = SchoolClass::find($data['class_id']);
            $data['section'] = $class?->section;
        }

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('students', 'public');
        }

        $student = Student::create($data);

        return redirect()->route('students.show', $student)
            ->with('success', 'Student admitted successfully! Admission No: ' . $student->admission_number);
    }

    public function show(Student $student)
    {
        $student->load(['schoolClass.teacher', 'fees' => fn ($q) => $q->latest()]);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::orderBy('sort_order')->orderBy('class_name')->get();

        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::in(['Male', 'Female', 'Other'])],
            'date_of_birth' => ['required', 'date'],
            'student_email' => ['nullable', 'email', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'guardian_contact' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'admission_date' => ['required', 'date'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'section' => ['nullable', 'string', 'max:50'],
            'previous_school' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['Active', 'Inactive', 'Passed Out'])],
        ]);

        // Preserve previous class if student moved classes
        if (isset($data['class_id']) && $data['class_id'] != $student->class_id && $student->schoolClass) {
            $data['previous_class'] = $student->schoolClass->class_name . ' - ' . $student->schoolClass->section;
        }

        if ($request->hasFile('profile_picture')) {
            if ($student->profile_picture) {
                Storage::disk('public')->delete($student->profile_picture);
            }
            $data['profile_picture'] = $request->file('profile_picture')->store('students', 'public');
        }

        $student->update($data);

        return redirect()->route('students.show', $student)
            ->with('success', 'Student record updated successfully.');
    }

    public function destroy(Student $student)
    {
        if ($student->profile_picture) {
            Storage::disk('public')->delete($student->profile_picture);
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    public function admissionForm(Student $student)
    {
        $student->load('schoolClass.teacher');

        return view('students.admission-form', ['student' => $student, 'isPdf' => false]);
    }

    public function admissionPdf(Student $student)
    {
        $student->load('schoolClass.teacher');

        $pdf = Pdf::loadView('students.admission-form', [
            'student' => $student,
            'isPdf' => true,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('admission-form-' . $student->admission_number . '.pdf');
    }
}
