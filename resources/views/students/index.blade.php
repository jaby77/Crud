@extends('layouts.app')

@section('content')
<div class="container my-5">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-gradient">🎓 Students Dashboard</h1>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="{{ route('students.index') }}" class="d-flex">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="form-control search-glow" placeholder="Search by name, email, age, course, year...">
                <button class="btn btn-glow" type="submit">🔍</button>
                @if(request('search'))
                    <a href="{{ route('students.index') }}" class="btn btn-outline-glow ms-2">✖ Reset</a>
                @endif
            </form>

            <a href="{{ route('students.create') }}" class="btn btn-glow ms-2 fw-bold">+ Add Student</a>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-glow alert-dismissible fade show" role="alert">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Students Cards --}}
    <div class="row g-4">
        @forelse($students as $student)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card card-glow h-100 student-card">
<div class="card-header card-header-glow d-flex flex-column align-items-start">
    <div class="d-flex align-items-center mb-1">
        <div class="avatar-placeholder me-3">{{ strtoupper(substr($student->name,0,1)) }}</div>
        <h5 class="mb-0">{{ $student->name }}</h5>
    </div>
    <small class="fw-bold text-dark">Student ID: 
        <span class="badge bg-warning text-dark">#{{ $student->id }}</span>
    </small>
</div>
                
                
                <div class="card-body">
                    <p><i class="bi bi-envelope-fill"></i> {{ $student->email }}</p>
                    <p><i class="bi bi-person-fill"></i> Age: <span class="badge badge-glow-age">{{ $student->age }}</span></p>
                    <p><i class="bi bi-book-fill"></i> Course: 
                        <span class="badge badge-glow-course {{ $student->course ? courseColor($student->course) : 'bg-secondary' }}">
                            {{ $student->course ?? '—' }}
                        </span>
                    </p>
                    <p><i class="bi bi-calendar3"></i> Year: 
                        <span class="badge badge-glow-year {{ $student->year ? yearColor($student->year) : 'bg-secondary' }}">
                            {{ $student->year ?? '—' }}
                        </span>
                    </p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-view" title="View">👁</a>
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-edit" title="Edit">✏️</a>
                    <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this student?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-delete" title="Delete">🗑</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-warning text-center shadow-sm py-5">
                🚫 No students found
            </div>
        </div>
        @endforelse
    </div>

</div>

{{-- CSS Glow & Animations --}}
<style>
/* Gradient text header */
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

/* Search input glow */
.search-glow {
    background-color: #1c1c1c;
    color: #fff;
    border: 1px solid #0fffc1;
    box-shadow: 0 0 10px #0fffc1;
    border-radius: 50px;
    padding: 0.5rem 1rem;
    outline: none;
    transition: 0.3s;
}
.search-glow:focus {
    box-shadow: 0 0 20px #0fffc1, 0 0 40px #ee0979;
}

/* Buttons glow */
.btn-glow {
    background: #0fffc1;
    color: #000;
    font-weight: bold;
    box-shadow: 0 0 10px #0fffc1;
    transition: 0.3s;
    border-radius: 50px;
}
.btn-glow:hover {
    background: #ee0979;
    color: #fff;
    box-shadow: 0 0 15px #ee0979, 0 0 25px #0fffc1;
}
.btn-outline-glow {
    border: 2px solid #0fffc1;
    color: #0fffc1;
    border-radius: 50px;
}
.btn-outline-glow:hover {
    background: #0fffc1;
    color: #000;
}

/* Card Glow & 3D hover */
.card-glow {
    background: linear-gradient(145deg, #121212, #1c1c1c);
    color: #fff;
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(0,255,255,0.2);
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
}
.card-glow:hover {
    transform: translateY(-10px) rotateX(2deg) scale(1.03);
    box-shadow: 0 0 30px #0fffc1, 0 0 50px #ee0979;
}

/* Card header & avatar glow */
.card-header-glow {
    background: linear-gradient(90deg, #ff6a00, #ee0979, #0fffc1);
    padding: 0.75rem 1rem;
    border-radius: 15px 15px 0 0;
    box-shadow: 0 0 10px #0fffc1 inset;
    color: #fff;
    font-weight: bold;
}
.avatar-placeholder {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: #0fffc1;
    color: #000;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: bold;
    font-size: 1.1rem;
    box-shadow: 0 0 15px #0fffc1, 0 0 25px #ee0979;
    transition: transform 0.3s, box-shadow 0.3s;
}
.card-glow:hover .avatar-placeholder {
    transform: scale(1.1);
    box-shadow: 0 0 25px #0fffc1, 0 0 40px #ee0979;
}

/* Badges */
.badge-glow-age { background-color: #0fffc1; color: #000; font-weight: bold; }
.badge-glow-course { font-weight: bold; padding: 0.4em 0.6em; border-radius: 10px; }
.badge-glow-year { font-weight: bold; padding: 0.4em 0.6em; border-radius: 10px; }

/* Action buttons hover scale & glow */
.btn-view, .btn-edit, .btn-delete {
    border: none;
    background: #1c1c1c;
    color: #0fffc1;
    font-size: 0.9rem;
    border-radius: 10px;
    width: 45px;
    height: 45px;
    transition: all 0.3s;
}
.btn-view:hover { background: #0fffc1; color: #000; transform: scale(1.2) rotate(-5deg); }
.btn-edit:hover { background: #ee0979; color: #fff; transform: scale(1.2) rotate(5deg); }
.btn-delete:hover { background: #ff4500; color: #fff; transform: scale(1.2) rotate(-5deg); }

/* Alerts */
.alert-glow {
    background: #0fffc1;
    color: #000;
    font-weight: bold;
    box-shadow: 0 0 15px #0fffc1;
    border-radius: 10px;
}
{{-- Inside the card header for Student ID --}}
<div>
    <h5 class="mb-0">{{ $student->name }}</h5>
    <small class="text-white fw-bold">Student ID: <span class="badge bg-warning text-dark">#{{ $student->id }}</span></small>
</div>

{{-- CSS adjustment for badges --}}
<style>
/* Make ID badge bright and solid */
.badge.bg-warning {
    background-color: #ffd700 !important; /* solid gold */
    color: #000 !important; /* black text */
    font-weight: bold;
    box-shadow: 0 0 8px #ffd700, 0 0 15px #ffb700;
}

/* Remove gradient fade from Student ID */
.card-header .text-white {
    color: #fff !important; /* stable white */
}

/* Optional: make course/year badges more solid */
.badge-glow-course, .badge-glow-year {
    box-shadow: 0 0 8px rgba(255,255,255,0.6);
}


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
