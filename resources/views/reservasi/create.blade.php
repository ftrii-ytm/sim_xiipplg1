<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Reservasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Form Reservasi</h1>
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @if(isset($kamar))
            <div class="alert alert-info mb-4">
                Anda memilih: <strong>Kamar {{ $kamar->no_kamar }} ({{ $kamar->tipe_kamar }})</strong>
            </div>
        @endif
        
        <form action="{{ route('reservasi.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="id_kamar" class="form-label">Pilih Kamar</label>
                <select name="id_kamar" id="id_kamar" class="form-control" required>
                    <option value="">-- Pilih Kamar --</option>
                    @foreach($allKamar as $k)
                        <option value="{{ $k->id_kamar }}" 
                            data-harga="{{ $k->harga_kamar }}"
                            {{ (isset($kamar) && $k->id_kamar == $kamar->id_kamar) ? 'selected' : '' }}>
                            Kamar {{ $k->no_kamar }} - {{ $k->tipe_kamar }} 
                            (Rp {{ number_format($k->harga_kamar, 0, ',', '.') }}/malam)
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_tamu" class="form-label">Nama Tamu</label>
                    <input type="text" name="nama_tamu" id="nama_tamu" class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="no_hp" class="form-label">No. HP</label>
                    <input type="text" name="no_hp" id="no_hp" class="form-control" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="check_in" class="form-label">Check-in</label>
                    <input type="date" name="check_in" id="check_in" class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="check_out" class="form-label">Check-out</label>
                    <input type="date" name="check_out" id="check_out" class="form-control" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="jumlah_tamu" class="form-label">Jumlah Tamu</label>
                <input type="number" name="jumlah_tamu" id="jumlah_tamu" class="form-control" min="1" required>
            </div>
            
            <!-- INFO HARGA OTOMATIS -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Rincian Harga</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Harga per malam:</strong></p>
                            <p><strong>Lama menginap:</strong></p>
                            <p><strong>Total Bayar:</strong></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <p id="harga-per-malam">Rp 0</p>
                            <p id="lama-menginap">0 malam</p>
                            <h4 id="total-bayar" class="text-success">Rp 0</h4>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="{{ route('kamar.index') }}" class="btn btn-secondary">
                    Kembali ke Daftar Kamar
                </a>
                <button type="submit" class="btn btn-primary">Buat Reservasi</button>
            </div>
        </form>
    </div>
    
    <script>
        // Data harga kamar dari select option
        const kamarSelect = document.getElementById('id_kamar');
        const checkInInput = document.getElementById('check_in');
        const checkOutInput = document.getElementById('check_out');
        
        // Elemen untuk menampilkan harga
        const hargaPerMalamEl = document.getElementById('harga-per-malam');
        const lamaMenginapEl = document.getElementById('lama-menginap');
        const totalBayarEl = document.getElementById('total-bayar');
        
        // Set tanggal minimum untuk check-in (hari ini)
        const today = new Date().toISOString().split('T')[0];
        checkInInput.min = today;
        
        // Fungsi untuk menghitung selisih hari
        function hitungSelisihHari(tanggal1, tanggal2) {
            const satuHari = 24 * 60 * 60 * 1000; // milisecond dalam 1 hari
            const t1 = new Date(tanggal1);
            const t2 = new Date(tanggal2);
            const selisih = Math.round(Math.abs((t2 - t1) / satuHari));
            return selisih;
        }
        
        // Fungsi untuk format rupiah
        function formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
        
        // Fungsi untuk update harga
        function updateHarga() {
            // Ambil harga dari kamar yang dipilih
            const selectedOption = kamarSelect.options[kamarSelect.selectedIndex];
            const hargaKamar = selectedOption ? parseInt(selectedOption.getAttribute('data-harga') || 0) : 0;
            
            // Ambil tanggal check-in dan check-out
            const checkIn = checkInInput.value;
            const checkOut = checkOutInput.value;
            
            // Hitung lama menginap
            let lamaMenginap = 0;
            if (checkIn && checkOut) {
                lamaMenginap = hitungSelisihHari(checkIn, checkOut);
            }
            
            // Hitung total bayar
            const totalBayar = hargaKamar * lamaMenginap;
            
            // Update tampilan
            hargaPerMalamEl.textContent = formatRupiah(hargaKamar);
            lamaMenginapEl.textContent = lamaMenginap + ' malam';
            totalBayarEl.textContent = formatRupiah(totalBayar);
            
            // Jika total 0, tampilkan pesan
            if (totalBayar === 0) {
                totalBayarEl.textContent = 'Pilih kamar dan tanggal terlebih dahulu';
                totalBayarEl.className = 'text-muted';
            } else {
                totalBayarEl.className = 'text-success';
            }
        }
        
        // Event listener untuk perubahan
        kamarSelect.addEventListener('change', updateHarga);
        checkInInput.addEventListener('change', function() {
            // Update min date untuk check-out
            if (this.value) {
                checkOutInput.min = this.value;
            }
            updateHarga();
        });
        checkOutInput.addEventListener('change', updateHarga);
        
        // Jika ada kamar yang sudah dipilih dari halaman sebelumnya
        @if(isset($kamar))
            window.addEventListener('DOMContentLoaded', function() {
                // Trigger perubahan untuk menghitung harga awal
                setTimeout(updateHarga, 100);
            });
        @endif
        
        // Inisialisasi pertama kali
        updateHarga();
    </script>
</body>
</html>