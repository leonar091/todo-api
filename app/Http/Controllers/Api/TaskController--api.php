<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // LISTAR tareas
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return response()->json([
            'success' => true,
            'data' => $query->get()
        ]);
    }

    // CREAR tarea
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'nullable|in:pending,in_progress,done'
        ]);

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'pending'
        ]);

        return response()->json([
            'success' => true,
            'data' => $task
        ], 201);
    }

    // MOSTRAR una tarea
    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => Task::findOrFail($id)
        ]);
    }

    // ACTUALIZAR tarea
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'status' => 'sometimes|in:pending,in_progress,done'
        ]);

        $task->update($request->only(['title', 'description', 'status']));

        return response()->json([
            'success' => true,
            'data' => $task
        ]);
    }

    // ELIMINAR tarea
    public function destroy($id)
    {
        Task::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tarea eliminada'
        ]);
    }
}