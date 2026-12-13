@extends('layouts.app')

@section('title', 'Data Supplier Bahan Baku')

@section('content')
<div class="container">
    <h2>Data Supplier Bahan Baku Restoran</h2>
    <hr>

    <div class="action-bar">
        <form method="GET" action="{{ route('suppliers.index') }}" style="display: flex; gap: 5px; width: 100%; max-width: 500px;">
            <input type="text" name="cari" placeholder="Cari nama supplier..." value="{{ $cari }}" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px; flex: 1;">
            <button type="submit" class="btn btn-sort">Cari</button>
        </form>
    </div>

    @if(auth()->user()->role === 'admin')
    <div style="margin-bottom: 15px;">
        <a href="{{ route('suppliers.create') }}" class="btn btn-tambah">+ Tambah Supplier</a>
    </div>
    @endif

    <table class="tabel-supplier">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Supplier</th>
                <th>Jenis Pasokan</th>
                <th>Alamat</th>
                <th>No Telepon</th>
                <th>Keterangan</th>
                @if(auth()->user()->role === 'admin')
                <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row->nama_supplier }}</td>
                <td>{{ $row->jenis_pasokan }}</td>
                <td>{{ $row->alamat }}</td>
                <td>{{ $row->no_telepon }}</td>
                <td>{{ $row->keterangan }}</td>
                @if(auth()->user()->role === 'admin')
                <td style="white-space: nowrap;">
                    <div style="display: flex; gap: 6px; align-items: center;">
                        <a href="{{ route('suppliers.edit', $row->id) }}" class="btn-edit" style="margin-right: 0;">Edit</a>
                        <form action="{{ route('suppliers.destroy', $row->id) }}" method="POST" style="margin: 0; display: inline-flex;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" style="text-align:center;">Data tidak ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection