@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-3xl font-bold mb-4">Daftar Data Peserta</h1>
    <hr>
    <div class="inline">
        <a href="{{ route('peserta.create') }}" class="btn btn-primary">Tambah Data</a>
        <div class="form-group">
            <form action="{{ route('peserta.index') }}" method="GET">
                @csrf
                <input type="text" name="search" placeholder="Cari peserta..." class="btn form-control"
                    value="{{ $search }}" style="margin-top: 18px;" onkeyup="setTimeout(() => {
                    this.form.submit()
                }, 3000);">
            </form>
        </div>
    </div>
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Umur</th>
                <th>Tanggal Lahir</th>
                <th>Nomor Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesertas as $peserta)
            <tr>
                <td>{{ $pesertas->firstItem() + $loop->index }}</td>
                <td>{{ $peserta->nama }}</td>
                <td>{{ $peserta->email }}</td>
                <td>{{ $peserta->umur }}</td>
                <td>{{ \Carbon\Carbon::parse($peserta->tanggal_lahir)->format('d-m-Y') }}</td>
                <td>{{ $peserta->nomor_telepon }}</td>
                <td>
                    <a href="{{ route('peserta.show', $peserta->id) }}" class="btn btn-secondary">Detail</a>
                    <a href="{{ route('peserta.edit', $peserta->id) }}" class="btn btn-primary">Edit</a>
                    <form action="{{ route('peserta.destroy', $peserta->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Yakin hapus data {{ $peserta->nama }} ?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="flex justify-center mt-6">
        <div
            class="inline-flex items-center justify-center w-full text-white px-4 py-2 rounded shadow transition">
            {{ $pesertas->links('pagination::simple-tailwind') }}
        </div>
    </div>
</div>
<script src="https://cdn.tailwindcss.com"></script>
@endsection
