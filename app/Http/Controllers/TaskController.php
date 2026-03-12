<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
//use Illuminate\Container\Attributes\Auth;
use Symfony\Component\HttpKernel\HttpCache\Store;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;




class TaskController extends Controller
{
    use AuthorizesRequests;
    public function __construct()
    {
        $this->middleware('auth');
        $this->authorizeResource(Task::class, 'task');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //filtro por estado
        $query = Task::where('user_id', Auth::id())->latest();
        if ($request->status === 'completed') {
            $query->where('is_completed', true);
        }
        if ($request->status === 'pending') {
            $query->where('is_completed', false);
        }

        //busqueda por titulo
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        //para mantener los filtros al paginar
        $tasks = $query->paginate(5)->withQueryString();

        // 🔥 Datos para el dashboard
        $totalTasks = Task::where('user_id', Auth::id())->count();

        $completedTasks = Task::where('user_id', Auth::id())
            ->where('is_completed', true)
            ->count();

        $pendingTasks = Task::where('user_id', Auth::id())
            ->where('is_completed', false)
            ->count();

        return view('tasks.index', compact(
            'tasks',
            'totalTasks',
            'completedTasks',
            'pendingTasks'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();

        $data['is_completed'] = $request->boolean('is_completed');

        $data['user_id'] = Auth::id();

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Tarea creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $data = $request->validated();

        $data['is_completed'] = $request->boolean('is_completed');

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Tarea actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tarea eliminada correctamente.');
    }
}
