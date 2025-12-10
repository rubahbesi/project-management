<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Project extends Model
{
    protected $fillable = ['name', 'start_date', 'end_date', 'status'];

    // Biar bisa di format tanggalnya.
    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // Relasi dengan Task.
    public function tasks() {
        return $this->hasMany(Task::class); 
    }

    // Get all project name and id.
    // public static function allProject() {
    //     return Project::all(['id', 'name']);
    // }

    public function getCountTasks() {
        return $this->tasks()->count();
    }


    public function getTaskStatusSummaryAttribute() {
        $summary = $this->tasks()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        return [
            1 => $summary[1] ?? 0,
            2 => $summary[2] ?? 0,
            3 => $summary[3] ?? 0,
            4 => $summary[4] ?? 0,
        ];
    }

    public static function completionPercentage() {
        $total = static::count();
        $done = static::where('status', 3)->count();
        return round(($done / $total) * 100, 2);
    }


    // Lewat Deadline & Tidak Done.
    public function getHasOverdueTasksAttribute(){
        return $this->tasks()
            ->where('deadline', '<', now()->toDateString())
            ->where('status', '!=', 4)
            ->exists();
    }

    public function getOverdueTasksAttribute() {
        return $this->tasks()
            ->where('deadline', '<', now()->toDateString())
            ->where('status', '!=', 4)
            ->get();
    }

    public function getOverdueTaskCountAttribute() {
        return $this->tasks()
            ->where('deadline', '<', now()->toDateString())
            ->where('status', '!=', 4)
            ->count();
    }


}
