<?php

namespace App\Http\Controllers;

use App\Models\ToDo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = ToDo::orderBy('created_at', 'desc')->get();
        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        return view('todos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable|string',
        ]);

        ToDo::create($request->only('title', 'description'));

        return redirect()->route('todos.index')->with('success', 'ToDo berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $todo = ToDo::findOrFail($id);
        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, $id)
    {
        $todo = ToDo::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'description' => 'nullable|string',
        ]);

        $todo->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('todos.index')->with('success', 'ToDo berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $todo = ToDo::findOrFail($id);
        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'ToDo berhasil dihapus!');
    }

    // ✅ Toggle status real-time
    public function toggleStatus($id)
    {
        $todo = ToDo::findOrFail($id);
        $todo->is_done = !$todo->is_done;

        if ($todo->is_done) {
            $todo->completed_at = now();
        } else {
            $todo->completed_at = null;
        }

        $todo->save();

        return response()->json([
            'success' => true,
            'is_done' => $todo->is_done,
            'completed_at' => $todo->completed_at ? $todo->completed_at->format('d-m-Y H:i:s') : '-',
            'updated_at' => $todo->updated_at ? $todo->updated_at->format('d-m-Y H:i:s') : '-',
        ]);
    }
}
