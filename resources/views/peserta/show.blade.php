@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Data</h1>
    <hr>
    <table width="400px" style="padding: 12px 0;">
        <tr>
            <td><strong>Nama</strong></td>
            <td>{{ $peserta->nama }}</td>
        </tr>
        <tr>
            <td><strong>Email</strong></td>
            <td>{{ $peserta->email }}</td>
        </tr>
        <tr>
            <td><strong>Umur</strong></td>
            <td>{{ $peserta->umur }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal Lahir</strong></td>
            <td>{{ $peserta->tanggal_lahir }}</td>
        </tr>
        <tr>
            <td><strong>Nomor Telepon</strong></td>
            <td>{{ $peserta->nomor_telepon }}</td>
        </tr>
        <tr>
            <td><br></td>
        </tr>
        <tr>
            <td><strong>Dibuat pada</strong></td>
            <td><strong>{{ $peserta->created_at }}</strong></td>
        </tr>
        <tr>
            <td><strong>Diupdate pada</strong></td>
            <td><strong>{{ $peserta->updated_at }}</strong></td>
        </tr>
    </table>
    <hr>
    <a href="{{ route('peserta.index') }}" class="btn btn-secondary">Kembali</a>
    <a href="{{ route('peserta.edit', $peserta->id) }}" class="btn btn-primary">Edit</a>
    <form action="{{ route('peserta.destroy', $peserta->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
    </form>
</div>
@endsection
