<div class="profile-wrap" id="profileWrap">
    <button class="profile-btn" id="profileBtn" type="button">
        <div class="p-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
        <span class="p-name">{{ Auth::user()->name }}</span>
        <span class="p-chevron">▾</span>
    </button>

    <div class="p-dropdown">
        <div class="p-info">
            <div class="p-info-name">{{ Auth::user()->name }}</div>
            <div class="p-info-email">{{ Auth::user()->email }}</div>
            <span class="p-role">{{ Auth::user()->role === 'admin' ? 'Admin Pabrik' : 'Pelanggan' }}</span>
        </div>
        <a href="{{ route('password.change') }}" class="p-item">Ubah Kata Sandi</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="p-item logout">Keluar</button>
        </form>
    </div>
</div>
