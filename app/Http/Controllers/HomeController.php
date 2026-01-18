<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;

class HomeController extends Controller
{
    function index(){

        $tasks = Task::where('user_id', Auth::id())
        ->orderBy('created_at','desc')
        ->get();

        return view('home-views/index-home', compact('tasks'));
    }
}
