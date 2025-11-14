<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CustomLoginController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Auth::routes();
Route::get('login', [CustomLoginController::class, 'showLoginForm'])->name('custom.login');
Route::post('login', [CustomLoginController::class, 'login'])->name('login.post');
Route::post('logout', [CustomLoginController::class, 'logout'])->name('logout');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth:web,company')->group(function () {
    Route::resource('companies', CompanyController::class);
    Route::resource('employees', EmployeeController::class);
});
Route::get('/company/dashboard', [CompanyController::class, 'dashboard'])
    ->name('company.dashboard')
    ->middleware('auth:company');
Route::get('/company/profile', [CompanyController::class, 'companyProfile'])
    ->name('company.profile')
    ->middleware('auth:company');

Route::get('/employee/dashboard', [EmployeeController::class, 'dashboard'])
    ->name('employee.dashboard')
    ->middleware('auth:employee');
