@extends('layouts.app')
@section('title', 'Login')

@section('content')
    <div class="w-full max-w-md mx-auto mt-8 bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <p class="mb-6 text-sm text-gray-500">Sign in to manage students and courses.</p>

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="email" class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="block mb-1 text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Login</button>
        </form>

        <p class="mt-4 text-sm text-gray-600">
            Don't have an account?
            <a href="{{ url('/register') }}" class="text-blue-600 hover:underline">Register here</a>
        </p>
    </div>
@endsection
