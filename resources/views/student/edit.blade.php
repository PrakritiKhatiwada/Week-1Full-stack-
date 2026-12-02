@extends('layouts.app')
@section('title', 'Edit Student')

@section('content')
    <form action="/students/{{ $student->id }}" method="POST">
        @csrf
        @method('PUT')
        @include('student._form', ['student' => $student])
        <button type="submit">Update Student</button>
    </form>
    <br>
    <a href="/students">Back to Students</a>
@endsection