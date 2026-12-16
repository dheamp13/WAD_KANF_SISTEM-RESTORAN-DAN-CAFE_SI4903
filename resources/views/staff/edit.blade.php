@extends('layouts.app')
@section('title', 'Edit Data Staff')

@section('content')
    <div class="form-container">
        <h2>Edit Data Staff</h2>
        <form action="{{ route('staff.update', $staff) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nama">Nama Pegawai:</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $staff->nama) }}" required>
                @error('nama') <small style="color:red">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="pangkat">Pangkat / Jabatan:</label>
                <select id="pangkat" name="pangkat" required>
                    @foreach (['Manager','Chef','Cook Helper','Waiter','Kasir','Barista','Dishwasher'] as $j)
                        <option value="{{ $j }}" {{ old('pangkat', $staff->pangkat) == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="telp">No. Telepon:</label>
                <input type="tel" id="telp" name="telp" value="{{ old('telp', $staff->telp) }}" required>
            </div>
            <div class="form-group">
                <label for="daerah">Daerah / Wilayah:</label>
                <input type="text" id="daerah" name="daerah" value="{{ old('daerah', $staff->daerah) }}" required>
            </div>
            <div class="form-group">
                <label for="shift">Shift Kerja:</label>
                <select id="shift" name="shift" required>
                    @foreach (['Shift Pagi','Shift Siang','Shift Malam'] as $s)
                        <option value="{{ $s }}" {{ old('shift', $staff->shift) == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="jam">Jam Kerja:</label>
                <input type="text" id="jam" name="jam" value="{{ old('jam', $staff->jam) }}" required>
            </div>
            <button type="submit" class="btn btn-tambah">Simpan Perubahan</button>
            <a href="{{ route('staff.detail') }}" style="display:inline-block; margin-top:10px;">Batal</a>
        </form>
    </div>
@endsection