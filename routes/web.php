<?php

use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function() { 
    return redirect()->route('projects.index');
});


Route::resource('projects', App\Http\Controllers\ProjectController::class);
Route::resource('tasks', App\Http\Controllers\TaskController::class);
// Route::resource('reports', App\Http\Controllers\ReportController::class);
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');


// Route::fallback(function () {
//     return '404 Not Found';
// });
