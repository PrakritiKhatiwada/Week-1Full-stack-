@extends('layouts.app')
@section('title', 'Edit Course')

@section('content')
    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')
        @include('course._form', ['course' => $course])
        <button type="submit">Update Course</button>
    </form>
    <br>
    <a href="/courses">Back to Courses</a>
@endsection