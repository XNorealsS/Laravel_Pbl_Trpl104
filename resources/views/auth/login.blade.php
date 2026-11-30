<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - JajanRia</title>
  
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Boxicons Icons -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  
  <!-- Stylesheet Auth -->
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ filemtime(public_path('css/auth.css')) }}">
</head>
<body class="auth-body">

  <div class="auth-wrapper">
    <!-- ======================================================================
         Kolom Kiri: Visual Branding (Sesuai Mockup Gambar)
         ====================================================================== -->
    <div class="auth-visual-side">
      <!-- Logo & Tagline -->
      <a href="{{ route('landing') }}" class="auth-visual-brand" title="Ke Beranda JajanRia">
        <img src="{{ asset('img/logo-bg.png') }}" alt="JajanRia - Jajanan Enak, Dekat, Mudah" style="height: 48px; width: auto; object-fit: contain;">
      </a>

      <!-- Konten Sambutan -->
      <div class="auth-visual-content">
        <h1 class="auth-visual-heading">Selamat Datang Di JajanRia</h1>
        <p class="auth-visual-desc">
          JajanRia adalah platform promosi digital untuk pelaku UMKM street food di sekitar kampus dan perumahan. Cari, jelajahi, dan temukan jajanan favoritmu dengan mudah
        </p>
      </div>

      <!-- Footer Info -->
      <div class="auth-visual-footer">
        <p>&copy; 2026 JajanRia • PBL TRPL-104 Politeknik Negeri Batam</p>
      </div>
    </div>

    <!-- ======================================================================
         Kolom Kanan: Form Login (Sesuai Mockup Gambar)
         ====================================================================== -->
    <div class="auth-form-side">
      <!-- Tombol Kembali ke Beranda -->
      <a href="{{ route('landing') }}" class="back-home-btn" title="Kembali ke Beranda">
        <i class='bx bx-arrow-back'></i>
        <span>Kembali ke Beranda</span>
      </a>

      <div class="auth-card">
        <!-- Judul Form -->
        <h2 class="form-header-title">Form Login</h2>

        @if(session('success'))
          <div class="auth-alert-success">
            <i class='bx bx-check-circle'></i>
            <span>{{ session('success') }}</span>
          </div>
        @endif
        @if(session('error'))
          <div class="auth-alert-error">
            <i class='bx bx-error-circle'></i>
            <span>{{ session('error') }}</span>
          </div>
        @endif
        @if($errors->any())
          <div class="auth-alert-error">
            <i class='bx bx-error-circle'></i>
            <span>{{ $errors->first() }}</span>
          </div>
        @endif

        <!-- Form Elemen -->
        <form action="{{ route('login') }}" method="POST" id="loginForm">
          @csrf

          <!-- Field Email -->
          <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input 
              type="email" 
              id="email" 
              name="email" 
              class="form-input" 
              placeholder="nama@email.com" 
              required
              autofocus
            >
          </div>

          <!-- Field Kata Sandi -->
          <div class="form-group">
            <label for="password" class="form-label">Kata Sandi</label>
            <div class="password-input-wrap">
              <input 
                type="password" 
                id="password" 
                name="password" 
                class="form-input" 
                placeholder="••••••••••••" 
                required
              >
              <button type="button" class="toggle-password-btn" id="togglePasswordBtn" aria-label="Lihat kata sandi">
                <i class='bx bx-show' id="passwordEyeIcon"></i>
              </button>
            </div>
          </div>

          <!-- Tombol Masuk Hijau #2E8B3D -->
          <button type="submit" class="btn-submit-green">
            MASUK
          </button>
        </form>

        <!-- Catatan Switch ke Registrasi -->
        <p class="auth-switch-note">
          Belum Punya Akun? 
          <a href="{{ route('register') }}" class="auth-switch-link">Daftar Disini</a>
        </p>

        <!-- Divider Lainnya -->
        <div class="auth-divider">
          <span class="auth-divider-text">Lainnya</span>
        </div>

        <!-- Tombol Masuk dengan Google (Pengunjung - UC-01, F001 via Firebase) -->
        <div style="margin-bottom: 12px;">
          <button type="button" id="btnGoogleLogin" class="btn-google-auth" style="width: 100%; cursor: pointer;" title="Masuk Dengan Akun Google">
            <svg class="google-icon-svg" viewBox="0 0 24 24">
              <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
              <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
              <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
              <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
            </svg>
            <span id="googleBtnText">Masuk Dengan Google</span>
          </button>
        </div>

        <!-- Akses Cepat Pengujian Peran (Demo Penguji / Dosen) -->
        <div style="margin-top: 18px; padding-top: 14px; border-top: 1px dashed #e5e7eb; text-align: center;">
          <span style="display: block; font-size: .75rem; font-weight: 700; color: #6b7280; margin-bottom: 8px;">AKSES CEPAT PENGUJIAN PERAN:</span>
          <div style="display: flex; gap: 6px; justify-content: center; flex-wrap: wrap;">
            <form action="{{ route('login') }}" method="POST" style="display:inline;">
              @csrf
              <input type="hidden" name="quick_role" value="pengunjung">
              <button type="submit" style="padding: 6px 12px; font-size: .76rem; font-weight: 700; border-radius: 999px; border: 1px solid #10b981; background: #ecfdf5; color: #047857; cursor: pointer;">Pengunjung</button>
            </form>
            <form action="{{ route('login') }}" method="POST" style="display:inline;">
              @csrf
              <input type="hidden" name="quick_role" value="seller">
              <button type="submit" style="padding: 6px 12px; font-size: .76rem; font-weight: 700; border-radius: 999px; border: 1px solid #3b82f6; background: #eff6ff; color: #1d4ed8; cursor: pointer;">Seller</button>
            </form>
            <form action="{{ route('login') }}" method="POST" style="display:inline;">
              @csrf
              <input type="hidden" name="quick_role" value="admin">
              <button type="submit" style="padding: 6px 12px; font-size: .76rem; font-weight: 700; border-radius: 999px; border: 1px solid #8b5cf6; background: #f5f3ff; color: #6d28d9; cursor: pointer;">Admin</button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>

  @if(session('seller_registered'))
    @php($reg = session('seller_registered'))
    <div class="auth-modal-backdrop" id="sellerRegisteredModal" role="dialog" aria-modal="true" aria-labelledby="sellerPendingModalTitle">
      <div class="auth-modal-card">
        <div class="auth-modal-top">
          <div class="auth-modal-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
          </div>
          <button type="button" class="auth-modal-close" id="btnDismissSellerModal" aria-label="Tutup pemberitahuan">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>

        <h3 class="auth-modal-title" id="sellerPendingModalTitle">Pendaftaran Akun Seller Diterima</h3>
        <p class="auth-modal-desc">
          Pengajuan lapak <strong>{{ $reg['nama_usaha'] ?? 'UMKM Anda' }}</strong> sedang dalam proses verifikasi admin. Silakan tunggu maksimal <strong>1x24 jam</strong> sampai akun Anda aktif.
        </p>

        <div class="auth-modal-info">
          @if(!empty($reg['email']))
            <div class="auth-modal-info-row">
              <span>Email terdaftar</span>
              <strong>{{ $reg['email'] }}</strong>
            </div>
          @endif
          <p class="auth-modal-info-note">
            Setelah disetujui admin, Anda dapat masuk ke Dashboard Seller menggunakan email dan kata sandi yang telah didaftarkan.
          </p>
        </div>

        <div class="auth-modal-actions">
          <a href="{{ route('landing') }}" class="auth-modal-btn-secondary">Kembali ke Beranda</a>
          <button type="button" class="auth-modal-btn-primary" id="btnCloseSellerModal">Mengerti</button>
        </div>
      </div>
    </div>
  @endif

  <!-- Script Sederhana untuk Toggle Password -->
  <script>
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('passwordEyeIcon');

    if (toggleBtn && passwordInput && eyeIcon) {
      toggleBtn.addEventListener('click', function() {
        const isPassword = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
        eyeIcon.className = isPassword ? 'bx bx-hide' : 'bx bx-show';
      });
    }

    const sellerModal = document.getElementById('sellerRegisteredModal');
    const btnCloseSellerModal = document.getElementById('btnCloseSellerModal');
    const btnDismissSellerModal = document.getElementById('btnDismissSellerModal');

    if (sellerModal) {
      const closeSellerModal = function() {
        sellerModal.style.display = 'none';
      };

      if (btnCloseSellerModal) {
        btnCloseSellerModal.focus();
        btnCloseSellerModal.addEventListener('click', closeSellerModal);
      }
      if (btnDismissSellerModal) {
        btnDismissSellerModal.addEventListener('click', closeSellerModal);
      }
      sellerModal.addEventListener('click', function(e) {
        if (e.target === sellerModal) closeSellerModal();
      });
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sellerModal.style.display !== 'none') {
          closeSellerModal();
        }
      });
    }
  </script>

  <!-- Firebase Google Authentication SDK (Modular v13.0.0) -->
  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/13.0.0/firebase-app.js";
    import { getAuth, signInWithPopup, GoogleAuthProvider } from "https://www.gstatic.com/firebasejs/13.0.0/firebase-auth.js";

    // Konfigurasi Firebase resmi JajanRia
    const firebaseConfig = {
      apiKey: "AIzaSyDq3JxZo3PHGRoFjrF2coympWeQT-VPIOU",
      authDomain: "jajanria-5caca.firebaseapp.com",
      projectId: "jajanria-5caca",
      storageBucket: "jajanria-5caca.firebasestorage.app",
      messagingSenderId: "563141693431",
      appId: "1:563141693431:web:9221d6082187c13b4de8f2"
    };

    const app = initializeApp(firebaseConfig);
    const auth = getAuth(app);
    const provider = new GoogleAuthProvider();

    const btnGoogle = document.getElementById('btnGoogleLogin');
    const btnText = document.getElementById('googleBtnText');

    if (btnGoogle) {
      btnGoogle.addEventListener('click', async function() {
        try {
          btnGoogle.disabled = true;
          if (btnText) btnText.textContent = "Menghubungkan ke Google...";

          const result = await signInWithPopup(auth, provider);
          const user = result.user;

          if (btnText) btnText.textContent = "Memverifikasi akun...";

          const response = await fetch("{{ route('auth.firebase.google') }}", {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
              nama: user.displayName || 'Pengunjung Google',
              email: user.email,
              firebase_uid: user.uid,
              foto_profil: user.photoURL
            })
          });

          const data = await response.json();
          if (data.status === 'success') {
            window.location.href = data.redirect || "{{ route('landing') }}";
          } else {
            alert(data.message || 'Gagal login dengan akun Google.');
            btnGoogle.disabled = false;
            if (btnText) btnText.textContent = "Masuk Dengan Google";
          }
        } catch (error) {
          console.error("Firebase auth error:", error);
          btnGoogle.disabled = false;
          if (btnText) btnText.textContent = "Masuk Dengan Google";
          
          if (error.code === 'auth/popup-closed-by-user') {
            // Popup ditutup oleh pengguna
            return;
          }
          alert('Google Sign-In: ' + (error.message || 'Terjadi kesalahan saat masuk dengan Google.'));
        }
      });
    }
  </script>
</body>
</html>
