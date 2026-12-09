<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display courses belonging to the logged-in user.
    // Administrators can see all courses.
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $courses = $user->role === 'admin'
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', compact('courses'));
    }

    // Search courses using Fetch API.
    public function search(Request $request)
    {
        // Get the search term.
        $search = $request->input('search', '');

        // Get the logged-in user.
        /** @var User $user */
        $user = Auth::user();

        // Admins can search all courses.
        // Normal users can search only their own courses.
        $courses = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        // Search courses by name.
        $courses->where('name', 'like', '%' . $search . '%');

        // Return matching courses as JSON.
        return response()->json($courses->get());
    }

    // Display the create course form.
    public function create()
    {
        return view('course.create');
    }

    // Store a new course.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', 'in:Easy,Medium,Hard'],
            'is_active' => ['required', 'boolean'],
        ]);

        // Automatically assign the course to the logged-in user.
        $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    // Display a single course.
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    // Display the edit course form.
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    // Update an existing course.
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', 'in:Easy,Medium,Hard'],
            'is_active' => ['required', 'boolean'],
        ]);

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // Delete an existing course.
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
