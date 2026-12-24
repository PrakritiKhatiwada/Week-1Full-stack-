@extends('layouts.app')
@section('title', 'Edit Course')

@section('content')
    <div class="w-full max-w-2xl bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <p class="mb-6 text-sm text-gray-500">Update the course details below.</p>

        <form action="{{ url('/courses/'.$course->id.'') }}" method="POST">
            @csrf
            @method('PUT')
            @include('course._form', ['course' => $course])

            <div class="mt-6 flex flex-col gap-2 sm:flex-row">
                <button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full sm:w-auto">Update Course</button>
                <a href="{{ url('/courses') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full sm:w-auto">Cancel</a>
            </div>
        </form>
    </div>
@endsection
