@php $u = auth()->user(); @endphp

<header class="topbar">
    <div class="topbar-inner">
        <a href="{{ route('user.dashboard') }}" class="brand">
            <span class="brand-icon"><i class="bi bi-book-half"></i></span>
            EnglishLearn
        </a>

        <nav class="nav-pills">
            <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>
            <a href="{{ route('user.materi.index') }}" class="{{ request()->routeIs('user.materi.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Materi
            </a>
            <a href="{{ route('user.quiz.index') }}" class="{{ request()->routeIs('user.quiz.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Quiz
            </a>
        </nav>

        <div class="user-menu">
            <button type="button" class="user-btn" id="userBtn">
                @if ($u->foto_profil)
                    <img src="{{ asset('storage/' . $u->foto_profil) }}" class="avatar" alt="">
                @else
                    <span class="avatar">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
                @endif
                {{ \Illuminate\Support\Str::before($u->name, ' ') }}
                <i class="bi bi-chevron-down" style="font-size:10px"></i>
            </button>

            <div class="dropdown" id="userDropdown">
                <div class="dropdown-header">
                    <strong>{{ $u->name }}</strong>
                    <small>{{ $u->email }}</small>
                </div>

                <a href="{{ route('profile.show') }}">
                    <i class="bi bi-person"></i> Profil Saya
                </a>

                <a href="{{ route('profile.edit') }}">
                    <i class="bi bi-pencil"></i> Edit Profile
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
