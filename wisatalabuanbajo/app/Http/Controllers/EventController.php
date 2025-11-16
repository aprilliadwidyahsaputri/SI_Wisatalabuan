<?php

namespace App\Http\Controllers;

use App\Models\TbEvent;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Menampilkan daftar event
    public function index()
    {
        $data = TbEvent::paginate(10);
        return view('event.index', compact('data'));
    }

    // Menampilkan form tambah event
    public function create()
    {
        return view('event.create');
    }

    // Menyimpan data event baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_event' => 'required|string|max:255',
            'tanggal_waktu' => 'required|date',
            'lokasi' => 'required|string|max:500',
        ]);

        TbEvent::create($request->all());
        return redirect()->route('event.index')->with('success', 'TbEvent berhasil ditambahkan!');
    }

    // Menampilkan form edit event
    public function edit($id)
    {
        $event = TbEvent::findOrFail($id);
        return view('event.edit', compact('event'));
    }

    // Memperbarui data event
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_event' => 'required|string|max:255',
            'tanggal_waktu' => 'required|date',
            'lokasi' => 'required|string|max:500',
        ]);

        $event = TbEvent::findOrFail($id);
        $event->update($request->all());

        return redirect()->route('event.index')->with('success', 'TbEvent berhasil diperbarui!');
    }

    // Menghapus data event
    public function destroy($id)
    {
        $event = TbEvent::findOrFail($id);
        $event->delete();

        return redirect()->route('event.index')->with('success', 'TbEvent berhasil dihapus!');
    }

    public function exportPdf()
    {
        $title = 'Export Event';
        $subtitle = 'Dicetak pada: ' . now()->format('Y-m-d H:i:s');
        $tableHeader = [
            ['id' => 1, 'header' => '#'],
            ['id' => 2, 'header' => 'Nama Event'],
            ['id' => 3, 'header' => 'Tanggal & Waktu'],
            ['id' => 4, 'header' => 'Lokasi'],
        ];
        $data = TbEvent::all();

        $tableData = [];
        $i = 0;
        foreach ($data as $row) {
            $tableData[] = [
                'id' => ++$i,
                'nama_event' => $row->nama_event,
                'tanggal_waktu' => $row->tanggal_waktu,
                'lokasi' => $row->lokasi,
            ];
        }

        $pdf = Pdf::loadView('report', compact('title', 'subtitle', 'tableHeader', 'tableData'));

        return $pdf->download('report-akomodasi.pdf');
    }
}
