@extends('layouts.app')
@section('title', 'Student Details')

@section('content')
    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Address:</strong> {{ $student->address }}</p>
    <p><strong>Date of Birth:</strong> {{ $student->date_of_birth?->format('Y-m-d') }}</p>
    <p><strong>Created:</strong> {{ $student->created_at }}</p>
    <p><strong>Updated:</strong> {{ $student->updated_at }}</p>

    <a href="/students/{{ $student->id }}/edit">Edit Student</a>
    <br>
    <a href="/students">Back to Students</a>
@endsection