<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Support\ApiError;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function index(): JsonResponse
    {
        $tasks = Cache::remember('tasks.index', 60, function () {
            return Task::query()->latest()->get()->toArray();
        });

        return response()->json([
            'items' => $tasks,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'album_number' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:todo,doing,done'],
            'priority' => ['required', 'in:low,medium,high'],
        ]);

        if ($validator->fails()) {
            return ApiError::make(
                $request,
                422,
                'Validation failed',
                $validator->errors()->toArray()
            );
        }

        $task = Task::create($validator->validated());

        Cache::forget('tasks.index');

        return response()->json($task, 201);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return ApiError::make($request, 404, 'Resource not found');
        }

        return response()->json($task, 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return ApiError::make($request, 404, 'Resource not found');
        }

        $validator = Validator::make($request->all(), [
            'album_number' => ['sometimes', 'string', 'max:20'],
            'title' => ['sometimes', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:todo,doing,done'],
            'priority' => ['sometimes', 'in:low,medium,high'],
        ]);

        if ($validator->fails()) {
            return ApiError::make(
                $request,
                422,
                'Validation failed',
                $validator->errors()->toArray()
            );
        }

        $task->update($validator->validated());

        Cache::forget('tasks.index');

        return response()->json($task, 200);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return ApiError::make($request, 404, 'Resource not found');
        }

        $task->delete();

        Cache::forget('tasks.index');

        return response()->json(null, 204);
    }
}
