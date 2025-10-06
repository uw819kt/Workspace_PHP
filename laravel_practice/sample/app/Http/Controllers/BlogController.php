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

    public function create() // --- (1)
    {
        // Railsのnewアクション
        return view('blogs.create'); //newのビューを表示
    }

    public function store(Request $request) // --- (2)
    {
        // Railsのcreateアクション
        $blog = new Blog(); // フォームで使う空のモデル作成/@blog = Blog.new
        $blog->title = $request->title;
        $blog->content = $request->content;
        // パラメータをモデルに代入/@blog.new = Blog.new(blog_params)
        $blog->save(); // モデル保存処理/@blog.save

        return redirect('blogs'); // blogsという名前のURLにリダイレクト
    }

    public function show($id)
    {
        $blog = Blog::find($id); // idに基づきデータ1件取得/@blog = Blog.find(params[:id])
        return view('blogs.show', compact('blog')); // showのビューを表示
    }

    public function edit($id) // --- (1)
    {
        $blog = Blog::find($id); // --- (2) idに基づきデータ1件取得/@blog = Blog.find(params[:id])
        return view('blogs.edit', compact('blog')); // --- (3) editのビューを表示
    }

    public function update(Request $request, $id) // --- (4)
    {
        $blog = Blog::find($id); // --- (5)
        $blog->title = $request->title;
        $blog->content = $request->content;
        $blog->save(); // --- (6)

        return redirect("blogs/$id");
    }

    public function delete($id)
    {
        $blog = Blog::find($id);
        return view('blogs.delete', compact('blog'));
    }

    public function destroy($id)
    {
        $blog = Blog::find($id);
        $blog->delete();
        return redirect('blogs');
    }
}

/*
index action
1.Blogモデルをuseすることで使用できるように定義...(A)
2.Blogモデルの持っているallメソッドを利用して、Blogモデルの全てのレコードを取得...(1)
viewヘルパを使ってビューを返す...(2)

create action
viewで第一引数にblogs.createを指...(1)

store action...(2)
1.Blogモデルからインスタンス$blogを生成
2.入力された titleとcontentをそれぞれ指定、それぞれのプロパティに代入して保持
3.$blogにsaveメソッドを使って保存
4.redirectを使ってblogsを指定することで、保存後のページの遷移先を定義

show action
1.find($id)はblogsテーブルのidに$idの値を持ったレコードを一つ取得、変数$blogに代入
2.viewと引数を用いて、ビューに戻り値を渡す

edit action
1.find($id)はblogsテーブルのidに$idの値を持ったレコードを一つ取得、変数$blogに代入
2.viewと引数を用いて、ビューに戻り値を渡す

update action
1.更新するレコードをfindで取得
2.入力された titleとcontentをそれぞれ指定、それぞれのプロパティに代入して保持
3.$blogにsaveメソッドを使って更新(updateを使うこともできる)
4.redirectを使ってblogsを指定することで、更新後のページの遷移先を定義
*/
