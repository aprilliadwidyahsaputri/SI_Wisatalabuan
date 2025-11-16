<?php

namespace App\Http\Controllers;

use App\Models\TbDestinasiWisatum;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinasiController extends Controller
{
    // Menampilkan halaman utama destinasi wisata dengan paginasi
    public function index()
    {
        try {
            // Ambil data destinasi dengan paginasi 10 item per halaman
            $data = TbDestinasiWisatum::paginate(10);

            return view('destinasi.index', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Gagal memuat data destinasi: ' . $e->getMessage());
        }
    }

    // Menampilkan form untuk menambahkan destinasi baru
    public function create()
    {
        return view('destinasi.create');
    }

    // Menyimpan data destinasi baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'harga_tiket' => 'required|numeric',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('gambar')->store('destinasi', 'public');

        TbDestinasiWisatum::create([
            'nama_destinasi' => $request->nama,
            'lokasi' => $request->lokasi,
            'harga_tiket' => $request->harga_tiket,
            'gambar' => $path,
        ]);

        return redirect()->route('destinasi.index')->with('success', 'TbDestinasiWisatum berhasil ditambahkan!');
    }

    // Menampilkan form edit data destinasi
    public function edit($id)
    {
        $destinasi = TbDestinasiWisatum::findOrFail($id);
        return view('destinasi.edit', compact('destinasi'));
    }

    // Mengupdate data destinasi
    public function update(Request $request, $id)
    {
        $destinasi = TbDestinasiWisatum::findOrFail($id);

        $request->validate([
            'nama_destinasi' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'harga_tiket' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['nama_destinasi', 'lokasi', 'harga_tiket']);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($destinasi->gambar) {
                Storage::disk('public')->delete($destinasi->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('destinasi', 'public');
        }

        $destinasi->update($data);

        return redirect()->route('destinasi.index')->with('success', 'TbDestinasiWisatum berhasil diupdate!');
    }

    // Menghapus data destinasi
    public function destroy($id)
    {
        $destinasi = TbDestinasiWisatum::findOrFail($id);

        if ($destinasi->gambar) {
            Storage::disk('public')->delete($destinasi->gambar);
        }

        $destinasi->delete();

        return redirect()->route('destinasi.index')->with('success', 'TbDestinasiWisatum berhasil dihapus!');
    }

    public function exportPdf()
    {
        $title = 'Export Destinasi';
        $subtitle = 'Dicetak pada: ' . now()->format('Y-m-d H:i:s');
        $tableHeader = [
            ['id' => 1, 'header' => '#'],
            ['id' => 2, 'header' => 'Nama Destinasi'],
            ['id' => 3, 'header' => 'Lokasi'],
            ['id' => 4, 'header' => 'Harga Tiket'],
            ['id' => 5, 'header' => 'Gambar'],
        ];
        $data = TbDestinasiWisatum::all();

        $tableData = [];
        $i = 0;
        foreach ($data as $row) {
            $tableData[] = [
                'id' => ++$i,
                'nama_destinasi' => $row->nama_destinasi,
                'lokasi' => $row->lokasi,
                'harga_tiket' => 'Rp' . number_format($row->harga_tiket, 0, ',', '.'),
                'gambar' => public_path('storage/' . $row->gambar)
            ];
        }

        $pdf = Pdf::loadView('report', compact('title', 'subtitle', 'tableHeader', 'tableData'));

        return $pdf->download('report-destinasi.pdf');
    }
}
