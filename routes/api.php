<?php
use App\Http\Controllers\MpesaCallbackController;

Route::post('/mpesa/callback', [
    MpesaCallbackController::class,
    'handle'
]);