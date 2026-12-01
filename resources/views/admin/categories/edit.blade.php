
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
</head>
<body>
    <h1>Edit Kategori</h1>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <p>Nama Kategori</p>
        <input type="text" name="name" value="{{ $category->name }}" required>

        <p>Deskripsi</p>
        <textarea name="description">{{ $category->description }}</textarea>

        <br><br>
        <button type="submit">Update Kategori</button>
    </form>

    <a href="{{ route('admin.categories.index') }}">Kembali</a>
</body>
</html>
