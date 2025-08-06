@extends('layouts.app')

@section('content')
    <h1>Student Details</h1>

    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Class:</strong> {{ $student->class }}</p>
    <p><strong>Gender:</strong> {{ ucfirst($student->gender) }}</p>
    <p><strong>Address:</strong> {{ $student->address }}</p>

    <a href="{{ route('students.index') }}">Back</a>
@endsection
