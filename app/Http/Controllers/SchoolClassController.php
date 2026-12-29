<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    public function index(Request $request)
    {
        $query = SchoolClass::with('teacher')->withCount('students');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('class_name', 'like', "%{$search}%")
                  ->orWhere('section', 'like', "%{$search}%")
                  ->orWhere('room_number', 'like', "%{$search}%")
                  ->orWhere('academic_year', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        $classes = $query->orderBy('sort_order')->orderBy('class_name')->paginate(10)->withQueryString();
        $academicYears = SchoolClass::select('academic_year')->distinct()->orderByDesc('academic_year')->pluck('academic_year');

        return view('classes.index', compact('classes', 'academicYears'));
    }

    public function create()
    {
        $teachers = Teacher::where('status', 'Active')->orderBy('full_name')->get();

        return view('classes.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'class_name' => ['required', 'string', 'max:100'],
            'section' => ['required', 'string', 'max:50'],
            'academic_year' => ['required', 'string', 'max:30'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'room_number' => ['nullable', 'string', 'max:50'],
            'monthly_fee' => ['required', 'numeric', 'min:0'],
            'class_capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;

        $class = SchoolClass::create($data);

        return redirect()->route('classes.index')
            ->with('success', 'Class "' . $class->display_name . '" created successfully.');
    }

    public function show(SchoolClass $schoolClass)
    {
        $schoolClass->load(['teacher', 'students' => fn ($q) => $q->orderBy('student_name')]);
        $targetClasses = SchoolClass::where('id', '!=', $schoolClass->id)
            ->orderBy('sort_order')
            ->orderBy('class_name')
            ->get();

        return view('classes.show', compact('schoolClass', 'targetClasses'));
    }

    public function edit(SchoolClass $schoolClass)
    {
        $teachers = Teacher::orderBy('full_name')->get();

        return view('classes.edit', compact('schoolClass', 'teachers'));
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $data = $request->validate([
            'class_name' => ['required', 'string', 'max:100'],
            'section' => ['required', 'string', 'max:50'],
            'academic_year' => ['required', 'string', 'max:30'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'room_number' => ['nullable', 'string', 'max:50'],
            'monthly_fee' => ['required', 'numeric', 'min:0'],
            'class_capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;

        $schoolClass->update($data);

        return redirect()->route('classes.index')
            ->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $schoolClass->delete();

        return redirect()->route('classes.index')->with('success', 'Class deleted successfully.');
    }

    public function promote(Request $request, SchoolClass $schoolClass)
    {
        $data = $request->validate([
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['exists:students,id'],
            'action_type' => ['required', Rule::in(['promote', 'pass_out'])],
            'target_class_id' => ['nullable', 'required_if:action_type,promote', 'exists:classes,id'],
        ]);

        $students = Student::whereIn('id', $data['student_ids'])
            ->where('class_id', $schoolClass->id)
            ->get();

        $previousLabel = $schoolClass->class_name . ' - ' . $schoolClass->section . ' (' . $schoolClass->academic_year . ')';

        if ($data['action_type'] === 'pass_out') {
            foreach ($students as $student) {
                $student->update([
                    'previous_class' => $previousLabel,
                    'status' => 'Passed Out',
                ]);
            }

            return back()->with('success', $students->count() . ' student(s) marked as Passed Out. Records have been preserved.');
        }

        $targetClass = SchoolClass::findOrFail($data['target_class_id']);

        foreach ($students as $student) {
            $student->update([
                'previous_class' => $previousLabel,
                'class_id' => $targetClass->id,
                'section' => $targetClass->section,
                'status' => 'Active',
            ]);
        }

        return back()->with('success', $students->count() . ' student(s) promoted to ' . $targetClass->display_name . '.');
    }
}
