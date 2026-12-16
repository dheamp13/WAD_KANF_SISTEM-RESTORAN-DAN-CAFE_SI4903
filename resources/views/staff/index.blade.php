@extends('layouts.app')
@section('title', 'Data Staff')

@section('content')
    <h1>Data Staff Restoran</h1>
    <img src="{{ asset('img/Pekerja.jpg') }}" alt="Pegawai">

    @if (auth()->user()->role === 'admin')
    <div class="form-container">
        <h2>Tambah Staff Baru</h2>
        <form action="{{ route('staff.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama">Nama Pegawai:</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama..." required>
                @error('nama') <small style="color:red">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="pangkat">Pangkat / Jabatan:</label>
                <select id="pangkat" name="pangkat" required>
                    <option value="" disabled selected>-- Pilih Jabatan --</option>
                    @foreach (['Manager','Chef','Cook Helper','Waiter','Kasir','Barista','Dishwasher'] as $j)
                        <option value="{{ $j }}">{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="telp">No. Telepon:</label>
                <input type="tel" id="telp" name="telp" value="{{ old('telp') }}" placeholder="Contoh: 081234567890" required>
            </div>
            <div class="form-group">
                <label for="daerah">Daerah / Wilayah:</label>
                <input type="text" id="daerah" name="daerah" value="{{ old('daerah') }}" placeholder="Contoh: Jakarta Selatan, Bandung..." required>
            </div>
            <div class="form-group">
                <label for="shift">Shift Kerja:</label>
                <select id="shift" name="shift" required>
                    <option value="" disabled selected>-- Pilih Shift --</option>
                    @foreach (['Shift Pagi','Shift Siang','Shift Malam'] as $s)
                        <option value="{{ $s }}">{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="jam">Jam Kerja:</label>
                <input type="text" id="jam" name="jam" value="{{ old('jam') }}" placeholder="Contoh: 08.00 - 16.00" required>
            </div>
            <button type="submit" class="btn btn-tambah">Tambah Pegawai</button>
        </form>
    </div>
    @endif

    <table class="tabel-staff">
        <thead>
            <tr><th>No</th><th>Nama</th><th>Detail</th></tr>
        </thead>
        <tbody>
            @forelse ($staffs as $staff)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $staff->nama }}</td>
                <td><a href="{{ route('staff.detail') }}" class="btn-detail">Lihat Detail</a></td>
            </tr>
            @empty
            <tr><td colspan="3">Belum ada pegawai.</td></tr>
            @endforelse
        </tbody>
    </table>

    <style>
        .btn-logout {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-logout:hover {
            background-color: #b02a37;
        }
        .btn-kembali {
            background-color: #0d6efd;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            display: inline-block;
            margin-right: 10px;
        }
        .btn-kembali:hover {
            background-color: #0b5ed7;
        }
    </style>

    <div style="margin-top: 20px;">
        <a href="{{ route('menu.index') }}" class="btn-kembali">← Kembali ke Menu</a>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
@endsection