<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MY FINANCE - Tambah Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">MY FINANCE</a>

            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Dashboard</a>
                <a class="nav-link active" href="/transaksi">Transaksi</a>
                <a class="nav-link" href="/laporan">Laporan</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        <div class="mb-3">
            <h2 class="fw-bold">Tambah Transaksi</h2>
            <p class="text-muted">Masukkan data pemasukan atau pengeluaranmu.</p>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/transaksi" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Transaksi</label>
                        <input type="text" name="nama_transaksi"
                               class="form-control"
                               value="{{ old('nama_transaksi') }}"
                               placeholder="Contoh: Uang Saku" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Transaksi</label>
                        <select name="jenis" class="form-select" required>
                            <option value="">Pilih Jenis</option>
                            <option value="pemasukan" {{ old('jenis') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="pengeluaran" {{ old('jenis') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori"
                               class="form-control"
                               value="{{ old('kategori') }}"
                               placeholder="Contoh: Pendidikan, Makanan" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah (Rp)</label>
                        <input type="number" name="jumlah"
                               class="form-control"
                               value="{{ old('jumlah') }}"
                               min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal"
                               class="form-control"
                               value="{{ old('tanggal') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Transaksi
                    </button>

                    <a href="/transaksi" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>

    </div>

</body>
</html>