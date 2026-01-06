@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>📚 Daftar Mata Kuliah</span>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-light btn-sm">+ Tambah Mata Kuliah</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Mata Kuliah</th>
                        <th>Kode</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Ruangan</th>
                        <th>Dosen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->course_id }}</td>
                        <td><strong>{{ $course->course_name }}</strong></td>
                        <td><span class="badge bg-secondary">{{ $course->course_code }}</span></td>
                        <td>{{ $course->credits }}</td>
                        <td>{{ $course->semester_offered }}</td>
                        <td>{{ $course->room }}</td>
                        <td>{{ $course->lecturer }}</td>
                        <td>
                            <a href="{{ route('admin.courses.edit', $course->course_id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.courses.destroy', $course->course_id) }}" method="POST" class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted">Belum ada data mata kuliah</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
