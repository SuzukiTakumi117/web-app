<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // 一覧表示
    public function index()
    {
        $tasks = Task::all();
        return view('task_index', compact('tasks'));
    }

    // 登録画面
    public function create()
    {
        return view('task_create');
    }

    // 挿入（新規登録）
    public function store(Request $request)
    {
        $validated = $request->validate([
            'task_name' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
        ]);

        $task = new Task();
        $task->task_name = $validated['task_name'];
        $task->due_date = $validated['due_date'];
        $task->status = '可';
        $task->save();

        return redirect('/task');
    }

    // 状態（済 / 可 / 不可）の更新
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:済,可,不可'],
        ]);

        $task = Task::findOrFail($id);
        $task->status = $validated['status'];
        $task->save();

        return redirect('/task');
    }
}