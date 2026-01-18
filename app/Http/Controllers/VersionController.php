<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Version;
use Illuminate\Support\Facades\Auth;

class VersionController extends Controller
{
    function index(Task $task){
        return view('version-views/index-version', [
            'task' => $task,
            'versions' => $task->versions()
                ->orderByDesc('version_number')
                ->get()
        ]);
    }

    function add(Request $request, Task $task){

        $data = $request->validate([
            'description' => 'required|string',
            'status' => 'required|in:open,in_progress,canceled,done',
            'excel' => 'required|file|mimes:xls,xlsx,xlsm|max:5120',
        ]);

        $task->update([
            'status' => $data['status']
        ]);

        $nextVersion = Version::where('task_id', $task->id)->max('version_number') + 1;

        $path = $request->file('excel')->storeAs(
            'versions',
            'task_'.$task->id.'_v'.$nextVersion.'.'.$request->file('excel')->extension(),
            'public'
        );

        Version::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'version_number' => $nextVersion,
            'description' => $request->description,
            'excel_path' => $path,
        ]);

        return redirect()->route('view-task', $task->id);
    }
}
