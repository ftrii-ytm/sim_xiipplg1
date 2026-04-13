<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kamar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            padding: 20px;
        }

        h1 {
            margin-bottom: 15px;
        }

        a {
            text-decoration: none;
            color: #000;
        }

        .btn {
            padding: 6px 12px;
            border: 1px solid #000;
            background: #fff;
            cursor: pointer;
        }

        .btn:hover {
            background: #f2f2f2;
        }

        .filter {
            margin: 15px 0;
        }

        select {
            padding: 6px;
            margin-right: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th, table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        .aksi {
            display: flex;
            gap: 5px;
        }

        form {
            margin: 0;
        }
    </style>
</head>
<body>

<h1>Data Kamar</h1>

<a href="{{ route('datakamar.create') }}" class="btn">+ Tambah Kamar</a>

<form method="GET" class="filter">
    <select name="tipe_kamar">
        <option value="">-- Tipe Kamar --</option>
        <option value="standard">Standard</option>
        <option value="duluxe">Duluxe</option>
        <option value="suite">Suite</option>
    </select>

    <select name="status_kamar">
        <option value="">-- Status --</option>
        <option value="tersedia">Tersedia</option>
        <option value="tidak tersedia">Tidak Tersedia</option>
    </select>

    <button class="btn">Cari</button>
</form>

<table>
    <tr>
        <th>No Kamar</th>
        <th>Tipe</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($datakamar as $k)
    <tr>
        <td>{{ $k->no_kamar }}</td>
        <td>{{ $k->tipe_kamar }}</td>
        <td>{{ $k->status_kamar }}</td>
        <td class="aksi">
            <a href="{{ route('datakamar.edit',$k->id) }}" class="btn">Edit</a>

            <form action="{{ route('datakamar.destroy',$k->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn" onclick="return confirm('Yakin hapus?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>
