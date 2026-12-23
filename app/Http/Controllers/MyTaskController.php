<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;

// Nijer assign kora task. Shudhu dekha jabe, bodlano jabe na
class MyTaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('creator')
            ->whereHas('users', fn ($q) => $q->where('users.id', Auth::id()))
            ->latest('id')
            ->paginate(20);

        return view('my.tasks', compact('tasks'));
    }

    // Assign kora user, task je banaise ar administrator dekhte parbe
    public function show($id)
    {
        $task = Task::with('users', 'creator')->findOrFail($id);
        abort_unless(
            $task->users->contains('id', Auth::id())
                || (int) $task->created_by === (int) Auth::id()
                || Auth::user()->hasRole('administrator'),
            403
        );

        return view('my.task', compact('task'));
    }
}
