<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class LaporanController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::latest()->get();

        $totalPemasukan = Transaksi::where('jenis', 'pemasukan')->sum('jumlah');

        $totalPengeluaran = Transaksi::where('jenis', 'pengeluaran')->sum('jumlah');

        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('laporan.index', compact(
            'transaksis',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo'
        ));
    }
}