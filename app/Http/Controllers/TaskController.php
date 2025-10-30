<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $taskModel = new Task();
        $status = "";
        if(!empty($request->status)){
            $status = $request->status;
        }
        $tasks = $taskModel->getTasks(['status'=>$status]);
        // echo "<pre>"; print_r(Task::all()); echo "</pre>"; die;
        return view('tasks.index', [
            'tasks' => $tasks,
        ]);
    }
    public function addTask(Request $request)
    {
        $taskModel = new Task();
        $task = $taskModel->addTask($request->all());
        session()->flash('success', 'Task created successfully!');
    }
    public function markAsDone($taskId)
    {
        $taskModel = new Task();
        $task = $taskModel->markAsDone($taskId);
        session()->flash('success', 'Task marked as done successfully!');
    }
    public function updateTask(Request $request, $taskId)
    {
        $taskModel = new Task();
        $params = $request->all();
        $params['id'] = $taskId;
        $task = $taskModel->updateTask($params);
        session()->flash('success', 'Task updated successfully!');
    }
}
