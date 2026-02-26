<?php

use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\SmsController;
use Illuminate\Support\Facades\Route;

Route::apiResource('projects', ProjectController::class);

Route::post('sms/send', [SmsController::class, 'send']);

Route::get('sms/history', [SmsController::class, 'history']);
