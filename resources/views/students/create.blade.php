@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Add Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter full name" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Enter email address" required>
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input type="number" name="age" id="age" class="form-control" placeholder="Enter age" required>
        </div>

        <div class="mb-3">
            <label for="course" class="form-label">Course</label>
            <input type="text" name="course" id="course" class="form-control" placeholder="Enter course (e.g. BSIT)">
        </div>

        <div class="mb-3">
            <label for="year" class="form-label">Year</label>
            <input type="text" name="year" id="year" class="form-control" placeholder="Enter year (e.g. 1st Year)">
        </div>

        <button type="submit" class="btn btn-success">💾 Save</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">↩ Cancel</a>
    </form>
</div>
@endsection
