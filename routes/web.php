<?php

use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\AutherController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookIssueController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;

use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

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
    return view('welcome');
})->middleware('guest');
Route::post('/', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// Route::post('/Change-password', [LoginController::class, 'changePassword'])->name('change_password');


Route::middleware(['auth', 'audit'])->group(function () {
    Route::get('change-password',[dashboardController::class,'change_password_view'])->name('change_password_view');
    Route::post('change-password',[dashboardController::class,'change_password'])->name('change_password');
    Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard');

    Route::resource('/students', StudentController::class);
    Route::resource('/books', BookController::class);
    Route::resource('/teachers', TeacherController::class);
    Route::resource('/book_issue', BookIssueController::class);
    Route::resource('/reports', ReportsController::class);
    Route::get('/reports/date-wise', [ReportsController::class, 'date_wise'])->name('reports.date_wise');
    Route::post('/reports/date-wise', [ReportsController::class, 'generate_date_wise_report'])->name('reports.generate_date_wise_report');
    Route::get('/reports/month-wise', [ReportsController::class, 'month_wise'])->name('reports.month_wise');
    Route::post('/reports/month-wise', [ReportsController::class, 'generate_month_wise_report'])->name('reports.generate_month_wise_report');
    Route::get('/reports/not-returned', [ReportsController::class, 'not_returned'])->name('reports.not_returned');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings');
});
