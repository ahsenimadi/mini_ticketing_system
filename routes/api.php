<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\Admin\TicketAdminController;

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function () {

    // User Tickets
    Route::get('/tickets',[TicketController::class,'index']);
    Route::post('/tickets',[TicketController::class,'store']);
    Route::put('/tickets/{ticket}',[TicketController::class,'update']);
    Route::post('/tickets/{ticket}/close',[TicketController::class,'close']);

    // Replies
    Route::post('/tickets/{ticket}/replies',[ReplyController::class,'store']);

    // Admin
    Route::get('/admin/tickets',[TicketAdminController::class,'index']);
    Route::post('/admin/tickets/{ticket}/status',[TicketAdminController::class,'changeStatus']);
});
