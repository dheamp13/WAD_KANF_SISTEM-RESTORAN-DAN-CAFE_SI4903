@extends('layouts.app')

@section('title', $supplier->exists ? 'Edit Supplier' : 'Tambah Supplier')

@section('content')
<div class="form-container" style="max-width: 600px; margin: 20px auto;">
    <h2>{{ $supplier->exists ? 'Edit Form Supplier' : 'Tambah Supplier Baru' }}</h2>
    <hr>

    <form method="POST" action="{{ $supplier->exists ? route('suppliers.update', $supplier->id) : route('suppliers.store') }}">
        @csrf
        @if($supplier->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label>Nama Supplier</label>
            <input type="text" name="nama_supplier" value="{{ old('nama_supplier', $supplier->nama_supplier) }}" required>
        </div>

        <div class="form-group">
            <label>Jenis Pasokan</label>
            <select name="jenis_pasokan">
                <option value="Bahan Segar" {{ old('jenis_pasokan', $supplier->jenis_pasokan) == 'Bahan Segar' ? 'selected' : '' }}>Bahan Segar</option>
                <option value="Bahan Kering" {{ old('jenis_pasokan', $supplier->jenis_pasokan) == 'Bahan Kering' ? 'selected' : '' }}>Bahan Kering</option>
            </select>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="3" required>{{ old('alamat', $supplier->alamat) }}</textarea>
        </div>

        <div class="form-group">
            <label>No Telepon</label>
            <input type="text" name="no_telepon" value="{{ old('no_telepon', $supplier->no_telepon) }}">
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="keterangan" value="{{ old('keterangan', $supplier->keterangan) }}">
        </div>

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn btn-tambah" style="width: auto; padding: 10px 20px;">Simpan</button>
            <a href="{{ route('suppliers.index') }}" class="btn btn-hapus" style="padding: 10px 20px; font-size: 1em;">Batal</a>
        </div>
    </form>
</div>
@endsection