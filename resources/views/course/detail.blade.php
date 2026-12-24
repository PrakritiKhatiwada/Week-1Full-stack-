@extends('layouts.app')
@section('title', 'Course Details')

@section('content')
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <dt class="text-sm text-gray-500">ID</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->id }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Name</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->name }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Description</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->description }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Duration</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Fee</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->fee }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Active</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Created</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->created_at }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Updated</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->updated_at }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-2 sm:flex-row">
            <a href="{{ url('/courses') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full sm:w-auto">Back</a>
            <a href="{{ url('/courses/'.$course->id.'/edit') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full sm:w-auto">Edit Course</a>
            <form action="{{ url('/courses/'.$course->id.'') }}" method="POST" class="inline" onsubmit="return confirm('Delete this course?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 w-full sm:w-auto">Delete</button>
            </form>
        </div>
    </div>
@endsection
