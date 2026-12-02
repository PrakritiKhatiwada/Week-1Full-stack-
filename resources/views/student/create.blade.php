@extends('layouts.app')
@section('title', 'Create Student')

@section('content')
    <form action="/students" method="POST">
        @csrf
        @include('student._form', ['student' => null])
        <button type="submit">Create Student</button>
    </form>
    <br>
    <a href="/students">Back to Students</a>
@endsection