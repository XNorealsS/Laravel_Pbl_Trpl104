<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'JajanRia - Etalase Kuliner UMKM Sekitar Kampus')</title>
  <meta name="description" content="@yield('description', 'JajanRia: etalase dan direktori kuliner UMKM di sekitar kampus Polibatam. Lihat lapak, menu, dan ulasan.')">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/katalog.css') }}?v={{ filemtime(public_path('css/katalog.css')) }}">
</head>
<body>

  @hasSection('hide_topbar')
    {{-- Topbar disembunyikan untuk halaman yang memiliki navigasi sendiri (misal: Landing Page) --}}
  @else
    <header class="topbar">
      <div class="wrap">
        <a href="{{ route('landing') }}" class="brand">
          <img src="{{ asset('img/logo.png') }}" alt="JajanRia">
          <span>JajanRia</span>
        </a>
        <div class="loc-chip">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
          <span>{{ config('jajanria.lokasi_label', 'Sekitar Kampus Polibatam') }}</span>
        </div>
        <nav class="topbar-actions">
          @if(session('user'))
            @php
              $uid = session('user.id_user');
              $userHasPwd = session()->has('user.has_password')
                ? (bool) session('user.has_password')
                : ($uid ? !empty(\App\Models\Pengguna::where('id_user', $uid)->value('password')) : false);
            @endphp
            <div class="user-menu-wrap">
              <button type="button" class="user-chip user-chip-btn" onclick="window.toggleUserDropdown(this, event)" aria-expanded="false" aria-haspopup="true" title="{{ session('user.nama') }}">
                <span class="avatar">{{ strtoupper(substr(session('user.nama'), 0, 1)) }}</span>
                <span class="user-chip-name">{{ session('user.nama') }}</span>
                <svg class="user-chip-caret" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
              </button>
              <div class="user-dropdown" role="menu">
                <div class="user-dropdown-head">
                  <strong>{{ session('user.nama') }}</strong>
                  <span>{{ session('user.email') }}</span>
                </div>
                <button type="button" class="user-dropdown-item" role="menuitem" onclick="window.bukaModalPasswordUser()">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                  <span>{{ $userHasPwd ? 'Ubah Kata Sandi' : 'Buat Kata Sandi' }}</span>
                </button>
                <a href="{{ route('logout') }}" class="user-dropdown-item is-danger" role="menuitem">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                  <span>Keluar</span>
                </a>
              </div>
            </div>
            @if(session('user.role') === 'pengunjung')
              <button type="button" class="btn btn-topbar-chat" onclick="document.getElementById('btnToggleChat')?.click()" title="Buka Percakapan & Pesanan Saya">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <span class="topbar-chat-text">Pesan Saya</span>
              </button>
            @endif
            @if(session('user.role') === 'seller')
              <a href="{{ route('seller') }}" class="btn primary">Dashboard</a>
            @elseif(session('user.role') === 'admin')
              <a href="{{ route('admin') }}" class="btn primary">Panel Admin</a>
            @endif
            <a href="{{ route('logout') }}" class="btn btn-logout">Keluar</a>
          @else
            <a href="{{ route('login') }}" class="btn">Masuk</a>
            <a href="{{ route('register') }}" class="btn primary">Daftar</a>
          @endif
        </nav>
      </div>
    </header>
  @endif

  @if(session('success') || session('info') || session('error') || $errors->any())
    @php
      $flashType = (session('error') || $errors->any()) ? 'error' : (session('info') ? 'info' : 'success');
      $flashMsg = session('error') ?? ($errors->any() ? $errors->first() : (session('info') ?? session('success')));
      $flashStyles = [
        'success' => 'background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;',
        'info' => 'background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af;',
        'error' => 'background:#fef2f2;border:1px solid #fecaca;color:#991b1b;',
      ][$flashType];
    @endphp
    <div id="siteFlashAlert" role="status" style="position:fixed;top:16px;right:16px;z-index:10050;max-width:360px;padding:12px 16px;border-radius:10px;font-size:0.86rem;font-weight:600;box-shadow:0 8px 24px rgba(0,0,0,0.12);display:flex;align-items:center;gap:10px;{{ $flashStyles }}">
      <span>{{ $flashMsg }}</span>
      <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" style="background:none;border:0;color:inherit;font-size:1.1rem;line-height:1;cursor:pointer;padding:0 2px;">&times;</button>
    </div>
    <script>setTimeout(function(){ var el = document.getElementById('siteFlashAlert'); if (el) el.remove(); }, 5000);</script>
  @endif

  @yield('content')

  {{-- Footer Hitam Sesuai Permintaan --}}
  <footer class="site-footer">
    <div class="wrap">
      <div class="footer-grid">
        <div>
          <a href="{{ route('landing') }}" title="Beranda JajanRia">
            <img src="{{ asset('img/logo-bg.png') }}" alt="JajanRia - Jajanan Enak, Dekat, Mudah" style="height: 44px; width: auto; object-fit: contain; margin-bottom: 10px; display: block;">
          </a>
          <p class="footer-text">Etalase digital dan direktori kuliner UMKM di sekitar kampus Polibatam. Lihat lapak, jelajahi menu, dan hubungi penjual via chat.</p>
        </div>
        <div>
          <h3 class="footer-title">Menu Utama</h3>
          <ul class="footer-links">
            <li><a href="{{ route('landing') }}">Beranda</a></li>
            <li><a href="{{ route('landing') }}#lapak">Lapak Sekitar Kampus</a></li>
            <li><a href="{{ route('login') }}">Masuk Akun</a></li>
            <li><a href="{{ route('register') }}">Daftar Jadi Mitra Penjual</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-title">Tentang Platform</h3>
          <p class="footer-text">JajanRia memfasilitasi pemesanan kuliner UMKM kampus secara langsung dengan verifikasi bukti transfer, pengambilan mandiri (Self Pick-Up), dan ulasan terverifikasi.</p>
        </div>
      </div>
      <div class="footer-bottom">&copy; {{ date('Y') }} JajanRia &middot; PBL TRPL 104 Politeknik Negeri Batam</div>
    </div>
  </footer>

  {{-- Modal Buat / Ubah Kata Sandi untuk Pengguna Login --}}
  @if(session('user'))
    @php
      $modalUid = session('user.id_user');
      $modalHasPwd = session()->has('user.has_password')
        ? (bool) session('user.has_password')
        : ($modalUid ? !empty(\App\Models\Pengguna::where('id_user', $modalUid)->value('password')) : false);
    @endphp
    <div class="review-modal-backdrop" id="userPasswordModal" style="display:none; z-index:10040;" onclick="if(event.target===this) window.tutupModalPasswordUser()">
      <div class="review-modal-card" role="dialog" aria-modal="true" aria-labelledby="userPwdModalTitle" style="max-width:400px;">
        <h3 id="userPwdModalTitle" style="font-size:1.1rem; font-weight:800; margin-bottom:4px;">
          {{ $modalHasPwd ? 'Ubah Kata Sandi' : 'Buat Kata Sandi Login' }}
        </h3>
        <p style="font-size:.83rem; color:var(--muted); margin-bottom:14px;">
          @if($modalHasPwd)
            Perbarui kata sandi akun Anda untuk masuk melalui email <strong>{{ session('user.email') }}</strong>.
          @else
            Anda masuk dengan Google. Buat kata sandi agar Anda juga bisa login manual memakai email <strong>{{ session('user.email') }}</strong> dan kata sandi.
          @endif
        </p>

        <form action="{{ route('user.profile.password') }}" method="POST">
          @csrf
          @if($modalHasPwd)
            <div style="margin-bottom:10px;">
              <label for="userCurrentPwd" style="display:block; font-size:.8rem; font-weight:700; margin-bottom:4px;">Kata Sandi Saat Ini</label>
              <input type="password" id="userCurrentPwd" name="current_password" required placeholder="Masukkan kata sandi saat ini" style="width:100%; padding:9px 12px; border:1px solid var(--border); border-radius:8px; font-size:.86rem;">
            </div>
          @endif

          <div style="margin-bottom:10px;">
            <label for="userNewPwd" style="display:block; font-size:.8rem; font-weight:700; margin-bottom:4px;">Kata Sandi Baru</label>
            <input type="password" id="userNewPwd" name="password" minlength="4" required placeholder="Minimal 4 karakter" style="width:100%; padding:9px 12px; border:1px solid var(--border); border-radius:8px; font-size:.86rem;">
          </div>

          <div style="margin-bottom:16px;">
            <label for="userConfirmPwd" style="display:block; font-size:.8rem; font-weight:700; margin-bottom:4px;">Konfirmasi Kata Sandi Baru</label>
            <input type="password" id="userConfirmPwd" name="password_confirmation" minlength="4" required placeholder="Ulangi kata sandi baru" style="width:100%; padding:9px 12px; border:1px solid var(--border); border-radius:8px; font-size:.86rem;">
          </div>

          <div style="display:flex; gap:8px; justify-content:flex-end;">
            <button type="button" class="btn" onclick="window.tutupModalPasswordUser()" style="padding:8px 16px;">Batal</button>
            <button type="submit" class="btn primary" style="padding:8px 18px;">{{ $modalHasPwd ? 'Simpan Perubahan' : 'Buat Kata Sandi' }}</button>
          </div>
        </form>
      </div>
    </div>

    <script>
      window.toggleUserDropdown = function(btn, e) {
        if (e) e.stopPropagation();
        const wrap = btn.closest('.user-menu-wrap');
        if (!wrap) return;
        const isOpen = wrap.classList.toggle('open');
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      };
      window.bukaModalPasswordUser = function() {
        document.querySelectorAll('.user-menu-wrap.open').forEach(w => {
          w.classList.remove('open');
          w.querySelector('.user-chip-btn')?.setAttribute('aria-expanded', 'false');
        });
        const modal = document.getElementById('userPasswordModal');
        if (modal) modal.style.display = 'flex';
      };
      window.tutupModalPasswordUser = function() {
        const modal = document.getElementById('userPasswordModal');
        if (modal) modal.style.display = 'none';
      };
      document.addEventListener('click', function(e) {
        document.querySelectorAll('.user-menu-wrap.open').forEach(w => {
          if (!w.contains(e.target)) {
            w.classList.remove('open');
            w.querySelector('.user-chip-btn')?.setAttribute('aria-expanded', 'false');
          }
        });
      });
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') window.tutupModalPasswordUser();
      });
    </script>
  @endif

  {{-- Popup Chat di Kanan Bawah untuk Pengunjung --}}
  @include('components.floating-chat')

</body>
</html>
