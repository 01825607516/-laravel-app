 <?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicPagesController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\TaskController; 
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\EmployeeManagementController;

/*
|--------------------------------------------------------------------------
| Public Routes (যে কেউ দেখতে পারবে)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', [PublicPagesController::class, 'about'])->name('about');
Route::get('/features', [PublicPagesController::class, 'features'])->name('features');
Route::get('/contact', [PublicPagesController::class, 'contact'])->name('contact');


/*
|--------------------------------------------------------------------------
| Admin Routes (শুধুমাত্র লগইন করা অ্যাডমিনরা ঢুকতে পারবে)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    // ড্যাশবোর্ড
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Employee Management Routes
    Route::get('/employees', [EmployeeManagementController::class, 'index'])->name('admin.employees.index');
    Route::get('/employees/create', [EmployeeManagementController::class, 'create'])->name('admin.employees.create');
    Route::post('/employees/store', [EmployeeManagementController::class, 'store'])->name('admin.employees.store');

    // ডিপার্টমেন্ট ম্যানেজমেন্ট
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');

    // ডেজিগনেশন ম্যানেজমেন্ট
    Route::get('/designations', [DesignationController::class, 'index'])->name('designations.index');
    Route::post('/designations', [DesignationController::class, 'store'])->name('designations.store');

    // ইমপ্লয়ি রিসোর্স রুট
    Route::resource('employees-resource', EmployeeController::class);

    // হাজিরা বা অ্যাটেনডেন্স ম্যানেজমেন্ট (অ্যাডমিন ভিউ)
    Route::get('/attendance/daily', [AttendanceController::class, 'dailyAttendance'])->name('admin.attendance.daily');
    Route::get('/attendance/monthly', [AttendanceController::class, 'monthlyAttendance'])->name('admin.attendance.monthly');

    // ছুটি ম্যানেজমেন্ট (অ্যাডমিন ভিউ)
    Route::get('/leaves/pending', [LeaveController::class, 'adminIndex'])->name('admin.leaves.index');
    Route::post('/leaves/{id}/status', [LeaveController::class, 'updateStatus'])->name('admin.leaves.status');
    Route::get('/leave-types', function () {
        return view('admin.leaves.types');
    })->name('admin.leaves.types');
  
    // টাস্ক ম্যানেজমেন্ট (অ্যাডমিন)
    Route::get('/tasks', [TaskController::class, 'adminIndex'])->name('admin.tasks.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('admin.tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('admin.tasks.store');
    
    // স্যালারি ও পে-স্লিপ (অ্যাডমিন)
    Route::get('/salaries', [SalaryController::class, 'adminIndex'])->name('admin.salaries.index');
    Route::post('/salaries', [SalaryController::class, 'store'])->name('admin.salaries.store');
    Route::get('/salaries/{id}/payslip', [SalaryController::class, 'payslip'])->name('admin.salaries.payslip');
    Route::get('/admin-payslips', [SalaryController::class, 'adminPayslips'])->name('admin.salaries.archive');
    
    // System & Reports Routes
    Route::get('/reports', function () {
        return view('admin.reports.index');
    })->name('admin.reports.index');

    Route::get('/settings', function () {
        return view('admin.settings.index');
    })->name('admin.settings.index');
    
});
    

/*
|--------------------------------------------------------------------------
| Employee Routes (শুধুমাত্র লগইন করা ইমপ্লয়িরা ঢুকতে পারবে)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'employee'])->prefix('employee')->group(function () {
    
    // ড্যাশবোর্ড
    Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('employee.dashboard');
    
    // হাজিরা (Check-In / Check-Out / History)
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');
    Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('employee.attendance.history');

    // ছুটির আবেদন ও লিস্ট
    Route::get('/my-leaves', [LeaveController::class, 'index'])->name('employee.leaves.index');
    Route::post('/my-leaves', [LeaveController::class, 'store'])->name('employee.leaves.store');
    
    // টাস্ক স্ট্যাটাস আপডেট
    Route::post('/tasks/{id}/status', [TaskController::class, 'updateStatus'])->name('employee.tasks.update');

    // পে-স্লিপ ও স্যালারি
    Route::get('/my-salaries', [SalaryController::class, 'employeeIndex'])->name('employee.salaries.index');
    Route::get('/my-salaries/{id}/payslip', [SalaryController::class, 'payslip'])->name('employee.salaries.payslip');
    
    // My Profile Page Routes (ফিক্সড করা হলো)
    Route::get('/profile', [EmployeeController::class, 'profile'])->name('employee.profile');
    Route::get('/profile-edit', [EmployeeController::class, 'profile'])->name('profile.edit');
    Route::post('/profile/update', [EmployeeController::class, 'updateProfile'])->name('employee.profile.update');

    // Settings Page Routes
    Route::get('/settings', [EmployeeController::class, 'settings'])->name('employee.settings');
    Route::post('/settings/password', [EmployeeController::class, 'changePassword'])->name('employee.password.change');
    
});

require __DIR__.'/auth.php';