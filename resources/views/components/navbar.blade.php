<!-- <header class="header">
    <h1 class="page-title">{{ $title ?? 'Dashboard' }}</h1>

    <div class="user-profile">
        <div class="user-info">
            <span class="user-name">{{ Auth::user()->nama_user }}</span>
            <span class="user-role">{{ ucfirst(Auth::user()->hak_akses) }}</span>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button" title="Logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>
                </svg>
            </button>
        </form>

        <div class="avatar">
            {{ strtoupper(substr(Auth::user()->nama_user, 0, 1)) }}
        </div>
    </div>
</header> -->
