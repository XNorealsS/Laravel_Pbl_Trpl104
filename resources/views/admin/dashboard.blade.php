<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Administrator - JajanRia</title>

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Boxicons Icon Library -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

  <!-- AdminLTE Standard Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/panel.css') }}?v={{ filemtime(public_path('css/panel.css')) }}">
</head>
<body class="panel-body">

  <div class="panel-layout">
    <!-- Mobile Sidebar Backdrop Overlay -->
    <div class="panel-sidebar-backdrop" id="panelSidebarBackdrop"></div>

    <!-- Sidebar Navigasi Admin -->
    <aside class="panel-sidebar" id="panelSidebar">
      <div>
        <!-- Brand Header Logo -->
        <div class="panel-sidebar-brand">
          <a href="{{ route('landing') }}" class="panel-brand-wrap" title="JajanRia Polibatam">
            <div class="panel-brand-logo">
              <img src="{{ asset('img/logo.png') }}" alt="Logo JajanRia">
            </div>
            <div class="panel-brand-text-block">
              <span class="panel-brand-title">JajanRia</span>
              <span class="panel-brand-subtitle">UMKM POLIBATAM</span>
            </div>
          </a>
          <span class="panel-role-pill pill-admin">Admin</span>
        </div>

        <!-- Sidebar Navigation Menu -->
        <nav class="panel-nav">
          <span class="panel-nav-header">Manajemen Sistem</span>
          @php $activeTab = $activeTab ?? 'monitoring'; @endphp
          <button type="button" class="panel-nav-btn {{ $activeTab === 'monitoring' ? 'active' : '' }}" data-tab="tab-monitoring">
            <i class='bx bx-line-chart'></i>
            <span>Monitoring & Statistik</span>
            <i class='bx bx-chevron-right panel-nav-chevron'></i>
          </button>
          <button type="button" class="panel-nav-btn {{ $activeTab === 'verification' ? 'active' : '' }}" data-tab="tab-verification">
            <i class='bx bx-user-check'></i>
            <span>Verifikasi Seller Baru</span>
            @if($stats['pending_verifikasi'] > 0)
              <span class="panel-nav-badge badge-amber" id="pendingVerifyBadge">{{ $stats['pending_verifikasi'] }}</span>
            @endif
          </button>
          <button type="button" class="panel-nav-btn {{ $activeTab === 'payments' ? 'active' : '' }}" data-tab="tab-payments">
            <i class='bx bx-receipt'></i>
            <span>Verifikasi Pembayaran</span>
            @if(($stats['pending_pembayaran'] ?? 0) > 0)
              <span class="panel-nav-badge badge-amber" id="pendingPaymentsBadge">{{ $stats['pending_pembayaran'] }}</span>
            @endif
          </button>
          <button type="button" class="panel-nav-btn {{ $activeTab === 'umkm' ? 'active' : '' }}" data-tab="tab-umkm">
            <i class='bx bx-store-alt'></i>
            <span>Kelola Mitra UMKM</span>
            <span class="panel-nav-badge badge-emerald">{{ $stats['total_umkm'] }}</span>
          </button>
          <button type="button" class="panel-nav-btn {{ $activeTab === 'categories' ? 'active' : '' }}" data-tab="tab-categories">
            <i class='bx bx-category'></i>
            <span>Kelola Kategori Menu</span>
            <span class="panel-nav-badge">{{ $kategoriList->count() }}</span>
          </button>
          <button type="button" class="panel-nav-btn {{ $activeTab === 'moderation' ? 'active' : '' }}" data-tab="tab-moderation">
            <i class='bx bx-shield-quarter'></i>
            <span>Moderasi Ulasan</span>
            <span class="panel-nav-badge badge-danger">{{ $ulasanList->count() }}</span>
          </button>
          <button type="button" class="panel-nav-btn {{ $activeTab === 'support' ? 'active' : '' }}" data-tab="tab-support">
            <i class='bx bx-support'></i>
            <span>Customer Support</span>
            @if(($stats['total_support'] ?? 0) > 0)
              <span class="panel-nav-badge badge-primary">{{ $stats['total_support'] }}</span>
            @endif
          </button>
          <button type="button" class="panel-nav-btn {{ $activeTab === 'users' ? 'active' : '' }}" data-tab="tab-users">
            <i class='bx bx-user-pin'></i>
            <span>Manajemen User</span>
            <span class="panel-nav-badge badge-primary">{{ $allUsers->count() }}</span>
          </button>
          <button type="button" class="panel-nav-btn {{ $activeTab === 'profile' ? 'active' : '' }}" data-tab="tab-profile">
            <i class='bx bx-lock-alt'></i>
            <span>Profil & Keamanan</span>
          </button>
        </nav>
      </div>
    </aside>

    <!-- Konten Utama Admin -->
    <main class="panel-main">
      <!-- Topbar Header Standar AdminLTE (Sesuai STIKesMu) -->
      <header class="panel-header">
        <div class="panel-header-left">
          <button type="button" class="panel-mobile-toggle" id="panelMobileToggle" aria-label="Buka Menu Sidebar">
            <i class='bx bx-menu'></i>
          </button>
          <div class="navbar-context-badge">
            <i class='bx bxs-store'></i>
            <span>JajanRia • Etalase UMKM Kampus Polibatam</span>
          </div>
        </div>

        <div class="panel-header-right">
          <span class="badge-system-ok">
            <i class='bx bx-check-circle'></i> Sistem Operasional Normal
          </span>

          <div class="navbar-user-chip" onclick="switchAdminTab('tab-profile')" style="cursor: pointer;" title="Buka Profil & Ubah Kata Sandi">
            <div class="navbar-user-avatar">
              {{ strtoupper(substr(session('user.nama', 'Admin'), 0, 1)) }}
            </div>
            <div class="navbar-user-meta">
              <span class="navbar-user-name">{{ session('user.nama', 'Administrator') }}</span>
              <span class="navbar-user-role">Administrator JajanRia</span>
            </div>
          </div>

          <a href="{{ route('logout') }}" class="btn-navbar-logout" title="Keluar Akun">
            <i class='bx bx-log-out'></i>
            <span>Keluar</span>
          </a>
        </div>
      </header>

      <!-- Content Canvas -->
      <div class="panel-content">

        <!-- Breadcrumbs Navigation -->
        <nav class="admin-breadcrumb" aria-label="Breadcrumb">
          <a href="{{ route('admin') }}">Admin</a>
          <span>&gt;</span>
          <span id="breadcrumbCurrent">Monitoring & Statistik</span>
          <span>&gt;</span>
          <span>Semua Data</span>
        </nav>

        <!-- Page Header Title Row -->
        <div class="admin-page-header">
          <div class="admin-page-title-box">
            <h1 class="panel-header-title" id="adminPageTitle">Monitoring Aktivitas Sistem (UC-11)</h1>
            <p class="admin-page-desc" id="adminPageSubtitle">Pengawasan lalu lintas transaksi chat, penilaian, dan verifikasi mitra.</p>
          </div>
          <div class="admin-header-actions" id="adminHeaderActions">
            <button type="button" class="btn-adminlte-green" onclick="window.location.reload()">
              <i class='bx bx-refresh'></i>
              <span>Segarkan Data</span>
            </button>
          </div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
          <div style="background: #D4EDDA; border: 1px solid #C3E6CB; color: #155724; padding: 10px 16px; border-radius: 4px; margin-bottom: 20px; font-weight: 600; font-size: 0.88rem; display: flex; align-items: center; gap: 8px;">
            <i class='bx bx-check-circle' style="font-size: 1.25rem;"></i>
            <span>{{ session('success') }}</span>
          </div>
        @endif
        @if(session('error'))
          <div style="background: #F8D7DA; border: 1px solid #F5C6CB; color: #721C24; padding: 10px 16px; border-radius: 4px; margin-bottom: 20px; font-weight: 600; font-size: 0.88rem; display: flex; align-items: center; gap: 8px;">
            <i class='bx bx-error-circle' style="font-size: 1.25rem;"></i>
            <span>{{ session('error') }}</span>
          </div>
        @endif
        @if($errors->any())
          <div style="background: #F8D7DA; border: 1px solid #F5C6CB; color: #721C24; padding: 10px 16px; border-radius: 4px; margin-bottom: 20px; font-weight: 600; font-size: 0.88rem; display: flex; align-items: center; gap: 8px;">
            <i class='bx bx-error-circle' style="font-size: 1.25rem;"></i>
            <span>{{ $errors->first() }}</span>
          </div>
        @endif

        <!-- Tab: Monitoring & Statistik -->
        <section class="tab-view {{ $activeTab === 'monitoring' ? 'active' : '' }}" id="tab-monitoring">
          <!-- AdminLTE Iconic Small-Boxes Grid (2 Baris x 4 Kolom = Seluruh Metrik Platform) -->
          <div class="stats-cards-grid">
            <!-- Card 1: Blue (Total Mitra UMKM Aktif) -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{ $stats['umkm_aktif'] }}</h3>
                <p>Mitra UMKM Aktif</p>
                <span class="subtext">{{ $stats['total_umkm'] }} Total lapak terdaftar</span>
              </div>
              <div class="icon">
                <i class='bx bx-store-alt'></i>
              </div>
              <button type="button" class="small-box-footer" onclick="switchAdminTab('tab-umkm')">
                Lihat daftar <i class='bx bx-right-arrow-circle'></i>
              </button>
            </div>

            <!-- Card 2: Red (Pending Verifikasi Seller) -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>{{ $stats['pending_verifikasi'] }}</h3>
                <p>Menunggu Verif Seller</p>
                <span class="subtext">Pengajuan pedagang baru</span>
              </div>
              <div class="icon">
                <i class='bx bx-user-pin'></i>
              </div>
              <button type="button" class="small-box-footer" onclick="switchAdminTab('tab-verification')">
                Lihat daftar <i class='bx bx-right-arrow-circle'></i>
              </button>
            </div>

            <!-- Card 3: Yellow (Pending Verifikasi Pembayaran) -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>{{ $stats['pending_pembayaran'] }}</h3>
                <p>Pending Pembayaran</p>
                <span class="subtext">Bukti transfer perlu audit</span>
              </div>
              <div class="icon">
                <i class='bx bx-receipt'></i>
              </div>
              <button type="button" class="small-box-footer" onclick="switchAdminTab('tab-payments')">
                Lihat daftar <i class='bx bx-right-arrow-circle'></i>
              </button>
            </div>

            <!-- Card 4: Green (Total Menu Street Food) -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3>{{ $stats['total_produk'] }}</h3>
                <p>Menu Street Food</p>
                <span class="subtext">Katalog kuliner kampus</span>
              </div>
              <div class="icon">
                <i class='bx bx-dish'></i>
              </div>
              <button type="button" class="small-box-footer" onclick="switchAdminTab('tab-categories')">
                Lihat daftar <i class='bx bx-right-arrow-circle'></i>
              </button>
            </div>

            <!-- Card 5: Primary (Pengguna Terdaftar) -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3>{{ $stats['total_pengguna'] }}</h3>
                <p>Total Pengguna</p>
                <span class="subtext">Customer, seller & admin</span>
              </div>
              <div class="icon">
                <i class='bx bx-user'></i>
              </div>
              <button type="button" class="small-box-footer" onclick="switchAdminTab('tab-users')">
                Lihat daftar <i class='bx bx-right-arrow-circle'></i>
              </button>
            </div>

            <!-- Card 6: Info (Total Pesanan) -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{ $stats['total_pesanan'] }}</h3>
                <p>Total Pesanan</p>
                <span class="subtext">Transaksi tercatat di sistem</span>
              </div>
              <div class="icon">
                <i class='bx bx-shopping-bag'></i>
              </div>
              <button type="button" class="small-box-footer" onclick="switchAdminTab('tab-payments')">
                Lihat daftar <i class='bx bx-right-arrow-circle'></i>
              </button>
            </div>

            <!-- Card 7: Success (Total Ulasan Masuk) -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3>{{ $stats['total_ulasan'] }}</h3>
                <p>Total Ulasan</p>
                <span class="subtext">Feedback ulasan pembeli</span>
              </div>
              <div class="icon">
                <i class='bx bx-star'></i>
              </div>
              <button type="button" class="small-box-footer" onclick="switchAdminTab('tab-moderation')">
                Lihat daftar <i class='bx bx-right-arrow-circle'></i>
              </button>
            </div>

            <!-- Card 8: Primary (Total Pesan & Support) -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3>{{ $stats['total_pesan'] }}</h3>
                <p>Total Pesan</p>
                <span class="subtext">{{ $stats['total_support'] }} Tiket customer support</span>
              </div>
              <div class="icon">
                <i class='bx bx-support'></i>
              </div>
              <button type="button" class="small-box-footer" onclick="switchAdminTab('tab-support')">
                Lihat daftar <i class='bx bx-right-arrow-circle'></i>
              </button>
            </div>
          </div>

          <!-- Quick Tab Filter Pills -->
          <div class="filter-tab-pills">
            <button type="button" class="filter-tab-pill active">
              <span>Semua Aktivitas</span>
              <span class="pill-counter">{{ $ulasanList->count() }}</span>
            </button>
            <button type="button" class="filter-tab-pill" onclick="switchAdminTab('tab-verification')">
              <span>Pengajuan Seller</span>
              <span class="pill-counter">{{ $stats['pending_verifikasi'] }}</span>
            </button>
            <button type="button" class="filter-tab-pill" onclick="switchAdminTab('tab-umkm')">
              <span>Mitra UMKM</span>
              <span class="pill-counter">{{ $stats['total_umkm'] }}</span>
            </button>
          </div>

          <!-- Toolbar Pencarian & Filter Sesuai STIKesMu -->
          <div class="filter-bar-card">
            <div class="filter-search-wrap">
              <i class='bx bx-search'></i>
              <input type="text" id="monitoringSearchInput" class="filter-search-input" placeholder="Cari nama pengunjung, lapak tujuan, atau kata komentar...">
            </div>
            <select class="filter-select" id="monitoringRatingSelect">
              <option value="all">Semua Rating Bintang</option>
              <option value="5">Bintang 5</option>
              <option value="4">Bintang 4</option>
              <option value="3">Bintang 3 ke bawah</option>
            </select>
            <div class="filter-actions-group">
              <button type="button" class="btn-adminlte-green" onclick="filterMonitoringTable()">
                <i class='bx bx-check'></i>
                <span>Terapkan</span>
              </button>
              <button type="button" class="btn-adminlte-reset" onclick="resetMonitoringFilter()" title="Reset Filter">
                <i class='bx bx-rotate-left'></i>
              </button>
            </div>
          </div>

          <!-- Log Aktivitas Terkini (AdminLTE Standar Thead Hijau #2E8B3D) -->
          <div class="panel-card">
            <div class="panel-card-header">
              <h3 class="panel-card-title">
                <i class='bx bx-list-ul'></i>
                <span>Ringkasan Ulasan & Aktivitas Terkini</span>
              </h3>
              <span style="font-size: 0.8rem; color: #6C757D;">Menampilkan {{ min(10, $ulasanList->count()) }} riwayat transaksi ulasan terbaru</span>
            </div>

            <div class="table-responsive">
              <table class="panel-table" id="monitoringTable">
                <thead>
                  <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>Waktu Catatan</th>
                    <th>Pengunjung / Mahasiswa</th>
                    <th>Lapak UMKM Tujuan</th>
                    <th style="width: 110px; text-align: center;">Rating</th>
                    <th>Isi Komentar Ulasan</th>
                    <th style="width: 120px; text-align: center;">Status</th>
                    <th style="width: 90px; text-align: center;">Aksi</th>
                  </tr>
                </thead>
                <tbody id="adminLogsTableBody">
                  @forelse($ulasanList->take(10) as $index => $r)
                    <tr>
                      <td style="text-align: center; font-weight: 600; color: #6C757D;">{{ $index + 1 }}</td>
                      <td>{{ $r->created_at ? $r->created_at->format('d/m/Y H:i') : '-' }}</td>
                      <td><strong>{{ $r->pengunjung ? $r->pengunjung->nama : 'Pengunjung' }}</strong></td>
                      <td>{{ $r->umkm ? $r->umkm->nama_usaha : '-' }}</td>
                      <td style="text-align: center;">
                        <span style="color: #F59E0B; font-weight: 700;">★ {{ $r->rating }}/5</span>
                      </td>
                      <td>{{ Str::limit($r->komentar, 60) }}</td>
                      <td style="text-align: center;">
                        @if($r->disembunyikan)
                          <span class="badge-adminlte badge-warning">Disembunyikan</span>
                        @else
                          <span class="badge-adminlte badge-success">Tampil Publik</span>
                        @endif
                      </td>
                      <td style="text-align: center;">
                        <button type="button" class="btn-action-sm btn-action-outline-primary" onclick="switchAdminTab('tab-moderation')" title="Detail Moderasi">
                          <i class='bx bx-show'></i> Detail
                        </button>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="8" style="text-align: center; color: #6C757D; padding: 28px;">
                        Belum ada aktivitas ulasan terekam dalam sistem.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <!-- Log Monitoring Obrolan / Chat Masuk (F018) -->
          <div class="panel-card" style="margin-top: 24px;">
            <div class="panel-card-header">
              <h3 class="panel-card-title">
                <i class='bx bx-message-square-detail'></i>
                <span>Pemantauan Aktivitas Obrolan / Pesan Internal (F018)</span>
              </h3>
              <span style="font-size: 0.8rem; color: #6C757D;">Menampilkan {{ min(12, $pesanList->count()) }} pesan chat terbaru antara Pengunjung dan Seller</span>
            </div>

            <div class="table-responsive">
              <table class="panel-table">
                <thead>
                  <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>Waktu Catatan</th>
                    <th>Pengirim</th>
                    <th>Pengunjung / Akun</th>
                    <th>Lapak UMKM Tujuan</th>
                    <th>Ringkasan Pesan</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($pesanList as $pIdx => $msg)
                    @php $isSupportMsg = is_null($msg->id_umkm) || $msg->tipe_pesan === 'support'; @endphp
                    <tr>
                      <td style="text-align: center; font-weight: 600; color: #6C757D;">{{ $pIdx + 1 }}</td>
                      <td>{{ $msg->waktu ? $msg->waktu->format('d/m/Y H:i') : '-' }}</td>
                      <td>
                        @if($msg->pengirim === 'pengunjung')
                          <span class="badge-adminlte badge-info">Pengunjung</span>
                        @elseif($isSupportMsg)
                          <span class="badge-adminlte badge-primary">Admin Support</span>
                        @else
                          <span class="badge-adminlte badge-success">Seller</span>
                        @endif
                      </td>
                      <td><strong>{{ $msg->pengunjung ? $msg->pengunjung->nama : 'Customer' }}</strong></td>
                      <td>{{ $msg->umkm ? $msg->umkm->nama_usaha : ($isSupportMsg ? 'Pusat Bantuan (Support)' : '-') }}</td>
                      <td>{{ Str::limit($msg->isi_pesan, 70) }}</td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="6" style="text-align: center; color: #6C757D; padding: 24px;">
                        Belum ada aktivitas obrolan atau pesan chat terekam dalam sistem.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
          <!-- 12 Log Aktivitas Terbaru Platform -->
          <div class="panel-card" style="margin-top: 24px;">
            <div class="panel-card-header">
              <h3 class="panel-card-title">
                <i class='bx bx-pulse' style="color: #2E8B3D;"></i>
                <span>Log Aktivitas Terbaru (12 Aktivitas)</span>
              </h3>
              <span style="font-size: 0.8rem; color: #6C757D;">Gabungan peristiwa akun, pesanan, ulasan, dan chat/support</span>
            </div>
            <div class="activity-log-timeline" style="padding: 12px 18px;">
              @forelse($activityLogs as $log)
                <div class="activity-log-item">
                  <div class="activity-log-icon">
                    <i class='bx {{ $log['icon'] }}'></i>
                  </div>
                  <div class="activity-log-content">
                    <div class="activity-log-title">
                      <span>{{ $log['title'] }}</span>
                      <span class="badge-adminlte {{ $log['badge_class'] }}" style="font-size: 0.65rem; padding: 1px 5px;">{{ $log['badge_label'] }}</span>
                    </div>
                    <div class="activity-log-desc">{{ $log['desc'] }}</div>
                    <div class="activity-log-meta">
                      <i class='bx bx-time'></i>
                      <span>{{ $log['time'] ? $log['time']->diffForHumans() : '-' }}</span>
                      <span>•</span>
                      <span style="font-weight: 600;">{{ $log['status'] }}</span>
                    </div>
                  </div>
                </div>
              @empty
                <div style="text-align: center; color: #6C757D; font-size: 0.82rem; padding: 20px;">
                  Belum ada log aktivitas terekam.
                </div>
              @endforelse
            </div>
          </div>
        </section>

        <!-- Tab: Verifikasi Seller Baru -->
        <section class="tab-view {{ $activeTab === 'verification' ? 'active' : '' }}" id="tab-verification">
          <!-- Filter Tabs -->
          <div class="filter-tab-pills">
            <button type="button" class="filter-tab-pill active">
              <span>Menunggu Verifikasi</span>
              <span class="pill-counter">{{ $pendingSellers->count() }}</span>
            </button>
          </div>

          <!-- Toolbar Pencarian -->
          <div class="filter-bar-card">
            <div class="filter-search-wrap">
              <i class='bx bx-search'></i>
              <input type="text" id="verifySearchInput" class="filter-search-input" placeholder="Cari nama calon seller, nama lapak, atau email...">
            </div>
            <button type="button" class="btn-adminlte-green" onclick="filterVerifyTable()">
              <i class='bx bx-check'></i>
              <span>Terapkan</span>
            </button>
          </div>

          <div class="panel-card">
            <div class="panel-card-header">
              <h3 class="panel-card-title">
                <i class='bx bx-user-check'></i>
                <span>Pengajuan Akun Calon Seller UMKM Baru</span>
              </h3>
              <span style="font-size: 0.8rem; color: #6C757D;">Persetujuan identitas pedagang sebelum lapak tampil di katalog publik</span>
            </div>

            <div class="table-responsive">
              <table class="panel-table" id="verifyTable">
                <thead>
                  <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>Nama Pemilik Akun</th>
                    <th>Nama Lapak UMKM</th>
                    <th>Area Lingkungan Kampus</th>
                    <th>Kontak WhatsApp</th>
                    <th style="text-align: center;">Status Pengajuan</th>
                    <th style="text-align: center; width: 170px;">Keputusan Admin</th>
                  </tr>
                </thead>
                <tbody id="verifyTableBody">
                  @forelse($pendingSellers as $idx => $s)
                    @php $umkmData = $s->lapak ?? $s->umkm->first(); @endphp
                    <tr>
                      <td style="text-align: center; font-weight: 600; color: #6C757D;">{{ $idx + 1 }}</td>
                      <td>
                        <strong>{{ $s->nama }}</strong>
                        <div style="font-size: 0.74rem; color: #6C757D;">{{ $s->email }}</div>
                      </td>
                      <td>
                        <strong>{{ $umkmData ? $umkmData->nama_usaha : 'Lapak Belum Diisi' }}</strong>
                      </td>
                      <td>{{ $umkmData ? $umkmData->area . ' (' . $umkmData->lokasi . ')' : '-' }}</td>
                      <td>{{ $umkmData ? $umkmData->kontak : '-' }}</td>
                      <td style="text-align: center;">
                        <span class="badge-adminlte badge-warning">Menunggu Verif</span>
                      </td>
                      <td style="text-align: center;">
                        <div style="display: flex; gap: 6px; justify-content: center;">
                          <form action="{{ route('admin.sellers.verify', $s->id_user) }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="hidden" name="status" value="terverifikasi">
                            <button type="submit" class="btn-action-sm btn-action-success" title="Setujui pendaftaran seller">
                              <i class='bx bx-check'></i> Setujui
                            </button>
                          </form>
                          <form action="{{ route('admin.sellers.verify', $s->id_user) }}" method="POST" style="display:inline;" onsubmit="return confirm('Tolak pendaftaran seller ini?')">
                            @csrf
                            <input type="hidden" name="status" value="ditolak">
                            <button type="submit" class="btn-action-sm btn-action-danger" title="Tolak pendaftaran">
                              <i class='bx bx-x'></i> Tolak
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="7" style="text-align: center; color: #28A745; font-weight: 600; padding: 28px;">
                        <i class='bx bx-check-circle' style="font-size: 1.8rem; vertical-align: middle;"></i>
                        <div style="margin-top: 6px;">Tidak ada pengajuan seller baru yang menunggu verifikasi. Seluruh akun telah diproses.</div>
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Tab: Verifikasi Bukti Pembayaran -->
        <section class="tab-view {{ $activeTab === 'payments' ? 'active' : '' }}" id="tab-payments">
          <!-- Filter Tabs -->
          <div class="filter-tab-pills">
            <button type="button" class="filter-tab-pill active">
              <span>Semua Bukti Pembayaran</span>
              <span class="pill-counter">{{ $paymentOrders->count() }}</span>
            </button>
            <button type="button" class="filter-tab-pill">
              <span>Menunggu Konfirmasi</span>
              <span class="pill-counter" style="background: #FFF3CD; color: #856404;">{{ $stats['pending_pembayaran'] ?? 0 }}</span>
            </button>
          </div>

          <div class="panel-card">
            <div class="panel-card-header">
              <h3 class="panel-card-title">
                <i class='bx bx-receipt' style="color: #2E8B3D;"></i>
                <span>Verifikasi Bukti Pembayaran Pesanan Pelanggan</span>
              </h3>
              <span style="font-size: 0.8rem; color: #6C757D;">Pemeriksaan keabsahan transfer/struk pembayaran sebelum pesanan diserahkan</span>
            </div>

            <div class="table-responsive">
              <table class="panel-table" id="paymentsTable">
                <thead>
                  <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>ID & Waktu Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Lapak UMKM</th>
                    <th>Detail Item Pesanan</th>
                    <th style="text-align: right; width: 120px;">Total Bayar</th>
                    <th style="text-align: center; width: 130px;">Bukti Transfer</th>
                    <th style="text-align: center; width: 130px;">Status Bayar</th>
                    <th style="text-align: center; width: 180px;">Aksi Verifikasi</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($paymentOrders as $pIdx => $ord)
                    <tr>
                      <td style="text-align: center; font-weight: 600; color: #6C757D;">{{ $pIdx + 1 }}</td>
                      <td>
                        <strong>#ORD-{{ str_pad($ord->id_pesanan, 4, '0', STR_PAD_LEFT) }}</strong>
                        <div style="font-size: 0.74rem; color: #6C757D;">{{ $ord->created_at ? $ord->created_at->format('d/m/Y H:i') : '-' }}</div>
                      </td>
                      <td>
                        <strong>{{ $ord->pengunjung ? $ord->pengunjung->nama : 'Customer' }}</strong>
                        <div style="font-size: 0.74rem; color: #6C757D;">{{ $ord->pengunjung ? $ord->pengunjung->email : '-' }}</div>
                      </td>
                      <td>
                        <strong>{{ $ord->umkm ? $ord->umkm->nama_usaha : 'Lapak' }}</strong>
                        <div style="font-size: 0.74rem; color: #2E8B3D;">{{ $ord->umkm ? $ord->umkm->area : '' }}</div>
                      </td>
                      <td>
                        @if(!empty($ord->items_detail) && is_array($ord->items_detail))
                          <ul style="margin: 0; padding-left: 14px; font-size: 0.78rem; color: #374151;">
                            @foreach($ord->items_detail as $item)
                              <li>{{ $item['nama_produk'] ?? 'Item' }} x {{ $item['qty'] ?? 1 }} (Rp {{ number_format(($item['subtotal'] ?? (($item['qty'] ?? 1) * ($item['harga'] ?? 0))), 0, ',', '.') }})</li>
                            @endforeach
                          </ul>
                        @else
                          <span style="font-size: 0.78rem; color: #6C757D;">Pesanan via percakapan</span>
                        @endif
                        @if(!empty($ord->catatan_pembeli))
                          <div style="font-size: 0.72rem; color: #4B5563; margin-top: 3px;">Catatan: {{ $ord->catatan_pembeli }}</div>
                        @endif
                      </td>
                      <td style="text-align: right; font-weight: 800; color: #2E8B3D; font-size: 0.92rem;">
                        Rp {{ number_format($ord->total_harga, 0, ',', '.') }}
                      </td>
                      <td style="text-align: center;">
                        @if($ord->bukti_pembayaran)
                          <a href="{{ asset($ord->bukti_pembayaran) }}" target="_blank" rel="noopener" title="Lihat Foto Bukti Penuh">
                            <img src="{{ asset($ord->bukti_pembayaran) }}" alt="Bukti #{{ $ord->id_pesanan }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #DEE2E6; display: inline-block;">
                          </a>
                        @else
                          <span style="font-size: 0.75rem; color: #ADB5BD;">Belum diunggah</span>
                        @endif
                      </td>
                      <td style="text-align: center;">
                        @if($ord->status_pembayaran === 'lunas')
                          <span class="badge-adminlte badge-success">Lunas</span>
                        @elseif($ord->status_pembayaran === 'menunggu_verifikasi')
                          <span class="badge-adminlte badge-warning">Menunggu Konfir</span>
                        @elseif($ord->status_pembayaran === 'ditolak')
                          <span class="badge-adminlte badge-danger">Ditolak</span>
                          @if($ord->catatan_admin)
                            <div style="font-size: 0.7rem; color: #DC3545; margin-top: 2px;">{{ Str::limit($ord->catatan_admin, 25) }}</div>
                          @endif
                        @else
                          <span class="badge-adminlte badge-secondary">Belum Bayar</span>
                        @endif
                      </td>
                      <td style="text-align: center;">
                        <div style="display: flex; gap: 6px; justify-content: center; align-items: center;">
                          @if($ord->status_pembayaran !== 'lunas')
                            <form action="{{ route('admin.payments.verify', $ord->id_pesanan) }}" method="POST" style="display:inline;">
                              @csrf
                              <input type="hidden" name="status" value="lunas">
                              <button type="submit" class="btn-action-sm btn-action-success" title="Setujui Pembayaran">
                                <i class='bx bx-check'></i> Setujui
                              </button>
                            </form>
                          @endif

                          @if($ord->status_pembayaran !== 'ditolak')
                            <button type="button" class="btn-action-sm btn-action-danger" onclick="openRejectPaymentModal({{ $ord->id_pesanan }})" title="Tolak Pembayaran">
                              <i class='bx bx-x'></i> Tolak
                            </button>
                          @endif
                        </div>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="9" style="text-align: center; color: #6C757D; padding: 28px;">
                        Belum ada riwayat pesanan dengan bukti pembayaran.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Tab: Kelola Mitra UMKM -->
        <section class="tab-view {{ $activeTab === 'umkm' ? 'active' : '' }}" id="tab-umkm">
          <div class="filter-tab-pills">
            <button type="button" class="filter-tab-pill active">
              <span>Semua Mitra</span>
              <span class="pill-counter">{{ $allUmkms->count() }}</span>
            </button>
            <button type="button" class="filter-tab-pill">
              <span>Mitra Aktif</span>
              <span class="pill-counter">{{ $stats['umkm_aktif'] }}</span>
            </button>
          </div>

          <div class="filter-bar-card">
            <div class="filter-search-wrap">
              <i class='bx bx-search'></i>
              <input type="text" id="umkmSearchInput" class="filter-search-input" placeholder="Cari nama lapak, pemilik akun, atau area kampus...">
            </div>
            <select class="filter-select" id="umkmAreaSelect">
              <option value="all">Semua Area Kampus</option>
              @foreach(config('jajanria.area_sekitar', ['Depan Gerbang Utama', 'Samping Asrama', 'Kantin Polibatam', 'Kawasan Ruko Imperium', 'Simpang Dam', 'Centre Point']) as $ar)
                <option value="{{ $ar }}">{{ $ar }}</option>
              @endforeach
            </select>
            <button type="button" class="btn-adminlte-green" onclick="filterUmkmTable()">
              <i class='bx bx-check'></i>
              <span>Terapkan</span>
            </button>
          </div>

          <div class="panel-card">
            <div class="panel-card-header">
              <h3 class="panel-card-title">
                <i class='bx bx-store-alt'></i>
                <span>Daftar Seluruh Mitra UMKM Street Food Terdaftar</span>
              </h3>
              <span style="font-size: 0.8rem; color: #6C757D;">Kelola status aktif akun, akses operasional lapak, dan integritas data UMKM</span>
            </div>

            <div class="table-responsive">
              <table class="panel-table" id="umkmTable">
                <thead>
                  <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>Nama Toko UMKM</th>
                    <th>Pemilik Akun & Kontak</th>
                    <th>Area Lingkungan Kampus</th>
                    <th style="text-align: center;">Total Menu</th>
                    <th style="text-align: center;">Status Akun</th>
                    <th style="text-align: center; width: 140px;">Tindakan Admin</th>
                  </tr>
                </thead>
                <tbody id="storesTableBody">
                  @forelse($allUmkms as $idx => $u)
                    <tr>
                      <td style="text-align: center; font-weight: 600; color: #6C757D;">{{ $idx + 1 }}</td>
                      <td>
                        <strong>{{ $u->nama_usaha }}</strong>
                        <div style="font-size: 0.74rem; color: #6C757D;">{{ $u->lokasi }}</div>
                      </td>
                      <td>
                        <strong>{{ $u->pemilik ? $u->pemilik->nama : '-' }}</strong>
                        <div style="font-size: 0.74rem; color: #6C757D;">{{ $u->kontak }}</div>
                      </td>
                      <td>{{ $u->area }}</td>
                      <td style="text-align: center;">
                        <span class="badge-adminlte badge-info">{{ $u->produk->count() }} menu</span>
                      </td>
                      <td style="text-align: center;">
                        @if($u->pemilik && $u->pemilik->is_active)
                          <span class="badge-adminlte badge-success">Aktif</span>
                        @else
                          <span class="badge-adminlte badge-secondary">Nonaktif</span>
                        @endif
                      </td>
                      <td style="text-align: center;">
                        @if($u->pemilik)
                          <form action="{{ route('admin.users.toggle', $u->id_user) }}" method="POST" style="display:inline;" onsubmit="return confirm('Ubah status akun ini?')">
                            @csrf
                            <button type="submit" class="btn-action-sm {{ $u->pemilik->is_active ? 'btn-action-danger' : 'btn-action-success' }}">
                              <i class='bx bx-power-off'></i>
                              <span>{{ $u->pemilik->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                            </button>
                          </form>
                        @endif
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="7" style="text-align: center; color: #6C757D; padding: 24px;">
                        Belum ada UMKM terdaftar dalam sistem.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Tab: Kelola Kategori Produk -->
        <section class="tab-view {{ $activeTab === 'categories' ? 'active' : '' }}" id="tab-categories">
          <div class="panel-card">
            <div class="panel-card-header">
              <h3 class="panel-card-title">
                <i class='bx bx-category'></i>
                <span>Kelola Kategori Produk Street Food Kampus</span>
              </h3>
              <button type="button" class="btn-adminlte-green" id="btnOpenAddCategoryModal">
                <i class='bx bx-plus'></i>
                <span>Tambah Kategori Baru</span>
              </button>
            </div>

            <div class="table-responsive">
              <table class="panel-table">
                <thead>
                  <tr>
                    <th style="width: 60px; text-align: center;">ID</th>
                    <th>Nama Klasifikasi Kategori Menu</th>
                    <th style="text-align: center; width: 180px;">Jumlah Menu Terdaftar</th>
                    <th style="text-align: center; width: 120px;">Aksi</th>
                  </tr>
                </thead>
                <tbody id="categoriesTableBody">
                  @forelse($kategoriList as $cat)
                    <tr>
                      <td style="text-align: center; font-weight: 700; color: #6C757D;">#{{ $cat->id_kategori }}</td>
                      <td>
                        <strong>{{ $cat->nama_kategori }}</strong>
                      </td>
                      <td style="text-align: center;">
                        <span class="badge-adminlte badge-info">{{ $cat->produk_count }} menu</span>
                      </td>
                      <td style="text-align: center;">
                        <form action="{{ route('admin.categories.delete', $cat->id_kategori) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')" style="display:inline;">
                          @csrf
                          <button type="submit" class="btn-action-sm btn-action-danger">
                            <i class='bx bx-trash'></i> Hapus
                          </button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4" style="text-align: center; color: #6C757D; padding: 24px;">
                        Belum ada data kategori menu. Klik tombol di atas untuk menambahkan.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Tab: Moderasi Ulasan -->
        <section class="tab-view {{ $activeTab === 'moderation' ? 'active' : '' }}" id="tab-moderation">
          <div class="filter-tab-pills">
            <button type="button" class="filter-tab-pill active">
              <span>Semua Ulasan</span>
              <span class="pill-counter">{{ $ulasanList->count() }}</span>
            </button>
          </div>

          <div class="panel-card">
            <div class="panel-card-header">
              <h3 class="panel-card-title">
                <i class='bx bx-shield-quarter'></i>
                <span>Moderasi & Pengawasan Ulasan Pembeli</span>
              </h3>
              <span style="font-size: 0.8rem; color: #6C757D;">Sembunyikan atau pulihkan ulasan publik yang melanggar etika platform</span>
            </div>

            <div class="table-responsive">
              <table class="panel-table">
                <thead>
                  <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>Nama Pembeli</th>
                    <th>Lapak UMKM Tujuan</th>
                    <th style="width: 110px; text-align: center;">Rating</th>
                    <th>Isi Ulasan Mahasiswa</th>
                    <th style="width: 130px; text-align: center;">Status Moderasi</th>
                    <th style="width: 140px; text-align: center;">Tindakan Admin</th>
                  </tr>
                </thead>
                <tbody id="moderationTableBody">
                  @forelse($ulasanList as $idx => $u)
                    <tr>
                      <td style="text-align: center; font-weight: 600; color: #6C757D;">{{ $idx + 1 }}</td>
                      <td>
                        <strong>{{ $u->pengunjung ? $u->pengunjung->nama : 'Pembeli' }}</strong>
                      </td>
                      <td>
                        <strong>{{ $u->umkm ? $u->umkm->nama_usaha : '-' }}</strong>
                      </td>
                      <td style="text-align: center;">
                        <span style="color: #F59E0B; font-weight: 700;">★ {{ $u->rating }}/5</span>
                      </td>
                      <td>
                        <p style="margin: 0; font-size: 0.84rem; color: #212529;">{{ $u->komentar }}</p>
                      </td>
                      <td style="text-align: center;">
                        @if($u->disembunyikan)
                          <span class="badge-adminlte badge-warning">Disembunyikan</span>
                        @else
                          <span class="badge-adminlte badge-success">Tampil Publik</span>
                        @endif
                      </td>
                      <td style="text-align: center;">
                        <form action="{{ route('admin.reviews.toggle_hide', $u->id_ulasan) }}" method="POST" style="display:inline;">
                          @csrf
                          <button type="submit" class="btn-action-sm {{ $u->disembunyikan ? 'btn-action-success' : 'btn-action-danger' }}">
                            <i class='bx bx-{{ $u->disembunyikan ? "show" : "hide" }}'></i>
                            <span>{{ $u->disembunyikan ? 'Pulihkan' : 'Sembunyikan' }}</span>
                          </button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="7" style="text-align: center; color: #6C757D; padding: 24px;">
                        Belum ada ulasan pembeli dalam sistem.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Tab: Customer Support -->
        <section class="tab-view {{ $activeTab === 'support' ? 'active' : '' }}" id="tab-support">
          <div class="panel-card">
            <div class="panel-card-header">
              <h3 class="panel-card-title">
                <i class='bx bx-support' style="color: #2E8B3D;"></i>
                <span>Layanan Customer Support & Tiket Bantuan Pengguna</span>
              </h3>
              <span style="font-size: 0.8rem; color: #6C757D;">Pusat bantuan pelanggan untuk verifikasi bukti pembayaran, kendala pesanan, & akun</span>
            </div>

            <div class="table-responsive">
              <table class="panel-table" id="supportTable">
                <thead>
                  <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>Waktu Pesan</th>
                    <th>Pengguna / Pelanggan</th>
                    <th style="text-align: center; width: 130px;">Pengirim</th>
                    <th>Isi Pesan Bantuan</th>
                    <th style="text-align: center; width: 130px;">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($supportTickets as $sIdx => $st)
                    <tr>
                      <td style="text-align: center; font-weight: 600; color: #6C757D;">{{ $sIdx + 1 }}</td>
                      <td style="white-space: nowrap; font-size: 0.78rem; color: #6C757D;">
                        {{ $st->waktu ? $st->waktu->format('d/m/Y H:i') : ($st->created_at ? $st->created_at->format('d/m/Y H:i') : '-') }}
                      </td>
                      <td>
                        <strong>{{ $st->pengunjung ? $st->pengunjung->nama : 'Customer' }}</strong>
                        <div style="font-size: 0.74rem; color: #6C757D;">{{ $st->pengunjung ? $st->pengunjung->email : '-' }}</div>
                      </td>
                      <td style="text-align: center;">
                        @if($st->pengirim === 'pengunjung')
                          <span class="badge-adminlte badge-info">Pelanggan</span>
                        @else
                          <span class="badge-adminlte badge-success">Tim Support</span>
                        @endif
                      </td>
                      <td style="font-size: 0.82rem; color: #1e293b; max-width: 380px;">
                        <div style="white-space: pre-wrap; line-height: 1.45;">{{ $st->isi_pesan }}</div>
                      </td>
                      <td style="text-align: center;">
                        <button type="button" class="btn-action-sm btn-action-primary" onclick="openSupportReplyModal({{ $st->id_pengunjung }}, '{{ addslashes($st->pengunjung ? $st->pengunjung->nama : 'Customer') }}')">
                          <i class='bx bx-reply'></i> Balas
                        </button>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="6" style="text-align: center; color: #6C757D; padding: 28px;">
                        <i class='bx bx-message-check' style="font-size: 2rem; color: #2E8B3D; display: block; margin-bottom: 6px;"></i>
                        Belum ada pesan customer support masuk.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Tab: Manajemen User & Log Aktivitas -->
        <section class="tab-view {{ $activeTab === 'users' ? 'active' : '' }}" id="tab-users">
          <!-- Quick Filter Pills -->
          <div class="filter-tab-pills">
            <button type="button" class="filter-tab-pill filter-user-pill active" id="pillUserAll" onclick="filterUserByPill('all', this)">
              <span>Semua Pengguna</span>
              <span class="pill-counter">{{ $allUsers->count() }}</span>
            </button>
            <button type="button" class="filter-tab-pill filter-user-pill" onclick="filterUserByPill('pengunjung', this)">
              <span>Pengunjung (Customer)</span>
              <span class="pill-counter">{{ $allUsers->where('role', 'pengunjung')->count() }}</span>
            </button>
            <button type="button" class="filter-tab-pill filter-user-pill" onclick="filterUserByPill('seller', this)">
              <span>Seller (Mitra UMKM)</span>
              <span class="pill-counter">{{ $allUsers->where('role', 'seller')->count() }}</span>
            </button>
            <button type="button" class="filter-tab-pill filter-user-pill" onclick="filterUserByPill('admin', this)">
              <span>Administrator</span>
              <span class="pill-counter">{{ $allUsers->where('role', 'admin')->count() }}</span>
            </button>
            <button type="button" class="filter-tab-pill filter-user-pill" onclick="filterUserByPill('inactive', this)">
              <span>Akun Nonaktif</span>
              <span class="pill-counter">{{ $allUsers->where('is_active', false)->count() }}</span>
            </button>
          </div>

          <!-- Toolbar Pencarian & Filter Sesuai Bab 2.2.9 -->
          <div class="filter-bar-card">
            <div class="filter-search-wrap">
              <i class='bx bx-search'></i>
              <input type="text" id="usersSearchInput" class="filter-search-input" placeholder="Cari nama pengguna, username, atau email...">
            </div>
            <select class="filter-select" id="usersRoleSelect" onchange="filterUsersTable()">
              <option value="all">Semua Peran</option>
              <option value="pengunjung">Pengunjung</option>
              <option value="seller">Seller</option>
              <option value="admin">Administrator</option>
            </select>
            <select class="filter-select" id="usersStatusSelect" onchange="filterUsersTable()">
              <option value="all">Semua Status</option>
              <option value="active">Aktif</option>
              <option value="inactive">Nonaktif</option>
              <option value="pending">Menunggu Verifikasi</option>
            </select>
            <select class="filter-select" id="usersLoginSelect" onchange="filterUsersTable()">
              <option value="all">Semua Metode Login</option>
              <option value="google">Google Sign-In (Firebase)</option>
              <option value="email">Email & Password</option>
            </select>
            <div class="filter-actions-group">
              <button type="button" class="btn-adminlte-green" onclick="filterUsersTable()">
                <i class='bx bx-check'></i>
                <span>Terapkan</span>
              </button>
              <button type="button" class="btn-adminlte-reset" onclick="resetUsersFilter()" title="Reset Filter">
                <i class='bx bx-rotate-left'></i>
              </button>
            </div>
          </div>

          <!-- Two-Column Layout: Tabel Manajemen User + Activity Log Summary (Sesuai Bab 2.2.9) -->
          <div class="admin-user-layout">
            <!-- Left Column: Data Table -->
            <div class="panel-card" style="margin-bottom: 0;">
              <div class="panel-card-header">
                <h3 class="panel-card-title">
                  <i class='bx bx-group'></i>
                  <span>Daftar Akun Pengguna Terdaftar (UC-09, F015)</span>
                </h3>
                <span style="font-size: 0.8rem; color: #6C757D;">Total {{ $allUsers->count() }} pengguna sistem</span>
              </div>

              <div class="table-responsive">
                <table class="panel-table" id="usersTable">
                  <thead>
                    <tr>
                      <th style="width: 45px; text-align: center;">#</th>
                      <th>Identitas Pengguna</th>
                      <th style="text-align: center; width: 110px;">Peran (Role)</th>
                      <th style="text-align: center; width: 130px;">Metode Login</th>
                      <th style="text-align: center; width: 110px;">Status Akun</th>
                      <th style="text-align: center; width: 120px;">Tgl Registrasi</th>
                      <th style="text-align: center; width: 120px;">Aksi Admin</th>
                    </tr>
                  </thead>
                  <tbody id="usersTableBody">
                    @forelse($allUsers as $uIdx => $userItem)
                      @php
                        $isGoogle = !empty($userItem->firebase_uid);
                        $loginTypeStr = $isGoogle ? 'google' : 'email';
                        $statusStr = !$userItem->is_active ? 'inactive' : ($userItem->status_verifikasi === 'menunggu' ? 'pending' : 'active');
                      @endphp
                      <tr data-role="{{ strtolower($userItem->role) }}" data-status="{{ $statusStr }}" data-login="{{ $loginTypeStr }}">
                        <td style="text-align: center; font-weight: 600; color: #6C757D;">{{ $uIdx + 1 }}</td>
                        <td>
                          <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 34px; height: 34px; border-radius: 50%; background: #DEF7EC; color: #2E8B3D; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; flex-shrink: 0;">
                              {{ strtoupper(substr($userItem->nama, 0, 1)) }}
                            </div>
                            <div style="min-width: 0;">
                              <strong style="color: #212529; font-size: 0.88rem;">{{ $userItem->nama }}</strong>
                              <div style="font-size: 0.74rem; color: #6C757D;">{{ $userItem->email }}</div>
                              @if($userItem->role === 'seller' && $userItem->lapak)
                                <div style="font-size: 0.72rem; color: #2E8B3D; font-weight: 600;">
                                  <i class='bx bx-store'></i> {{ $userItem->lapak->nama_usaha }}
                                </div>
                              @endif
                            </div>
                          </div>
                        </td>
                        <td style="text-align: center;">
                          @if($userItem->role === 'admin')
                            <span class="badge-adminlte badge-danger">Admin</span>
                          @elseif($userItem->role === 'seller')
                            <span class="badge-adminlte badge-warning">Seller</span>
                          @else
                            <span class="badge-adminlte badge-info">Pengunjung</span>
                          @endif
                        </td>
                        <td style="text-align: center;">
                          @if($isGoogle)
                            <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.76rem; font-weight: 600; color: #4285F4; background: #E8F0FE; padding: 2px 8px; border-radius: 4px;">
                              <i class='bx bxl-google'></i> Google
                            </span>
                          @else
                            <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.76rem; font-weight: 600; color: #495057; background: #F1F3F5; padding: 2px 8px; border-radius: 4px;">
                              <i class='bx bx-envelope'></i> Email/Pass
                            </span>
                          @endif
                        </td>
                        <td style="text-align: center;">
                          @if(!$userItem->is_active)
                            <span class="badge-adminlte badge-secondary">Nonaktif</span>
                          @elseif($userItem->role === 'seller' && $userItem->status_verifikasi === 'menunggu')
                            <span class="badge-adminlte badge-warning">Menunggu</span>
                          @else
                            <span class="badge-adminlte badge-success">Aktif</span>
                          @endif
                        </td>
                        <td style="text-align: center; font-size: 0.78rem; color: #6C757D;">
                          {{ $userItem->created_at ? $userItem->created_at->format('d/m/Y') : '-' }}
                        </td>
                        <td style="text-align: center;">
                          @if($userItem->role !== 'admin' || $userItem->id_user !== session('user.id_user'))
                            <form action="{{ route('admin.users.toggle', $userItem->id_user) }}" method="POST" style="display:inline;" onsubmit="return confirm('Ubah status aktif akun {{ $userItem->nama }}?')">
                              @csrf
                              <button type="submit" class="btn-action-sm {{ $userItem->is_active ? 'btn-action-danger' : 'btn-action-success' }}" title="{{ $userItem->is_active ? 'Nonaktifkan akun pengguna' : 'Aktifkan kembali akun' }}">
                                <i class='bx bx-power-off'></i>
                                <span>{{ $userItem->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                              </button>
                            </form>
                          @else
                            <span style="font-size: 0.74rem; color: #ADB5BD;">Akun Anda</span>
                          @endif
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="7" style="text-align: center; color: #6C757D; padding: 28px;">
                          Belum ada akun pengguna yang terdaftar dalam sistem.
                        </td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Right Column: Activity Log Summary (Bab 2.2.9 & UC-11) -->
            <div class="activity-log-card">
              <div class="panel-card-header" style="background: #F8F9FA;">
                <div>
                  <h3 class="panel-card-title" style="font-size: 0.92rem;">
                    <i class='bx bx-pulse' style="color: #2E8B3D;"></i>
                    <span>Activity Log Summary</span>
                  </h3>
                  <div style="font-size: 0.72rem; color: #6C757D;">Monitoring aktivitas pengguna & sistem (UC-11)</div>
                </div>
                <span class="badge-adminlte badge-success" style="font-size: 0.68rem;">Live Log</span>
              </div>

              <div class="activity-log-timeline">
                @forelse($activityLogs as $log)
                  <div class="activity-log-item">
                    <div class="activity-log-icon">
                      <i class='bx {{ $log['icon'] }}'></i>
                    </div>
                    <div class="activity-log-content">
                      <div class="activity-log-title">
                        <span>{{ $log['title'] }}</span>
                        <span class="badge-adminlte {{ $log['badge_class'] }}" style="font-size: 0.65rem; padding: 1px 5px;">{{ $log['badge_label'] }}</span>
                      </div>
                      <div class="activity-log-desc">{{ $log['desc'] }}</div>
                      <div class="activity-log-meta">
                        <i class='bx bx-time'></i>
                        <span>{{ $log['time'] ? $log['time']->diffForHumans() : '-' }}</span>
                        <span>•</span>
                        <span style="font-weight: 600;">{{ $log['status'] }}</span>
                      </div>
                    </div>
                  </div>
                @empty
                  <div style="text-align: center; color: #6C757D; font-size: 0.8rem; padding: 24px;">
                    Belum ada log aktivitas terekam.
                  </div>
                @endforelse
              </div>
            </div>
          </div>
        </section>

        <!-- Tab: Profil & Keamanan Admin -->
        <section class="tab-view {{ $activeTab === 'profile' ? 'active' : '' }}" id="tab-profile">
          <div class="panel-card">
            <div class="panel-card-header">
              <h3 class="panel-card-title">
                <i class='bx bx-user-circle'></i>
                <span>Informasi Akun Administrator</span>
              </h3>
              <span style="font-size: 0.8rem; color: #6C757D;">Detail sesi administrator yang sedang aktif</span>
            </div>

            <div style="padding: 18px;" class="panel-form-grid">
              <div>
                <label class="form-label">Nama Administrator</label>
                <input type="text" class="panel-input" value="{{ session('user.nama', 'Administrator') }}" readonly>
              </div>
              <div>
                <label class="form-label">Email Akun</label>
                <input type="text" class="panel-input" value="{{ session('user.email', '-') }}" readonly>
              </div>
            </div>
          </div>

          <div class="panel-card" style="margin-top: 20px;">
            <div class="panel-card-header">
              <h3 class="panel-card-title">
                <i class='bx bx-lock-alt'></i>
                <span>Ubah Kata Sandi Administrator</span>
              </h3>
              <span style="font-size: 0.8rem; color: #6C757D;">Gunakan minimal 4 karakter untuk keamanan akses Panel Admin</span>
            </div>

            <div style="padding: 18px;">
              <form action="{{ route('admin.profile.password') }}" method="POST" class="panel-form-grid">
                @csrf
                <div class="panel-form-full">
                  <label class="form-label" for="adminCurrentPassword">Kata Sandi Saat Ini</label>
                  <input type="password" name="current_password" id="adminCurrentPassword" class="panel-input" placeholder="Masukkan kata sandi saat ini" required>
                </div>

                <div>
                  <label class="form-label" for="adminNewPassword">Kata Sandi Baru</label>
                  <input type="password" name="password" id="adminNewPassword" class="panel-input" minlength="4" placeholder="Minimal 4 karakter" required>
                </div>

                <div>
                  <label class="form-label" for="adminConfirmPassword">Konfirmasi Kata Sandi Baru</label>
                  <input type="password" name="password_confirmation" id="adminConfirmPassword" class="panel-input" minlength="4" placeholder="Ulangi kata sandi baru" required>
                </div>

                <div class="panel-form-full" style="margin-top: 10px;">
                  <button type="submit" class="btn-adminlte-green" style="padding: 9px 24px;">
                    <i class='bx bx-key'></i>
                    <span>Simpan Kata Sandi Baru</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </section>

      </div>
    </main>
  </div>

  <!-- Modal: Tambah Kategori Baru -->
  <div class="review-modal-backdrop" id="categoryModalBackdrop">
    <div class="review-modal-dialog">
      <div class="review-modal-header">
        <div class="review-header-title-box">
          <i class='bx bx-category' style="font-size: 1.4rem; color: #2E8B3D;"></i>
          <div>
            <h3 class="review-modal-title">Tambah Kategori Menu Baru</h3>
            <p class="review-modal-sub">Definisikan klasifikasi jajanan street food</p>
          </div>
        </div>
        <button type="button" class="btn-review-close" id="btnCloseCatModal">
          <i class='bx bx-x'></i>
        </button>
      </div>

      <form action="{{ route('admin.categories.store') }}" method="POST" class="review-modal-body">
        @csrf
        <div>
          <label class="form-label" for="catNameInput">Nama Kategori</label>
          <input type="text" name="nama_kategori" id="catNameInput" class="panel-input" placeholder="contoh: Aneka Minuman Boba" required>
        </div>

        <div class="review-modal-actions">
          <button type="button" class="btn-review-skip" id="btnCancelCatModal">Batal</button>
          <button type="submit" class="btn-adminlte-green">
            <i class='bx bx-save'></i>
            <span>Simpan Kategori</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal: Tolak Bukti Pembayaran -->
  <div class="review-modal-backdrop" id="rejectPaymentModalBackdrop" style="display:none;">
    <div class="review-modal-dialog">
      <div class="review-modal-header">
        <div class="review-header-title-box">
          <i class='bx bx-x-circle' style="font-size: 1.4rem; color: #DC3545;"></i>
          <div>
            <h3 class="review-modal-title">Tolak Bukti Pembayaran</h3>
            <p class="review-modal-sub">Berikan catatan alasan mengapa bukti transfer ditolak</p>
          </div>
        </div>
        <button type="button" class="btn-review-close" onclick="closeRejectPaymentModal()">
          <i class='bx bx-x'></i>
        </button>
      </div>

      <form id="rejectPaymentForm" action="" method="POST" class="review-modal-body">
        @csrf
        <input type="hidden" name="status" value="ditolak">
        <div>
          <label class="form-label" for="rejectPaymentReason">Alasan Penolakan (Opsional)</label>
          <input type="text" name="catatan" id="rejectPaymentReason" class="panel-input" maxlength="255" placeholder="contoh: Foto struk buram / nominal tidak sesuai">
        </div>

        <div class="review-modal-actions">
          <button type="button" class="btn-review-skip" onclick="closeRejectPaymentModal()">Batal</button>
          <button type="submit" class="btn-action-sm btn-action-danger" style="padding: 9px 18px; font-size: 0.88rem;">
            <i class='bx bx-x'></i>
            <span>Tolak Pembayaran</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openRejectPaymentModal(idPesanan) {
      const backdrop = document.getElementById('rejectPaymentModalBackdrop');
      const form = document.getElementById('rejectPaymentForm');
      if (form) form.action = '/admin/payments/' + idPesanan + '/verify';
      if (backdrop) backdrop.style.display = 'flex';
    }
    function closeRejectPaymentModal() {
      const backdrop = document.getElementById('rejectPaymentModalBackdrop');
      if (backdrop) backdrop.style.display = 'none';
    }
    window.openRejectPaymentModal = openRejectPaymentModal;
    window.closeRejectPaymentModal = closeRejectPaymentModal;

    function openSupportReplyModal(idUser, userName) {
      const backdrop = document.getElementById('supportReplyModalBackdrop');
      const form = document.getElementById('supportReplyForm');
      const nameEl = document.getElementById('supportReplyUserName');
      if (form) form.action = '/admin/support/' + idUser + '/reply';
      if (nameEl) nameEl.textContent = 'Membalas pesan untuk: ' + userName;
      if (backdrop) backdrop.style.display = 'flex';
    }
    function closeSupportReplyModal() {
      const backdrop = document.getElementById('supportReplyModalBackdrop');
      if (backdrop) backdrop.style.display = 'none';
    }
    window.openSupportReplyModal = openSupportReplyModal;
    window.closeSupportReplyModal = closeSupportReplyModal;
  </script>

  <!-- Modal Balas Customer Support -->
  <div class="review-modal-backdrop" id="supportReplyModalBackdrop" style="display:none;">
    <div class="review-modal-dialog">
      <div class="review-modal-header">
        <div class="review-header-title-box">
          <i class='bx bx-support' style="font-size: 1.4rem; color: #2E8B3D;"></i>
          <div>
            <h3 class="review-modal-title">Balas Customer Support</h3>
            <p class="review-modal-sub" id="supportReplyUserName">Balas pesan pelanggan</p>
          </div>
        </div>
        <button type="button" class="btn-review-close" onclick="closeSupportReplyModal()">
          <i class='bx bx-x'></i>
        </button>
      </div>

      <form id="supportReplyForm" action="" method="POST" class="review-modal-body">
        @csrf
        <div>
          <label class="form-label" for="supportReplyInput">Pesan Balasan</label>
          <textarea name="isi_pesan" id="supportReplyInput" class="panel-input" rows="4" maxlength="1000" placeholder="Tuliskan jawaban bantuan atau konfirmasi untuk pelanggan..." required style="resize: vertical; width: 100%; border: 1px solid #ced4da; border-radius: 8px; padding: 10px;"></textarea>
        </div>

        <div class="review-modal-actions" style="display: flex; gap: 8px; justify-content: flex-end; margin-top: 14px;">
          <button type="button" class="btn-review-skip" onclick="closeSupportReplyModal()">Batal</button>
          <button type="submit" class="btn-action-sm btn-action-success" style="padding: 9px 18px; font-size: 0.88rem;">
            <i class='bx bx-send'></i>
            <span>Kirim Balasan</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Vanilla JavaScript -->
  <script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}"></script>
</body>
</html>
