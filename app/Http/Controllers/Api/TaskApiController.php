<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Task;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::with('category')->where('user_id', Auth::user()->id)->get();
        return response()->json($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {   
        $task = null;
        try {
            DB::transaction(function () use ($request) {
                $task = Task::make($request->validated());
                $task->user()->associate(Auth::user());
                $task->save();
            });

            return response()->json(['message' => 'Task created successfully', 'success' => true, 'task' => $task], 201);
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

            return response()->json(['message' => 'Task updated successfully', 'success' => true, $task], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Task update failed', 'success' => false], 500);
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

            return response()->json(['message' => 'Task deleted successfully', 'success' => true, 'task' => $task], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Task deletion failed', 'success' => false], 500);
        }
    }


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
}
