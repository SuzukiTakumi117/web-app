<?php

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $tasks = Task::all();
    return view('task_index', compact('tasks'));
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/task', function () {
    $tasks = Task::all();
    return view('task_index', compact('tasks'));
});

Route::get('/task/create', function () {
    return view('task_create');
});

Route::post('/task', function (Request $request) {
    $validated = $request->validate([
        'task_name' => ['required', 'string', 'max:255'],
        'due_date' => ['required', 'date'],
    ]);

    Task::create([
        'task_name' => $validated['task_name'],
        'due_date' => $validated['due_date'],
        'status' => '可',
    ]);

    return redirect('/task');
});