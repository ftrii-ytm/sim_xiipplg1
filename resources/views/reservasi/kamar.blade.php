<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kamar Tersedia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Daftar Kamar Tersedia</h1>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if($kamar->isEmpty())
            <div class="alert alert-info">
                Maaf, tidak ada kamar tersedia saat ini.
            </div>
        @else
            <div class="row">
                @foreach($kamar as $k)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Kamar No. {{ $k->no_kamar }}</h5>
                            <p class="card-text">
                                <strong>Tipe:</strong> {{ $k->tipe_kamar }}<br>
                                <strong>Harga:</strong> Rp {{ number_format($k->harga_kamar, 0, ',', '.') }}/malam<br>
                                <strong>Status:</strong> 
                                <span class="badge bg-success">{{ $k->status_kamar }}</span>
                            </p>
                            <a href="{{ route('reservasi.create', ['id_kamar' => $k->id_kamar]) }}" 
                               class="btn btn-primary">
                                Reservasi Kamar Ini
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
        
        <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Kembali ke Home</a>
    </div>
</body>
</html>