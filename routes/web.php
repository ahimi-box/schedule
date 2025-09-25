<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ScheduleController;

// schedule一覧表示
Route::get('/', [ScheduleController::class, 'index'])->name('schedules.index');
// schedule新規登録フォーム表示
// Route::get('/schedule/create', [ScheduleController::class, 'create'])->name('schedules.create');
// schedule新規保存
Route::post('/schedule', [ScheduleController::class, 'store'])->name('schedules.store');
// schedule詳細表示
// Route::get('/schedule/{id}/show', [ScheduleController::class, 'show'])->name('schedules.show');
// schedule編集表示
// Route::get('/schedule/{id}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
// schedule更新
// Route::put('/schedule/{id}', [ScheduleController::class, 'update'])->name('schedules.update');
Route::put('/schedule', [ScheduleController::class, 'update'])->name('schedules.update');
// schedule削除
// Route::delete('/destroy{id}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
Route::delete('/destroy', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
