<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipePembayaran;
use Illuminate\Http\Request;

class TipePembayaranController extends Controller
{
    public function index()
    {
        $tipePembayarans = TipePembayaran::latest()->get();

        return view('admin.tipe-pembayaran.index', compact('tipePembayarans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_pembayarans,nama',
        ]);

        TipePembayaran::create($data);

        return redirect()->route('admin.tipe-pembayaran.index')->with('success', 'Tipe pembayaran berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $tipePembayaran = TipePembayaran::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_pembayarans,nama,'.$tipePembayaran->id,
        ]);

        $tipePembayaran->update($data);

        return redirect()->route('admin.tipe-pembayaran.index')->with('success', 'Tipe pembayaran berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        TipePembayaran::findOrFail($id)->delete();

        return redirect()->route('admin.tipe-pembayaran.index')->with('success', 'Tipe pembayaran berhasil dihapus.');
    }
}
