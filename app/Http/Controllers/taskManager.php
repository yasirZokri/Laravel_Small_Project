<?php

namespace App\Http\Controllers;

use App\Models\Tasks;
use Illuminate\Http\Request;

class taskManager extends Controller
{
    function addTasks()
    {
        return view("task.add");
    }

    function listTasks()
    {
        $getTasks = Tasks::all();
        return view('welcome', compact('getTasks'));
    }

    function addTaskPost(Request $request) {
        $request->validate([
            'title' => 'required',
            'lasttime' => 'required',
            'task' => 'required'

        ]);

        $task = new Tasks();

        $task->title = $request->title;
        $task->task = $request->task;
        $task->lasttime = $request->lasttime;
        $task->status = "New Task";
        if($task->save())
        {
            return redirect(route("home"))->with('Success!', 'Task Added Successfully!');
        }

        return redirect(route("task.add"))->with('erorr!', 'Task does not add');

    }

    function updateTaskStatus($id)
    {
        if(Tasks::where('id', $id)->update(['status' => 'completed']))
        {
            return redirect(route('home'))->with('Successfully', 'Update Successfully');
        }

        return redirect(route('home'))->with('Erorr', 'Erorr Updated!');

    }
}
