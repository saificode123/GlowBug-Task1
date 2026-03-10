<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // READ: Show the table of all students
    public function index()
    {
        // Professional Standard: Always use pagination, never all()
        $students = Student::latest()->paginate(10); 
        return view('students.index', compact('students'));
    }

    // CREATE: Show the form to add a new student
    public function create()
    {
        return view('students.create');
    }

    // STORE: Validate and save the new student data from the form
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|string|max:20',
            'degree' => 'required|string',
            'university' => 'required|string|max:255',
            'is_graduated' => 'required|boolean',
            'graduation_year' => 'nullable|integer',
            'had_internship' => 'required|boolean',
        ]);

        Student::create($validated);

        return redirect()->route('dashboard');
    }

    // VIEW: Show a single student's details
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // EDIT: Show the update form
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // UPDATE: Save the edited data
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id, // Allow same email for this user
            'phone' => 'required|string|max:20',
            'degree' => 'required|string',
            'university' => 'required|string|max:255',
            'is_graduated' => 'required|boolean',
            'graduation_year' => 'nullable|integer',
            'had_internship' => 'required|boolean',
        ]);

        $student->update($validated);
        return redirect()->route('students.index');
    }

    // DELETE: Remove the student from the database
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index');
    }
}