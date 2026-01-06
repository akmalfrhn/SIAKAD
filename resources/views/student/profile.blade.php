@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                👤 Profil Mahasiswa
            </div>
            <div class="card-body">
                <h5 class="mb-3">Data Akun</h5>
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Nama Lengkap</th>
                        <td><strong>{{ $user->full_name }}</strong></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td><span class="badge bg-success">{{ ucfirst($user->role) }}</span></td>
                    </tr>
                </table>

                @if($student)
                <hr>
                <h5 class="mb-3 mt-4">Data Mahasiswa</h5>
                <table class="table table-borderless">
                    <tr>
                        <th width="200">NIM</th>
                        <td><strong>{{ $student->student_id }}</strong></td>
                    </tr>
                    <tr>
                        <th>Jurusan</th>
                        <td>{{ $student->major }}</td>
                    </tr>
                    <tr>
                        <th>Angkatan</th>
                        <td>{{ $student->entry_year }}</td>
                    </tr>
                    <tr>
                        <th>Semester</th>
                        <td><span class="badge bg-info">Semester {{ $student->semester }}</span></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td><span class="badge bg-success">{{ ucfirst($user->status) }}</span></td>
                    </tr>
                </table>
                @else
                    <div class="alert alert-warning mt-3">
                        ⚠️ Data mahasiswa belum tersedia.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
