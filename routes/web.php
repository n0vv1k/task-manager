<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\ProjectPageController;

Route::get('/', fn() => redirect()->route('projects.index'));

Route::get('/projects', [ProjectPageController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectPageController::class, 'show'])->name('projects.show');
