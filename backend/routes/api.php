<?php

use App\Http\Controllers\Api\CustomerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
	Route::get('/user', function (Request $request) {
		return $request->user();
	});
});

//ローカル開発確認のためミドルウェアの外に置いておく
Route::controller(CustomerController::class)->group(function () {
	Route::get('/customers', 'index');
	Route::post('/customers', 'store');
	Route::get('/customers/{customer}', 'show'); // {customer} ←スラッシュいらない！
	Route::put('/customers/{customer}', 'update');
	Route::delete('/customers/{customer}', 'destroy');
});
