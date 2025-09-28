<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\TestController;

// フォームを表示
Route::get('/', [TestController::class, 'index']);

// フォーム送信処理
Route::post('/calculate', [TestController::class, 'calculate']);
