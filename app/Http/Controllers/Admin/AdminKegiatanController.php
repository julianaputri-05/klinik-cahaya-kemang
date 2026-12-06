<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminKegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kegiatans = Kegiatan::latest()->get();
        return view('admin.kegiatan.index', compact('kegiatans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kegiatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'     => 'required',
            'tanggal'   => 'required|date',
            'kategori'  => 'required',
            'deskripsi' => 'required',
            'lokasi'    => 'required',
            'gambar'    => 'required|image',
        ]);


        $data['slug'] = Str::slug($data['judul']) . '-' . Str::lower(Str::random(5));

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->hashName();
            $file->move(public_path('images/kegiatan'), $filename);
            $data['gambar'] = 'images/kegiatan/' . $filename;
        }

        Kegiatan::create($data);

        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $data = $request->validate([
            'judul'     => 'required',
            'tanggal'   => 'required|date',
            'kategori'  => 'required',
            'deskripsi' => 'required',
            'lokasi'    => 'required',
            'gambar'    => 'nullable|image',
        ]);


        if ($kegiatan->judul !== $data['judul']) {
            $data['slug'] = Str::slug($data['judul']) . '-' . Str::lower(Str::random(5));
        }

        if ($request->hasFile('gambar')) {
            if ($kegiatan->gambar && file_exists(public_path($kegiatan->gambar))) {
                unlink(public_path($kegiatan->gambar));
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->hashName();
            $file->move(public_path('images/kegiatan'), $filename);
            $data['gambar'] = 'images/kegiatan/' . $filename; // <- tambahkan 'images/kegiatan/'
        }

        $kegiatan->update($data);

        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        if ($kegiatan->gambar && file_exists(public_path($kegiatan->gambar))) {
            unlink(public_path($kegiatan->gambar));
        }

        $kegiatan->delete();

        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil dihapus');
    }

    public function exportPdf()
    {
        $kegiatans = Kegiatan::latest()->get();

        $pdf = Pdf::loadView('admin.kegiatan.pdf', compact('kegiatans'))
            ->setPaper('a4', 'landscape')
            ->setOption([
                'chroot' => public_path(),
                'isRemoteEnabled' => true,
            ]);

        return $pdf->stream('laporan-kegiatan.pdf');
    }
}
