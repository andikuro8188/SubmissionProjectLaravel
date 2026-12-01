<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
</head>
<body>

    <h1>Form Tambah Berita</h1>

    <a href="/berita">Kembali ke Data Berita</a>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/berita" method="POST">
        @csrf

        <label>Judul Berita</label><br>
        <input type="text" name="judul_berita"
            value="{{ old('judul_berita') }}"><br><br>

        <label>Isi Berita</label><br>
        <textarea name="isi_berita" rows="5" cols="40">{{ old('isi_berita') }}</textarea><br><br>

        <label>Kategori Berita</label><br>
        <select name="kategori_berita">
            <option value="">-- Pilih Kategori --</option>
            <option value="Politik">Politik</option>
            <option value="Ekonomi">Ekonomi</option>
            <option value="Olahraga">Olahraga</option>
            <option value="Teknologi">Teknologi</option>
            <option value="Pendidikan">Pendidikan</option>
        </select><br><br>

        <button type="submit">Simpan Berita</button>
    </form>

</body>
</html>
