<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>Blog App</title>
</head>

<body>
    <p>
        <strong>Title:</strong>
        {{ $blog->title }} {{-- (1) <% @blog.title %> --}}
    </p>

    <p>
        <strong>Content:</strong>
        {{ $blog->content }} {{-- @blog.content --}}
    </p>
    <p>
        <a href="/blogs">Back</a> | {{-- 一覧画面に戻る --}}
        <a href="{{ url("/blogs/$blog->id/edit") }}">Edit</a> {{-- 編集画面へ --}}
    </p>
</body>

</html>
