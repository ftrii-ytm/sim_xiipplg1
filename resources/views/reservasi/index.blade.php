<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Reservasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3 class="mb-4">Riwayat Reservasi</h3>

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th>ID Reservasi</th>
                <th>Nama Tamu</th>
                <th>No Kamar</th>
                <th>Status Reservasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($reservasi as $r)
            <tr>
                <td>{{ $r->id_reservasi }}</td>
                <td>{{ $r->nama_tamu }}</td>
                <td>{{ $r->no_kamar }}</td>
                <td>{{ ucfirst($r->status_reservasi) }}</td>
                <td>
                    <form method="POST" action="{{ route('reservasi.update', $r->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="d-flex gap-2">
                            <select name="status_reservasi" class="form-select form-select-sm">
                                <option value="booking" {{ $r->status_reservasi=='booking' ? 'selected' : '' }}>
                                    Booking
                                </option>
                                <option value="check in" {{ $r->status_reservasi=='check in' ? 'selected' : '' }}>
                                    Check In
                                </option>
                                <option value="selesai" {{ $r->status_reservasi=='selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                                <option value="batal" {{ $r->status_reservasi=='batal' ? 'selected' : '' }}>
                                    Batal
                                </option>
                            </select>

                            <button class="btn btn-primary btn-sm">
                                Update
                            </button>
                        </div>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">
        Kembali ke Dashboard
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
