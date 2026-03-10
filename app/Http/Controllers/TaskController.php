<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Lista todas as tarefas.
     */
    public function index(Request $request)
    {
        $tasks = Task::orderBy('created_at', 'desc')->get();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Salva uma nova tarefa.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $task = new Task();
        $task->title = $request->input('title');
        $task->is_completed = false;
        $task->save();

        return redirect()->back()->with('success', 'Tarefa adicionada com sucesso.');
    }

    /**
     * Marca a tarefa como concluída.
     */
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->is_completed = true;
        $task->save();

        return redirect()->back();
    }

    /**
     * Deleta a tarefa.
     */
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->back();
    }
}
