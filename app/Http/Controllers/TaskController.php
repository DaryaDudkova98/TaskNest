<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index(Request $request)
{
    $filter = $request->input('filter');
    $mode = $request->input('mode');
    $status = $request->input('status');
    $dueDate = $request->input('due_date');

    // --- Активные задачи ---
    $activeQuery = DB::table('tasks')->where('is_done', false);

    if ($status && !$dueDate) {
        $activeQuery->where('status', $status);
    }

    if (!$status && $dueDate) {
        $activeQuery->whereDate('due_date', $dueDate);
    }

    if ($status && $dueDate) {
        $activeQuery->where('status', $status)->whereDate('due_date', $dueDate);
    }

    if ($filter === 'next' && $mode === 'single') {
        $activeTasks = collect([$activeQuery->first()])->filter();
    } elseif ($filter === 'next' || $filter === 'all' || !$filter) {
        $activeTasks = $activeQuery->get();
    } else {
        $activeTasks = collect();
    }

    // --- Завершённые задачи ---
    $completedQuery = DB::table('tasks')->where('is_done', true);

    if ($status && !$dueDate) {
        $completedQuery->where('status', $status);
    }

    if (!$status && $dueDate) {
        $completedQuery->whereDate('due_date', $dueDate);
    }

    if ($status && $dueDate) {
        $completedQuery->where('status', $status)->whereDate('due_date', $dueDate);
    }

    if ($filter === 'done' || $filter === 'all') {
        $completedTasks = $completedQuery->get();
    } else {
        $completedTasks = collect();
    }

    return view('tasks.index', compact('activeTasks', 'completedTasks'));
}

    public function store(Request $request)
{
    DB::table('tasks')->insert([
        'title' => $request->title,
        'description' => $request->description,
        'status' => 'not_started', // фиксированный старт
        'priority' => 'medium',    // можно задать по умолчанию
        'is_done' => false,
        'due_date' => $request->due_date ?: null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect('/tasks');
}


    public function restore($id)
    {
        DB::table('tasks')->where('id', $id)->update([
            'is_done' => false,
            'updated_at' => now(),
        ]);

        return redirect('/tasks');
    }

    public function update(Request $request, $id)
    {
        DB::table('tasks')->where('id', $id)->update([
            'description' => $request->description,
            'updated_at' => now(),
        ]);
        return redirect('/tasks');
    }

    public function complete($id)
    {
        DB::table('tasks')->where('id', $id)->update([
            'is_done' => true,
            'updated_at' => now(),
        ]);

        return redirect('/tasks');
    }

    public function delete($id)
    {
        DB::table('tasks')->where('id', $id)->delete();
        return redirect('/tasks');
    }

    public function updateStatus(Request $request, $id)
{
    DB::table('tasks')->where('id', $id)->update([
        'status' => $request->status,
        'updated_at' => now(),
        'is_done' => $request->status === 'done', // синхронизация
    ]);

    return redirect('/tasks');
}

public function updatePriority(Request $request, $id)
{
    DB::table('tasks')->where('id', $id)->update([
        'priority' => $request->priority,
        'updated_at' => now(),
    ]);

    return redirect('/tasks');
}

}
