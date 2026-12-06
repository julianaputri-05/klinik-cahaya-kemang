<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Daftar Kegiatan - Klinik Cahaya Kemang</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #1E293B;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #123763;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            color: #123763;
        }

        .header p {
            margin: 4px 0 0;
            color: #64748B;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #CBD5E1;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #123763;
            color: #FFFFFF;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #F8FAFC;
        }

        img {
            width: 75px;
            height: auto;
            border-radius: 4px;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Laporan Daftar Kegiatan</h2>
        <p>Klinik Cahaya Kemang &mdash; Dicetak pada {{ now()->format('d M Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 4%;">No</th>
                <th class="text-center" style="width: 12%;">Gambar</th>
                <th style="width: 20%;">Judul</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 15%;">Lokasi</th>
                <th style="width: 25%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kegiatans as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        @if ($item->gambar && file_exists(public_path($item->gambar)))
                            <img src="{{ public_path($item->gambar) }}" alt="{{ $item->judul }}">
                        @else
                            -
                        @endif
                    </td>
                    <td><strong>{{ $item->judul }}</strong></td>
                    <td>{{ $item->tanggal->format('d M Y') }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($item->deskripsi, 120) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data kegiatan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
