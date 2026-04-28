<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailListController;
use App\Http\Controllers\ArchivedEmailController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/dashboard/email-list', [EmailListController::class, 'index'])->name('email-list');
Route::post('/dashboard/email-list/archive/{email}', [EmailListController::class, 'archive'])->name('email.archive');
Route::post('/dashboard/email-list/archive-selected', [EmailListController::class, 'archiveSelected'])->name('email.archive-selected');
Route::post('/dashboard/email-list/copy-selected', [EmailListController::class, 'copySelected'])->name('email.copy-selected');
Route::post('/dashboard/email-list/archive-csv', [EmailListController::class, 'archiveCsv'])->name('email.archive-csv');

Route::get('/dashboard/archived-emails', [ArchivedEmailController::class, 'index'])->name('archived-emails');
Route::post('/dashboard/archived-emails/restore/{archivedEmail}', [ArchivedEmailController::class, 'restore'])->name('archived.restore');
Route::delete('/dashboard/archived-emails/delete/{archivedEmail}', [ArchivedEmailController::class, 'delete'])->name('archived.delete');
