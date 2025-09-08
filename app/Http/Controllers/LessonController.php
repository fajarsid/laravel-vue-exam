<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lessons = Lesson::when(request()->q, function($query) {
                $query->where('title', 'like', '%'. request()->q . '%');
            })
            ->latest()
            ->paginate(5)
            ->withQueryString(); // otomatis append query string

        return inertia('Admin/Lessons/Index', [
            'lessons' => $lessons,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * (tidak dibutuhkan karena kita pakai modal di Inertia)
     */
    public function create()
    {
        return inertia('Admin/Lessons/Create'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Lesson::create($validated);

        return redirect()->route('lessons.index')
            ->with('success', 'Lesson created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lesson $lesson)
    {
        return inertia('Admin/Lessons/Show', [
            'lesson' => $lesson,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     * (tidak dibutuhkan karena kita pakai modal di Inertia)
     */
    public function edit(Lesson $lesson)
    {
        return inertia('Admin/Lessons/Edit', [
            'lesson' => $lesson,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $lesson->update($validated);

        return redirect()->route('lessons.index')
            ->with('success', 'Lesson updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        return redirect()->route('lessons.index')
            ->with('success', 'Lesson deleted successfully.');
    }
}
