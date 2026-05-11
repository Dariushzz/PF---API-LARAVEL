<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()->with('category')->get();

        return response()->json([
            'success' => true,
            'data'    => $tasks,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'comentari'   => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $task = $request->user()->tasks()->create($validated);
        $task->load('category');

        return response()->json([
            'success' => true,
            'data'    => $task,
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $task = $request->user()->tasks()->with('category')->find($id);

        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Tarea no encontrada',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $task,
        ]);
    }

    public function update(Request $request, $id)
    {
        $task = $request->user()->tasks()->find($id);

        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Tarea no encontrada',
            ], 404);
        }

        $validated = $request->validate([
            'name'        => 'sometimes|required|string|max:255',
            'comentari'   => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $task->update($validated);
        $task->load('category');

        return response()->json([
            'success' => true,
            'data'    => $task,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $task = $request->user()->tasks()->find($id);

        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Tarea no encontrada',
            ], 404);
        }

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tarea eliminada correctamente',
        ]);
    }
}