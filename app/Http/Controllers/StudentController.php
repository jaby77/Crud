<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Display all students (with search)
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = Student::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('age', 'like', "%{$search}%")
                      ->orWhere('course', 'like', "%{$search}%")
                      ->orWhere('year', 'like', "%{$search}%");
            })
            ->orderBy('id', 'asc')
            ->get();

        return view('students.index', compact('students'));
    }

    // Show the form to create a new student
    public function create()
    {
        return view('students.create');
    }

    // Store a new student
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|string|email|unique:students',
            'age'    => 'required|integer|min:1',
            'course' => 'nullable|string|max:255',
            'year'   => 'nullable|string|max:255',
        ]);

        Student::create($request->only(['name', 'email', 'age', 'course', 'year']));

        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

    // Show a single student
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // Show the edit form
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Update an existing student
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|string|email|unique:students,email,' . $student->id,
            'age'    => 'required|integer|min:1',
            'course' => 'nullable|string|max:255',
            'year'   => 'nullable|string|max:255',
        ]);

        $student->update($request->only(['name', 'email', 'age', 'course', 'year']));

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    // Delete a student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
