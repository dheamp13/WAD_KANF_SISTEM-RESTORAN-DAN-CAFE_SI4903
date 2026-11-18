@extends('layouts.app')
@section('title', 'Data Lengkap Pegawai')

@section('content')
    <h1>Data Lengkap Pegawai</h1>
    <img src="{{ asset('img/Detail.jpg') }}" alt="Detail">

    <table class="tabel-staff">
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Pangkat</th><th>No. Telp</th>
                <th>Daerah</th><th>Shift</th><th>Jam Kerja</th>
                @if (auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($staffs as $staff)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $staff->nama }}</td>
                <td>{{ $staff->pangkat }}</td>
                <td>{{ $staff->telp }}</td>
                <td>{{ $staff->daerah }}</td>
                <td>{{ $staff->shift }}</td>
                <td>{{ $staff->jam }}</td>
                @if (auth()->user()->role === 'admin')
                <td>
                    <a href="{{ route('staff.edit', $staff) }}" class="btn-edit">Edit</a>
                    <form action="{{ route('staff.destroy', $staff) }}" method="POST" style="display:inline"
                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
            @empty
            <tr><td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection