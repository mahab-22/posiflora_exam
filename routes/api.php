<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/notifications', [NotificationController::class, 'index']);
Route::get('/viewNotifications', [NotificationController::class, 'view']);
