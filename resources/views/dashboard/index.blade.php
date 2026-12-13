<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard MY FINANCE</title>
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
    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted">Ringkasan keuangan pribadi Anda.</p>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <h6>Total Pemasukan</h6>
                <h4 class="text-success">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <h6>Total Pengeluaran</h6>
                <h4 class="text-danger">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <h6>Saldo</h6>
                <h4 class="text-primary">Rp {{ number_format($saldo, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-3">
        <div class="card-body">
            <h6 class="fw-bold">Kondisi Keuangan</h6>

            @if ($kondisiSaldo == 'Surplus')
                <span class="badge bg-success fs-6">Surplus</span>
                <p class="text-muted mt-2">Keuangan dalam kondisi surplus.</p>
            @elseif ($kondisiSaldo == 'Seimbang')
                <span class="badge bg-primary fs-6">Seimbang</span>
                <p class="text-muted mt-2">Pemasukan dan pengeluaran seimbang.</p>
            @else
                <span class="badge bg-danger fs-6">Defisit</span>
                <p class="text-muted mt-2">Pengeluaran lebih besar daripada pemasukan.</p>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <h5 class="fw-bold">5 Transaksi Terbaru</h5>

            <div class="table-responsive">
                <table class="table table-bordered mt-3">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Transaksi</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksis as $transaksi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $transaksi->nama_transaksi }}</td>
                                <td>{{ $transaksi->jenis_label }}</td>
                                <td>Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                                <td>{{ $transaksi->tanggal }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <a href="/transaksi" class="btn btn-primary">Lihat Semua Transaksi</a>
        </div>
    </div>
</div>

</body>
</html>