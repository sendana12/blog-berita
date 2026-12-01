
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
</head>
<body>
    <h1>Tambah Kategori</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        <p>Nama Kategori</p>
        <input type="text" name="name" required>

        <p>Deskripsi</p>
        <textarea name="description"></textarea>

        <br><br>
        <button type="submit">Simpan Kategori</button>
    </form>

    <a href="{{ route('admin.categories.index') }}">Kembali</a>
</body>
</html>
