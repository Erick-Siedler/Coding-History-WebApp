<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Task;
use App\Models\Version;


class TaskController extends Controller
{
    function index(){
        return view('task-views/index-task');
    }

    function add(Request $request){
        $data = $request->validate([
            'name' => 'required|max:255',
            'status' => 'required|in:open,in_progress,hold,done',
            'action_number' => 'required|max:255',
            'description' => 'required|max:400',
            'category' => 'required|max:255',
            'program' => 'required|max:255',
            'requester' => 'required|max:255'
        ]);

         $task = Task::create([
            'user_id' => Auth::id(),
            'name' => $data['name'],
            'status' => $data['status'],
            'action_number' => $data['action_number'],
            'description' => $data['description'],
            'category' => $data['category'],
            'program' => $data['program'],
            'requester' => $data['requester'],
            'version' => 1
        ]);

        Version::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'version_number' => 1,
            'description' => $data['description'],
            'excel_path' => null
        ]);

        return redirect()->route('home');

    }

    function view($id){
        $task = Task::with(['versions' => function ($q) {
        $q->orderBy('version_number', 'desc');
        }])
        ->where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

        return view('task-views/index-task-view', [
            'task' => $task,
            'versions' => $task->versions
        ]);
    }
}
