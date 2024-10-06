<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\RequisitionController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    // return view('welcome');
    return redirect()->to('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [SiteController::class, 'index'])->name('dashboard');
    Route::get('attendance/index', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('attendance/create/{unit_id}', [AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('attendance/create/{unit_id}', [AttendanceController::class, 'create'])->name('attendance.create');
    Route::get('attendance/edit/{date_taken}/{unit_id}', [AttendanceController::class, 'edit'])->name('attendance.edit');
    Route::post('attendance/edit/{date_taken}/{unit_id}', [AttendanceController::class, 'edit'])->name('attendance.edit');
    Route::get('user/index', [UserController::class, 'index'])->name('user.index');
    Route::get('user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('user/create', [UserController::class, 'create'])->name('user.create');
    Route::get('user/edit/{user_id}', [UserController::class, 'edit'])->name('user.edit');
    Route::post('user/edit/{user_id}', [UserController::class, 'edit'])->name('user.edit');
    Route::get('user/delete/{user_id}', [UserController::class, 'delete'])->name('user.delete');
    Route::get('requisition/index', [RequisitionController::class, 'index'])->name('requisition.index');
    Route::get('requisition/create', [RequisitionController::class, 'create'])->name('requisition.create');
    Route::post('requisition/create', [RequisitionController::class, 'create'])->name('requisition.create');
    Route::get('requisition/edit/{requisition_id}', [RequisitionController::class, 'edit'])->name('requisition.edit');
    Route::post('requisition/edit/{requisition_id}', [RequisitionController::class, 'edit'])->name('requisition.edit');
    Route::get('requisition/delete/{requisition_id}', [RequisitionController::class, 'delete'])->name('requisition.delete');
    Route::get('requisition/{requisition_id}/update-status/{status}', [RequisitionController::class, 'update_status'])->name('requisition.update_status');
    Route::post('requisition/upload-file', [RequisitionController::class, 'upload_file'])->name('requisition.upload_file');
    Route::post('requisition/delete-file', [RequisitionController::class, 'delete_file'])->name('requisition.delete_file');
    Route::get('reports/attendance', [ReportController::class, 'attendance'])->name('report.attendance');
    Route::post('reports/attendance', [ReportController::class, 'attendance'])->name('report.attendance');
    // Route::get('send', 'NotifyController@index');
    Route::get('mail', function () {
        $msg = "approved";
        return (new App\Notifications\RequisitionStatusUpdate($msg))
                    ->toMail($msg);
    });
});

require __DIR__.'/auth.php';
