<?php
// ルートを定義する/route file
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/blogs', [\App\Http\Controllers\BlogController::class, 'index']); // 追加
// パスが/blogs・HTTPメソッドがGET, BlogController のindexアクションを実行するよう定義
