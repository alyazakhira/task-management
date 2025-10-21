<?php
namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use DataTables;

class TaskController extends Controller
{
    use AuthorizesRequests;
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Task::with('user');

            if (!$request->user()->isAdmin()) {
                $query->where('user_id', $request->user()->id);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function($q) use($s) {
                    $q->where('title', 'like', "%{$s}%")
                      ->orWhere('description', 'like', "%{$s}%");
                });
            }

            return DataTables::of($query)
                ->addColumn('actions', function ($task) {
                    return view('tasks.partials.actions', compact('task'))->render();
                })
                ->rawColumns(['actions'])
                ->make(true);

        }

        return view('tasks.index');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Task::class);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:to-do,in-progress,done',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors'=>$validator->errors()], 422);
        }

        $data = $validator->validated();
        $task = $this->taskService->createForUser($data, $request->user()->id);

        return response()->json(['message'=>'Task created','task'=>$task], 201);
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        $task->load('user');
        return response()->json($task);
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        return response()->json($task);
    }
    
    public function update(Request $request, Task $task)
    {
       try {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:to-do,in-progress,done',
        ]);

        $updated = $task->update($validated);

        return response()->json([
            'success' => $updated,
            'message' => $updated ? 'Task updated successfully' : 'Update failed',
            'task' => $task,
        ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        return response()->json(['message'=>'Task deleted']);
    }
}
