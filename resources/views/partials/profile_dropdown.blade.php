<div class="profile-wrap" id="profileWrap">
    <button class="profile-btn" id="profileBtn" type="button">
        <div class="p-avatar" aria-hidden="true" style="border-radius: 50%; background: #e8dfd3; color: #5c4838;">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v2h20v-2c0-3.33-6.67-5-10-5z"/>
            </svg>
        </div>
        <span class="p-name">{{ Auth::user()->name }}</span>
        <span class="p-chevron">▾</span>
    </button>

    <div class="p-dropdown">
        <div class="p-info">
            <div class="p-info-email" style="margin-top: 0;">{{ Auth::user()->email }}</div>
            <span class="p-role">{{ Auth::user()->role === 'admin' ? 'Admin Pabrik' : 'Pelanggan' }}</span>
        </div>
        <a href="{{ route('profile.edit') }}" class="p-item">Edit Profil</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="p-item logout">Keluar</button>
        </form>
    </div>
</div>
