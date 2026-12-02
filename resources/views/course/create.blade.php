@extends('layouts.app')
@section('title', 'Create Course')

@section('content')
    <form action="/courses" method="POST">
        @csrf
        @include('course._form', ['course' => null])
        <button type="submit">Create Course</button>
    </form>
    <br>
    <a href="/courses">Back to Courses</a>
@endsection