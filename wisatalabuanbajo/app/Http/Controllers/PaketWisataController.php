<?php

namespace App\Http\Controllers;

use App\Models\TbPaketWisatum;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PaketWisataController extends Controller
{
    // Menampilkan daftar paket wisata
    public function index()
    {
        $data = TbPaketWisatum::paginate(10);
        return view('paket_wisata.index', compact('data'));
    }

    // Menampilkan form tambah paket wisata
    public function create()
    {
        return view('paket_wisata.create');
    }

    // Menyimpan data paket wisata baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'destinasi' => 'required|string|max:500',
            'harga' => 'required|numeric',
            'fasilitas' => 'required|string|max:500',
        ]);

        TbPaketWisatum::create($request->all());
        return redirect()->route('paket_wisata.index')->with('success', 'Paket Wisata berhasil ditambahkan!');
    }

    // Menampilkan form edit paket wisata
    public function edit($id)
    {
        $paket = TbPaketWisatum::findOrFail($id);
        return view('paket_wisata.edit', compact('paket'));
    }

    // Memperbarui data paket wisata
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'destinasi' => 'required|string|max:500',
            'harga' => 'required|numeric',
            'fasilitas' => 'required|string|max:500',
        ]);

        $TbPaketWisatum = TbPaketWisatum::findOrFail($id);
        $TbPaketWisatum->update($request->all());

        return redirect()->route('paket_wisata.index')->with('success', 'Paket Wisata berhasil diperbarui!');
    }

    // Menghapus data paket wisata
    public function destroy($id)
    {
        $TbPaketWisatum = TbPaketWisatum::findOrFail($id);
        $TbPaketWisatum->delete();

        return redirect()->route('paket_wisata.index')->with('success', 'Paket Wisata berhasil dihapus!');
    }

    public function exportPdf()
    {
        $title = 'Export Paket Wisata';
        $subtitle = 'Dicetak pada: ' . now()->format('Y-m-d H:i:s');
        $tableHeader = [
            ['id' => 1, 'header' => '#'],
            ['id' => 2, 'header' => 'Nama Paket Wisata'],
            ['id' => 3, 'header' => 'Destinasi'],
            ['id' => 4, 'header' => 'Harga'],
            ['id' => 5, 'header' => 'Fasilitas'],
        ];
        $data = TbPaketWisatum::all();

        $tableData = [];
        $i = 0;
        foreach ($data as $row) {
            $tableData[] = [
                'id' => ++$i,
                'nama_wisata' => $row->nama_wisata,
                'destinasi' => $row->destinasi,
                'harga' => 'Rp' . number_format($row->harga, 0, ',', '.'),
                'fasilitas' => $row->fasilitas,
            ];
        }

        $pdf = Pdf::loadView('report', compact('title', 'subtitle', 'tableHeader', 'tableData'));

        return $pdf->download('report-akomodasi.pdf');
    }
}
