@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>🎓 Daftar Mahasiswa</span>
        <a href="http://127.0.0.1:8000/create" class="btn btn-light btn-sm">+ Tambah Mahasiswa</a>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            Halaman ini untuk mengelola data mahasiswa.
        </div>
    </div>
</div>
@endsection