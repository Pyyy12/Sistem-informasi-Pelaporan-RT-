<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::latest()->get();

        return view('welcome', compact('laporans'));
    }

    public function create()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'judul' => 'required',
            'isi_laporan' => 'required',
            'foto' => 'nullable|image'
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {

            $foto = $request->file('foto')
                            ->store('laporan', 'public');
        }

        Laporan::create([
            'nama' => $request->nama,
            'judul' => $request->judul,
            'isi_laporan' => $request->isi_laporan,
            'foto' => $foto,
            'status' => 'pending'
        ]);

        return redirect('/')
            ->with('success', 'Laporan berhasil dikirim');
    }

    public function dashboard()
    {
        $laporans = Laporan::latest()->get();

        return view('dashboard', compact('laporans'));
    }

    public function edit($id)
    {
        $laporan = Laporan::findOrFail($id);

        return view('laporan.edit', compact('laporan'));
    }

    public function update(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);

        $laporan->update([
            'status' => $request->status
        ]);

        return redirect('/dashboard');
    }

    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);

        $laporan->delete();

        return redirect('/dashboard');
    }
}