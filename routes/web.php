<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::prefix('account')->group(function () {
    Route::get('login', [AccountController::class, 'loginForm'])->name('login');
    Route::post('login', [AccountController::class, 'login'])->middleware('throttle:20,1');
    Route::get('register', [AccountController::class, 'registerForm']);
    Route::post('register', [AccountController::class, 'register'])->middleware('throttle:10,1');
    Route::post('logout', [AccountController::class, 'logout']);
    Route::post('stop-impersonation', [AccountController::class, 'stopImpersonation']);
});

Route::prefix('dashboard')->middleware('owner')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('settings', [DashboardController::class, 'settings']);
    Route::post('settings', [DashboardController::class, 'saveSettings']);
    Route::get('categories', [DashboardController::class, 'categories']);
    Route::post('categories/add', [DashboardController::class, 'addCategory']);
    Route::post('categories/discount', [DashboardController::class, 'setCategoryDiscount']);
    Route::post('categories/delete', [DashboardController::class, 'deleteCategory']);
    Route::get('discounts', [DashboardController::class, 'discounts']);
    Route::post('discounts/save', [DashboardController::class, 'saveDiscount']);
    Route::post('discounts/toggle', [DashboardController::class, 'toggleDiscount']);
    Route::post('discounts/delete', [DashboardController::class, 'deleteDiscount']);
    Route::get('announcements', [DashboardController::class, 'announcements']);
    Route::post('announcements/add', [DashboardController::class, 'addAnnouncement']);
    Route::post('announcements/save', [DashboardController::class, 'saveAnnouncement']);
    Route::post('announcements/toggle', [DashboardController::class, 'toggleAnnouncement']);
    Route::post('announcements/delete', [DashboardController::class, 'deleteAnnouncement']);
    Route::get('items', [DashboardController::class, 'items']);
    Route::get('items/form/{id?}', [DashboardController::class, 'itemForm'])->whereNumber('id');
    Route::post('items/form', [DashboardController::class, 'saveItem']);
    Route::post('items/featured', [DashboardController::class, 'toggleFeatured']);
    Route::post('items/delete', [DashboardController::class, 'deleteItem']);
    Route::get('tables', [DashboardController::class, 'tables']);
    Route::post('tables/add', [DashboardController::class, 'addTable']);
    Route::post('tables/delete', [DashboardController::class, 'deleteTable']);
    Route::get('tables/{id}/qr', [DashboardController::class, 'qr'])->whereNumber('id');
    Route::get('print', [DashboardController::class, 'printPage']);
    Route::get('orders', [DashboardController::class, 'orders']);
    Route::post('orders/status', [DashboardController::class, 'setOrderStatus']);
});

Route::prefix('admin')->group(function () {
    Route::get('login', [AdminController::class, 'loginForm']);
    Route::post('login', [AdminController::class, 'login'])->middleware('throttle:30,1');
    Route::middleware('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index']);
        Route::post('logout', [AdminController::class, 'logout']);
        Route::post('suspend', [AdminController::class, 'suspend']);
        Route::post('plan', [AdminController::class, 'setPlan']);
        Route::post('impersonate', [AdminController::class, 'impersonate']);
        Route::post('reset-password', [AdminController::class, 'resetPassword']);
    });
});

Route::get('m/{slug}', [MenuController::class, 'show']);
Route::post('m/{slug}/order', [MenuController::class, 'order']);
