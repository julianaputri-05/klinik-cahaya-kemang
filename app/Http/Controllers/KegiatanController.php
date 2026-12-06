<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index(Request $request): View
    {
        $kegiatans = Kegiatan::orderByDesc('tanggal')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('judul', 'like', '%'.$request->string('q').'%');
            })
            ->paginate(6)
            ->withQueryString();

        return view('kegiatan.index', compact('kegiatans'));
    }

    public function show(Kegiatan $kegiatan): View
    {
        return view('kegiatan.show', compact('kegiatan'));
    }
}
