@extends('layouts.app')

@section('content')
<div class="container my-5">

    {{-- Header --}}
    <div class="mb-4">
        <h1 class="display-5 fw-bold text-gradient">✏️ Edit Student</h1>
        <p class="text-muted">Update student information below.</p>
    </div>

    {{-- Edit Card --}}
    <div class="card card-glow shadow-sm">
        <div class="card-header card-header-glow d-flex align-items-center">
            <div class="avatar-placeholder me-3">{{ strtoupper(substr($student->name,0,1)) }}</div>
            <h4 class="mb-0">{{ $student->name }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" class="form-control input-glow" 
                           value="{{ $student->name }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control input-glow" 
                           value="{{ $student->email }}" required>
                </div>

                <div class="mb-3">
                    <label for="age" class="form-label">Age</label>
                    <input type="number" name="age" id="age" class="form-control input-glow" 
                           value="{{ $student->age }}" required>
                </div>

                <div class="mb-3">
                    <label for="course" class="form-label">Course</label>
                    <input type="text" name="course" id="course" class="form-control input-glow" 
                           value="{{ $student->course }}">
                </div>

                <div class="mb-3">
                    <label for="year" class="form-label">Year</label>
                    <input type="text" name="year" id="year" class="form-control input-glow" 
                           value="{{ $student->year }}">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-glow">💾 Update</button>
                    <a href="{{ route('students.index') }}" class="btn btn-outline-glow">↩ Cancel</a>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- Styles reused from index/details --}}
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
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 0 25px #0fffc1, 0 0 40px #ee0979;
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
.input-glow {
    background-color: #1c1c1c;
    color: #fff;
    border: 1px solid #0fffc1;
    box-shadow: 0 0 10px #0fffc1;
    border-radius: 10px;
    padding: 0.5rem 1rem;
}
.input-glow:focus {
    box-shadow: 0 0 20px #0fffc1;
    outline: none;
}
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
</style>
@endsection
