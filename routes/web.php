<?php

use Illuminate\Support\Facades\Route;

// ── Controllers ──────────────────────────────────────────────────────────────

// Auth
use App\Http\Controllers\AuthController;

// Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TrainerController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\StudentBatchController;
use App\Http\Controllers\Admin\AttendenceController;
use App\Http\Controllers\Admin\feeController;
use App\Http\Controllers\Admin\PlacementController;
use App\Http\Controllers\Admin\ChatbotController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;

// Trainer
use App\Http\Controllers\Trainer\DashboardController as TrainerDashboardController;
use App\Http\Controllers\Trainer\BatchController     as TrainerBatchController;
use App\Http\Controllers\Trainer\StudentController   as TrainerStudentController;
use App\Http\Controllers\Trainer\AttendanceController as TrainerAttendanceController;
use App\Http\Controllers\Trainer\ProfileController   as TrainerProfileController;
use App\Http\Controllers\Trainer\ChatbotController   as TrainerChatbotController;

// Student
use App\Http\Controllers\Student\DashboardController  as StudentDashboardController;
use App\Http\Controllers\Student\ProfileController    as StudentProfileController;
use App\Http\Controllers\Student\AttendanceController as StudentAttendanceController;
use App\Http\Controllers\Student\FeeController        as StudentFeeController;
use App\Http\Controllers\Student\PlacementController  as StudentPlacementController;
use App\Http\Controllers\Student\ChatbotController    as StudentChatbotController;

// ── Public ────────────────────────────────────────────────────────────────────

Route::get('/', fn() => view('welcome'));

// Auth
Route::get('/login',  [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout',[AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ── Admin Panel ───────────────────────────────────────────────────────────────

Route::get('/admin-dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('admin.dashboard');

Route::middleware(['auth'])->prefix('admin')->group(function () {

    // Students
    Route::resource('students', StudentController::class);

    // Trainers
    Route::resource('trainers', TrainerController::class);

    // Courses
    Route::resource('courses', CourseController::class);

    // Batches
    Route::resource('student-batches', StudentBatchController::class);
    Route::get('/batches/{batch}/assign',  [StudentBatchController::class, 'assignStudents'])->name('batches.assign');
    Route::post('/batches/{batch}/assign', [StudentBatchController::class, 'storeAssignedStudents'])->name('batches.assign.store');

    // Attendance
    Route::resource('attendance', AttendenceController::class)->except(['show', 'edit', 'update']);

    // Fees
    Route::resource('fees', feeController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('/fees/student/{student}', [feeController::class, 'show'])->name('fees.show');
    Route::get('/fees-due',               [feeController::class, 'due'])->name('fees.due');

    // Placements
    Route::resource('placements', PlacementController::class)->except(['show']);
    Route::get('/placements-report', [PlacementController::class, 'report'])->name('placements.report');

    // AI Chatbot
    Route::get('/chatbot',          [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/send',    [ChatbotController::class, 'send'])->name('chatbot.send');
    Route::get('/chatbot/history',  [ChatbotController::class, 'history'])->name('chatbot.history');
    Route::delete('/chatbot/clear', [ChatbotController::class, 'clear'])->name('chatbot.clear');

    // Reports
    Route::get('/reports/students',   [ReportController::class, 'studentReport'])->name('reports.students');
    Route::get('/reports/attendance', [ReportController::class, 'attendanceReport'])->name('reports.attendance');
    Route::get('/reports/fees',       [ReportController::class, 'feeReport'])->name('reports.fees');

    // Settings
    Route::get('/settings',                       [SettingController::class, 'profile'])->name('settings.profile');
    Route::put('/settings/profile',               [SettingController::class, 'updateProfile'])->name('settings.profile.update');
    Route::put('/settings/password',              [SettingController::class, 'changePassword'])->name('settings.password.update');
    Route::get('/settings/users',                 [SettingController::class, 'manageUsers'])->name('settings.users');
    Route::post('/settings/users',                [SettingController::class, 'storeUser'])->name('settings.users.store');
    Route::patch('/settings/users/{user}/toggle', [SettingController::class, 'toggleStatus'])->name('settings.users.toggle');
    Route::delete('/settings/users/{user}',       [SettingController::class, 'destroyUser'])->name('settings.users.destroy');
});

// ── Trainer Panel ─────────────────────────────────────────────────────────────

Route::middleware(['auth', 'trainer'])->prefix('trainer')->name('trainer.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [TrainerDashboardController::class, 'index'])->name('dashboard');

    // Batches
    Route::get('/batches',         [TrainerBatchController::class, 'index'])->name('batches.index');
    Route::get('/batches/{batch}', [TrainerBatchController::class, 'show'])->name('batches.show');

    // Students
    Route::get('/students',            [TrainerStudentController::class, 'index'])->name('students.index');
    Route::get('/students/{student}',  [TrainerStudentController::class, 'show'])->name('students.show');

    // Attendance
    Route::get('/attendance',        [TrainerAttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/create', [TrainerAttendanceController::class, 'create'])->name('attendance.create');
    Route::post('/attendance',       [TrainerAttendanceController::class, 'store'])->name('attendance.store');

    // Profile
    Route::get('/profile',          [TrainerProfileController::class, 'index'])->name('profile');
    Route::put('/profile',          [TrainerProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [TrainerProfileController::class, 'changePassword'])->name('password.update');

    // AI Chatbot
    Route::get('/chatbot',          [TrainerChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/send',    [TrainerChatbotController::class, 'send'])->name('chatbot.send');
    Route::get('/chatbot/history',  [TrainerChatbotController::class, 'history'])->name('chatbot.history');
    Route::delete('/chatbot/clear', [TrainerChatbotController::class, 'clear'])->name('chatbot.clear');
});

// ── Student Panel ─────────────────────────────────────────────────────────────

Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

    // Attendance
    Route::get('/attendance', [StudentAttendanceController::class, 'index'])->name('attendance.index');

    // Fees
    Route::get('/fees', [StudentFeeController::class, 'index'])->name('fees.index');

    // Placement
    Route::get('/placement', [StudentPlacementController::class, 'index'])->name('placement.index');

    // Profile
    Route::get('/profile',          [StudentProfileController::class, 'index'])->name('profile');
    Route::put('/profile',          [StudentProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [StudentProfileController::class, 'changePassword'])->name('password.update');

    // AI Chatbot
    Route::get('/chatbot',          [StudentChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/send',    [StudentChatbotController::class, 'send'])->name('chatbot.send');
    Route::get('/chatbot/history',  [StudentChatbotController::class, 'history'])->name('chatbot.history');
    Route::delete('/chatbot/clear', [StudentChatbotController::class, 'clear'])->name('chatbot.clear');
});
