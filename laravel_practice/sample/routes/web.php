<?php
// ルートを定義する/route file
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/blogs', [\App\Http\Controllers\BlogController::class, 'index']);
// パスが/blogs・HTTPメソッドがGET, BlogController のindexアクションを実行するよう定義
Route::get('/blogs/create', [\App\Http\Controllers\BlogController::class, 'create']);
Route::post('/blogs', [\App\Http\Controllers\BlogController::class, 'store']);
Route::get('blogs/{id}', [\App\Http\Controllers\BlogController::class, 'show']);
Route::get('blogs/{blog}/edit', [\App\Http\Controllers\BlogController::class, 'edit']);
Route::put('blogs/{blog}', [\App\Http\Controllers\BlogController::class, 'update']);
Route::get('blogs/{blog}/delete', [\App\Http\Controllers\BlogController::class, 'delete']);
Route::delete('blogs/{blog}', [\App\Http\Controllers\BlogController::class, 'destroy']);
