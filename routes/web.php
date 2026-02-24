<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\ClassGradeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin only routes - create, edit, delete (MUST be before show routes)
    Route::middleware('admin')->group(function () {
        // Students
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

        // Teachers
        Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
        Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
        Route::get('/teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
        Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
        Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

        // Parents
        Route::get('/parents/create', [ParentController::class, 'create'])->name('parents.create');
        Route::post('/parents', [ParentController::class, 'store'])->name('parents.store');
        Route::get('/parents/{parent}/edit', [ParentController::class, 'edit'])->name('parents.edit');
        Route::put('/parents/{parent}', [ParentController::class, 'update'])->name('parents.update');
        Route::delete('/parents/{parent}', [ParentController::class, 'destroy'])->name('parents.destroy');

        // Class Grades
        Route::get('/class-grades/create', [ClassGradeController::class, 'create'])->name('class-grades.create');
        Route::post('/class-grades', [ClassGradeController::class, 'store'])->name('class-grades.store');
        Route::get('/class-grades/{class_grade}/edit', [ClassGradeController::class, 'edit'])->name('class-grades.edit');
        Route::put('/class-grades/{class_grade}', [ClassGradeController::class, 'update'])->name('class-grades.update');
        Route::delete('/class-grades/{class_grade}', [ClassGradeController::class, 'destroy'])->name('class-grades.destroy');

        // Courses
        Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

        // Grades
        Route::get('/grades/create', [GradeController::class, 'create'])->name('grades.create');
        Route::post('/grades', [GradeController::class, 'store'])->name('grades.store');
        Route::get('/grades/{grade}/edit', [GradeController::class, 'edit'])->name('grades.edit');
        Route::put('/grades/{grade}', [GradeController::class, 'update'])->name('grades.update');
        Route::delete('/grades/{grade}', [GradeController::class, 'destroy'])->name('grades.destroy');

        // Attendances
        Route::get('/attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');
        Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
        Route::get('/attendances/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendances.edit');
        Route::put('/attendances/{attendance}', [AttendanceController::class, 'update'])->name('attendances.update');
        Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');
    });

    // View routes - all authenticated users (MUST be after admin routes)
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/export/excel', [StudentController::class, 'exportExcel'])->name('students.exportExcel');
    Route::get('/students/export/pdf', [StudentController::class, 'exportPdf'])->name('students.exportPdf');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    
    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/export/excel', [TeacherController::class, 'exportExcel'])->name('teachers.exportExcel');
    Route::get('/teachers/export/pdf', [TeacherController::class, 'exportPdf'])->name('teachers.exportPdf');
    Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');
    
    Route::get('/parents', [ParentController::class, 'index'])->name('parents.index');
    Route::get('/parents/export/excel', [ParentController::class, 'exportExcel'])->name('parents.exportExcel');
    Route::get('/parents/export/pdf', [ParentController::class, 'exportPdf'])->name('parents.exportPdf');
    Route::get('/parents/{parent}', [ParentController::class, 'show'])->name('parents.show');
    
    Route::get('/class-grades', [ClassGradeController::class, 'index'])->name('class-grades.index');
    Route::get('/class-grades/{class_grade}', [ClassGradeController::class, 'show'])->name('class-grades.show');
    
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/export/excel', [CourseController::class, 'exportExcel'])->name('courses.exportExcel');
    Route::get('/courses/export/pdf', [CourseController::class, 'exportPdf'])->name('courses.exportPdf');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    
    Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::get('/grades/{grade}', [GradeController::class, 'show'])->name('grades.show');
    
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/{attendance}', [AttendanceController::class, 'show'])->name('attendances.show');
});

require __DIR__.'/auth.php';
