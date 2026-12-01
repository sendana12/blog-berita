
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Postingan</title>
</head>
<body>
    <h1>Tambah Postingan</h1>

    <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <p>Judul</p>
        <input type="text" name="title" required>

        <p>Kategori</p>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <p>Ringkasan</p>
        <textarea name="excerpt"></textarea>

        <p>Isi Berita</p>
        <textarea name="body" required></textarea>

        <p>Gambar</p>
        <input type="file" name="image">

        <p><input type="checkbox" name="is_featured" value="1"> Unggulan</p>
        <p><input type="checkbox" name="is_published" value="1"> Terbitkan</p>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Postingan</title>
</head>
<body>
<h1>Tambah Postingan</h1>

<form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <p>Judul Postingan</p>
    <input type="text" name="title" required>

    <p>Kategori</p>
    <select name="category_id" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>

    <p>Ringkasan</p>
    <textarea name="excerpt"></textarea>

    <p>Isi Postingan</p>
    <textarea name="body" rows="8" required></textarea>

    <p>Gambar</p>
    <input type="file" name="image" accept="image/*">

    <p><label><input type="checkbox" name="is_featured" value="1"> Postingan Unggulan</label></p>
    <p><label><input type="checkbox" name="is_published" value="1"> Publikasikan</label></p>

    <button type="submit">Simpan Postingan</button>
</form>

<a href="{{ route('admin.posts.index') }}">Kembali</a>
</body>
</html>
