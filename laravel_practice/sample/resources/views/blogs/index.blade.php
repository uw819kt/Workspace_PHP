<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>Blog App</title>
</head>

<body>
    <h1>Blogs</h1>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Content</th>
                <th colspan="3"></th>
            </tr>
        </thead>
        {{-- <% @blogs.each do |blog|と共通 %> --}}
        @foreach ($blogs as $blog)
            {{-- (1) --}}
            <tr>
                <td>{{ $blog->title }}</td> {{-- (2) --}}
                <td>{{ $blog->content }}</td>
                {{-- blog.titleやblog.contentと共通 --}}
            </tr>
        @endforeach {{-- <% end %>と同じ役割 --}}
    </table>
    <br>
    <a href="/blogs/create">New Blog</a> {{-- createへ遷移するためのリンク --}}
</body>

</html>
