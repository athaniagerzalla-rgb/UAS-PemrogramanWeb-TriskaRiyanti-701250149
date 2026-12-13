<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::latest()->get();

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        return view('transaksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_transaksi' => 'required|string|max:255',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string'
        ]);

        Transaksi::create($request->all());

        return redirect('/transaksi')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }
    public function edit($id)
{
    $transaksi = Transaksi::findOrFail($id);

    return view('transaksi.edit', compact('transaksi'));
}
public function update(Request $request, $id)
{
    $request->validate([
        'nama_transaksi' => 'required|string|max:255',
        'jenis' => 'required|in:pemasukan,pengeluaran',
        'kategori' => 'required|string|max:255',
        'jumlah' => 'required|numeric|min:1',
        'tanggal' => 'required|date',
        'keterangan' => 'nullable|string'
    ]);

    $transaksi = Transaksi::findOrFail($id);
    $transaksi->update($request->all());

    return redirect('/transaksi')
        ->with('success', 'Transaksi berhasil diperbarui!');
}
public function destroy($id)
{
    $transaksi = Transaksi::findOrFail($id);
    $transaksi->delete();

    return redirect('/transaksi')
        ->with('success', 'Transaksi berhasil dihapus!');
}
}