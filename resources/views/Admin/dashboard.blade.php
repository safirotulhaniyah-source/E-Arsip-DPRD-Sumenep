@extends('admin.layout')

@section('content')
    <div class="card">
        <h2>Selamat Datang, {{ auth()->user()->name }}</h2>

        <p>
            Role:
            <strong>{{ auth()->user()->role }}</strong>
        </p>

        <hr>

        <p>
            Ini adalah halaman dashboard admin.
            Dari sini admin dapat:
        </p>

        <ul>
            <li>Kelola Pengguna</li>
            <li>Kelola Hak Akses</li>
            <li>Backup Data</li>
        </ul>
    </div>
@endsection
