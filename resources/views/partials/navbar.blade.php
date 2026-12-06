{{-- Guests see the landing-page sections; signed-in learners see the app's features. --}}
<nav class="navbar navbar-expand-lg sticky-top cq-navbar" aria-label="Navigasi utama">
    <div class="container">
        @auth
            <a class="navbar-brand" href="{{ route('learn') }}" aria-label="CodeQuest, ke halaman belajar">
                @include('partials.logo')
            </a>
        @else
            <a class="navbar-brand" href="{{ route('home') }}" aria-label="CodeQuest, ke beranda">
                @include('partials.logo')
            </a>
        @endauth

        {{-- Outside the collapsing menu, so phones show the XP without opening it. --}}
        @auth
            <a class="cq-xp-badge ms-auto me-2 ms-lg-3 me-lg-0 order-lg-last" href="{{ route('progress') }}" title="Total XP-mu. Lihat progres.">
                <i class="pixelart-icons-font-zap" aria-hidden="true"></i>
                {{ number_format(auth()->user()->xp(), 0, ',', '.') }} XP
            </a>
        @endauth

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#cq-main-nav"
                aria-controls="cq-main-nav" aria-expanded="false" aria-label="Buka menu">
            <i class="pixelart-icons-font-menu" aria-hidden="true"></i>
        </button>

        <div class="collapse navbar-collapse" id="cq-main-nav">
            @auth
                <ul class="navbar-nav mx-lg-auto cq-app-nav">
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('learn', 'paths.show', 'levels.show', 'lessons.show', 'practice.*')]) href="{{ route('learn') }}"
                           @if (request()->routeIs('learn')) aria-current="page" @endif>
                            Belajar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('progress')]) href="{{ route('progress') }}"
                           @if (request()->routeIs('progress')) aria-current="page" @endif>
                            Progres
                        </a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('leaderboard')]) href="{{ route('leaderboard') }}"
                           @if (request()->routeIs('leaderboard')) aria-current="page" @endif>
                            Peringkat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('forum', 'forum.*')]) href="{{ route('forum') }}"
                           @if (request()->routeIs('forum')) aria-current="page" @endif>
                            Diskusi
                        </a>
                    </li>
                </ul>
                <div class="cq-navbar-actions">
                    <div class="dropdown">
                        <button class="cq-user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="cq-avatar" aria-hidden="true">{{ auth()->user()->initial() }}</span>
                            <span>{{ auth()->user()->firstName() }}</span>
                            <span class="visually-hidden">, buka menu akun</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-lg-end cq-user-menu">
                            <li class="cq-user-menu-head">
                                <strong>{{ auth()->user()->name }}</strong>
                                <span>{{ auth()->user()->email }}</span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a @class(['dropdown-item', 'active' => request()->routeIs('profile.edit')]) href="{{ route('profile.edit') }}"
                                   @if (request()->routeIs('profile.edit')) aria-current="page" @endif>
                                    <i class="pixelart-icons-font-user" aria-hidden="true"></i> Profil
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="pixelart-icons-font-logout" aria-hidden="true"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            @else
                <ul class="navbar-nav mx-lg-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#bahasa">Bahasa</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#cara-kerja">Cara Kerja</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#jenis-soal">Jenis Soal</a></li>
                </ul>
                <div class="cq-navbar-actions">
                    <a class="nav-link cq-nav-login" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
