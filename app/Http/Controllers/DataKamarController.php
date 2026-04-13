<?php

namespace App\Http\Controllers;

use App\Models\DataKamar;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DataKamarController extends Controller
{
    public function index()
    {
        $datakamar = DataKamar::all();
        return view('datakamar.index', compact('datakamar'));
    }

    public function create()
    {
        // Definisikan tipe kamar yang diperbolehkan
        $tipeKamarOptions = ['Standard', 'Deluxe', 'Suite', 'Superior', 'Executive'];
        $statusOptions = ['tersedia', 'tidak tersedia'];
        
        return view('datakamar.create', compact('tipeKamarOptions', 'statusOptions'));
    }

    public function store(Request $request)
    {
        // Validasi dengan ENUM/tipe yang jelas
        $request->validate([
            'no_kamar' => 'required|unique:datakamar,no_kamar',
            'tipe_kamar' => 'required|in:Standard,Deluxe,Suite,standar,deluxe,suite',
            'harga_kamar' => 'required|numeric|min:100000',
            'status_kamar' => 'required|in:tersedia,tidak tersedia',
        ]);

        // Standardisasi tipe_kamar (kapitalisasi pertama)
        $tipeKamar = ucfirst(strtolower($request->tipe_kamar));
        
        // Jika input 'standar' konversi ke 'Standard'
        if ($tipeKamar === 'Standar') {
            $tipeKamar = 'Standard';
        }

        DataKamar::create([
            'id_kamar' => 'KM'.time(),
            'no_kamar' => $request->no_kamar,
            'tipe_kamar' => $tipeKamar, // Gunakan yang sudah distandardisasi
            'harga_kamar' => $request->harga_kamar,
            'status_kamar' => $request->status_kamar,
        ]);

        return redirect()->route('datakamar.index')
            ->with('success','Data kamar berhasil ditambahkan');
    }

    public function edit($id)
    {
        $datakamar = DataKamar::findOrFail($id);
        $tipeKamarOptions = ['Standard', 'Deluxe', 'Suite', 'Superior', 'Executive'];
        $statusOptions = ['tersedia', 'tidak tersedia'];
        
        return view('datakamar.edit', compact('datakamar', 'tipeKamarOptions', 'statusOptions'));
    }

    public function update(Request $request, $id)
    {
        $datakamar = DataKamar::findOrFail($id);

        $request->validate([
            'no_kamar' => 'required|unique:datakamar,no_kamar,'.$datakamar->id,
            'tipe_kamar' => 'required|in:Standard,Deluxe,Suite,standar,deluxe,suite',
            'harga_kamar' => 'required|numeric|min:100000',
            'status_kamar' => 'required|in:tersedia,tidak tersedia',
        ]);

        // Standardisasi tipe_kamar
        $tipeKamar = ucfirst(strtolower($request->tipe_kamar));
        if ($tipeKamar === 'Standar') {
            $tipeKamar = 'Standard';
        }

        $datakamar->update([
            'no_kamar' => $request->no_kamar,
            'tipe_kamar' => $tipeKamar,
            'harga_kamar' => $request->harga_kamar,
            'status_kamar' => $request->status_kamar,
        ]);

        return redirect()->route('datakamar.index')
            ->with('success','Data kamar berhasil diupdate');
    }

    public function destroy($id)
    {
        DataKamar::destroy($id);
        return back()->with('success','Data kamar berhasil dihapus');
    }
}