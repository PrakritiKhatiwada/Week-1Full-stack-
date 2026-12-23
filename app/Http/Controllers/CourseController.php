<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $user = $request->user();

        // Admin searches all courses, normal users only their own
        $query = $user->isAdmin()
            ? Course::query()
            : $user->courses();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        return response()->json($query->latest()->get());
    }
}