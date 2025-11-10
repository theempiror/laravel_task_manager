<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Task;
use Exception;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('tasks.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                Task::create($request->validated());
            });

            return response()->json(['message' => 'Task created successfully', 'success' => true], 201);
        } catch (Exception $e) {
            return response()->json(['message' => 'Task creation failed', 'success' => false], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $categories = Category::all();
        return view('tasks.edit', compact('task', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        try {
            DB::transaction(function () use ($request, $task) {
                $task->update($request->validated());
            });

            return response()->json(['message' => 'Task updated successfully', 'success' => true], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Task update failed', 'success' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        try {
            DB::transaction(function () use ($task) {
                $task->delete();
            });

            return response()->json(['message' => 'Task deleted successfully', 'success' => true], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Task deletion failed', 'success' => false], 500);
        }
    }
}
