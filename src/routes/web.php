<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// 首頁導向登入
Route::get('/', function () {
    return redirect()->route('login');
});

// 登入/登出
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 超級管理員路由
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // 搭伙管理
    Route::get('/assign-meal', [AdminController::class, 'assignMeal'])->name('assign-meal');
    Route::post('/assign-meal', [AdminController::class, 'storeMeal'])->name('store-meal');
    Route::get('/batch-meal', [AdminController::class, 'batchMeal'])->name('batch-meal');
    Route::post('/batch-meal', [AdminController::class, 'storeBatchMeal'])->name('store-batch-meal');

    // 止伙管理
    Route::get('/cancel-meal', [AdminController::class, 'cancelMeal'])->name('cancel-meal');
    Route::post('/cancel-meal/search', [AdminController::class, 'searchMeals'])->name('search-meals');
    Route::delete('/meal/{meal}', [AdminController::class, 'deleteMeal'])->name('delete-meal');
    Route::post('/batch-delete-meal', [AdminController::class, 'batchDeleteMeal'])->name('batch-delete-meal');

    // 報表
    Route::get('/report', [AdminController::class, 'report'])->name('report');

    // 員工管理
    Route::get('/employees', [AdminController::class, 'employees'])->name('employees');
    Route::get('/employees/create', [AdminController::class, 'createEmployee'])->name('create-employee');
    Route::post('/employees', [AdminController::class, 'storeEmployee'])->name('store-employee');

    // 使用者管理
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('create-user');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('store-user');
});

// 部門主管路由
Route::prefix('manager')->middleware(['auth', 'role:manager'])->name('manager.')->group(function () {
    Route::get('/', [ManagerController::class, 'dashboard'])->name('dashboard');
    Route::get('/assign-meal', [ManagerController::class, 'assignMeal'])->name('assign-meal');
    Route::post('/assign-meal', [ManagerController::class, 'storeMeal'])->name('store-meal');
    Route::get('/cancel-meal', [ManagerController::class, 'cancelMeal'])->name('cancel-meal');
    Route::delete('/meal/{meal}', [ManagerController::class, 'deleteMeal'])->name('delete-meal');
});

// 一般員工路由
Route::prefix('user')->middleware(['auth', 'role:employee,manager,admin'])->name('user.')->group(function () {
    Route::get('/', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/order-meal', [UserController::class, 'orderMeal'])->name('order-meal');
    Route::post('/order-meal', [UserController::class, 'storeMeal'])->name('store-meal');
    Route::get('/my-meals', [UserController::class, 'myMeals'])->name('my-meals');
    Route::get('/cancel-meal', [UserController::class, 'cancelMeal'])->name('cancel-meal');
    Route::delete('/meal/{meal}', [UserController::class, 'deleteMeal'])->name('delete-meal');
});
