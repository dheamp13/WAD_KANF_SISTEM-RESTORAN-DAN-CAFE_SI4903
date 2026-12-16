<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Meja & Area - Sistem Restoran</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- NAVBAR ATAS -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('meja.index') }}">
                <i class="bi bi-shop me-2"></i>Resto Management
            </a>
            
            <div class="d-flex align-items-center gap-3">
                <!-- Info Pengguna yang Login -->
                <div class="text-white text-end">
                    <span class="d-block fw-semibold">{{ auth()->user()->name }}</span>
                    @if(auth()->user()->role === 'admin')
                        <span class="badge bg-danger text-uppercase">Admin</span>
                    @elseif(auth()->user()->role === 'manager')
                        <span class="badge bg-warning text-dark text-uppercase">Manager</span>
                    @else
                        <span class="badge bg-info text-dark text-uppercase">Staff</span>
                    @endif
                </div>

                <!-- Tombol Logout -->
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <div class="container my-5">
        
        <!-- Notifikasi Sukses / Gagal -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-secondary">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Master Meja & Area
                </h5>

                <!-- TOMBOL TAMBAH MEJA: Hanya muncul untuk Admin & Manager -->
                @if(in_array(auth()->user()->role, ['admin', 'manager']))
                    <a href="{{ route('meja.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>+ Tambah Meja
                    </a>
                @endif
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Foto</th>
                                <th>Nomor Meja</th>
                                <th>Kapasitas</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <!-- Kolom Aksi hanya tampil untuk Admin & Manager -->
                                @if(in_array(auth()->user()->role, ['admin', 'manager']))
                                    <th class="text-center" style="width: 160px;">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($meja as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    @if(!empty($item->gambar))
                                        <img src="{{ asset($item->gambar) }}" alt="Meja" class="rounded border" style="width: 55px; height: 55px; object-fit: cover;">
                                    @else
                                        <span class="text-muted small">Tanpa Foto</span>
                                    @endif
                                </td>
                                <td class="fw-bold">{{ $item->nomor_meja }}</td>
                                <td>{{ $item->kapasitas }} Orang</td>
                                <td><span class="badge bg-secondary">{{ $item->lokasi }}</span></td>
                                <td>
                                    @if(strtolower($item->status) === 'tersedia')
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-warning text-dark">{{ $item->status }}</span>
                                    @endif
                                </td>

                                <!-- AKSI TOMBOL EDIT & HAPUS -->
                                @if(in_array(auth()->user()->role, ['admin', 'manager']))
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Tombol Edit (Admin & Manager) -->
                                        <a href="{{ route('meja.edit', $item->id) }}" class="btn btn-warning btn-sm" title="Edit Data">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <!-- Tombol Hapus (HANYA ADMIN) -->
                                        @if(auth()->user()->role === 'admin')
                                            <form action="{{ route('meja.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus meja {{ $item->nomor_meja }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus Data">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Belum ada data meja yang tersimpan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>