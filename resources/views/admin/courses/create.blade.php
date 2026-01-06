@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        ➕ Tambah Mata Kuliah
    </div>
    <div class="card-body">
        <form action="{{ route('admin.courses.store') }}" method="POST">
            @csrf
            @include('admin.courses.partials.form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">🔙 Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
