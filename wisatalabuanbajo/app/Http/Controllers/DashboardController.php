<?php

namespace App\Http\Controllers;

use App\Models\TbAkomodasi;
use App\Models\TbDestinasiWisatum;
use App\Models\TbEvent;
use App\Models\TbPaketWisatum;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $akomodasi = TbAkomodasi::count();
        $destinasi = TbDestinasiWisatum::count();
        $event = TbEvent::count();
        $paket_wisata = TbPaketWisatum::count();
        return view('dashboard', compact('akomodasi', 'destinasi', 'event', 'paket_wisata'));
    }
}
