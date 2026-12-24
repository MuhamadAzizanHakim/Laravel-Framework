<?php

namespace App\Http\Controllers;

use App\Models\poliklinik;
use Illuminate\Http\Request;

class PoliklinikController extends Controller
{
    public function index()
    {
        $poliklinik = poliklinik::latest()->get();
        return view('poliklinik.index', [
            'poliklinik' => $poliklinik,
        ]);
    }

    public function create()
    {
        return view('poliklinik.create');
    }

    public function add(Request $request)
    {
        $validatedData = $request->validate([
            'nama_poliklinik' => 'required|max:255',
        ]);

        try {
            poliklinik::create($validatedData);
            return redirect()->route('poliklinik.index')->with('success', 'Data berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Gagal menyimpan data. Silakan coba lagi.']);
        }
    }

    public function edit($id)
    {
        $poliklinik = poliklinik::findOrFail($id);
        return view('poliklinik.update', [
            'poliklinik' => $poliklinik,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nama_poliklinik' => 'required|max:255',
        ]);

        try {
            $poliklinik = poliklinik::findOrFail($id);
            $poliklinik->nama_poliklinik = $validatedData['nama_poliklinik'];
            $poliklinik->save();

            return redirect()->route('poliklinik.index')->with('success', 'Data berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Gagal memperbarui data. Silakan coba lagi.']);
        }
    }

    public function destroy($id)
    {
        $poliklinik = poliklinik::findOrFail($id);
        $poliklinik->delete();

        return redirect()->route('poliklinik.index')->with('success', 'Data berhasil dihapus!');
    }
}
