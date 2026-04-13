<?php

namespace App\Http\Controllers;

use App\Models\DataKamar;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservasiController extends Controller
{
    // ========== USER ==========
   
    /**
     * Menampilkan daftar kamar tersedia untuk user
     */
    public function kamar()
    {
        $kamar = DataKamar::where('status_kamar', 'tersedia')->get();
        return view('reservasi.kamar', compact('kamar'));
    }

    /**
     * Menampilkan form reservasi
     */
    public function create(Request $request, $id_kamar = null)
    {
        if ($id_kamar) {
            // Jika user memilih kamar tertentu
            $kamar = DataKamar::where('id_kamar', $id_kamar)
                ->where('status_kamar', 'tersedia')
                ->firstOrFail();
            $allKamar = DataKamar::where('status_kamar', 'tersedia')->get();
            return view('reservasi.create', compact('kamar', 'allKamar'));
        }
        
        // Jika user belum pilih kamar
        $kamar = null;
        $allKamar = DataKamar::where('status_kamar', 'tersedia')->get();
        return view('reservasi.create', compact('kamar', 'allKamar'));
    }

    /**
     * Menyimpan reservasi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kamar' => 'required',
            'nama_tamu' => 'required',
            'no_hp' => 'required',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'jumlah_tamu' => 'required|integer|min:1',
        ]);

        $kamar = DataKamar::where('id_kamar', $request->id_kamar)->firstOrFail();

        if ($kamar->status_kamar !== 'tersedia') {
            return back()->withErrors('Kamar tidak tersedia');
        }

        $lama = Carbon::parse($request->check_in)
            ->diffInDays($request->check_out);

        $total = $lama * $kamar->harga_kamar;

        Reservasi::create([
            'id_reservasi' => 'RSV' . time(),
            'id_kamar' => $kamar->id_kamar,
            'nama_tamu' => $request->nama_tamu,
            'no_hp' => $request->no_hp,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'jumlah_tamu' => $request->jumlah_tamu,
            'total_bayar' => $total,
            'status_reservasi' => 'booking',
        ]);

        $kamar->update([
            'status_kamar' => 'tidak tersedia'
        ]);

        return redirect('/')
            ->with('success', 'Reservasi berhasil dibuat');
    }

    // ========== ADMIN ==========

    /**
     * Menampilkan semua reservasi untuk admin
     */
    public function index()
    {
        $reservasi = Reservasi::join(
                'datakamar',
                'reservasi.id_kamar',
                '=',
                'datakamar.id_kamar'
            )
            ->select(
                'reservasi.*',
                'datakamar.no_kamar',
                'datakamar.tipe_kamar'
            )
            ->get();

        return view('reservasi.index', compact('reservasi'));
    }

    /**
     * Update status reservasi oleh admin
     */
    public function update(Request $request, $id)
    {
        $reservasi = Reservasi::findOrFail($id);

        $reservasi->update([
            'status_reservasi' => $request->status_reservasi
        ]);

        if (in_array($request->status_reservasi, ['selesai', 'batal'])) {
            DataKamar::where('id_kamar', $reservasi->id_kamar)
                ->update(['status_kamar' => 'tersedia']);
        }

        return back()->with('success', 'Status reservasi berhasil diupdate');
    }
}