@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        👥 Manajemen Pengguna
    </div>
    <div class="card-body">
        <ul class="nav nav-tabs mb-3" id="userTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                    Semua Users
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="admins-tab" data-bs-toggle="tab" data-bs-target="#admins" type="button" role="tab">
                    Admin
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="students-tab" data-bs-toggle="tab" data-bs-target="#students" type="button" role="tab">
                    Mahasiswa
                </button>
            </li>
        </ul>

        <div class="tab-content" id="userTabsContent">
            <div class="tab-pane fade show active" id="all" role="tabpanel">
                @include('admin.users.table', ['users' => $allUsers])
            </div>
            <div class="tab-pane fade" id="admins" role="tabpanel">
                @include('admin.users.table', ['users' => $admins])
            </div>
            <div class="tab-pane fade" id="students" role="tabpanel">
                @include('admin.users.table', ['users' => $students])
            </div>
        </div>
    </div>
</div>
@endsection
