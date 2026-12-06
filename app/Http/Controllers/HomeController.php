<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $kegiatanTerbaru = Kegiatan::orderByDesc('tanggal')->take(3)->get();

        return view('home.index', compact('kegiatanTerbaru'));
    }
}
