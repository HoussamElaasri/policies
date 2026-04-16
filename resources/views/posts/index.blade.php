<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <a href="/posts/create">Add Post</a>

    @foreach ($posts as $post)
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->content }}</p>
        @can('update', $post)
        <a href="/posts/{{ $post->id }}/edit">Edit</a>
        @endcan

        @can('delete', $post)

        <form method="POST" action="/posts/{{ $post->id }}">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>

        @endcan

    @endforeach

        <form action="/logout" method="post">
        @csrf
        <button type="submit">logout</button>
        </form>

</body>

</html>
