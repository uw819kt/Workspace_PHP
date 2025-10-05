<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>Blog App</title>
</head>

<body>
    <h1>New Blog</h1>
    <form action="/blogs" method="post"> {{-- （1） --}}
        {{-- formの送信先をblogsと指定し、データの送信方法としてpostを定義 --}}
        @csrf {{-- CSRF対策を行うためのトークンを発行するために必要なコード --}}
        <p><label>Title:<input type="text" name="title" size="30" /></label></p>

        <p><label>Content:
                <textarea name="content" cols="32" rows="8"></textarea>
            </label></p>

        <input type="submit" value="Create Blog">
    </form>
    <p><a href="/blogs">Back</a></p> {{-- （2）一覧画面に戻るためのリンク --}}
</body>

</html>
