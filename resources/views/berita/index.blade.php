
<!DOCTYPE html>
<html>
<head>
    <title>Data Berita</title>
</head>
<body>

    <h2>Data Berita</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="/berita/create">+ Tambah Berita</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>No</th>
            <th>Judul Berita</th>
            <th>Isi Berita</th>
            <th>Kategori Berita</th>
            <th>Tanggal Dibuat</th>
        </tr>

        @foreach($berita as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->judul_berita }}</td>

            <td>
                {{ Str::limit($item->isi_berita, 100) }}
            </td>

            <td>{{ $item->kategori_berita }}</td>

            <td>{{ $item->created_at }}</td>
        </tr>
        @endforeach

    </table>

</body>
</html>