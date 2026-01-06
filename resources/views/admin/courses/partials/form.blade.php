<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label fw-bold">Nama Mata Kuliah</label>
            <input type="text" name="course_name" value="{{ old('course_name', $course->course_name ?? '') }}" class="form-control" placeholder="Contoh: Pemrograman Web" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label fw-bold">Kode Mata Kuliah</label>
            <input type="text" name="course_code" value="{{ old('course_code', $course->course_code ?? '') }}" class="form-control" placeholder="Contoh: CS101" required>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label fw-bold">SKS</label>
            <input type="number" name="credits" value="{{ old('credits', $course->credits ?? '') }}" class="form-control" placeholder="3" required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label fw-bold">Semester</label>
            <input type="number" name="semester_offered" value="{{ old('semester_offered', $course->semester_offered ?? '') }}" class="form-control" placeholder="1" required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label fw-bold">Ruangan</label>
            <input type="text" name="room" value="{{ old('room', $course->room ?? '') }}" class="form-control" placeholder="A101" required>
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Dosen Pengampu</label>
    <input type="text" name="lecturer" value="{{ old('lecturer', $course->lecturer ?? '') }}" class="form-control" placeholder="Nama Dosen" required>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Deskripsi (Opsional)</label>
    <textarea name="description" class="form-control" rows="4" placeholder="Deskripsi mata kuliah...">{{ old('description', $course->description ?? '') }}</textarea>
</div>
