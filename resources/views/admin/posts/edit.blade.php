
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Postingan</title>
</head>
<body>
    <h1>Edit Postingan</h1>

    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p>Judul</p>
        <input type="text" name="title" value="{{ $post->title }}" required>

        <p>Kategori</p>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <p>Ringkasan</p>
        <textarea name="excerpt">{{ $post->excerpt }}</textarea>

        <p>Isi Berita</p>
        <textarea name="body" required>{{ $post->body }}</textarea>

        <p>Ganti Gambar</p>
        <input type="file" name="image">

        <p><input type="checkbox" name="is_featured" value="1" {{ $post->is_featured ? 'checked' : '' }}> Unggulan</p>
        <p><input type="checkbox" name="is_published" value="1" {{ $post->is_published ? 'checked' : '' }}> Terbitkan</p>

        <button type="submit">Update</button>
    </form>
</body>
</html>
