<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('dashboard', compact('tasks'));
    }

    public function store(Request $request)
    {
        $task = Task::create([

            'title' => $request->title,
            'category' => $request->category,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
            'user_id' => auth()->id()
        ]);

        return response()->json($task);
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $task->update([

            'title' => $request->title,
            'category' => $request->category,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function destroy($id)
    {
        Task::findOrFail($id)->delete();

        return response()->json([
            'success' => true
        ]);
    }

    public function toggle($id)
    {
        $task = Task::findOrFail($id);

        $task->is_done = !$task->is_done;

        $task->save();

        return response()->json($task);
    }

    public function search(Request $request)
    {
        $tasks = Task::where('user_id', auth()->id())
            ->where('title', 'LIKE', '%' . $request->search . '%')
            ->get();

        return response()->json($tasks);
    }

    public function filter($status)
    {
        $query = Task::where('user_id', auth()->id());

        if ($status == 'done') {
            $query->where('is_done', 1);
        }

        if ($status == 'pending') {
            $query->where('is_done', 0);
        }

        return response()->json(
            $query->latest()->get()
        );
    }
}