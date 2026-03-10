<?php

use App\Http\Controllers\ProfileController;
use App\Models\Student;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    // Calculate the metrics using Eloquent
    $csStudents = Student::where('degree', 'CS')->count();
    $seStudents = Student::where('degree', 'SE')->count();
    $internshipsCount = Student::where('had_internship', true)->count();
    $graduatesCount = Student::where('is_graduated', true)->count();

    // Pass the data to the view
    return view('dashboard', compact('csStudents', 'seStudents', 'internshipsCount', 'graduatesCount'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Restored Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
