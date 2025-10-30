<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    protected $fillable = [
        'description',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function getTasks($params)
    {
        $tasks = Task::query();
        if (isset($params['status']) && $params['status'] == 'open') {
            // echo 1;die;
            $tasks->where('done', 0);
        }
        if (isset($params['status']) && $params['status'] == 'overdue') {
            $tasks->where('due_date', '<', date('Y-m-d H:i:s'));
            $tasks->where('done', 0);
        }
        $tasks->orderByRaw("
            CASE 
                WHEN due_date IS NOT NULL THEN 0 
                ELSE 1 
            END, 
            due_date ASC,
            created_at DESC,
            done ASC
        ");
        return $tasks->get();
    }

    public function addTask($params)
    {
        $task = new Task();
        $task->description = !empty($params['description'])?$params['description']:'';
        $task->due_date = !empty($params['due_date'])?$params['due_date']:null;
        $task->done = 0;
        $task->save();
        return $task;
    }

    public function updateTask($params)
    {
        $task = Task::find($params['id']);
        $task->description = !empty($params['description'])?$params['description']:'';
        $task->due_date = !empty($params['due_date'])?$params['due_date']:null;
        $task->save();
        return $task;
    }

    public function markAsDone($id)
    {
        $task = Task::find($id);
        $task->done = 1;
        $task->save();
        return $task;
    }

    public function deleteTask($id)
    {
        $task = Task::find($id);
        $task->delete();
        return $task;
    }
}
