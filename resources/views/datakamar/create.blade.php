<form action="{{ route('datakamar.store') }}" method="POST">
    @csrf
    
    <div class="mb-3">
        <label for="no_kamar" class="form-label">Nomor Kamar</label>
        <input type="number" name="no_kamar" id="no_kamar" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label for="tipe_kamar" class="form-label">Tipe Kamar</label>
        <select name="tipe_kamar" id="tipe_kamar" class="form-control" required>
            <option value="">-- Pilih Tipe Kamar --</option>
            @foreach($tipeKamarOptions as $tipe)
                <option value="{{ $tipe }}">{{ $tipe }}</option>
            @endforeach
        </select>
        <small class="text-muted">Pastikan sesuai dengan pilihan di atas</small>
    </div>
    
    <div class="mb-3">
        <label for="harga_kamar" class="form-label">Harga Kamar per Malam</label>
        <input type="number" name="harga_kamar" id="harga_kamar" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label for="status_kamar" class="form-label">Status Kamar</label>
        <select name="status_kamar" id="status_kamar" class="form-control" required>
            <option value="">-- Pilih Status --</option>
            @foreach($statusOptions as $status)
                <option value="{{ $status }}">{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>