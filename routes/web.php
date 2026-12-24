<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

// Home
Route::get('/', fn () => redirect(url('/students')));

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Students (/students/data must come BEFORE the resource route)
    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');
    Route::resource('students', StudentController::class);

    // Courses
    Route::get('/courses', function (Request $request) {
        $user = $request->user();

        $courses = $user->isAdmin()
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', ['courses' => $courses]);
    })->name('courses.index');

    // /courses/search must come BEFORE /courses/{id}
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');

    Route::get('/courses/create', function () {
        return view('course.create');
    });

    Route::post('/courses', function (Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $course = $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    });

    Route::get('/courses/{id}', function ($id) {
        $course = Course::findOrFail($id);
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    });

    Route::get('/courses/{id}/edit', function ($id) {
        $course = Course::findOrFail($id);
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    });

    Route::put('/courses/{id}', function (Request $request, $id) {
        $course = Course::findOrFail($id);
        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect(url('/courses/' . $course->id))
            ->with('success', 'Course updated successfully!');
    });

    Route::delete('/courses/{id}', function ($id) {
        $course = Course::findOrFail($id);
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect(url('/courses'))
            ->with('success', 'Course deleted successfully!');
    });
});