<?php

namespace App\Domain\Tasks\Controllers;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Domain\Tasks\Task;
use App\Domain\Tasks\Resources\TaskResource;

class TaskController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::paginate(10);
        return taskResource::collection($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|integer|between:1,3',
            'position' => 'nullable|float',
        ]);

        $task = Task::create($validated);

        return $this->successResponse(new TaskResource($task), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::findOrFail($id);
        return $this->successResponse(new TaskResource($task));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $task = Task::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'completed_at' => 'nullable|date',
            'priority' => 'nullable|integer|between:1,3',
            'position' => 'nullable|float',
        ]);

        $task->update($validated);

        return $this->successResponse(new TaskResource($task));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return $this->successResponse(null, 204);
    }
}
