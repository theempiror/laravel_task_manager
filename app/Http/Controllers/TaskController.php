<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Task;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::with('category')->where('user_id', Auth::user()->id)->get();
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
                $task = Task::make($request->validated());
                $task->user()->associate(Auth::user());
                $task->save();
            });

            return response()->redirectTo(route('dashboard'));
            // return response()->json(['message' => 'Task created successfully', 'success' => true], 201);
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with(['message' => 'Task creation failed', 'success' => false]);
            // return response()->json(['message' => 'Task creation failed', 'success' => false], 500);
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
    public function edit(string $taskId)
    {
        $task = Task::where('user_id', Auth::user()->id)->findOrFail($taskId);
        $categories = Category::all();
        return view('tasks.edit', compact('task', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, string $taskId)
    {
        try {
            $task = Task::where('user_id', Auth::user()->id)->findOrFail($taskId);
            DB::transaction(function () use ($request, $task) {
                $task->is_completed = false; // Reset completion status on update
                $task->update($request->validated());
            });

            return redirect()->route('dashboard');
            // return response()->json(['message' => 'Task updated successfully', 'success' => true], 200);
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with(['message' => 'Task update failed', 'success' => false]);
            // return response()->json(['message' => 'Task update failed', 'success' => false], 500);
        }
    }

    /**
     * Toggle the completion status of the specified resource.
     */

    public function toggle(string $taskId)
    {
        try {
            $task = Task::where('user_id', Auth::user()->id)->findOrFail($taskId);
            DB::transaction(function () use ($task) {
                $task->is_completed = !$task->is_completed;
                $task->save();
            });

            return response()->json(['message' => 'Task status toggled successfully', 'success' => true, 'is_completed' => $task->is_completed], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Task status toggle failed', 'success' => false, 'is_completed' => $task->is_completed], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $taskId)
    {
        try {
            $task = Task::where('user_id', Auth::user()->id)->findOrFail($taskId);
            DB::transaction(function () use ($task) {
                $task->delete();
            });

            return response()->json(['message' => 'Task deleted successfully', 'success' => true], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Task deletion failed', 'success' => false], 500);
        }
    }
}
