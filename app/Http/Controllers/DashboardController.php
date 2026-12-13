<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total pemasukan dan pengeluaran
        $totalPemasukan = Transaksi::where('jenis', 'pemasukan')->sum('jumlah');

        $totalPengeluaran = Transaksi::where('jenis', 'pengeluaran')->sum('jumlah');

        // Menghitung saldo
        $saldo = $totalPemasukan - $totalPengeluaran;

        // Logika if-else untuk menentukan kondisi keuangan
        if ($saldo > 0) {
            $kondisiSaldo = 'Surplus';
        } elseif ($saldo == 0) {
            $kondisiSaldo = 'Seimbang';
        } else {
            $kondisiSaldo = 'Defisit';
        }

        // Mengambil 5 transaksi terbaru
        $transaksis = Transaksi::latest()->take(5)->get();

        // Logika foreach dan switch-case
        foreach ($transaksis as $transaksi) {

            switch ($transaksi->jenis) {
                case 'pemasukan':
                    $transaksi->jenis_label = 'Uang Masuk';
                    break;

                case 'pengeluaran':
                    $transaksi->jenis_label = 'Uang Keluar';
                    break;

                default:
                    $transaksi->jenis_label = 'Tidak Diketahui';
                    break;
            }
        }

        // Mengirim data ke halaman dashboard
        return view('dashboard.index', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'kondisiSaldo',
            'transaksis'
        ));
    }
}