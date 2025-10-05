<?php
namespace App\Http\Controllers;

use App\Models\Blog; // ---(A)追加
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::all(); // ---（1）Eloquent Collection
        // データ型 => Illuminate\Database\Eloquent\Collection
        return view('blogs.index', compact('blogs')); // ---(2)
        /* 第一引数 => responces.viewsディレクトリ内のblogs/indexを指定
           ネストする場合は . でつなぐ
           第二引数 => ビューで使用するデータの配列compact('blogs')を指定
           キーと変数名が同じ時はcompactを使って簡潔に書くことができる
        */
    }
}

/*
1.Blogモデルをuseすることで使用できるように定義...(A)
2.Blogモデルの持っているallメソッドを利用して、Blogモデルの全てのレコードを取得...(1)
viewヘルパを使ってビューを返す...(2)
*/
