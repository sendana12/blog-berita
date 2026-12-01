
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Postingan</title>
</head>
<body>
    <h1>Data Postingan</h1>
    <a href="{{ route('admin.posts.create') }}">Tambah Postingan</a>

    @foreach($posts as $post)
        <hr>
        <h3>{{ $post->title }}</h3>
        <p>{{ $post->category->name ?? '-' }}</p>
        <p>{{ $post->excerpt }}</p>

        <a href="{{ route('admin.posts.edit', $post) }}">Edit</a>

        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Hapus postingan?')">Hapus</button>
        </form>
    @endforeach

    {{ $posts->links() }}
</body>
</html>
