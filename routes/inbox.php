<?php

use Fr3on\Inbox\Http\Controllers\InboxController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InboxController::class, 'index'])->name('inbox.index');
Route::get('/{id}', [InboxController::class, 'show'])->name('inbox.show');
Route::post('/clear', [InboxController::class, 'clear'])->name('inbox.clear');
Route::delete('/{id}', [InboxController::class, 'delete'])->name('inbox.delete');
Route::post('/{id}/resend', [InboxController::class, 'resend'])->name('inbox.resend');
