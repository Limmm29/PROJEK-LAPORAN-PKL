
<!-- Sidebar -->
<div class="col-md-3 col-lg-2 sidebar">

    <h5 class="text-white fw-bold mb-4">🎓 SISTEM PKL</h5>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.students.index') }}">Data Siswa</a>
    <a href="{{ route('admin.teachers.index') }}">Data Guru</a>
    <a href="{{ route('admin.schools.index') }}">Data Sekolah</a>
    <a href="{{ route('admin.departments.index') }}">Jurusan</a>
    <a href="{{ route('admin.assignments.index') }}">Penugasan Guru</a>
    <a href="{{ route('admin.templates.index') }}">
        Template Laporan
    </a>

    <a data-bs-toggle="collapse"
       href="#menuArsip"
       role="button"
       aria-expanded="false"
       aria-controls="menuArsip">
        <span>Arsip</span>
        <span class="float-end">⌄</span>
    </a>

    <div class="collapse ps-3" id="menuArsip">
        <a href="{{ route('admin.students.archive') }}">Arsip Siswa</a>
        <a href="{{ route('admin.teachers.archive') }}">Arsip Guru</a>
    </div>

    <a href="{{ route('admin.settings.index') }}">Pengaturan</a>

    <hr class="text-white">

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100">
            Logout
        </button>
    </form>
</div>
