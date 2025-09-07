@extends('layouts.app')

@section('content')
<div class="container my-5">

    {{-- Header --}}
    <div class="mb-4">
        <h1 class="display-5 fw-bold text-gradient">👨‍🎓 Student Details</h1>
        <p class="text-muted">View complete information of the student.</p>
    </div>

    {{-- Student Card --}}
    <div class="card card-glow shadow-sm">
        <div class="card-header card-header-glow d-flex align-items-center">
            <div class="avatar-placeholder me-3">{{ strtoupper(substr($student->name,0,1)) }}</div>
            <h4 class="mb-0">{{ $student->name }}</h4>
        </div>
        <div class="card-body">
            <p><i class="bi bi-hash"></i> <strong>ID:</strong> <span class="badge badge-glow-id">{{ $student->id }}</span></p>
            <p><i class="bi bi-envelope-fill"></i> <strong>Email:</strong> {{ $student->email }}</p>
            <p><i class="bi bi-person-fill"></i> <strong>Age:</strong> <span class="badge badge-glow-age">{{ $student->age }}</span></p>
            <p><i class="bi bi-book-fill"></i> <strong>Course:</strong> 
                <span class="badge badge-glow-course {{ $student->course ? courseColor($student->course) : 'bg-secondary' }}">
                    {{ $student->course ?? '—' }}
                </span>
            </p>
            <p><i class="bi bi-calendar3"></i> <strong>Year:</strong> 
                <span class="badge badge-glow-year {{ $student->year ? yearColor($student->year) : 'bg-secondary' }}">
                    {{ $student->year ?? '—' }}
                </span>
            </p>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-edit">✏️ Edit</a>
            <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Are you sure you want to delete this student?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-delete">🗑 Delete</button>
            </form>
            <a href="{{ route('students.index') }}" class="btn btn-sm btn-glow">↩ Back</a>
        </div>
    </div>

</div>

{{-- Reuse glow styles from index --}}
<style>
.text-gradient {
    background: linear-gradient(90deg, #ff6a00, #ee0979, #0fffc1);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: gradientAnimation 5s ease infinite;
}
@keyframes gradientAnimation {
    0%,100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}
.card-glow {
    background: linear-gradient(145deg, #121212, #1c1c1c);
    color: #fff;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0,255,255,0.2);
    transition: transform 0.3s, box-shadow 0.3s;
}
.card-glow:hover {
    transform: translateY(-10px) rotateX(2deg) scale(1.02);
    box-shadow: 0 0 30px #0fffc1, 0 0 50px #ee0979;
}
.card-header-glow {
    background: linear-gradient(90deg, #ff6a00, #ee0979, #0fffc1);
    padding: 0.75rem 1rem;
    border-radius: 15px 15px 0 0;
    box-shadow: 0 0 10px #0fffc1 inset;
    color: #fff;
    font-weight: bold;
}
.avatar-placeholder {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #0fffc1;
    color: #000;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: bold;
    font-size: 1.2rem;
    box-shadow: 0 0 20px #0fffc1, 0 0 30px #ee0979;
}
.badge-glow-id { background-color: #0fffc1; color: #000; font-weight: bold; padding: 0.4em 0.6em; border-radius: 10px; }
.badge-glow-age { background-color: #0fffc1; color: #000; font-weight: bold; border-radius: 10px; padding: 0.3em 0.5em; }
.badge-glow-course, .badge-glow-year { font-weight: bold; padding: 0.3em 0.5em; border-radius: 10px; }
.btn-glow, .btn-edit, .btn-delete {
    border-radius: 50px; font-weight: bold; transition: all 0.3s; padding: 0.4rem 1rem;
}
.btn-glow { background: #0fffc1; color: #000; }
.btn-glow:hover { background: #ee0979; color: #fff; box-shadow: 0 0 15px #ee0979, 0 0 25px #0fffc1; }
.btn-edit { background: #ee0979; color: #fff; }
.btn-edit:hover { transform: scale(1.1); }
.btn-delete { background: #ff4500; color: #fff; }
.btn-delete:hover { transform: scale(1.1); }
</style>

{{-- Helper functions --}}
@php
function courseColor($course) {
    return match($course) {
        'BSIT' => 'bg-primary text-white',
        'BSCS' => 'bg-success text-white',
        'BSBA' => 'bg-warning text-dark',
        'BSEd' => 'bg-info text-dark',
        'BSN'  => 'bg-danger text-white',
        default => 'bg-secondary',
    };
}
function yearColor($year) {
    return match($year) {
        '1st Year' => 'bg-primary text-white',
        '2nd Year' => 'bg-success text-white',
        '3rd Year' => 'bg-warning text-dark',
        '4th Year' => 'bg-info text-dark',
        default => 'bg-secondary',
    };
}
@endphp
@endsection
