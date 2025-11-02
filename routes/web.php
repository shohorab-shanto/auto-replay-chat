<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Admin\ChatAdminController;
use App\Http\Controllers\Admin\AutoReplyRuleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Guest chat endpoints
Route::post('/guest/chats', [ChatController::class, 'start'])->name('guest.chats.start');
Route::get('/guest/chats/{uuid}', [ChatController::class, 'show'])->name('guest.chats.show');
Route::post('/guest/chats/{uuid}/messages', [ChatController::class, 'sendMessage'])->name('guest.chats.message');

// Admin panel routes (accessible to any authenticated user)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/chats', [ChatAdminController::class, 'index'])->name('admin.chats.index');
    Route::get('/admin/chats/{chat}', [ChatAdminController::class, 'show'])->name('admin.chats.show');
    Route::post('/admin/chats/{chat}/assign', [ChatAdminController::class, 'assign'])->name('admin.chats.assign');
    Route::post('/admin/chats/{chat}/unassign', [ChatAdminController::class, 'unassign'])->name('admin.chats.unassign');
    Route::post('/admin/chats/{chat}/toggle-auto-reply', [ChatAdminController::class, 'toggleAutoReply'])->name('admin.chats.toggle');

    Route::get('/admin/rules', [AutoReplyRuleController::class, 'index'])->name('admin.rules.index');
    Route::get('/admin/rules/create', [AutoReplyRuleController::class, 'create'])->name('admin.rules.create');
    Route::post('/admin/rules', [AutoReplyRuleController::class, 'store'])->name('admin.rules.store');
    Route::get('/admin/rules/{rule}/edit', [AutoReplyRuleController::class, 'edit'])->name('admin.rules.edit');
    Route::put('/admin/rules/{rule}', [AutoReplyRuleController::class, 'update'])->name('admin.rules.update');
    Route::delete('/admin/rules/{rule}', [AutoReplyRuleController::class, 'destroy'])->name('admin.rules.destroy');
});
