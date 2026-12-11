@extends('layouts.app')
@section('title', 'Edit Student')

@section('content')
    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        @include('student._form', ['student' => $student])
        <button type="submit">Update Student</button>
    </form>
    <br>
    <a href="{{ route('students.index') }}">Back to Students</a>
@endsection