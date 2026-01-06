@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        ✏️ Edit Mata Kuliah
    </div>
    <div class="card-body">
        <form action="{{ route('admin.courses.update', $course->course_id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.courses.partials.form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">💾 Update</button>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">🔙 Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
