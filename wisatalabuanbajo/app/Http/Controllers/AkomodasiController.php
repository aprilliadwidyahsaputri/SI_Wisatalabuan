<?php

namespace App\Http\Controllers;

use App\Models\TbAkomodasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AkomodasiController extends Controller
{
    // Menampilkan daftar akomodasi
    public function index()
    {
        $data = TbAkomodasi::paginate(10); // Paginasi 10 item per halaman
        return view('akomodasi.index', compact('data'));
    }

    // Menampilkan form tambah akomodasi
    public function create()
    {
        return view('akomodasi.create');
    }

    // Menyimpan data akomodasi baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_akomodasi' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'harga_permalam' => 'required|numeric',
            'fasilitas' => 'required|string|max:500',
        ]);

        TbAkomodasi::create($request->all());
        return redirect()->route('akomodasi.index')->with('success', 'TbAkomodasi berhasil ditambahkan!');
    }

    // Menampilkan form edit akomodasi
    public function edit($id)
    {
        $akomodasi = TbAkomodasi::findOrFail($id);
        return view('akomodasi.edit', compact('akomodasi'));
    }

    // Memperbarui data akomodasi
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'harga_permalam' => 'required|numeric',
            'fasilitas' => 'required|string|max:500',
        ]);

        $akomodasi = TbAkomodasi::findOrFail($id);
        $akomodasi->update($request->all());

        return redirect()->route('akomodasi.index')->with('success', 'TbAkomodasi berhasil diperbarui!');
    }

    // Menghapus data akomodasi
    public function destroy($id)
    {
        $akomodasi = TbAkomodasi::findOrFail($id);
        $akomodasi->delete();

        return redirect()->route('akomodasi.index')->with('success', 'TbAkomodasi berhasil dihapus!');
    }

    public function exportPdf()
    {
        $title = 'Export Akomodasi';
        $subtitle = 'Dicetak pada: ' . now()->format('Y-m-d H:i:s');
        $tableHeader = [
            ['id' => 1, 'header' => '#'],
            ['id' => 2, 'header' => 'Nama Akomodasi'],
            ['id' => 3, 'header' => 'Lokasi'],
            ['id' => 4, 'header' => 'Harga Per Malam'],
            ['id' => 5, 'header' => 'Fasilitas'],
        ];
        $data = TbAkomodasi::all();

        $tableData = [];
        $i = 0;
        foreach ($data as $row) {
            $tableData[] = [
                'id' => ++$i,
                'nama_akomodasi' => $row->nama_akomodasi,
                'lokasi' => $row->lokasi,
                'harga_permalam' => 'Rp' . number_format($row->harga_permalam, 0, ',', '.'),
                'fasilitas' => $row->fasilitas,
            ];
        }

        $pdf = Pdf::loadView('report', compact('title', 'subtitle', 'tableHeader', 'tableData'));

        return $pdf->download('report-akomodasi.pdf');
    }
}
