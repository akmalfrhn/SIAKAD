@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                Dashboard
            </div>
            <div class="card-body">
                <h3>Selamat datang, {{ $user->username }}! 👋</h3>
                <p class="mb-3">Anda login sebagai: <span class="badge bg-success">{{ ucfirst($user->role) }}</span></p>
                
                <div class="row mt-4">
                    @if(session('role') === 'admin')
                    <div class="col-md-4 mb-3">
                        <div class="card text-center" style="border-left: 4px solid #16a085;">
                            <div class="card-body">
                                <h5>👥 Users</h5>
                                <p class="text-muted">Kelola data pengguna</p>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary">Lihat</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-center" style="border-left: 4px solid #16a085;">
                            <div class="card-body">
                                <h5>📚 Courses</h5>
                                <p class="text-muted">Kelola mata kuliah</p>
                                <a href="{{ route('admin.courses.index') }}" class="btn btn-sm btn-primary">Lihat</a>
                            </div>
                        </div>
                    </div>
                    @elseif(session('role') === 'student')
                    <div class="col-md-4 mb-3">
                        <div class="card text-center" style="border-left: 4px solid #16a085;">
                            <div class="card-body">
                                <h5>📚 Courses</h5>
                                <p class="text-muted">Lihat dan daftar mata kuliah</p>
                                <a href="{{ route('student.courses.index') }}" class="btn btn-sm btn-primary">Lihat</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-center" style="border-left: 4px solid #16a085;">
                            <div class="card-body">
                                <h5>👤 Profile</h5>
                                <p class="text-muted">Lihat profil Anda</p>
                                <a href="/me" class="btn btn-sm btn-primary">Lihat</a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
