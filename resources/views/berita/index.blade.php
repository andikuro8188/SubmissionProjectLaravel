<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Berita</title>
</head>
<body>

    <h1>Daftar Data Berita</h1>

    @if (session('success'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="/berita/create">
        <button>Tambah Berita</button>
    </a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Berita</th>
                <th>Isi Berita</th>
                <th>Kategori Berita</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>

        
<tbody>
    @if ($berita->count() > 0)

        @foreach ($berita as $index => $item) 
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->judul_berita }}</td>
                <td>{{ \Illuminate\Support\Str::limit($item->isi_berita, 100) }}</td>
                <td>{{ $item->kategori_berita }}</td>
                <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
            </tr>
        @endforeach

    @else
        <tr>
            <td colspan="5">Belum ada data berita.</td>
        </tr>
    @endif
</tbody>

    </table>

</body>
</html>
