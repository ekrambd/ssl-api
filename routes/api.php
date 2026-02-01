<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('generate-token', [ApiController::class, 'generateToken']);
Route::post('transactions', [ApiController::class, 'transactions']);
Route::post('transaction-details', [ApiController::class, 'transactionDetails']);