<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan MY FINANCE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">MY FINANCE</a>
        <div>
            <a href="/" class="btn btn-light btn-sm">Dashboard</a>
            <a href="/transaksi" class="btn btn-outline-light btn-sm">Transaksi</a>
            <a href="/laporan" class="btn btn-outline-light btn-sm">Laporan</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="fw-bold">Laporan Keuangan</h2>
    <p class="text-muted">Ringkasan seluruh aktivitas keuangan Anda.</p>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3">
                <h6>Total Pemasukan</h6>
                <h4 class="text-success">
                    Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                </h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3">
                <h6>Total Pengeluaran</h6>
                <h4 class="text-danger">
                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3">
                <h6>Saldo Akhir</h6>
                <h4 class="text-primary">
                    Rp {{ number_format($saldo, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="fw-bold">Detail Transaksi</h5>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Transaksi</th>
                            <th>Jenis</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksis as $transaksi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $transaksi->nama_transaksi }}</td>
                            <td>{{ ucfirst($transaksi->jenis) }}</td>
                            <td>{{ $transaksi->kategori }}</td>
                            <td>Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                            <td>{{ $transaksi->tanggal }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data transaksi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>