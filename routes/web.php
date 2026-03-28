<?php

use Illuminate\Support\Facades\Route;
use App\http\Controllers\NoteController;

Route::get('/note', [NoteController::class, 'index'])->name('note.index');
Route::get('/note/create', [NoteController::class,'create'])->name('note.create');
Route::post('/note/store', [NoteController::class, 'store'])->name('note.store');
Route::get('/note/edit/{note}', [NoteController::class,'edit'])->name('note.edit');
ROute::put('/note/update/{note}',[NoteController::class, 'update'])->name('note.update');
ROute::delete('/note/destroy/{note}',[NoteController::class, 'destroy'])->name('note.destroy');
Route::get('/admin', function () {
    return view('admin');
});

