<aside class="sidebar">

    <a href="{{ route('admin.dashboard') }}" class="brand">
        <img src="{{ asset('images/logo.png') }}" alt="Logo RuangPKL">
        <span>
            RUANG<span style="color:#69aaf0;">PKL</span>
            <small class="brand-subtitle">PLATFORM LAPORAN DIGITAL</small>
        </span>
    </a>

    <div class="menu-title">Menu Utama</div>

    <nav class="menu">

        <a href="{{ route('admin.dashboard') }}" class="active">
            Dashboard
        </a>

        <a href="{{ route('admin.students.index') }}">
            Data Siswa
        </a>

        <a href="{{ route('admin.teachers.index') }}">
            Data Guru
        </a>

        <a href="{{ route('admin.schools.index') }}">
            Data Sekolah
        </a>

        <a href="{{ route('admin.departments.index') }}">
            Jurusan
        </a>

        <a href="{{ route('admin.assignments.index') }}">
            Penugasan Guru
        </a>

        <a href="{{ route('admin.templates.index') }}">
            Template Laporan
        </a>

        <a data-bs-toggle="collapse"
           href="#menuArsip"
           role="button"
           aria-expanded="false"
           aria-controls="menuArsip">
            Arsip
        </a>

        <div class="collapse" id="menuArsip">
            <a href="{{ route('admin.students.archive') }}">
                Arsip Siswa
            </a>

            <a href="{{ route('admin.teachers.archive') }}">
                Arsip Guru
            </a>
        </div>

        <a href="{{ route('admin.settings.index') }}">
            Pengaturan
        </a>

    </nav>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout">
            Logout
        </button>
    </form>

</aside>