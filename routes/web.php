<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\HomeController;  
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CategoryController;

Route::get('/', [DesignController::class, 'welcome'])->name('home');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.page');
Route::get('/category/{id}', [DesignController::class, 'category'])->name('design.category');

Route::get('/contact', function () {
    $categories = \App\Models\Category::all(); 
    return view('contact', compact('categories')); 
})->name('contact.show');

Route::post('/contact/send', [ContactController::class, 'store'])->name('contact.send');

Route::get('admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('admin/login', [AuthController::class, 'login'])->name('login.post');
Route::post('admin/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::resource('admin/designs', DesignController::class)->names([
        'index' => 'designs.index'
    ]);

    Route::resource('admin/categories', CategoryController::class)->names([
        'index'   => 'categories.index',
        'create'  => 'categories.create',
        'store'   => 'categories.store',
        'edit'    => 'categories.edit',
        'update'  => 'categories.update',
        'destroy' => 'categories.destroy',
    ]);

    Route::get('/admin/messages', [ContactController::class, 'index'])->name('messages.index');
    Route::delete('/admin/messages/{id}', [ContactController::class, 'destroy'])->name('messages.destroy');
});