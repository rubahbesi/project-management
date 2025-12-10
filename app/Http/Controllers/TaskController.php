<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return redirect()->route('projects.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('projects.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required',
            'description' => 'required',
            'priority' => 'required|in:1,2,3',
            'deadline' => 'required|date',
            'status' => 'required|in:1,2,3,4',
        ]);

        Task::create($request->all());
        return redirect()->route('projects.index')->with('success', 'Task berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return redirect()->route('projects.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $projects = Project::all();
        return view('tasks.edit', compact('task', 'projects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required',
            'description' => 'required',
            'priority' => 'required|in:1,2,3',
            'deadline' => 'required|date',
            'status' => 'required|in:1,2,3,4',
        ]);

        $task->update($request->only(['project_id', 'title', 'description', 'priority', 'deadline', 'status']));
        return redirect()->route('projects.index')->with('success', 'Task berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('projects.index')->with('success', 'Task berhasil dihapus.');
    }
}
