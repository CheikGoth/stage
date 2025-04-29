<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/test',function (){
    return view("test");
}
)->middleware(['auth','admin']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified','admin'])->name('admin.dashboard');

Route::prefix('/students')->middleware(['auth','admin'])->group(function () {
    Route::get('/unregister', [StudentController::class, 'unregister_student'])->name('students.unregister');
    Route::post('/create', [StudentController::class, 'create_students'])->name('students.create');
   
});
Route::get('/students/notes', [StudentController::class, 'getStudentNote'])->name('students.notes')->middleware(['auth','NoteBlock']);
Route::get("/insert", [StudentController::class, 'insert_Validate_Semestres'])->name('insert');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
