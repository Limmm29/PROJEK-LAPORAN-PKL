<style>
    .sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background: #142d4e;
        padding: 25px 18px;
        color: white;
        overflow-y: auto;
        z-index: 1001;
        display: flex;
        flex-direction: column;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0 8px;
        margin-bottom: 38px;
        text-decoration: none;
        color: white;
        font-size: 20px;
        font-weight: 800;
    }

    .brand img {
        width: 43px;
        height: 43px;
        object-fit: contain;
    }

    .brand-subtitle {
        display: block;
        font-size: 8px;
        letter-spacing: 1px;
        color: #a8bad0;
        font-weight: 600;
    }

    .menu-title {
        font-size: 11px;
        color: #a8bad0;
        margin: 20px 12px 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .menu a {
        display: block;
        color: #dce8f5;
        text-decoration: none;
        padding: 12px 14px;
        border-radius: 9px;
        margin-bottom: 6px;
        font-size: 13px;
        transition: .2s;
    }

    .menu a:hover,
    .menu a.active {
        background: #285889;
        color: white;
    }

    .menu .collapse {
        padding-left: 12px;
    }

    .sidebar form {
        margin-top: auto;
    }

    .logout {
        margin-top: 30px;
        border: 1px solid #52749a;
        width: 100%;
        padding: 11px;
        border-radius: 9px;
        background: #285889;
        color: white;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .logout:hover {
        background: #1e5b99;
    }

    @media (max-width: 700px) {
        .sidebar {
            width: 100%;
            height: auto;
            min-height: auto;
            position: relative;
            padding: 15px;
        }

        .brand {
            margin-bottom: 15px;
        }

        .menu-title {
            display: none;
        }

        .menu {
            display: flex;
            overflow-x: auto;
            gap: 5px;
            padding-bottom: 5px;
        }

        .menu > a {
            white-space: nowrap;
            margin: 0;
            font-size: 11px;
            padding: 10px;
        }

        .menu .collapse {
            padding-left: 0;
        }

        .sidebar form {
            margin-top: 12px;
        }

        .logout {
            margin-top: 0;
        }
    }
</style>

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

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.students.index') }}"
           class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
            Data Siswa
        </a>

        <a href="{{ route('admin.teachers.index') }}"
           class="{{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
            Data Guru
        </a>

        <a href="{{ route('admin.schools.index') }}"
           class="{{ request()->routeIs('admin.schools.*') ? 'active' : '' }}">
            Data Sekolah
        </a>

        <a href="{{ route('admin.departments.index') }}"
           class="{{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
            Jurusan
        </a>

        <a href="{{ route('admin.assignments.index') }}"
           class="{{ request()->routeIs('admin.assignments.*') ? 'active' : '' }}">
            Penugasan Guru
        </a>

        <a href="{{ route('admin.templates.index') }}"
           class="{{ request()->routeIs('admin.templates.*') ? 'active' : '' }}">
            Template Laporan
        </a>

        <a data-bs-toggle="collapse"
           href="#menuArsip"
           role="button"
           aria-expanded="{{ request()->routeIs('admin.students.archive', 'admin.teachers.archive') ? 'true' : 'false' }}"
           aria-controls="menuArsip">
            Arsip
        </a>

        <div class="collapse {{ request()->routeIs('admin.students.archive', 'admin.teachers.archive') ? 'show' : '' }}"
             id="menuArsip">

            <a href="{{ route('admin.students.archive') }}">
                Arsip Siswa
            </a>

            <a href="{{ route('admin.teachers.archive') }}">
                Arsip Guru
            </a>
        </div>

        <a href="{{ route('admin.settings.index') }}"
           class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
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
