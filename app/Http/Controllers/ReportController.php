<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReportController extends Controller
{

    public function index()
    {

        $projectCompletionRate = Task::completionPercentage();
        $taskEachMonth = Task::completedTasksByMonth(2025);

        $projects = Project::with('tasks')->get();
        return view('reports.index', compact('projects', 'projectCompletionRate', 'taskEachMonth'));
    }


}
