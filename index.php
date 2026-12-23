<?php
require_once __DIR__ . '/config.php';
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
$vCss = @filemtime(__DIR__ . '/css/style.css') ?: time();
$vApp = @filemtime(__DIR__ . '/js/app.js') ?: time();
$vUi  = @filemtime(__DIR__ . '/js/ui.js') ?: time();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SAHABAT Jatinom - Sistem Administrasi GP Ansor Ranting Jatinom</title>
  <link rel="icon" type="image/png" href="img/logo-sahabat.png">
  <link rel="apple-touch-icon" href="img/logo-sahabat.png">
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#006837">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

  <!-- Chart.js & QRCode.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ansor: {
              DEFAULT: '#006837',
              dark: '#004d28',
              light: '#00875a',
              soft: '#e8f5e9'
            },
            gold: {
              DEFAULT: '#ffc72c',
              dark: '#d4a017',
              soft: '#fff9e6'
            },
            banser: '#c02626'
          }
        }
      }
    }
  </script>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <!-- Google Fonts: Plus Jakarta Sans & Amiri -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Amiri:wght@700&display=swap" rel="stylesheet">

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="css/style.css?v=<?= $vCss ?>">

  <!-- Anti-Flicker Script: Deteksi Mode Tampilan Sebelum Halaman Render -->
  <script>
    (function() {
      try {
        var isSession = sessionStorage.getItem("sahabat_session_active") === "true";
        if (isSession) {
          document.documentElement.classList.add("initial-app");
        } else {
          document.documentElement.classList.add("initial-landing");
        }
      } catch (e) {
        document.documentElement.classList.add("initial-landing");
      }
    })();
  </script>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col font-sans antialiased text-slate-800">

  <!-- ==================== HALAMAN / MODAL LOGIN PORTAL INTERAKTIF (REDESIGN SPLIT LAYOUT) ==================== -->
  <!-- ==================== HALAMAN / MODAL LOGIN PORTAL INTERAKTIF (SECURE & COMPACT GLASS) ==================== -->
  <div id="modal-login-portal" class="login-backdrop hidden">
    <div class="login-card-compact w-full max-w-[440px] mx-auto overflow-hidden rounded-3xl shadow-2xl relative my-auto animate-zoom-in border border-emerald-500/40">
      
      <!-- Digital glowing top strip -->
      <div class="h-1.5 w-full bg-gradient-to-r from-ansor via-gold to-emerald-400 relative z-20"></div>

      <!-- Ornamen Cahaya & Glow Keemasan Digital -->
      <div class="absolute -top-20 -right-20 w-44 h-44 bg-gold/20 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-20 -left-20 w-44 h-44 bg-emerald-500/25 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-white/95 via-white/88 to-white/92 backdrop-blur-2xl pointer-events-none"></div>

      <!-- Konten Utama Form Login -->
      <div class="p-6 sm:p-8 relative z-10 space-y-4">
        
        <!-- Bar Navigasi Kembali ke Beranda -->
        <div class="flex items-center justify-between pb-2.5 border-b border-slate-200/70">
          <button type="button" id="btn-login-back-landing" class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-xs font-bold text-emerald-800 transition flex items-center gap-1.5 group">
            <i class="fa-solid fa-arrow-left text-ansor text-[11px] group-hover:-translate-x-0.5 transition-transform"></i>
            <span>Kembali ke Beranda</span>
          </button>
          <span class="inline-flex items-center gap-1 text-[10.5px] font-mono text-emerald-800 bg-emerald-100/70 px-2 py-0.5 rounded-md border border-emerald-300/60 font-bold">
            <i class="fa-solid fa-shield-halved text-[10px] text-emerald-700"></i> SECURE ACCESS
          </span>
        </div>

        <!-- Header: Logo, Lembaga & Brand -->
        <div class="text-center space-y-2.5">
          <div class="w-20 h-20 mx-auto p-2.5 bg-gradient-to-br from-emerald-900 to-emerald-950 rounded-2xl border-2 border-gold/70 shadow-lg flex items-center justify-center transform hover:scale-105 transition-transform">
            <div id="login-logo-container" class="w-full h-full flex items-center justify-center">
              <!-- Injected via JS -->
            </div>
          </div>
          <div>
            <span class="inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-widest text-emerald-900 bg-emerald-100/90 border border-emerald-300 px-3 py-0.5 rounded-full shadow-xs">
              <i class="fa-solid fa-shield-halved text-emerald-700"></i>
              <span>PR GP ANSOR JATINOM</span>
            </span>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight mt-1.5">
              PORTAL SAHABAT
            </h2>
            <p class="text-[11.5px] text-slate-500 font-medium">
              Sistem Administrasi Ansor, Banser & MDS Rijalul Ansor
            </p>
          </div>
        </div>

        <!-- Banner Peringatan Autentikasi Keamanan -->
        <div class="p-2.5 rounded-xl bg-emerald-950/5 border border-emerald-800/15 flex items-center gap-2.5 text-slate-700 text-[11px] leading-tight">
          <div class="w-7 h-7 rounded-lg bg-emerald-800 text-gold flex items-center justify-center shrink-0 text-xs shadow-xs">
            <i class="fa-solid fa-lock"></i>
          </div>
          <div>
            <span class="font-bold text-slate-800">Akses Terproteksi Sandi:</span>
            <p class="text-slate-500 text-[10.5px]">Wajib memasukkan PIN / kata sandi pengurus yang sah untuk membuka aplikasi.</p>
          </div>
        </div>

        <!-- Tab Switcher: Masuk Akun vs Daftar Akun Anggota -->
        <div class="grid grid-cols-2 gap-1.5 p-1 bg-slate-100 rounded-xl border border-slate-200/80 text-xs">
          <button type="button" id="btn-tab-login-masuk" class="py-2 px-3 rounded-lg font-bold bg-white text-ansor shadow-xs border border-emerald-200 transition flex items-center justify-center gap-1.5">
            <i class="fa-solid fa-right-to-bracket text-[11px]"></i>
            <span>Masuk Akun</span>
          </button>
          <button type="button" id="btn-tab-login-daftar" class="py-2 px-3 rounded-lg font-semibold text-slate-600 hover:text-slate-900 transition flex items-center justify-center gap-1.5">
            <i class="fa-solid fa-user-plus text-[11px]"></i>
            <span>Daftar Anggota</span>
          </button>
        </div>

        <!-- Form Login Model Username Dropdown + Password -->
        <form id="form-login-manual" class="space-y-4 text-xs">
          <!-- Dropdown Pilihan Username / Akun Pengurus -->
          <div>
            <label class="block font-bold text-slate-800 mb-1.5 text-xs flex items-center justify-between">
              <span class="flex items-center gap-1.5">
                <i class="fa-solid fa-user-shield text-ansor"></i>
                <span>Pilih Akun Pengurus:</span>
              </span>
              <span class="text-[10px] text-slate-400 font-normal">Wajib dipilih</span>
            </label>
            <div class="relative">
              <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-ansor pointer-events-none">
                <i class="fa-solid fa-id-badge text-sm"></i>
              </span>
              <select id="login-username" class="w-full pl-10 pr-10 py-2.5 bg-white/90 border border-slate-300/90 rounded-xl focus:ring-2 focus:ring-ansor focus:bg-white font-semibold text-slate-800 text-xs appearance-none transition shadow-xs" required>
                <option value="" disabled selected>-- Pilih Akun Pengurus --</option>
                <!-- Opsi akun diisi otomatis via JS berdasarkan state.usersList -->
              </select>
              <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                <i class="fa-solid fa-chevron-down text-xs"></i>
              </span>
            </div>
            
            <!-- Info peran akun yang dipilih -->
            <div id="login-selected-role-desc" class="mt-2 p-2.5 bg-emerald-50 rounded-xl border border-emerald-200 text-[11px] text-emerald-900 hidden flex items-center justify-between shadow-xs">
              <span id="role-desc-text" class="font-medium truncate mr-2">-</span>
              <span class="text-[10px] bg-emerald-200 font-black px-2 py-0.5 rounded-md text-emerald-900 shrink-0" id="role-badge-text">Role</span>
            </div>
          </div>

          <!-- Input Password / PIN -->
          <div>
            <div class="flex items-center justify-between mb-1.5">
              <label class="block font-bold text-slate-800 text-xs flex items-center gap-1.5">
                <i class="fa-solid fa-key text-ansor"></i>
                <span>Kata Sandi / PIN:</span>
              </label>
              <button type="button" id="btn-toggle-pin-visibility" class="text-[11px] text-emerald-700 hover:text-emerald-900 font-semibold transition">
                <i class="fa-solid fa-eye mr-0.5" id="icon-pin-eye"></i> Tampilkan
              </button>
            </div>
            <div class="relative">
              <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                <i class="fa-solid fa-lock text-xs"></i>
              </span>
              <input type="password" id="login-pin" class="w-full pl-10 pr-3 py-2.5 bg-white/90 border border-slate-300/90 rounded-xl focus:ring-2 focus:ring-ansor focus:bg-white font-mono text-center tracking-widest text-base font-bold text-slate-800 transition shadow-xs" placeholder="••••" required autocomplete="current-password">
            </div>
            <!-- Alert pesan error password salah -->
            <div id="login-error-msg" class="hidden mt-1.5 text-[11px] text-red-600 font-bold flex items-center gap-1.5 bg-red-50 p-2 rounded-lg border border-red-200">
              <i class="fa-solid fa-circle-exclamation text-xs"></i>
              <span id="login-error-text">Kata sandi tidak sesuai!</span>
            </div>
          </div>

          <!-- Tombol Masuk / Login -->
          <div class="pt-2">
            <button type="submit" id="btn-submit-login" class="w-full py-3 bg-gradient-to-r from-ansor via-emerald-700 to-ansor-dark hover:from-emerald-800 hover:to-emerald-950 text-white rounded-xl font-bold flex items-center justify-center gap-2 shadow-lg shadow-emerald-900/30 hover:shadow-xl transition-all text-sm group">
              <i class="fa-solid fa-right-to-bracket text-gold group-hover:translate-x-0.5 transition-transform"></i>
              <span>Masuk Sekarang</span>
            </button>
          </div>
        </form>

        <!-- Form Pengajuan Daftar Akun Anggota Baru -->
        <form id="form-daftar-anggota" class="hidden space-y-3 text-xs">
          <div class="p-2.5 rounded-xl bg-blue-50 border border-blue-200 text-[11px] text-blue-900 leading-snug">
            <i class="fa-solid fa-circle-info text-blue-700 mr-1"></i>
            Pengajuan akun anggota akan diverifikasi dan disetujui oleh <strong>Ketua Ansor</strong> atau <strong>Sekretaris Ansor</strong> sebelum dapat digunakan untuk masuk.
          </div>

          <div>
            <label class="block font-bold text-slate-700 mb-1">Nama Lengkap *</label>
            <input type="text" id="reg-anggota-nama" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-ansor font-medium" placeholder="Nama lengkap sesuai KTP" required>
          </div>

          <div class="grid grid-cols-2 gap-2.5">
            <div>
              <label class="block font-bold text-slate-700 mb-1">Username *</label>
              <input type="text" id="reg-anggota-username" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-ansor font-mono" placeholder="misal: budi_jatinom" required>
            </div>
            <div>
              <label class="block font-bold text-slate-700 mb-1">Password / PIN *</label>
              <input type="password" id="reg-anggota-pin" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-ansor font-mono" placeholder="Buat sandi" required>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-2.5">
            <div>
              <label class="block font-bold text-slate-700 mb-1">No. WhatsApp</label>
              <input type="text" id="reg-anggota-wa" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-ansor" placeholder="08xxxxxxxxxx">
            </div>
            <div>
              <label class="block font-bold text-slate-700 mb-1">Banom / Jajaran</label>
              <select id="reg-anggota-banom" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-ansor font-semibold">
                <option value="GP Ansor">GP Ansor</option>
                <option value="BANSER">BANSER</option>
                <option value="MDS Rijalul Ansor">MDS Rijalul Ansor</option>
              </select>
            </div>
          </div>

          <div id="reg-anggota-msg" class="hidden p-2.5 rounded-xl text-[11px] font-semibold"></div>

          <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-blue-700 to-indigo-800 hover:from-blue-800 hover:to-indigo-900 text-white rounded-xl font-bold flex items-center justify-center gap-2 shadow-md transition text-sm">
            <i class="fa-solid fa-paper-plane text-gold"></i>
            <span>Ajukan Pendaftaran Akun</span>
          </button>
        </form>

        <!-- Footer Card -->
        <div class="text-center pt-2 border-t border-slate-200/60">
          <p class="text-[10px] text-slate-500 font-serif italic">
            "Khidmah Aswaja An-Nahdliyyah &bull; Satu Komando Bela Ulama & Bangsa"
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- ==================== VIEW: LANDING PAGE (PORTAL PUBLIK SEBELUM LOGIN) ==================== -->
  <div id="view-landing-page" class="w-full min-h-screen bg-slate-950 text-slate-100 flex flex-col font-sans select-none-text relative">
    
    <!-- Top Admin Bar (Hanya Muncul Bila Pengurus Sudah Login) -->
    <div id="landing-admin-bar" class="hidden bg-emerald-950 text-white border-b border-gold/40 px-4 py-2 text-xs flex flex-wrap items-center justify-between gap-2 z-50 sticky top-0 shadow-md">
      <div class="flex items-center gap-2">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
        <span class="text-slate-300">Sesi Aktif: <strong id="landing-admin-nama" class="text-gold font-bold">M. Zainal Arifin</strong> (<span id="landing-admin-role" class="text-emerald-200">Super Admin</span>)</span>
      </div>
      <div class="flex items-center gap-2">
        <button id="btn-landing-to-admin" class="px-3 py-1 bg-gold hover:bg-amber-400 text-slate-900 rounded-lg font-bold transition flex items-center gap-1.5 shadow text-xs">
          <i class="fa-solid fa-gauge-high"></i>
          <span>Buka Dashboard Admin</span>
        </button>
        <button id="btn-landing-logout" class="px-2.5 py-1 bg-red-900/70 hover:bg-red-800 text-red-200 rounded-lg font-semibold transition text-xs border border-red-700/50 flex items-center gap-1">
          <i class="fa-solid fa-right-from-bracket"></i>
          <span>Keluar</span>
        </button>
      </div>
    </div>

    <!-- Sticky Navigation Bar Publik -->
    <header class="sticky top-0 z-40 bg-slate-950/90 backdrop-blur-md border-b border-emerald-900/50 shadow-xl">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4">
        
        <!-- Logo & Identitas Brand -->
        <a href="#landing-hero" class="flex items-center gap-3 group">
          <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-800 to-emerald-950 p-1 border border-gold/60 shadow-md flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
            <img src="img/logo-sahabat.png" alt="Logo SAHABAT Jatinom" class="w-full h-full object-contain filter drop-shadow-sm">
          </div>
          <div>
            <div class="flex items-center gap-1.5">
              <span class="font-black text-white text-base tracking-tight leading-none group-hover:text-gold transition-colors">ANSOR JATINOM</span>
              <span class="text-[9.5px] font-extrabold uppercase px-1.5 py-0.5 rounded-full bg-emerald-900/90 text-emerald-300 border border-emerald-700/60">Ranting</span>
              <span class="text-[9px] font-mono font-bold bg-gold/20 text-gold px-1.5 py-0.5 rounded border border-gold/40">XII-11-07-02</span>
            </div>
            <p class="text-[11px] text-emerald-300/80 font-medium">Kode Wilayah: XII-11-07-02 &bull; Kanigoro, Blitar</p>
          </div>
        </a>

        <!-- Menu Navigasi Desktop -->
        <nav class="hidden md:flex items-center gap-6 text-xs font-bold text-slate-300">
          <a href="#landing-hero" class="hover:text-gold transition flex items-center gap-1">
            <i class="fa-solid fa-house text-emerald-500 text-[11px]"></i> Beranda
          </a>
          <a href="#landing-warta" class="hover:text-gold transition flex items-center gap-1">
            <i class="fa-solid fa-newspaper text-emerald-500 text-[11px]"></i> Warta Ansor
          </a>
          <a href="#landing-struktur" class="hover:text-gold transition flex items-center gap-1">
            <i class="fa-solid fa-sitemap text-emerald-500 text-[11px]"></i> Struktur Organisasi
          </a>
          <a href="#landing-pilar" class="hover:text-gold transition flex items-center gap-1">
            <i class="fa-solid fa-shield-halved text-emerald-500 text-[11px]"></i> 3 Pilar
          </a>
          <a href="#landing-kontak" class="hover:text-gold transition flex items-center gap-1">
            <i class="fa-solid fa-address-book text-emerald-500 text-[11px]"></i> Kontak
          </a>
        </nav>

        <!-- Tombol Masuk Portal Pengurus -->
        <div class="flex items-center gap-2.5">
          <button type="button" id="btn-landing-open-login" class="px-4 py-2 bg-gradient-to-r from-ansor via-emerald-700 to-emerald-900 hover:from-emerald-600 hover:to-emerald-800 text-white rounded-xl font-bold text-xs flex items-center gap-2 shadow-lg shadow-emerald-950/80 border border-gold/40 transition transform hover:scale-105">
            <i class="fa-solid fa-lock text-gold"></i>
            <span>Portal Pengurus</span>
          </button>
        </div>

      </div>
    </header>

    <!-- ==================== 1. HERO SECTION ==================== -->
    <section id="landing-hero" class="relative overflow-hidden pt-12 pb-20 md:pt-20 md:pb-28 bg-gradient-to-b from-slate-950 via-[#031d10] to-slate-950 border-b border-emerald-900/40">
      
      <!-- Ornamen Digital Latar Belakang -->
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_30%,rgba(0,255,140,0.08),transparent_70%)] pointer-events-none"></div>
      <div class="absolute -top-32 -left-32 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute top-1/2 -right-32 w-96 h-96 bg-gold/10 rounded-full blur-3xl pointer-events-none"></div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-6">
        
        <!-- Badge Status Digital Resmi -->
        <div class="inline-flex flex-wrap items-center justify-center gap-2 px-4 py-1.5 rounded-full bg-emerald-950/80 border border-emerald-500/40 text-emerald-300 text-xs font-bold tracking-wide shadow-inner">
          <span class="w-2 h-2 rounded-full bg-gold animate-pulse"></span>
          <span>Portal Resmi PR GP Ansor Jatinom</span>
          <span class="text-gold font-mono bg-black/40 px-2 py-0.5 rounded border border-gold/40">KODE WILAYAH: XII-11-07-02</span>
        </div>

        <!-- Headline Utama -->
        <div class="space-y-3 max-w-4xl mx-auto">
          <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight">
            Gerakan Pemuda Ansor <br class="hidden sm:inline">
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-300 to-gold">Ranting Desa Jatinom</span>
          </h1>
          <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
            Membina pemuda Nahdlatul Ulama dalam khidmah keagamaan Aswaja, pengawalan para Masyayikh, serta bela negara bersama <strong>SATKORKEL BANSER</strong> dan <strong>MDS Rijalul Ansor</strong>.
          </p>
        </div>

        <!-- Tombol Aksi Cepat Hero -->
        <div class="flex flex-wrap items-center justify-center gap-3.5 pt-2">
          <button type="button" id="btn-hero-login" class="px-5 py-3 bg-gradient-to-r from-ansor via-emerald-700 to-ansor-dark hover:from-emerald-600 hover:to-emerald-800 text-white rounded-xl font-bold text-xs sm:text-sm flex items-center gap-2.5 shadow-xl shadow-emerald-950/80 border border-gold/50 transition transform hover:-translate-y-0.5">
            <i class="fa-solid fa-right-to-bracket text-gold"></i>
            <span>Masuk Portal Administrasi</span>
          </button>
          
          <a href="#landing-warta" class="px-5 py-3 bg-slate-900/80 hover:bg-slate-800 text-slate-200 hover:text-white rounded-xl font-bold text-xs sm:text-sm border border-slate-700 flex items-center gap-2 transition">
            <i class="fa-solid fa-newspaper text-emerald-400"></i>
            <span>Baca Warta Terkini</span>
          </a>

          <a href="#landing-struktur" class="px-5 py-3 bg-slate-900/80 hover:bg-slate-800 text-slate-200 hover:text-white rounded-xl font-bold text-xs sm:text-sm border border-slate-700 flex items-center gap-2 transition">
            <i class="fa-solid fa-users text-gold"></i>
            <span>Susunan Pengurus</span>
          </a>
        </div>

        <!-- 4 Kotak Statistik Dinamis (Terkoneksi Realtime dengan Data Aplikasi) -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto pt-8">
          <div class="p-4 rounded-2xl bg-slate-900/70 border border-emerald-800/40 backdrop-blur-sm text-center shadow-md hover:border-emerald-500/50 transition">
            <div class="w-10 h-10 mx-auto mb-2 rounded-xl bg-emerald-950 text-emerald-400 flex items-center justify-center text-lg border border-emerald-700/40">
              <i class="fa-solid fa-newspaper"></i>
            </div>
            <div id="landing-stat-warta" class="text-2xl font-black text-white">0</div>
            <div class="text-[11px] font-semibold text-slate-400">Warta Diterbitkan</div>
          </div>

          <div class="p-4 rounded-2xl bg-slate-900/70 border border-emerald-800/40 backdrop-blur-sm text-center shadow-md hover:border-emerald-500/50 transition">
            <div class="w-10 h-10 mx-auto mb-2 rounded-xl bg-emerald-950 text-gold flex items-center justify-center text-lg border border-gold/30">
              <i class="fa-solid fa-user-group"></i>
            </div>
            <div id="landing-stat-kader" class="text-2xl font-black text-white">0</div>
            <div class="text-[11px] font-semibold text-slate-400">Kader & Anggota</div>
          </div>

          <div class="p-4 rounded-2xl bg-slate-900/70 border border-emerald-800/40 backdrop-blur-sm text-center shadow-md hover:border-emerald-500/50 transition">
            <div class="w-10 h-10 mx-auto mb-2 rounded-xl bg-emerald-950 text-emerald-400 flex items-center justify-center text-lg border border-emerald-700/40">
              <i class="fa-solid fa-sitemap"></i>
            </div>
            <div id="landing-stat-pengurus" class="text-2xl font-black text-white">0</div>
            <div class="text-[11px] font-semibold text-slate-400">Pengurus Ranting</div>
          </div>

          <div class="p-4 rounded-2xl bg-slate-900/70 border border-emerald-800/40 backdrop-blur-sm text-center shadow-md hover:border-emerald-500/50 transition">
            <div class="w-10 h-10 mx-auto mb-2 rounded-xl bg-emerald-950 text-teal-300 flex items-center justify-center text-lg border border-teal-700/40">
              <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div id="landing-stat-agenda" class="text-2xl font-black text-white">0</div>
            <div class="text-[11px] font-semibold text-slate-400">Agenda Khidmah</div>
          </div>
        </div>

      </div>
    </section>

    <!-- ==================== 2. SECTION: WARTA ANSOR (INFORMASI TER-UPDATE) ==================== -->
    <section id="landing-warta" class="py-16 bg-slate-900/90 border-b border-emerald-900/40 relative">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Header Bagian Warta -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-slate-800 pb-5">
          <div class="space-y-1.5">
            <div class="inline-flex items-center gap-1.5 text-xs font-bold text-gold uppercase tracking-wider">
              <i class="fa-solid fa-bullhorn text-emerald-400"></i>
              <span>Kabar & Publikasi Terkini</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
              Warta Resmi GP Ansor Jatinom
            </h2>
            <p class="text-xs sm:text-sm text-slate-400 max-w-xl">
              Informasi kegiatan, pengumuman rapat, amaliyah shalawat, pengamanan Banser, dan berita seputar Desa Jatinom.
            </p>
          </div>

          <!-- Input Pencarian Warta -->
          <div class="w-full md:w-72 relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
              <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <input type="text" id="landing-search-warta" placeholder="Cari judul warta..." class="w-full pl-8 pr-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-gold transition">
          </div>
        </div>

        <!-- Kategori Filter Tab Warta -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none" id="landing-filter-warta">
          <button data-kategori="semua" class="btn-landing-warta-filter active px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-600 text-white border border-emerald-500 shadow-sm transition">
            Semua Warta
          </button>
          <button data-kategori="Rijalul Ansor" class="btn-landing-warta-filter px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-800/80 hover:bg-slate-800 text-slate-300 border border-slate-700 transition">
            MDS Rijalul Ansor
          </button>
          <button data-kategori="BANSER" class="btn-landing-warta-filter px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-800/80 hover:bg-slate-800 text-slate-300 border border-slate-700 transition">
            Satkorkel BANSER
          </button>
          <button data-kategori="GP Ansor" class="btn-landing-warta-filter px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-800/80 hover:bg-slate-800 text-slate-300 border border-slate-700 transition">
            GP Ansor
          </button>
          <button data-kategori="Sosial" class="btn-landing-warta-filter px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-800/80 hover:bg-slate-800 text-slate-300 border border-slate-700 transition">
            Sosial & Umum
          </button>
        </div>

        <!-- Grid Kartu Warta (Dikelola Otomatis oleh JavaScript) -->
        <div id="landing-warta-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Injected via JavaScript renderLandingWarta() -->
        </div>

      </div>
    </section>

    <!-- ==================== 3. SECTION: PROFIL STRUKTUR ORGANISASI ==================== -->
    <section id="landing-struktur" class="py-16 bg-slate-950 border-b border-emerald-900/40 relative">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Header Bagian Struktur Organisasi -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
          <div class="inline-flex items-center gap-1.5 text-xs font-bold text-gold uppercase tracking-wider">
            <i class="fa-solid fa-sitemap text-emerald-400"></i>
            <span>Susunan Kepengurusan Ranting</span>
          </div>
          <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
            Struktur Organisasi GP Ansor Jatinom
          </h2>
          <p class="text-xs sm:text-sm text-slate-400">
            Jajaran Dewan Penasehat, Pimpinan Ranting GP Ansor, Satkorkel BANSER, dan MDS Rijalul Ansor Desa Jatinom Masa Khidmah 2024 - 2027.
          </p>
        </div>

        <!-- Filter Tab Banom Struktur -->
        <div class="flex items-center justify-center gap-2 overflow-x-auto pb-2 scrollbar-none" id="landing-filter-pengurus">
          <button data-banom="semua" class="btn-landing-pengurus-filter active px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-600 text-white border border-emerald-500 shadow-sm transition">
            Semua Jajaran
          </button>
          <button data-banom="Ansor" class="btn-landing-pengurus-filter px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-900 text-slate-300 hover:bg-slate-800 border border-slate-700 transition">
            GP Ansor
          </button>
          <button data-banom="Banser" class="btn-landing-pengurus-filter px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-900 text-slate-300 hover:bg-slate-800 border border-slate-700 transition">
            BANSER
          </button>
          <button data-banom="Rijalul Ansor" class="btn-landing-pengurus-filter px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-900 text-slate-300 hover:bg-slate-800 border border-slate-700 transition">
            MDS Rijalul Ansor
          </button>
          <button data-banom="Penasehat" class="btn-landing-pengurus-filter px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-900 text-slate-300 hover:bg-slate-800 border border-slate-700 transition">
            Penasehat NU
          </button>
          <button data-banom="Biro" class="btn-landing-pengurus-filter px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-900 text-slate-300 hover:bg-slate-800 border border-slate-700 transition">
            Biro & Siber
          </button>
        </div>

        <!-- Grid Kartu Pengurus (Dikelola Otomatis oleh JavaScript) -->
        <div id="landing-pengurus-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <!-- Injected via JavaScript renderLandingPengurus() -->
        </div>

      </div>
    </section>

    <!-- ==================== 4. SECTION: TIGA PILAR GERAKAN ==================== -->
    <section id="landing-pilar" class="py-16 bg-gradient-to-b from-slate-950 via-[#031d10] to-slate-950 border-b border-emerald-900/40">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <div class="text-center max-w-2xl mx-auto space-y-2">
          <div class="inline-flex items-center gap-1.5 text-xs font-bold text-gold uppercase tracking-wider">
            <i class="fa-solid fa-cubes text-emerald-400"></i>
            <span>Tiga Pilar Khidmah Terpadu</span>
          </div>
          <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
            Pilar Perjuangan Ansor Ranting Jatinom
          </h2>
          <p class="text-xs sm:text-sm text-slate-400">
            Sinergi tiga elemen utama dalam menjalankan amanah keagamaan, kemasyarakatan, dan kebangsaan di Desa Jatinom.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          
          <!-- Pilar 1: GP Ansor -->
          <div class="p-6 rounded-3xl bg-slate-900/80 border border-emerald-700/40 hover:border-emerald-500/70 transition shadow-lg space-y-4 relative overflow-hidden group">
            <div id="landing-pilar-logo-ansor" class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-800 to-emerald-950 p-2 border border-gold/50 shadow flex items-center justify-center">
              <img src="img/logo-ansor.png" alt="GP Ansor" class="w-full h-full object-contain">
            </div>
            <div>
              <span class="text-[10px] font-black uppercase text-gold tracking-widest">Kaderisasi & Gerakan</span>
              <h3 class="text-lg font-black text-white group-hover:text-emerald-400 transition-colors">GERAKAN PEMUDA ANSOR</h3>
            </div>
            <p class="text-xs text-slate-300 leading-relaxed">
              Wadah pembinaan generasi muda Nahdlatul Ulama dalam penempaan kepemimpinan, kepedulian sosial, keagamaan, serta kemandirian ekonomi pemuda di Desa Jatinom.
            </p>
            <ul class="text-xs text-slate-400 space-y-1.5 pt-2 border-t border-slate-800">
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400 text-[10px]"></i> Kaderisasi Diklatsar & PKD</li>
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400 text-[10px]"></i> Penguatan Ekonomi Kreatif Kader</li>
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400 text-[10px]"></i> Pengabdian Sosial Kemasyarakatan</li>
            </ul>
          </div>

          <!-- Pilar 2: BANSER -->
          <div class="p-6 rounded-3xl bg-slate-900/80 border border-red-700/40 hover:border-red-500/70 transition shadow-lg space-y-4 relative overflow-hidden group">
            <div id="landing-pilar-logo-banser" class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-800 to-red-950 p-2 border border-red-500/50 shadow flex items-center justify-center">
              <img src="img/logo-banser.png" alt="BANSER" class="w-full h-full object-contain">
            </div>
            <div>
              <span class="text-[10px] font-black uppercase text-red-400 tracking-widest">Bela Ulama & NKRI</span>
              <h3 class="text-lg font-black text-white group-hover:text-red-400 transition-colors">SATKORKEL BANSER</h3>
            </div>
            <p class="text-xs text-slate-300 leading-relaxed">
              Satuan Koordinasi Kelompok Barisan Ansor Serbaguna sebagai tenaga inti pengamanan para Kyai, Masyayikh, penertiban jamaah pengajian, kebencanaan, dan keamanan wilayah.
            </p>
            <ul class="text-xs text-slate-400 space-y-1.5 pt-2 border-t border-slate-800">
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-red-400 text-[10px]"></i> Pengawalan Ulama & Masyayikh NU</li>
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-red-400 text-[10px]"></i> Tim Dalmas, Provos & Balantas Jatinom</li>
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-red-400 text-[10px]"></i> Tanggap Bencana & Kamtibmas</li>
            </ul>
          </div>

          <!-- Pilar 3: MDS Rijalul Ansor -->
          <div class="p-6 rounded-3xl bg-slate-900/80 border border-amber-600/40 hover:border-amber-400/70 transition shadow-lg space-y-4 relative overflow-hidden group">
            <div id="landing-pilar-logo-rijalul" class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-700 to-amber-950 p-2 border border-gold shadow flex items-center justify-center">
              <i class="fa-solid fa-mosque text-gold text-2xl"></i>
            </div>
            <div>
              <span class="text-[10px] font-black uppercase text-gold tracking-widest">Spiritualitas & Tradisi</span>
              <h3 class="text-lg font-black text-white group-hover:text-gold transition-colors">MDS RIJALUL ANSOR</h3>
            </div>
            <p class="text-xs text-slate-300 leading-relaxed">
              Majelis Dzikir dan Sholawat sebagai benteng spiritual generasi muda dalam melestarikan amaliyah Ahlussunnah Wal Jama'ah, pembacaan Maulid Diba', tahlil, dan kajian fiqih.
            </p>
            <ul class="text-xs text-slate-400 space-y-1.5 pt-2 border-t border-slate-800">
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-gold text-[10px]"></i> Rutinan Selapanan Maulid Diba'</li>
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-gold text-[10px]"></i> Istighotsah & Yasin Tahlil Bergilir</li>
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-gold text-[10px]"></i> Kajian Aswaja & Kitab Kuning</li>
            </ul>
          </div>

        </div>

      </div>
    </section>

    <!-- ==================== 5. SECTION: KONTAK & SEKRETARIAT ==================== -->
    <section id="landing-kontak" class="py-16 bg-slate-900/90 border-b border-emerald-900/40">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-gradient-to-br from-slate-950 via-emerald-950 to-slate-950 rounded-3xl p-8 sm:p-12 border border-emerald-700/50 shadow-2xl relative overflow-hidden">
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center relative z-10">
            <div class="space-y-4">
              <span class="inline-flex items-center gap-1.5 text-xs font-bold text-gold uppercase tracking-wider">
                <i class="fa-solid fa-location-dot text-emerald-400"></i>
                <span>Markas Komando & Sekretariat</span>
              </span>
              <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                Hubungi Pengurus Ranting
              </h2>
              <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                Kantor Sekretariat Bersama Pimpinan Ranting GP Ansor & Satkorkel BANSER Desa Jatinom terbuka untuk koordinasi kegiatan, surat kedinasan, dan pendaftaran anggota baru.
              </p>
              
              <div class="space-y-2.5 text-xs text-slate-300 pt-2">
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-lg bg-emerald-900/80 text-gold flex items-center justify-center shrink-0 border border-emerald-700">
                    <i class="fa-solid fa-map-pin"></i>
                  </div>
                  <div>
                    <strong class="text-white">Alamat Sekretariat:</strong>
                    <p class="text-slate-400">Jl. Raya Jatinom, Dusun Krajan, Desa Jatinom, Kec. Kanigoro, Kab. Blitar, Jawa Timur 66171</p>
                  </div>
                </div>

                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-lg bg-emerald-900/80 text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-700">
                    <i class="fa-solid fa-envelope"></i>
                  </div>
                  <div>
                    <strong class="text-white">Email Resmi:</strong>
                    <p class="text-slate-400">ansor.jatinom@gmail.com</p>
                  </div>
                </div>

                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-lg bg-emerald-900/80 text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-700">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                  </div>
                  <div>
                    <strong class="text-white">Layanan Informasi / WhatsApp:</strong>
                    <p class="text-slate-400" id="landing-kontak-wa">0812-3456-7890 (Ketua / Sekretariat)</p>
                  </div>
                </div>

                <!-- Tautan Medsos di Bagian Kontak Landing Page -->
                <div class="pt-2 border-t border-slate-800">
                  <span class="block text-[11px] font-bold text-slate-300 mb-2">Media Sosial Resmi:</span>
                  <div class="flex items-center gap-2" id="landing-kontak-medsos">
                    <a href="https://facebook.com/ansor.jatinom" target="_blank" rel="noopener noreferrer" id="kontak-link-facebook" class="w-7 h-7 rounded-lg bg-slate-900 hover:bg-blue-600 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition" title="Facebook">
                      <i class="fa-brands fa-facebook-f text-[11px]"></i>
                    </a>
                    <a href="https://instagram.com/ansor_jatinom" target="_blank" rel="noopener noreferrer" id="kontak-link-instagram" class="w-7 h-7 rounded-lg bg-slate-900 hover:bg-gradient-to-tr hover:from-amber-600 hover:via-pink-600 hover:to-purple-600 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition" title="Instagram">
                      <i class="fa-brands fa-instagram text-[11px]"></i>
                    </a>
                    <a href="https://youtube.com/@ansorjatinom" target="_blank" rel="noopener noreferrer" id="kontak-link-youtube" class="w-7 h-7 rounded-lg bg-slate-900 hover:bg-red-600 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition" title="YouTube">
                      <i class="fa-brands fa-youtube text-[11px]"></i>
                    </a>
                    <a href="https://tiktok.com/@ansor_jatinom" target="_blank" rel="noopener noreferrer" id="kontak-link-tiktok" class="w-7 h-7 rounded-lg bg-slate-900 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition" title="TikTok">
                      <i class="fa-brands fa-tiktok text-[11px]"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <!-- Kartu Aksi Masuk Portal -->
            <div class="p-6 sm:p-8 rounded-2xl bg-slate-900/90 border border-emerald-500/30 text-center space-y-4 shadow-xl">
              <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-emerald-800 to-emerald-950 p-2.5 border-2 border-gold/70 shadow-lg flex items-center justify-center">
                <i class="fa-solid fa-key text-gold text-2xl"></i>
              </div>
              <div>
                <h3 class="text-lg font-black text-white">Akses Pengurus Ranting</h3>
                <p class="text-xs text-slate-400 mt-1">
                  Masuk ke sistem administrasi SAHABAT untuk membuat E-Surat, kelola E-Kader, Warta, Agenda, dan Keuangan Ranting.
                </p>
              </div>
              <button type="button" id="btn-kontak-login" class="w-full py-3 bg-gradient-to-r from-ansor via-emerald-700 to-ansor-dark hover:from-emerald-600 hover:to-emerald-800 text-white rounded-xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg shadow-emerald-950/80 border border-gold/50 transition transform hover:scale-[1.02]">
                <i class="fa-solid fa-lock text-gold"></i>
                <span>Buka Form Login Pengurus</span>
              </button>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- ==================== 6. FOOTER LANDING PAGE ==================== -->
    <footer class="bg-slate-950 text-slate-400 text-xs py-8 border-t border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-emerald-900 p-0.5 border border-gold/50 flex items-center justify-center">
              <img src="img/logo-sahabat.png" alt="Logo SAHABAT Jatinom" class="w-full h-full object-contain filter drop-shadow-sm">
            </div>
            <div>
              <p class="text-white font-bold text-xs">PR GP Ansor & Satkorkel BANSER Desa Jatinom</p>
              <p class="text-[10px] text-slate-500">Khidmah Aswaja An-Nahdliyyah &bull; Satu Komando Bela Ulama & Bangsa</p>
            </div>
          </div>

          <!-- Social Media Icons Landing Page -->
          <div class="flex items-center gap-2" id="landing-footer-medsos">
            <a href="https://facebook.com/ansor.jatinom" target="_blank" rel="noopener noreferrer" id="landing-link-facebook" class="w-8 h-8 rounded-lg bg-slate-900 hover:bg-blue-600 text-slate-300 hover:text-white border border-slate-800 flex items-center justify-center transition shadow-xs" title="Facebook GP Ansor Jatinom">
              <i class="fa-brands fa-facebook-f text-xs"></i>
            </a>
            <a href="https://instagram.com/ansor_jatinom" target="_blank" rel="noopener noreferrer" id="landing-link-instagram" class="w-8 h-8 rounded-lg bg-slate-900 hover:bg-gradient-to-tr hover:from-amber-600 hover:via-pink-600 hover:to-purple-600 text-slate-300 hover:text-white border border-slate-800 flex items-center justify-center transition shadow-xs" title="Instagram @ansor_jatinom">
              <i class="fa-brands fa-instagram text-xs"></i>
            </a>
            <a href="https://youtube.com/@ansorjatinom" target="_blank" rel="noopener noreferrer" id="landing-link-youtube" class="w-8 h-8 rounded-lg bg-slate-900 hover:bg-red-600 text-slate-300 hover:text-white border border-slate-800 flex items-center justify-center transition shadow-xs" title="YouTube GP Ansor Jatinom">
              <i class="fa-brands fa-youtube text-xs"></i>
            </a>
            <a href="https://tiktok.com/@ansor_jatinom" target="_blank" rel="noopener noreferrer" id="landing-link-tiktok" class="w-8 h-8 rounded-lg bg-slate-900 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-800 flex items-center justify-center transition shadow-xs" title="TikTok @ansor_jatinom">
              <i class="fa-brands fa-tiktok text-xs"></i>
            </a>
          </div>

          <div class="flex items-center gap-4 text-xs font-semibold">
            <a href="#landing-hero" class="hover:text-gold transition">Atas</a>
            <a href="#landing-warta" class="hover:text-gold transition">Warta</a>
            <a href="#landing-struktur" class="hover:text-gold transition">Struktur</a>
            <button type="button" id="btn-footer-login" class="hover:text-gold transition text-emerald-400 font-bold flex items-center gap-1">
              <i class="fa-solid fa-arrow-right-to-bracket text-[10px]"></i> Login Pengurus
            </button>
          </div>
        </div>
        <div class="text-center text-[10.5px] text-slate-600 pt-4 border-t border-slate-900">
          &copy; 2026 Pimpinan Ranting Gerakan Pemuda Ansor Desa Jatinom, Kec. Kanigoro, Kab. Blitar. All Rights Reserved.
        </div>
      </div>
    </footer>

  </div>

  <!-- ==================== SIDEBAR BACKDROP (MOBILE) ==================== -->
  <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity"></div>

  <!-- ==================== APLIKASI SIDEBAR (LEFT-HAND NAVIGATION) ==================== -->
  <aside id="app-sidebar" class="app-sidebar sidebar-desktop-fixed flex flex-col justify-between h-screen text-white select-none">
    
    <!-- Bagian Atas: Logo & Identitas Organisasi -->
    <div>
      <div class="p-4 border-b border-emerald-800/60 relative">
        <div class="flex items-center gap-3">
          <div id="sidebar-logo-container" class="w-11 h-11 bg-white/10 rounded-xl p-1 border border-gold/40 shadow-inner flex items-center justify-center shrink-0">
            <!-- Injected via JS -->
          </div>
          <div class="min-w-0 flex-1">
            <div class="flex items-center">
              <span class="text-sm font-black tracking-wide text-white truncate">SAHABAT JATINOM</span>
            </div>
            <p class="text-[11px] text-emerald-200 font-semibold truncate">PR GP ANSOR JATINOM</p>
            <div class="flex items-center gap-1.5 mt-0.5">
              <span class="text-[9px] font-mono font-bold bg-gold/20 text-gold px-1.5 py-0.2 rounded border border-gold/30">XII-11-07-02</span>
              <span class="text-[9.5px] text-emerald-300/70 truncate">Kanigoro, Blitar</span>
            </div>
          </div>
        </div>

        <!-- Tombol Tutup di Layar HP -->
        <button id="btn-close-sidebar" class="lg:hidden absolute top-4 right-3 text-emerald-200 hover:text-white p-1">
          <i class="fa-solid fa-xmark text-lg"></i>
        </button>
      </div>

      <!-- Kartu Akun Pengurus Aktif di Sidebar -->
      <div class="px-3 py-2.5 mx-3 my-2.5 rounded-xl bg-black/30 border border-white/10 flex items-center justify-between" id="sidebar-user-card">
        <div class="flex items-center gap-2.5 min-w-0">
          <div class="w-7 h-7 rounded-lg bg-gold text-slate-900 font-black flex items-center justify-center text-xs shadow shrink-0">
            <i class="fa-solid fa-user-shield"></i>
          </div>
          <div class="min-w-0 text-left">
            <div id="sidebar-user-role" class="text-xs font-black text-gold truncate">Super Admin</div>
            <div id="sidebar-user-nama" class="text-[10.5px] text-emerald-100 truncate">Super Admin Ranting</div>
          </div>
        </div>
      </div>

      <!-- Menu Navigasi Utama (URUTAN STRICT SESUAI PERMINTAAN USER):
           1. Warta Ansor
           2. E-Surat
           3. E-Kader
           4. Agenda
           5. Profil Ranting
           6. Pengaturan
      -->
      <div class="px-3 pt-1 pb-1">
        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-300/60 px-2 block mb-1.5">
          Menu Utama Ranting
        </span>
      </div>

      <nav class="px-3 space-y-1.5 overflow-y-auto max-h-[calc(100vh-290px)] scrollbar-none" id="sidebar-nav">
        <!-- Dashboard -->
        <a data-tab="tab-dashboard" class="sidebar-nav-item active">
          <span class="icon-box text-sky-400">
            <i class="fa-solid fa-gauge-high"></i>
          </span>
          <span class="flex-1">Dashboard</span>
        </a>

        <!-- Warta Ansor -->
        <a data-tab="tab-warta" class="sidebar-nav-item">
          <span class="icon-box text-cyan-400">
            <i class="fa-solid fa-newspaper"></i>
          </span>
          <span class="flex-1">Warta Ansor</span>
        </a>

        <!-- E-Surat with Sub-Menu -->
        <div class="space-y-1">
          <a data-tab="tab-surat" class="sidebar-nav-item flex items-center justify-between cursor-pointer" id="sidebar-nav-surat">
            <div class="flex items-center gap-3">
              <span class="icon-box text-amber-400">
                <i class="fa-solid fa-envelope-open-text"></i>
              </span>
              <span class="flex-1">E-Surat</span>
            </div>
            <i class="fa-solid fa-chevron-down text-[10px] text-emerald-300"></i>
          </a>
          <div class="pl-10 pr-2 py-0.5 space-y-1" id="sidebar-sub-surat-group">
            <button type="button" id="sidebar-btn-surat-ansor" class="w-full text-left px-2.5 py-1.5 rounded-lg text-xs font-semibold flex items-center justify-between text-emerald-200 hover:text-white hover:bg-emerald-800/60 transition bg-emerald-800/40">
              <span class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-gold"></span>
                <span>E-Surat Ansor</span>
              </span>
            </button>
            <button type="button" id="sidebar-btn-surat-banser" class="w-full text-left px-2.5 py-1.5 rounded-lg text-xs font-semibold flex items-center justify-between text-slate-300 hover:text-white hover:bg-red-900/50 transition">
              <span class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                <span>E-Surat Banser</span>
              </span>
            </button>
            <button type="button" id="sidebar-btn-surat-mds" class="w-full text-left px-2.5 py-1.5 rounded-lg text-xs font-semibold flex items-center justify-between text-slate-300 hover:text-white hover:bg-blue-900/50 transition">
              <span class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                <span>E-Surat MDS RA</span>
              </span>
            </button>
          </div>
        </div>

        <!-- E-Kader -->
        <a data-tab="tab-kader" class="sidebar-nav-item">
          <span class="icon-box text-emerald-300">
            <i class="fa-solid fa-id-card-clip"></i>
          </span>
          <span class="flex-1">E-Kader</span>
        </a>

        <!-- Agenda -->
        <a data-tab="tab-agenda" class="sidebar-nav-item">
          <span class="icon-box text-gold">
            <i class="fa-solid fa-calendar-days"></i>
          </span>
          <span class="flex-1">Agenda</span>
        </a>

        <!-- Keuangan -->
        <a data-tab="tab-keuangan" class="sidebar-nav-item">
          <span class="icon-box text-green-400">
            <i class="fa-solid fa-money-bill-wave"></i>
          </span>
          <span class="flex-1">Keuangan</span>
        </a>

        <!-- Laporan LPJ -->
        <a data-tab="tab-lpj" class="sidebar-nav-item" id="sidebar-nav-lpj">
          <span class="icon-box text-emerald-300">
            <i class="fa-solid fa-file-invoice"></i>
          </span>
          <span class="flex-1">Laporan LPJ</span>
        </a>

        <!-- Profil Ranting -->
        <a data-tab="tab-profil" class="sidebar-nav-item">
          <span class="icon-box text-amber-300">
            <i class="fa-solid fa-landmark"></i>
          </span>
          <span class="flex-1">Profil Ranting</span>
        </a>

        <!-- Pengaturan -->
        <a data-tab="tab-pengaturan" class="sidebar-nav-item">
          <span class="icon-box text-purple-300">
            <i class="fa-solid fa-gears"></i>
          </span>
          <span class="flex-1">Pengaturan</span>
        </a>
      </nav>
    </div>

    <!-- Bagian Bawah Sidebar: Utility -->
    <div class="p-3 border-t border-emerald-800/60 bg-black/25 space-y-2">
      <div class="space-y-1.5 px-1 pb-1">
        <button id="sidebar-btn-landing-page" class="w-full text-left px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-white/10 hover:bg-white/20 text-emerald-100 hover:text-white flex items-center justify-between transition">
          <span class="flex items-center gap-2">
            <i class="fa-solid fa-globe text-gold"></i>
            <span>Lihat Landing Page</span>
          </span>
          <i class="fa-solid fa-chevron-right text-[10px] text-emerald-400"></i>
        </button>
        <div class="flex items-center justify-between text-[11px] text-emerald-200/80">
          <button id="sidebar-btn-backup" class="hover:text-gold flex items-center gap-1 transition">
            <i class="fa-solid fa-database text-xs text-gold"></i>
            <span>Backup</span>
          </button>
          <button id="sidebar-btn-upload-logo" class="hover:text-gold flex items-center gap-1 transition" title="Upload/Ganti Logo">
            <i class="fa-solid fa-image text-xs text-gold"></i>
            <span>Logo</span>
          </button>
          <button id="sidebar-btn-logout" class="text-red-300 hover:text-red-200 flex items-center gap-1 transition" title="Keluar / Logout">
            <i class="fa-solid fa-right-from-bracket text-xs text-red-400"></i>
            <span>Keluar</span>
          </button>
        </div>
      </div>

      <p class="text-[9.5px] text-center text-emerald-300/60 pt-0.5 font-serif">
        Khidmah Aswaja An-Nahdliyyah &bull; PR Jatinom
      </p>
    </div>

  </aside>

  <!-- ==================== MAIN CONTENT LAYOUT WRAPPER ==================== -->
  <div class="main-content-layout min-h-screen flex flex-col">

    <!-- Top Header Bar (Desktop & Mobile) -->
    <header class="glass-header text-white sticky top-0 z-30 shadow-md border-b-2 border-gold">
      <div class="px-4 sm:px-6 py-2.5 flex items-center justify-between gap-4">
        
        <!-- Kiri: Tombol Hamburger (Mobile & Desktop) + Judul Halaman Aktif -->
        <div class="flex items-center gap-3">
          <!-- Mobile: buka sidebar drawer -->
          <button id="btn-toggle-sidebar" class="lg:hidden p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition focus:outline-none" aria-label="Buka Menu Sidebar">
            <i class="fa-solid fa-bars text-lg text-gold"></i>
          </button>
          <!-- Desktop: sembunyikan/tampilkan sidebar -->
          <button id="btn-desktop-toggle-sidebar" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition focus:outline-none" aria-label="Toggle Sidebar" title="Sembunyikan/Tampilkan Sidebar">
            <i class="fa-solid fa-bars-staggered text-lg text-gold"></i>
          </button>
          
          <div>
            <div class="flex items-center gap-2">
              <span id="page-active-title" class="text-base sm:text-lg font-black tracking-tight text-white">Dashboard Ranting</span>
              <span class="hidden sm:inline-block text-[11px] bg-gold/20 border border-gold/40 text-gold px-2 py-0.5 rounded-full font-bold">
                PR GP Ansor Jatinom
              </span>
              <span class="hidden md:inline-block text-[10px] bg-emerald-950/80 border border-emerald-500/40 text-emerald-300 font-mono font-bold px-2 py-0.5 rounded-full">
                KODE: XII-11-07-02
              </span>
            </div>
            <p class="text-[11px] text-emerald-200 hidden sm:block">Kode Wilayah: XII-11-07-02 &bull; Kec. Kanigoro &bull; Kab. Blitar</p>
          </div>
        </div>

        <!-- Kanan: Profil User Aktif + Notifikasi + Ganti Akun -->
        <div class="flex items-center gap-2 sm:gap-3">
          
          <!-- Sesi Pengguna Aktif (User Pill) -->
          <div id="badge-active-user-container" class="flex items-center gap-2 px-3 py-1 bg-black/25 rounded-xl border border-white/20 backdrop-blur-sm cursor-pointer hover:bg-black/35 transition" title="Klik untuk buka Profil Akun">
            <div class="w-7 h-7 rounded-full bg-gold text-slate-900 font-extrabold flex items-center justify-center text-xs shadow-sm">
              <i class="fa-solid fa-user-shield"></i>
            </div>
            <div class="text-left text-[11px] leading-tight">
              <div id="header-user-role" class="font-extrabold text-gold">Super Admin</div>
              <div id="header-user-nama" class="text-emerald-100 max-w-[110px] sm:max-w-[140px] truncate">Super Admin Ranting</div>
            </div>
          </div>

          <!-- Notification Bell -->
          <div class="relative">
            <button id="btn-toggle-notifikasi" class="relative p-2 text-xs font-semibold rounded-lg bg-white/10 hover:bg-white/20 border border-white/20 text-white flex items-center justify-center transition" title="Pusat Notifikasi">
              <i class="fa-solid fa-bell text-gold text-sm"></i>
              <span id="badge-notifikasi-count" class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-black w-4 h-4 rounded-full flex items-center justify-center shadow">0</span>
            </button>

            <!-- Dropdown Notifikasi -->
            <div id="dropdown-notifikasi" class="hidden absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200 text-slate-800 z-[999] overflow-hidden text-xs">
              <div class="p-3 bg-emerald-900 text-white flex items-center justify-between border-b border-emerald-800">
                <span class="font-bold flex items-center gap-1.5">
                  <i class="fa-solid fa-bell text-gold"></i> Notifikasi & Pengingat
                </span>
                <button id="btn-mark-all-read" class="text-[11px] text-emerald-200 hover:text-white hover:underline">
                  Tandai Dibaca
                </button>
              </div>
              <div id="list-notifikasi-container" class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                <!-- Injected via JavaScript -->
              </div>
              <div class="p-2 bg-slate-50 text-center border-t border-slate-100">
                <span class="text-[10px] text-slate-500">Notifikasi sinkron dengan agenda & aktivitas sistem</span>
              </div>
            </div>
          </div>

          <!-- Tombol Lihat Landing Page Publik -->
          <button id="btn-view-landing-page" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-emerald-800 hover:bg-emerald-700 text-white border border-emerald-600/70 flex items-center gap-1.5 transition shadow" title="Lihat Tampilan Landing Page Publik">
            <i class="fa-solid fa-globe text-gold"></i>
            <span class="hidden md:inline">Landing Page</span>
          </button>

          <!-- Tombol Buka Login / Ganti Akun -->
          <button id="btn-buka-login" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-gold hover:bg-amber-400 text-slate-900 flex items-center gap-1.5 transition shadow" title="Ganti Akun Pengurus / Login">
            <i class="fa-solid fa-arrow-right-to-bracket"></i>
            <span class="hidden sm:inline">Ganti Akun</span>
          </button>

          <button id="btn-open-backup" class="px-2.5 py-1.5 text-xs font-semibold rounded-lg bg-white/10 hover:bg-white/20 border border-white/20 text-white flex items-center gap-1 transition" title="Backup / Restore">
            <i class="fa-solid fa-database text-gold"></i>
            <span class="hidden md:inline">Backup</span>
          </button>
        </div>

      </div>
    </header>

    <!-- ==================== MAIN CONTENT WRAPPER ==================== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full flex-1">

      <!-- ==================== 0. TAB: DASHBOARD ==================== -->
      <section id="tab-dashboard" class="tab-pane active fade-in-tab space-y-6">

        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-900 text-white rounded-2xl shadow-lg p-6 sm:p-8 relative overflow-hidden">
          <div class="absolute top-0 right-0 w-64 h-64 bg-gold/10 rounded-full -translate-y-1/2 translate-x-1/4 pointer-events-none"></div>
          <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="space-y-2">
              <div class="inline-flex items-center gap-2 bg-gold/20 border border-gold/40 text-gold px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider">
                <i class="fa-solid fa-gauge-high"></i> Dashboard Utama Ranting
              </div>
              <h2 class="text-2xl sm:text-3xl font-black tracking-tight" id="dash-greeting">Selamat Datang! 👋</h2>
              <p class="text-emerald-100 text-sm" id="dash-user-info">PR GP Ansor Ranting Jatinom &bull; Kec. Kanigoro, Kab. Blitar</p>
              <p class="text-emerald-200/70 text-xs" id="dash-datetime"></p>
            </div>
            <div class="w-20 h-20 shrink-0" id="dash-logo-container"><!-- logo injected --></div>
          </div>
        </div>

        <!-- Statistik Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="dash-stat-card">
            <div class="flex items-start justify-between">
              <div>
                <p class="text-xs text-slate-500 font-medium">Total Kader Ansor</p>
                <p class="text-3xl font-black text-ansor mt-1" id="dash-total-ansor">0</p>
              </div>
              <div class="dash-icon-box bg-emerald-50 text-ansor">
                <i class="fa-solid fa-users"></i>
              </div>
            </div>
            <p class="text-[11px] text-emerald-700 mt-2 font-semibold flex items-center gap-1">
              <i class="fa-solid fa-id-card-clip"></i> Data Anggota Aktif
            </p>
          </div>

          <div class="dash-stat-card">
            <div class="flex items-start justify-between">
              <div>
                <p class="text-xs text-slate-500 font-medium">Personel Banser</p>
                <p class="text-3xl font-black text-red-600 mt-1" id="dash-total-banser">0</p>
              </div>
              <div class="dash-icon-box bg-red-50 text-red-600">
                <i class="fa-solid fa-shield-halved"></i>
              </div>
            </div>
            <p class="text-[11px] text-red-700 mt-2 font-semibold flex items-center gap-1">
              <i class="fa-solid fa-star-and-crescent"></i> Satkorkel Jatinom
            </p>
          </div>

          <div class="dash-stat-card">
            <div class="flex items-start justify-between">
              <div>
                <p class="text-xs text-slate-500 font-medium">Agenda Mendatang</p>
                <p class="text-3xl font-black text-gold-dark mt-1" id="dash-total-agenda">0</p>
              </div>
              <div class="dash-icon-box bg-amber-50 text-amber-600">
                <i class="fa-solid fa-calendar-days"></i>
              </div>
            </div>
            <p class="text-[11px] text-amber-700 mt-2 font-semibold flex items-center gap-1">
              <i class="fa-solid fa-clock"></i> Kegiatan Aktif
            </p>
          </div>

          <div class="dash-stat-card">
            <div class="flex items-start justify-between">
              <div>
                <p class="text-xs text-slate-500 font-medium">Warta Diterbitkan</p>
                <p class="text-3xl font-black text-sky-600 mt-1" id="dash-total-warta">0</p>
              </div>
              <div class="dash-icon-box bg-sky-50 text-sky-600">
                <i class="fa-solid fa-newspaper"></i>
              </div>
            </div>
            <p class="text-[11px] text-sky-700 mt-2 font-semibold flex items-center gap-1">
              <i class="fa-solid fa-rss"></i> Publikasi Ranting
            </p>
          </div>
        </div>

        <!-- Grafik Interaktif Dashboard -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5">
            <div class="flex items-center justify-between mb-3">
              <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-chart-column text-ansor"></i> Arus Kas &amp; Aktivitas Bulanan
              </h3>
              <span class="text-[10px] font-semibold text-slate-400">6 Bulan Terakhir</span>
            </div>
            <div class="h-56 relative">
              <canvas id="chart-dash-kas"></canvas>
            </div>
          </div>

          <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5">
            <div class="flex items-center justify-between mb-3">
              <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-chart-pie text-emerald-600"></i> Komposisi Kader
              </h3>
              <span class="text-[10px] font-semibold text-slate-400">Per Banom</span>
            </div>
            <div class="h-56 relative flex items-center justify-center">
              <canvas id="chart-dash-kader"></canvas>
            </div>
          </div>
        </div>

        <!-- Row: Aktivitas Terbaru + Agenda Terdekat + Akses Cepat -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

          <!-- Warta Terbaru -->
          <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-newspaper text-sky-500"></i> Warta Terbaru
              </h3>
              <button onclick="switchTabPublic('tab-warta')" class="text-xs text-ansor font-semibold hover:underline">Lihat Semua →</button>
            </div>
            <div id="dash-warta-list" class="space-y-3 text-xs">
              <p class="text-slate-400 italic">Memuat data...</p>
            </div>
          </div>

          <!-- Agenda Terdekat & Akses Cepat -->
          <div class="space-y-4">
            <!-- Agenda Terdekat -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5">
              <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2 mb-3">
                <i class="fa-solid fa-calendar-check text-gold"></i> Agenda Terdekat
              </h3>
              <div id="dash-agenda-list" class="space-y-2 text-xs">
                <p class="text-slate-400 italic">Memuat data...</p>
              </div>
            </div>

            <!-- Akses Cepat -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5">
              <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2 mb-3">
                <i class="fa-solid fa-bolt text-amber-500"></i> Akses Cepat
              </h3>
              <div class="grid grid-cols-2 gap-2">
                <button onclick="switchTabPublic('tab-surat')" class="flex flex-col items-center gap-1.5 p-3 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 transition text-xs font-bold text-amber-800">
                  <i class="fa-solid fa-envelope-open-text text-lg text-amber-500"></i>
                  <span>E-Surat</span>
                </button>
                <button onclick="switchTabPublic('tab-kader')" class="flex flex-col items-center gap-1.5 p-3 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition text-xs font-bold text-emerald-800">
                  <i class="fa-solid fa-id-card-clip text-lg text-ansor"></i>
                  <span>E-Kader</span>
                </button>
                <button onclick="switchTabPublic('tab-agenda')" class="flex flex-col items-center gap-1.5 p-3 rounded-xl bg-gold-soft hover:bg-amber-50 border border-gold/40 transition text-xs font-bold text-slate-700">
                  <i class="fa-solid fa-calendar-days text-lg text-gold-dark"></i>
                  <span>Agenda</span>
                </button>
                <button onclick="switchTabPublic('tab-profil')" class="flex flex-col items-center gap-1.5 p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 transition text-xs font-bold text-slate-700">
                  <i class="fa-solid fa-landmark text-lg text-slate-500"></i>
                  <span>Profil</span>
                </button>
              </div>
            </div>
          </div>
        </div>

      </section>

      <!-- ==================== 1. TAB: WARTA ANSOR ==================== -->
      <section id="tab-warta" class="tab-pane hidden fade-in-tab space-y-6">
        
        <!-- Banner Warta Ansor -->
        <div class="bg-gradient-to-r from-emerald-900 via-teal-900 to-slate-900 text-white rounded-2xl shadow-md p-6 sm:p-7 flex flex-col md:flex-row items-center justify-between gap-5 relative overflow-hidden">
          <div class="relative z-10 space-y-1.5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold/20 border border-gold/40 text-gold text-xs font-black uppercase tracking-wider">
              <i class="fa-solid fa-bullhorn"></i> Media & Publikasi Resmi Ranting
            </div>
            <h2 class="text-xl sm:text-2xl font-black tracking-tight">WARTA & KABAR GP ANSOR JATINOM</h2>
            <p class="text-xs sm:text-sm text-emerald-100 max-w-2xl leading-relaxed">
              Pusat siaran warta kegiatan, maklumat resmi organisasi, pengamanan Banser, rutinan amaliyah MDS Rijalul Ansor, serta opini Aswaja Desa Jatinom, Kec. Kanigoro, Kab. Blitar.
            </p>
          </div>
          <button id="btn-buka-form-berita" class="px-5 py-3 bg-gold hover:bg-amber-400 text-slate-900 rounded-xl font-bold text-xs flex items-center gap-2 shadow-lg transition shrink-0 relative z-10">
            <i class="fa-solid fa-pen-nib"></i>
            <span>Tulis / Update Warta</span>
          </button>
        </div>

        <!-- Form Tambah / Update Berita (Collapsible) -->
        <div id="container-form-berita" class="hidden bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 space-y-4">
          <div class="flex items-center justify-between border-b pb-3">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fa-solid fa-file-circle-plus text-ansor"></i>
              <span id="form-berita-title">Formulir Tulis Warta Ranting Baru</span>
            </h3>
            <button id="btn-tutup-form-berita" class="text-slate-400 hover:text-slate-600">
              <i class="fa-solid fa-xmark text-sm"></i>
            </button>
          </div>

          <form id="form-berita" class="space-y-3.5 text-xs">
            <input type="hidden" id="berita-id" value="">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
              <div class="md:col-span-2">
                <label class="block font-medium text-slate-700 mb-1">Judul Warta / Informasi *</label>
                <input type="text" id="berita-judul" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white font-semibold" placeholder="Contoh: Apel Akbar Banser Satkorkel Jatinom..." required>
              </div>
              <div>
                <label class="block font-medium text-slate-700 mb-1">Kategori Warta</label>
                <select id="berita-kategori" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white font-medium">
                  <option value="Ansor">Warta Ansor</option>
                  <option value="Banser">Giat Banser</option>
                  <option value="Rijalul Ansor">MDS Rijalul Ansor</option>
                  <option value="Pengumuman">Pengumuman Resmi</option>
                  <option value="Opini Aswaja">Opini / Tausiyah</option>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
              <div>
                <label class="block font-medium text-slate-700 mb-1">Tanggal Rilis</label>
                <input type="date" id="berita-tanggal" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" required>
              </div>
              <div>
                <label class="block font-medium text-slate-700 mb-1">Penulis / Redaksi</label>
                <input type="text" id="berita-penulis" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" value="Biro Media Siber Jatinom">
              </div>
              <div>
                <label class="block font-medium text-slate-700 mb-1">URL Gambar / Sampul</label>
                <input type="url" id="berita-gambar" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="https://... (opsional)">
              </div>
            </div>

            <div>
              <label class="block font-medium text-slate-700 mb-1">Ringkasan Warta (1-2 Kalimat) *</label>
              <input type="text" id="berita-ringkasan" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Ringkasan singkat yang tampil pada kartu warta..." required>
            </div>

            <div>
              <label class="block font-medium text-slate-700 mb-1">Isi Lengkap Warta / Artikel *</label>
              <textarea id="berita-isi" rows="6" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white leading-relaxed font-serif text-sm" placeholder="Tuliskan berita lengkap di sini..." required></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
              <button type="button" id="btn-batal-berita" class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg font-bold hover:bg-slate-50 transition">
                Batal
              </button>
              <button type="submit" id="btn-submit-berita" class="px-6 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-lg font-bold flex items-center gap-2 shadow transition">
                <i class="fa-solid fa-paper-plane text-gold"></i>
                <span>Publikasikan Warta</span>
              </button>
            </div>
          </form>
        </div>

        <!-- Toolbar Filter & Search Warta Ansor -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-4 flex flex-col sm:flex-row items-center justify-between gap-3">
          <div class="flex items-center gap-1.5 overflow-x-auto w-full sm:w-auto scrollbar-none">
            <span class="text-xs font-bold text-slate-500 mr-1 shrink-0">Kategori:</span>
            <button data-cat="semua" class="btn-filter-berita active px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-ansor-dark border border-emerald-200">Semua</button>
            <button data-cat="Ansor" class="btn-filter-berita px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">Ansor</button>
            <button data-cat="Banser" class="btn-filter-berita px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">Banser</button>
            <button data-cat="Rijalul Ansor" class="btn-filter-berita px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">MDS RA</button>
          </div>

          <div class="w-full sm:w-64 relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
              <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <input type="text" id="search-berita" class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-ansor focus:bg-white" placeholder="Cari warta...">
          </div>
        </div>

        <!-- Grid Kartu Warta Ansor -->
        <div id="container-berita-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Injected via JavaScript -->
        </div>
      </section>

      <!-- ==================== 2. TAB: E-SURAT ==================== -->
      <section id="tab-surat" class="tab-pane hidden fade-in-tab space-y-6">
        
        <!-- SUB MENU E-SURAT (SUBTAB ANSOR VS BANSER) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-2 flex flex-col sm:flex-row items-center gap-2">
          <button type="button" id="subtab-surat-ansor" class="subtab-surat-btn active flex-1 w-full sm:w-auto py-2.5 px-4 rounded-xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2.5 transition border-2 border-ansor bg-emerald-50 text-ansor shadow-xs">
            <span class="w-7 h-7 rounded-lg bg-emerald-800 text-gold flex items-center justify-center text-xs shrink-0">
              <i class="fa-solid fa-file-pen"></i>
            </span>
            <div class="text-left leading-tight">
              <div class="font-extrabold text-slate-800">E-Surat GP Ansor</div>
              <div class="text-[10px] text-emerald-700 font-semibold">Pimpinan Ranting Desa Jatinom</div>
            </div>
          </button>

          <button type="button" id="subtab-surat-banser" class="subtab-surat-btn flex-1 w-full sm:w-auto py-2.5 px-4 rounded-xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2.5 transition border border-slate-200 bg-white hover:bg-slate-50 text-slate-600">
            <span class="w-7 h-7 rounded-lg bg-red-800 text-white flex items-center justify-center text-xs shrink-0">
              <i class="fa-solid fa-shield-halved"></i>
            </span>
            <div class="text-left leading-tight">
              <div class="font-extrabold text-slate-800">E-Surat BANSER</div>
              <div class="text-[10px] text-red-700 font-semibold">Satkorkel Desa Jatinom</div>
            </div>
          </button>

          <button type="button" id="subtab-surat-mds" class="subtab-surat-btn flex-1 w-full sm:w-auto py-2.5 px-4 rounded-xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2.5 transition border border-slate-200 bg-white hover:bg-slate-50 text-slate-600">
            <span class="w-7 h-7 rounded-lg bg-blue-900 text-gold flex items-center justify-center text-xs shrink-0">
              <i class="fa-solid fa-book-quran"></i>
            </span>
            <div class="text-left leading-tight">
              <div class="font-extrabold text-slate-800">E-Surat MDS RA</div>
              <div class="text-[10px] text-blue-800 font-semibold">Majelis Dzikir & Sholawat Rijalul Ansor</div>
            </div>
          </button>
        </div>

        <!-- Banner Ringkasan Tab E-Surat -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 flex flex-col md:flex-row items-center justify-between gap-4">
          <div>
            <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
              <i id="surat-banner-icon" class="fa-solid fa-file-pen text-ansor"></i>
              <span id="surat-banner-title">Generator Surat Resmi GP Ansor Ranting Jatinom</span>
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
              Format nomor baku: <code id="surat-banner-format" class="bg-slate-100 px-2 py-0.5 rounded text-ansor-dark font-mono font-semibold">[No]/PR-XII-11-07-02/[Jenis]-[Sifat]/[Bulan]/[Tahun]</code>
            </p>
          </div>
          <div class="flex items-center gap-2 w-full md:w-auto">
            <button id="btn-scroll-arsip" class="w-full md:w-auto px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-ansor-dark border border-emerald-200 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 transition">
              <i class="fa-solid fa-folder-open"></i>
              <span>Lihat Arsip Surat</span>
            </button>
          </div>
        </div>

        <!-- Grid: Form Generator & Setting Kop -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

          <!-- Form Pembuatan Surat (Kolom Kiri 8 col) -->
          <div class="lg:col-span-8 bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
            <h3 class="text-base font-bold text-slate-800 border-b pb-3 mb-5 flex items-center justify-between">
              <span class="flex items-center gap-2">
                <i class="fa-solid fa-wand-magic-sparkles text-gold"></i>
                Formulir Generator Surat
              </span>
              <span class="text-xs font-normal text-slate-400">Pilih template untuk auto-fill formulir</span>
            </h3>

            <form id="form-buat-surat" class="space-y-5">
              
              <!-- Pilihan Template Surat Ready to Use -->
              <div>
                <label id="template-selector-label" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                  1. Pilih Jenis Surat Resmi (9 Kode Peraturan Organisasi GP Ansor):
                </label>
                <div class="grid grid-cols-3 sm:grid-cols-3 md:grid-cols-5 gap-2" id="template-selector-container">
                  <!-- Injected via JavaScript (Ansor vs Banser) -->
                </div>
              </div>

              <!-- Penomoran Surat Otomatis GP Ansor Jatinom -->
              <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                  2. Pengaturan Nomor Surat Resmi:
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                  <div>
                    <span class="text-[11px] font-medium text-slate-500">Nomor Urut</span>
                    <input type="text" id="input-no-urut" class="w-full mt-1 px-3 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-ansor focus:border-ansor" value="001">
                  </div>
                  <div>
                    <span id="label-kode-wilayah" class="text-[11px] font-medium text-slate-500">Kode Wilayah</span>
                    <input type="text" id="input-kode-wilayah" class="w-full mt-1 px-3 py-1.5 bg-slate-100 border border-slate-300 rounded-lg text-xs font-semibold text-slate-600" value="PR-XII-11-07-02" readonly>
                  </div>
                  <div id="container-sifat-surat">
                    <span id="label-sifat-surat" class="text-[11px] font-medium text-slate-500">Sifat Surat</span>
                    <select id="input-sifat-surat" class="w-full mt-1 px-3 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-ansor focus:border-ansor">
                      <option value="01">01 : Internal</option>
                      <option value="02">02 : External</option>
                    </select>
                  </div>
                  <div>
                    <span class="text-[11px] font-medium text-slate-500">Bulan Romawi / Thn</span>
                    <div class="flex gap-1 mt-1">
                      <input type="text" id="input-bulan-romawi" class="w-1/2 px-2 py-1.5 bg-slate-100 border border-slate-300 rounded-lg text-xs font-semibold text-center" value="XI" readonly>
                      <input type="text" id="input-tahun-surat" class="w-1/2 px-2 py-1.5 bg-slate-100 border border-slate-300 rounded-lg text-xs font-semibold text-center" value="2026" readonly>
                    </div>
                  </div>
                </div>

                <!-- Hasil Nomor Surat Ter-generate -->
                <div class="p-2.5 bg-emerald-50/70 border border-emerald-200 rounded-lg flex items-center justify-between">
                  <span class="text-xs text-slate-600 font-medium">Nomor Surat Tercetak:</span>
                  <span id="display-nomor-surat" class="text-xs sm:text-sm font-mono font-bold text-ansor">
                    001/PR-XII-11-07-02/SU-01/XI/2026
                  </span>
                </div>
              </div>

              <!-- Metadata & Data Tujuan Surat -->
              <div class="space-y-3">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                  3. Detail & Tujuan Surat:
                </label>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal Surat (Masehi)</label>
                    <input type="date" id="input-tgl-surat" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs font-medium focus:ring-2 focus:ring-ansor focus:bg-white">
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal Hijriah (Otomatis)</label>
                    <input type="text" id="input-tgl-hijriah" class="w-full px-3 py-2 bg-slate-100 border border-slate-300 rounded-lg text-xs font-medium text-slate-700 font-serif">
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Lampiran</label>
                    <input type="text" id="input-lampiran" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs font-medium focus:ring-2 focus:ring-ansor focus:bg-white" value="-">
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Perihal / Hal Surat *</label>
                    <input type="text" id="input-perihal" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Contoh: Undangan Rutinan MDS Rijalul Ansor" required>
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-medium text-slate-600 mb-1">Tujuan / Kepada Yth. *</label>
                  <textarea id="input-tujuan" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs font-medium focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Yth. Sahabat Seluruh Pengurus dan Anggota&#10;Di - Jatinom" required></textarea>
                </div>
              </div>

              <!-- Isi Surat & Variabel Kegiatan -->
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    4. Isi Surat & Redaksi:
                  </label>
                  <button type="button" id="btn-load-template-content" class="text-[11px] font-semibold text-ansor hover:underline flex items-center gap-1">
                    <i class="fa-solid fa-arrows-rotate"></i>
                    Reset ke Teks Template Standar
                  </button>
                </div>

                <!-- Bagian Variabel Tanggal / Waktu / Tempat -->
                <div class="bg-amber-50/60 p-3 rounded-xl border border-amber-200/80 grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                  <div>
                    <span class="text-[11px] font-medium text-amber-900">Hari & Tanggal Kegiatan:</span>
                    <input type="text" id="var-hari-tanggal" class="w-full mt-1 px-2.5 py-1.5 bg-white border border-amber-300 rounded-lg text-xs" placeholder="Ahad Pon, 15 Nov 2026">
                  </div>
                  <div>
                    <span class="text-[11px] font-medium text-amber-900">Waktu / Jam:</span>
                    <input type="text" id="var-waktu" class="w-full mt-1 px-2.5 py-1.5 bg-white border border-amber-300 rounded-lg text-xs" placeholder="19.30 WIB - Selesai">
                  </div>
                  <div>
                    <span class="text-[11px] font-medium text-amber-900">Tempat / Lokasi:</span>
                    <input type="text" id="var-tempat" class="w-full mt-1 px-2.5 py-1.5 bg-white border border-amber-300 rounded-lg text-xs" placeholder="Musholla Baitur Muttaqin">
                  </div>
                </div>

                <!-- Input Khusus E-Surat MDS RA (Nama Rutinan & Tujuan Acara) -->
                <div id="container-mds-inputs" class="hidden bg-blue-50/70 p-3 rounded-xl border border-blue-200 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                  <div>
                    <span class="text-[11px] font-semibold text-blue-900">Nama Rutinan / Kegiatan (Kalimat Tebal Pembuka):</span>
                    <input type="text" id="var-mds-rutinan" class="w-full mt-1 px-2.5 py-1.5 bg-white border border-blue-300 rounded-lg text-xs font-medium" value="Majelis Dzikir dan Sholawat Rijalul Ansor PAC Kanigoro" placeholder="Majelis Dzikir dan Sholawat Rijalul Ansor PAC Kanigoro">
                  </div>
                  <div>
                    <span class="text-[11px] font-semibold text-blue-900">Tujuan / Nama Acara:</span>
                    <input type="text" id="var-mds-acara" class="w-full mt-1 px-2.5 py-1.5 bg-white border border-blue-300 rounded-lg text-xs font-medium" value="MDS Rijalul Ansor PAC Kanigoro" placeholder="MDS Rijalul Ansor PAC Kanigoro">
                  </div>
                </div>

                <div>
                  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-1.5">
                    <label class="block text-xs font-semibold text-slate-700">Editor Redaksi Surat (HTML Support):</label>
                    <div class="flex items-center flex-wrap gap-1 bg-slate-100 p-1 rounded-lg border border-slate-200 text-slate-700 text-xs">
                      <button type="button" id="btn-fmt-bold" class="px-2 py-0.5 hover:bg-white hover:shadow-xs rounded font-bold transition" title="Tebal (<b>...</b>)"><b>B</b></button>
                      <button type="button" id="btn-fmt-italic" class="px-2 py-0.5 hover:bg-white hover:shadow-xs rounded italic transition" title="Miring (<i>...</i>)"><i>I</i></button>
                      <button type="button" id="btn-fmt-underline" class="px-2 py-0.5 hover:bg-white hover:shadow-xs rounded underline transition" title="Garis Bawah (<u>...</u>)"><u>U</u></button>
                      <span class="text-slate-300">|</span>
                      <button type="button" id="btn-fmt-left" class="px-2 py-0.5 hover:bg-white hover:shadow-xs rounded transition" title="Rata Kiri"><i class="fa-solid fa-align-left"></i></button>
                      <button type="button" id="btn-fmt-center" class="px-2 py-0.5 hover:bg-white hover:shadow-xs rounded transition" title="Rata Tengah"><i class="fa-solid fa-align-center"></i></button>
                      <button type="button" id="btn-fmt-right" class="px-2 py-0.5 hover:bg-white hover:shadow-xs rounded transition" title="Rata Kanan"><i class="fa-solid fa-align-right"></i></button>
                      <button type="button" id="btn-fmt-justify" class="px-2 py-0.5 hover:bg-white hover:shadow-xs rounded transition" title="Rata Justify"><i class="fa-solid fa-align-justify"></i></button>
                      <span class="text-slate-300">|</span>
                      <button type="button" id="btn-fmt-table" class="px-2 py-0.5 hover:bg-white hover:shadow-xs rounded flex items-center gap-1 transition" title="Sisipkan Tabel Rincian Agenda">
                        <i class="fa-solid fa-table"></i>
                        <span class="text-[10px]">Tabel</span>
                      </button>
                    </div>
                  </div>
                  <textarea id="input-isi-surat" rows="9" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs font-serif leading-relaxed focus:ring-2 focus:ring-ansor focus:bg-white"><p>Assalamu'alaikum Warahmatullahi Wabarakatuh</p>
<p>Salam silaturrahim teriring do'a kami sampaikan, semoga Sahabat senantiasa dalam limpahan taufiq dan hidayah Allah SWT serta sukses dalam menjalankan aktifitas keseharian.</p>
<p>Dengan hormat, bersama surat ini kami mengundang Bapak/Ibu/Saudara/i untuk hadir dalam kegiatan:</p>
<table style="width: 100%; margin: 15px 0 15px 20px; border-collapse: collapse;">
  <tr><td style="width: 140px; vertical-align: top;"><strong>Nama Kegiatan</strong></td><td style="width: 15px; vertical-align: top;">:</td><td><strong>Rutinan MDS Rijalul Ansor & Silaturrahim Ranting</strong></td></tr>
  <tr><td style="vertical-align: top;"><strong>Hari / Tanggal</strong></td><td style="vertical-align: top;">:</td><td><strong>Sabtu Malam Ahad Pon, 14 November 2026</strong></td></tr>
  <tr><td style="vertical-align: top;"><strong>Pukul</strong></td><td style="vertical-align: top;">:</td><td>19.30 WIB (Ba'da Isya) s.d Selesai</td></tr>
  <tr><td style="vertical-align: top;"><strong>Tempat</strong></td><td style="vertical-align: top;">:</td><td>Musholla Baitur Muttaqin RT 02 / RW 01 Dsn. Krajan Jatinom</td></tr>
  <tr><td style="vertical-align: top;"><strong>Agenda</strong></td><td style="vertical-align: top;">:</td><td>Pembacaan Maulid Diba', Yasin Tahlil, & Koordinasi Kasat/MDS</td></tr>
  <tr><td style="vertical-align: top;"><strong>Dresscode</strong></td><td style="vertical-align: top;">:</td><td>Baju Koko Putih / Seragam Ansor / Batik Ansor, Berpeci Hitam.</td></tr>
</table>
<p>Mengingat pentingnya kegiatan tersebut, kehadiran Bapak/Ibu/Saudara/i sangat kami harapkan tepat waktu.</p>
<p>Demikian undangan ini kami sampaikan. Atas perhatian dan kehadirannya, kami ucapkan terima kasih.</p>
<p>Wassalamu'alaikum Warahmatullahi Wabarakatuh</p></textarea>
                </div>
              </div>

              <!-- Tombol Aksi Surat -->
              <div class="flex flex-col sm:flex-row items-center gap-3 pt-3 border-t">
                <button type="button" id="btn-preview-surat" class="w-full sm:flex-1 py-3 bg-ansor hover:bg-ansor-dark text-white rounded-xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg transition">
                  <i class="fa-solid fa-eye text-gold"></i>
                  <span>Pratinjau & Cetak Surat (PDF)</span>
                </button>
                <button type="button" id="btn-simpan-arsip" class="w-full sm:w-auto px-5 py-3 bg-emerald-50 hover:bg-emerald-100 text-ansor-dark border border-emerald-300 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition">
                  <i class="fa-solid fa-floppy-disk"></i>
                  <span>Simpan ke Arsip</span>
                </button>
              </div>

            </form>
          </div>

          <!-- Kolom Kanan: Pengaturan Kop, Penandatangan & Stempel (4 col) -->
          <div class="lg:col-span-4 space-y-5">
            
            <!-- Card Pengaturan Kop Surat -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 space-y-4">
              <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2 border-b pb-2">
                <i class="fa-solid fa-heading text-ansor"></i>
                Pengaturan Kop Surat
              </h4>

              <div class="space-y-3 text-xs">
                <div>
                  <label class="text-[11px] font-medium text-slate-500">Kop Badan Otonom / Lembaga:</label>
                  <select id="setting-kop-lembaga" class="w-full mt-1 px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-lg font-semibold focus:ring-2 focus:ring-ansor">
                    <option value="ansor">Pimpinan Ranting GP Ansor Jatinom</option>
                    <option value="banser">Satkorkel BANSER Jatinom</option>
                    <option value="rijalul">MDS Rijalul Ansor Jatinom</option>
                    <option value="siber">Badan Siber Ansor Jatinom</option>
                  </select>
                </div>

                <div>
                  <label class="text-[11px] font-medium text-slate-500">Alamat Sekretariat pada Kop:</label>
                  <textarea id="setting-alamat-kop" rows="2" class="w-full mt-1 px-2.5 py-1.5 bg-slate-50 border border-slate-300 rounded-lg text-[11px]">Jl. Raya Jatinom, Kec. Kanigoro, Kab. Blitar 66171 | Email: ansor.jatinom@gmail.com</textarea>
                </div>
              </div>
            </div>

            <!-- Card Penandatangan Surat -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 space-y-4">
              <div class="flex items-center justify-between border-b pb-2">
                <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                  <i class="fa-solid fa-signature text-ansor"></i>
                  <span>Penandatangan Surat</span>
                </h4>
                <button type="button" id="btn-sync-pejabat-ttd" class="text-[10.5px] text-ansor font-semibold hover:underline flex items-center gap-1" title="Tarik nama & jabatan otomatis dari Struktur Organisasi">
                  <i class="fa-solid fa-arrows-rotate"></i>
                  <span>Sinkron Struktur</span>
                </button>
              </div>

              <div class="space-y-3 text-xs">
                <div>
                  <div class="flex items-center justify-between mb-1">
                    <label id="label-penandatangan-pihak1" class="text-[11px] font-semibold text-slate-600">Pihak 1 (Kiri - Ketua):</label>
                    <select id="select-pejabat-ttd1" class="text-[10px] bg-white border border-slate-200 rounded px-1.5 py-0.5 text-ansor-dark font-medium focus:ring-1 focus:ring-ansor max-w-[150px] truncate" title="Pilih dari Struktur Organisasi">
                      <option value="">-- Pilih Pejabat --</option>
                    </select>
                  </div>
                  <input type="text" id="setting-ttd1-nama" class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-300 rounded-lg font-semibold" value="MUHAMMAD ZAINAL ARIFIN" placeholder="Nama Lengkap Pejabat">
                  <input type="text" id="setting-ttd1-jabatan" class="w-full mt-1 px-2.5 py-1 bg-slate-50 border border-slate-200 rounded text-[11px] text-slate-600" value="Ketua Pimpinan Ranting" placeholder="Jabatan Resmi">
                  <input type="text" id="setting-ttd1-nia" class="w-full mt-1 px-2.5 py-1 bg-slate-50 border border-slate-200 rounded text-[11px] text-slate-500 font-mono" value="NIA: 11.07.02.001" placeholder="NIA / NIK">
                </div>

                <div class="border-t pt-2">
                  <div class="flex items-center justify-between mb-1">
                    <label id="label-penandatangan-pihak2" class="text-[11px] font-semibold text-slate-600">Pihak 2 (Kanan - Sekretaris):</label>
                    <select id="select-pejabat-ttd2" class="text-[10px] bg-white border border-slate-200 rounded px-1.5 py-0.5 text-ansor-dark font-medium focus:ring-1 focus:ring-ansor max-w-[150px] truncate" title="Pilih dari Struktur Organisasi">
                      <option value="">-- Pilih Pejabat --</option>
                    </select>
                  </div>
                  <input type="text" id="setting-ttd2-nama" class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-300 rounded-lg font-semibold" value="AHMAD NUR SHOLIHIN" placeholder="Nama Lengkap Pejabat">
                  <input type="text" id="setting-ttd2-jabatan" class="w-full mt-1 px-2.5 py-1 bg-slate-50 border border-slate-200 rounded text-[11px] text-slate-600" value="Sekretaris" placeholder="Jabatan Resmi">
                  <input type="text" id="setting-ttd2-nia" class="w-full mt-1 px-2.5 py-1 bg-slate-50 border border-slate-200 rounded text-[11px] text-slate-500 font-mono" value="NIA: 11.07.02.002" placeholder="NIA / NIK">
                </div>

                <div class="pt-2 border-t flex items-center justify-between">
                  <label class="text-xs font-semibold text-slate-700">Tampilkan TTD & Stempel:</label>
                  <input type="checkbox" id="check-tampilkan-stempel" class="w-4 h-4 text-ansor rounded focus:ring-ansor" checked>
                </div>
                <p class="text-[10px] text-slate-400">
                  Stempel dan TTD diambil dari tab <strong class="text-slate-600">Profil Ranting</strong> secara otomatis.
                </p>
              </div>
            </div>

            <!-- Petunjuk Format Nomor Surat Resmi Ansor -->
            <div class="bg-emerald-50/70 rounded-2xl border border-emerald-200 p-4 space-y-2">
              <h5 class="text-xs font-bold text-ansor-dark flex items-center gap-1.5">
                <i class="fa-solid fa-circle-info"></i>
                Aturan Kode PO Persuratan GP Ansor:
              </h5>
              <div class="text-[11px] text-slate-600 space-y-1">
                <p><strong>01</strong>: Surat Internal (ke struktur jajaran/anggota)</p>
                <p><strong>02</strong>: Surat Eksternal (ke instansi pemerintah/luar)</p>
                <p><strong>PR-XII-11-07-02</strong>: Kode Wilayah PW Jatim (XII), PC Blitar (11), PAC Kanigoro (07), PR Jatinom (02).</p>
              </div>
            </div>

          </div>
        </div>

        <!-- Tabel Rekapitulasi Arsip Surat Masuk & Keluar -->
        <div id="section-arsip" class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 space-y-4">
          <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-b pb-4">
            <div>
              <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-box-archive text-ansor"></i>
                <span>Buku Registrasi & Arsip Persuratan</span>
              </h3>
              <p class="text-xs text-slate-500">Daftar rekapitulasi surat keluar dan surat masuk Ranting Jatinom</p>
            </div>
            
            <div class="flex items-center gap-2 w-full sm:w-auto">
              <select id="filter-tipe-arsip" class="px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-lg text-xs font-medium">
                <option value="semua">Semua Tipe (Masuk & Keluar)</option>
                <option value="Keluar">Hanya Surat Keluar</option>
                <option value="Masuk">Hanya Surat Masuk</option>
              </select>
              <button id="btn-tambah-arsip-manual" class="px-3 py-1.5 bg-ansor hover:bg-ansor-dark text-white rounded-lg text-xs font-bold flex items-center gap-1.5 transition">
                <i class="fa-solid fa-plus"></i>
                <span>Catat Surat Masuk</span>
              </button>
            </div>
          </div>

          <!-- Tabel Arsip -->
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
              <thead class="bg-slate-50 text-slate-600 uppercase tracking-wider text-[11px] border-b">
                <tr>
                  <th class="py-3 px-3">No</th>
                  <th class="py-3 px-3">Nomor Surat</th>
                  <th class="py-3 px-3">Jenis / Sifat</th>
                  <th class="py-3 px-3">Tgl Surat</th>
                  <th class="py-3 px-3">Perihal & Tujuan</th>
                  <th class="py-3 px-3">Tipe</th>
                  <th class="py-3 px-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="tbody-arsip-surat" class="divide-y divide-slate-100">
                <!-- Injected via JavaScript -->
              </tbody>
            </table>
          </div>
        </div>

      </section>

      <!-- ==================== 3. TAB: E-KADER ==================== -->
      <section id="tab-kader" class="tab-pane hidden fade-in-tab space-y-6">
        
        <!-- Statistik Kader Ringkasan -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-ansor flex items-center justify-center text-xl shrink-0">
              <i class="fa-solid fa-users"></i>
            </div>
            <div>
              <span class="text-xs text-slate-500 font-medium">Total Anggota</span>
              <h3 id="stat-total-kader" class="text-2xl font-black text-slate-800">0</h3>
            </div>
          </div>

          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-ansor-dark flex items-center justify-center text-xl shrink-0">
              <i class="fa-solid fa-star"></i>
            </div>
            <div>
              <span class="text-xs text-slate-500 font-medium">GP Ansor</span>
              <h3 id="stat-total-ansor" class="text-2xl font-black text-emerald-800">0</h3>
            </div>
          </div>

          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-red-100 text-red-700 flex items-center justify-center text-xl shrink-0">
              <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
              <span class="text-xs text-slate-500 font-medium">Satkorkel BANSER</span>
              <h3 id="stat-total-banser" class="text-2xl font-black text-red-700">0</h3>
            </div>
          </div>

          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-xl shrink-0">
              <i class="fa-solid fa-book-quran"></i>
            </div>
            <div>
              <span class="text-xs text-slate-500 font-medium">MDS Rijalul Ansor</span>
              <h3 id="stat-total-rijalul" class="text-2xl font-black text-blue-800">0</h3>
            </div>
          </div>
        </div>

        <!-- Form Input Kader Baru (Collapsible) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
          <div class="p-5 border-b flex items-center justify-between cursor-pointer select-none bg-slate-50/50" id="btn-toggle-form-kader">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fa-solid fa-user-plus text-ansor"></i>
              <span>Formulir Pendataan Anggota Baru / Registrasi Ulang</span>
            </h3>
            <span class="text-xs text-ansor font-semibold flex items-center gap-1">
              <span id="text-toggle-kader">Tutup Form</span>
              <i id="icon-toggle-kader" class="fa-solid fa-chevron-up"></i>
            </span>
          </div>

          <div id="container-form-kader" class="p-6">
            <form id="form-kader" class="space-y-4 text-xs">
              <input type="hidden" id="kader-id" value="">

              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block font-medium text-slate-700 mb-1">Nama Lengkap *</label>
                  <input type="text" id="kader-nama" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white font-medium" placeholder="Nama lengkap sesuai KTP" required>
                </div>
                <div>
                  <label class="block font-medium text-slate-700 mb-1">NIK (Nomor Induk Kependudukan)</label>
                  <input type="text" id="kader-nik" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white font-mono" placeholder="16 digit NIK">
                </div>
                <div>
                  <label class="block font-medium text-slate-700 mb-1">NIA (Nomor Induk Anggota)</label>
                  <input type="text" id="kader-nia" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white font-mono" placeholder="Contoh: 11.07.02.001">
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block font-medium text-slate-700 mb-1">Tempat Lahir</label>
                  <input type="text" id="kader-tempat-lahir" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Contoh: Blitar">
                </div>
                <div>
                  <label class="block font-medium text-slate-700 mb-1">Tanggal Lahir</label>
                  <input type="date" id="kader-tgl-lahir" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white">
                </div>
                <div>
                  <label class="block font-medium text-slate-700 mb-1">No. WhatsApp / HP Aktif *</label>
                  <input type="text" id="kader-wa" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="08xxxxxxxxxx" required>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block font-medium text-slate-700 mb-1">Alamat Domisili (RT/RW / Dusun) *</label>
                  <input type="text" id="kader-alamat" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Contoh: RT 02 / RW 01 Dsn. Jatinom Krajan" required>
                </div>
                <div>
                  <label class="block font-medium text-slate-700 mb-1">Email (Opsional)</label>
                  <input type="email" id="kader-email" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="email@contoh.com">
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block font-medium text-slate-700 mb-1">Pekerjaan / Profesi:</label>
                  <select id="kader-pekerjaan" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white">
                    <option value="Pelajar/Mahasiswa">Pelajar/Mahasiswa</option>
                    <option value="PNS/ASN">PNS/ASN</option>
                    <option value="TNI/Polri">TNI/Polri</option>
                    <option value="Petani/Pekebun">Petani/Pekebun</option>
                    <option value="Pedagang/Wirausaha">Pedagang/Wirausaha</option>
                    <option value="Buruh/Pekerja">Buruh/Pekerja</option>
                    <option value="Karyawan Swasta">Karyawan Swasta</option>
                    <option value="Guru/Tenaga Pendidik">Guru/Tenaga Pendidik</option>
                    <option value="Tenaga Kesehatan">Tenaga Kesehatan</option>
                    <option value="Lainnya" selected>Lainnya</option>
                  </select>
                </div>
                <div>
                  <label class="block font-medium text-slate-700 mb-1 flex items-center justify-between">
                    <span>Jenjang Pengkaderan Khusus / Kursus:</span>
                    <span class="text-[10px] text-slate-400 font-normal">Dapat pilih &gt; 1</span>
                  </label>
                  <div class="p-2 bg-slate-50 border border-slate-300 rounded-lg max-h-36 overflow-y-auto grid grid-cols-2 sm:grid-cols-3 gap-1.5 text-xs" id="container-kaderisasi-khusus-checkboxes">
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi-khusus" value="Provost" class="rounded text-red-600 focus:ring-red-500">
                      <span>Provost</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi-khusus" value="Protokoler" class="rounded text-red-600 focus:ring-red-500">
                      <span>Protokoler</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi-khusus" value="Bagana" class="rounded text-red-600 focus:ring-red-500">
                      <span>Bagana</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi-khusus" value="Balantas" class="rounded text-red-600 focus:ring-red-500">
                      <span>Balantas</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi-khusus" value="Basada" class="rounded text-red-600 focus:ring-red-500">
                      <span>Basada</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi-khusus" value="Balakar" class="rounded text-red-600 focus:ring-red-500">
                      <span>Balakar</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi-khusus" value="Baritim" class="rounded text-red-600 focus:ring-red-500">
                      <span>Baritim</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi-khusus" value="Suspelat 1" class="rounded text-red-600 focus:ring-red-500">
                      <span>Suspelat 1</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi-khusus" value="Suspelat 2" class="rounded text-red-600 focus:ring-red-500">
                      <span>Suspelat 2</span>
                    </label>
                  </div>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block font-medium text-slate-700 mb-1">Badan Otonom / Lembaga Diikuti:</label>
                  <div class="space-y-1.5 pt-1">
                    <label class="inline-flex items-center gap-2 mr-3">
                      <input type="checkbox" name="kader-lembaga" value="Ansor" class="rounded text-ansor focus:ring-ansor" checked>
                      <span>Ansor</span>
                    </label>
                    <label class="inline-flex items-center gap-2 mr-3">
                      <input type="checkbox" name="kader-lembaga" value="Banser" class="rounded text-red-600 focus:ring-red-600">
                      <span>Banser</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                      <input type="checkbox" name="kader-lembaga" value="Rijalul Ansor" class="rounded text-blue-600 focus:ring-blue-600">
                      <span>Rijalul Ansor</span>
                    </label>
                  </div>
                </div>

                <div>
                  <label class="block font-medium text-slate-700 mb-1 flex items-center justify-between">
                    <span>Jenjang Kaderisasi Formal:</span>
                    <span class="text-[10px] text-slate-400 font-normal">Dapat pilih &gt; 1</span>
                  </label>
                  <div class="p-2 bg-slate-50 border border-slate-300 rounded-lg max-h-36 overflow-y-auto grid grid-cols-2 sm:grid-cols-3 gap-1.5 text-xs" id="container-kaderisasi-formal-checkboxes">
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi" value="PKD" class="rounded text-ansor focus:ring-ansor">
                      <span>PKD</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi" value="PKL" class="rounded text-ansor focus:ring-ansor">
                      <span>PKL</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-ansor cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi" value="PKN" class="rounded text-ansor focus:ring-ansor">
                      <span>PKN</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-red-700 cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi" value="DIKLATSAR" class="rounded text-red-600 focus:ring-red-500">
                      <span>DIKLATSAR</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-red-700 cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi" value="SUSBALAN" class="rounded text-red-600 focus:ring-red-500">
                      <span>SUSBALAN</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-red-700 cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi" value="SUSBANPIM" class="rounded text-red-600 focus:ring-red-500">
                      <span>SUSBANPIM</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-blue-700 cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi" value="Dirosah Ula" class="rounded text-blue-600 focus:ring-blue-500">
                      <span>Dirosah Ula (MDS RA)</span>
                    </label>
                    <label class="flex items-center gap-1.5 hover:text-blue-700 cursor-pointer">
                      <input type="checkbox" name="kader-kaderisasi" value="Dirosah Wustho" class="rounded text-blue-600 focus:ring-blue-500">
                      <span>Dirosah Wustho (MDS RA)</span>
                    </label>
                  </div>
                </div>

                <div>
                  <label class="block font-medium text-slate-700 mb-1">Jabatan / Amanah Organisasi:</label>
                  <select id="kader-jabatan" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white text-xs font-semibold">
                    <option value="Anggota" selected>Anggota</option>
                    <optgroup label="Pimpinan Ranting GP Ansor">
                      <option value="Ketua PR GP Ansor">Ketua PR GP Ansor</option>
                      <option value="Wakil Ketua GP Ansor">Wakil Ketua GP Ansor</option>
                      <option value="Sekretaris PR GP Ansor">Sekretaris PR GP Ansor</option>
                      <option value="Wakil Sekretaris GP Ansor">Wakil Sekretaris GP Ansor</option>
                      <option value="Bendahara PR GP Ansor">Bendahara PR GP Ansor</option>
                      <option value="Wakil Bendahara GP Ansor">Wakil Bendahara GP Ansor</option>
                    </optgroup>
                    <optgroup label="Satkorkel BANSER Jatinom">
                      <option value="Kasatkorkel BANSER">Kasatkorkel BANSER</option>
                      <option value="Wakasatkorkel BANSER">Wakasatkorkel BANSER</option>
                      <option value="Kasetma BANSER">Kasetma BANSER</option>
                      <option value="Komandan Unit Provos">Komandan Unit Provos</option>
                      <option value="Komandan Unit Dalmas">Komandan Unit Dalmas</option>
                      <option value="Komandan Unit Balantas">Komandan Unit Balantas</option>
                      <option value="Komandan Unit Bagana">Komandan Unit Bagana</option>
                      <option value="Komandan Unit Basada">Komandan Unit Basada</option>
                      <option value="Komandan Regu (Danru)">Komandan Regu (Danru)</option>
                      <option value="Anggota Satkorkel BANSER">Anggota Satkorkel BANSER</option>
                    </optgroup>
                    <optgroup label="MDS Rijalul Ansor">
                      <option value="Ketua MDS Rijalul Ansor">Ketua MDS Rijalul Ansor</option>
                      <option value="Wakil Ketua MDS Rijalul Ansor">Wakil Ketua MDS Rijalul Ansor</option>
                      <option value="Sekretaris MDS Rijalul Ansor">Sekretaris MDS Rijalul Ansor</option>
                      <option value="Bendahara MDS Rijalul Ansor">Bendahara MDS Rijalul Ansor</option>
                      <option value="Koordinator Amaliyah & Sholawat">Koordinator Amaliyah & Sholawat</option>
                    </optgroup>
                    <optgroup label="Biro & Badan Otonom">
                      <option value="Ketua Badan Siber Ansor">Ketua Badan Siber Ansor</option>
                      <option value="Koordinator Biro Pengkaderan (PKD)">Koordinator Biro Pengkaderan (PKD)</option>
                      <option value="Pengurus Lainnya">Pengurus Lainnya</option>
                    </optgroup>
                  </select>
                </div>
              </div>

              <div class="flex justify-end gap-2 pt-2 border-t">
                <button type="button" id="btn-reset-form-kader" class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg font-bold hover:bg-slate-50 transition">
                  Reset
                </button>
                <button type="submit" class="px-5 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-lg font-bold flex items-center gap-2 shadow transition">
                  <i class="fa-solid fa-floppy-disk text-gold"></i>
                  <span>Simpan Data Anggota</span>
                </button>
              </div>

            </form>
          </div>
        </div>

        <!-- Tabel Basis Data Anggota & Filter -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 space-y-4">
          <div class="flex flex-col md:flex-row items-center justify-between gap-3">
            <div>
              <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-address-book text-ansor"></i>
                <span>Basis Data Keanggotaan Ranting Jatinom</span>
              </h3>
              <p class="text-xs text-slate-500">Pencarian, filtering multi-banom, dan ekspor data</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
              <button id="btn-export-kader-csv" class="px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold flex items-center gap-1.5 shadow transition">
                <i class="fa-solid fa-file-excel text-gold"></i>
                <span>Ekspor ke CSV / Excel</span>
              </button>
            </div>
          </div>

          <!-- Toolbar Search & Filter Lembaga -->
          <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-2">
            <div class="sm:col-span-4 relative">
              <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
                <i class="fa-solid fa-magnifying-glass"></i>
              </span>
              <input type="text" id="search-kader" class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Cari nama, NIK, atau NIA...">
            </div>

            <div class="sm:col-span-4">
              <select id="filter-kader-lembaga" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs font-medium focus:ring-2 focus:ring-ansor focus:bg-white">
                <option value="semua">Semua Lembaga / Banom</option>
                <option value="Ansor">Hanya GP Ansor</option>
                <option value="Banser">Hanya BANSER</option>
                <option value="Rijalul Ansor">Hanya MDS Rijalul Ansor</option>
              </select>
            </div>

            <div class="sm:col-span-4">
              <select id="filter-kader-kaderisasi" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs font-medium focus:ring-2 focus:ring-ansor focus:bg-white">
                <option value="semua">Semua Status Kaderisasi</option>
                <option value="PKD">PKD (Ansor)</option>
                <option value="DIKLATSAR">DIKLATSAR (Banser)</option>
                <option value="SUSBALAN">SUSBALAN (Banser Lanjutan)</option>
                <option value="Dirosah Ula">Dirosah Ula (MDS Rijalul Ansor)</option>
                <option value="Dirosah Wustho">Dirosah Wustho (MDS Rijalul Ansor)</option>
                <option value="Belum Kaderisasi">Belum Kaderisasi</option>
              </select>
            </div>
          </div>

          <!-- Tabel Kader -->
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
              <thead class="bg-slate-50 text-slate-600 uppercase tracking-wider text-[11px] border-b">
                <tr>
                  <th class="py-3 px-3">No</th>
                  <th class="py-3 px-3">Nama & NIA</th>
                  <th class="py-3 px-3">Badan Otonom</th>
                  <th class="py-3 px-3">Kaderisasi</th>
                  <th class="py-3 px-3">Alamat</th>
                  <th class="py-3 px-3">No. WhatsApp</th>
                  <th class="py-3 px-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="tbody-kader" class="divide-y divide-slate-100">
                <!-- Injected via JavaScript -->
              </tbody>
            </table>
          </div>
        </div>

      </section>

      <!-- ==================== 4. TAB: AGENDA ==================== -->
      <section id="tab-agenda" class="tab-pane hidden fade-in-tab space-y-6">
        
        <!-- Banner Kalender Kegiatan -->
        <div class="bg-gradient-to-r from-emerald-800 to-ansor text-white rounded-2xl shadow-md p-6 flex flex-col md:flex-row items-center justify-between gap-4">
          <div>
            <span class="text-xs bg-gold text-slate-900 px-2 py-0.5 rounded font-bold uppercase tracking-wider">MDS Rijalul Ansor & Banser</span>
            <h2 class="text-xl font-bold mt-1.5">KALENDER AGENDA & RUTINAN JATINOM</h2>
            <p class="text-xs sm:text-sm text-emerald-100 mt-0.5">
              Jadwal rutin Selapanan, Diba'an, Yasin-Tahlil, apel Banser, dan pertemuan ranting
            </p>
          </div>
          <button id="btn-tambah-agenda-baru" class="px-4 py-2.5 bg-gold hover:bg-amber-400 text-slate-900 rounded-xl font-bold text-xs flex items-center gap-2 shadow transition shrink-0">
            <i class="fa-solid fa-calendar-plus"></i>
            <span>Tambah Jadwal Agenda</span>
          </button>
        </div>

        <!-- Form Tambah Agenda (Collapsible) -->
        <div id="container-form-agenda" class="hidden bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 space-y-4">
          <div class="flex items-center justify-between border-b pb-3">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fa-solid fa-calendar-plus text-ansor"></i>
              <span id="form-agenda-title">Formulir Tambah Agenda Ranting Baru</span>
            </h3>
            <button id="btn-tutup-form-agenda" class="text-slate-400 hover:text-slate-600">
              <i class="fa-solid fa-xmark text-sm"></i>
            </button>
          </div>

          <form id="form-agenda" class="space-y-3.5 text-xs">
            <input type="hidden" id="agenda-id" value="">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
              <div class="md:col-span-2">
                <label class="block font-medium text-slate-700 mb-1">Judul / Nama Agenda Kegiatan *</label>
                <input type="text" id="agenda-judul" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white font-semibold" placeholder="Contoh: Rutinan Selapanan Malam Ahad Pon..." required>
              </div>
              <div>
                <label class="block font-medium text-slate-700 mb-1">Kategori Agenda</label>
                <select id="agenda-kategori" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white font-medium">
                  <option value="Rijalul Ansor">MDS Rijalul Ansor (Rutinan)</option>
                  <option value="Banser">Satkorkel BANSER (PAM / Apel)</option>
                  <option value="Ansor">Pimpinan Ranting Ansor (Pleno/Rapat)</option>
                  <option value="Umum">Kegiatan Umum NU / Desa</option>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
              <div>
                <label class="block font-medium text-slate-700 mb-1">Tanggal Pelaksanaan *</label>
                <input type="date" id="agenda-tanggal" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" required>
              </div>
              <div>
                <label class="block font-medium text-slate-700 mb-1">Waktu / Jam Pelaksanaan</label>
                <input type="text" id="agenda-waktu" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Contoh: 19.30 WIB (Ba'da Isya)" required>
              </div>
              <div>
                <label class="block font-medium text-slate-700 mb-1">Tuan Rumah / Shohibul Bait</label>
                <input type="text" id="agenda-tuan-rumah" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Contoh: Sahabat Subhan Mubarok">
              </div>
            </div>

            <div>
              <label class="block font-medium text-slate-700 mb-1">Tempat / Lokasi *</label>
              <input type="text" id="agenda-tempat" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Contoh: Musholla Baitur Muttaqin RT 02 / RW 01 Dsn. Krajan" required>
            </div>

            <div>
              <label class="block font-medium text-slate-700 mb-1">Keterangan / Rincian Acara</label>
              <textarea id="agenda-keterangan" rows="3" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Catatan pakaian/seragam, amaliyah yang dibaca, susunan acara..."></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
              <button type="button" id="btn-batal-agenda" class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg font-bold hover:bg-slate-50 transition">
                Batal
              </button>
              <button type="submit" class="px-5 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-lg font-bold flex items-center gap-2 shadow transition">
                <i class="fa-solid fa-floppy-disk text-gold"></i>
                <span>Simpan Agenda</span>
              </button>
            </div>
          </form>
        </div>

        <!-- Filter & Search Agenda -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-4 flex flex-col sm:flex-row items-center justify-between gap-3">
          <div class="flex items-center gap-1.5 overflow-x-auto w-full sm:w-auto scrollbar-none">
            <span class="text-xs font-bold text-slate-500 mr-1 shrink-0">Kategori:</span>
            <button data-cat="semua" class="btn-filter-agenda active px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-ansor-dark border border-emerald-200">Semua</button>
            <button data-cat="Rijalul Ansor" class="btn-filter-agenda px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">MDS Rijalul Ansor</button>
            <button data-cat="Banser" class="btn-filter-agenda px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">Banser</button>
            <button data-cat="Ansor" class="btn-filter-agenda px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">Ansor</button>
          </div>

          <div class="w-full sm:w-64 relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
              <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <input type="text" id="search-agenda" class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-ansor focus:bg-white" placeholder="Cari agenda...">
          </div>
        </div>

        <!-- Grid Kartu Agenda -->
        <div id="container-agenda-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
          <!-- Injected via JavaScript -->
        </div>

      </section>

      <!-- ==================== 4.5. TAB: KEUANGAN RANTING (PEMBUKUAN KAS) ==================== -->
      <section id="tab-keuangan" class="tab-pane hidden fade-in-tab space-y-6">

        <!-- Banner Keuangan Ranting -->
        <div class="bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-900 text-white rounded-2xl shadow-md p-6 sm:p-7 flex flex-col md:flex-row items-center justify-between gap-5 relative overflow-hidden">
          <div class="relative z-10 space-y-1.5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold/20 border border-gold/40 text-gold text-xs font-black uppercase tracking-wider">
              <i class="fa-solid fa-vault"></i> Kas & Perbendaharaan Ranting
            </div>
            <h2 class="text-xl sm:text-2xl font-black tracking-tight">PEMBUKUAN KEUANGAN KAS GP ANSOR JATINOM</h2>
            <p class="text-xs sm:text-sm text-emerald-100 max-w-2xl leading-relaxed">
              Pencatatan kas masuk dan keluar yang transparan, akuntabel, dan amanah. Terhubung dengan kas GP Ansor, Satkorkel Banser, dan MDS Rijalul Ansor.
            </p>
          </div>
          <button id="btn-buka-form-transaksi" class="px-5 py-3 bg-gold hover:bg-amber-400 text-slate-900 rounded-xl font-bold text-xs flex items-center gap-2 shadow-lg transition shrink-0 relative z-10">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Catat Transaksi Kas</span>
          </button>
        </div>

        <!-- 3 Kartu Ringkasan Finansial -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-ansor flex items-center justify-center text-xl shrink-0">
              <i class="fa-solid fa-arrow-down-long"></i>
            </div>
            <div>
              <span class="text-xs text-slate-500 font-medium">Total Pemasukan Kas</span>
              <h3 id="stat-total-pemasukan" class="text-xl sm:text-2xl font-black text-emerald-700">Rp 0</h3>
              <span class="text-[10px] text-emerald-600 font-semibold"><i class="fa-solid fa-circle-check mr-1"></i>Iuran, Infaq & Donatur</span>
            </div>
          </div>

          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-red-100 text-red-600 flex items-center justify-center text-xl shrink-0">
              <i class="fa-solid fa-arrow-up-long"></i>
            </div>
            <div>
              <span class="text-xs text-slate-500 font-medium">Total Pengeluaran Kas</span>
              <h3 id="stat-total-pengeluaran" class="text-xl sm:text-2xl font-black text-red-600">Rp 0</h3>
              <span class="text-[10px] text-red-500 font-semibold"><i class="fa-solid fa-receipt mr-1"></i>Operasional & Logistik</span>
            </div>
          </div>

          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl shrink-0">
              <i class="fa-solid fa-scale-balanced"></i>
            </div>
            <div>
              <span class="text-xs text-slate-500 font-medium">Saldo Kas Aktif</span>
              <h3 id="stat-saldo-kas" class="text-xl sm:text-2xl font-black text-slate-900">Rp 0</h3>
              <span class="text-[10px] text-slate-500 font-semibold"><i class="fa-solid fa-clock-rotate-left mr-1"></i>Realtime Buku Kas</span>
            </div>
          </div>
        </div>

        <!-- Form Tambah/Edit Transaksi (Collapsible) -->
        <div id="container-form-transaksi" class="hidden bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 space-y-4">
          <div class="flex items-center justify-between border-b pb-3">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fa-solid fa-file-invoice-dollar text-ansor"></i>
              <span id="form-transaksi-title">Pencatatan Transaksi Kas Baru</span>
            </h3>
            <button id="btn-tutup-form-transaksi" class="text-slate-400 hover:text-slate-600">
              <i class="fa-solid fa-xmark text-sm"></i>
            </button>
          </div>

          <form id="form-transaksi" class="space-y-4 text-xs">
            <input type="hidden" id="transaksi-id" value="">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block font-medium text-slate-700 mb-1">Tanggal Transaksi *</label>
                <input type="date" id="transaksi-tanggal" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" required>
              </div>

              <div>
                <label class="block font-medium text-slate-700 mb-1">Jenis Transaksi *</label>
                <select id="transaksi-jenis" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white font-semibold">
                  <option value="pemasukan" class="text-emerald-700 font-bold">Pemasukan (Kas Masuk)</option>
                  <option value="pengeluaran" class="text-red-700 font-bold">Pengeluaran (Kas Keluar)</option>
                </select>
              </div>

              <div>
                <label class="block font-medium text-slate-700 mb-1">Nominal (Rp) *</label>
                <input type="number" id="transaksi-jumlah" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white font-mono font-bold text-sm" placeholder="Contoh: 250000" min="1" required>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block font-medium text-slate-700 mb-1">Kategori / Pos Anggaran *</label>
                <select id="transaksi-kategori" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white">
                  <option value="Infaq Rutinan">Infaq Rutinan / Selapanan</option>
                  <option value="Iuran Anggota">Iuran Anggota Ranting</option>
                  <option value="Donatur">Donatur / Simpatisan</option>
                  <option value="Kas Ansor">Kas GP Ansor</option>
                  <option value="Kas Banser">Kas Satkorkel Banser</option>
                  <option value="Kas MDS">Kas MDS Rijalul Ansor</option>
                  <option value="Operasional">Operasional Sekretariat / ATK</option>
                  <option value="Konsumsi & Giat">Konsumsi & Giat Lapangan</option>
                  <option value="Logistik Banser">Logistik Pengamanan Banser</option>
                  <option value="Bisyarah / Transport">Bisyarah / Transport Dai</option>
                  <option value="Lainnya">Lain-lain</option>
                </select>
              </div>

              <div>
                <label class="block font-medium text-slate-700 mb-1">Penanggung Jawab / Pencatat *</label>
                <input type="text" id="transaksi-pj" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Contoh: Abdul Wahid (Bendahara)" value="Abdul Wahid (Bendahara)" required>
              </div>
            </div>

            <div>
              <label class="block font-medium text-slate-700 mb-1">Uraian / Keterangan Transaksi *</label>
              <textarea id="transaksi-keterangan" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Rincian peruntukan kas atau sumber pemasukan..." required></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
              <div>
                <label class="block font-medium text-slate-700 mb-1">
                  <i class="fa-solid fa-receipt text-ansor mr-1"></i> Upload Bukti Nota / Struk (Opsional):
                </label>
                <input type="file" id="transaksi-bukti-nota" accept="image/*" class="w-full text-[11px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-ansor file:font-bold hover:file:bg-emerald-100 cursor-pointer">
                <input type="hidden" id="transaksi-bukti-nota-data" value="">
              </div>
              <div id="transaksi-nota-preview-box" class="hidden flex items-center gap-3 p-2 bg-slate-50 rounded-xl border border-slate-200">
                <img id="transaksi-nota-preview-img" src="" alt="Preview Nota" class="w-14 h-14 object-cover rounded-lg border border-slate-300">
                <div class="flex-1 min-w-0">
                  <p class="text-[11px] font-bold text-slate-700">Foto Nota Terlampir</p>
                  <button type="button" id="btn-hapus-preview-nota" class="text-[10px] text-red-600 font-bold hover:underline mt-0.5">Hapus Lampiran</button>
                </div>
              </div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
              <span id="transaksi-role-warning" class="text-[11px] text-amber-700 font-semibold hidden">
                <i class="fa-solid fa-triangle-exclamation mr-1"></i>Hanya Bendahara dan Super Admin yang berhak menyimpan data kas.
              </span>
              <div class="flex items-center gap-2 ml-auto">
                <button type="button" id="btn-batal-transaksi" class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg font-bold hover:bg-slate-50 transition">Batal</button>
                <button type="submit" id="btn-submit-transaksi" class="px-6 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-lg font-bold flex items-center gap-2 shadow transition">
                  <i class="fa-solid fa-floppy-disk text-gold"></i>
                  <span>Simpan Transaksi Kas</span>
                </button>
              </div>
            </div>
          </form>
        </div>

        <!-- Tabel Pembukuan Kas Lengkap -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 space-y-4">
          <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-b pb-3">
            <div>
              <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-book text-ansor"></i>
                <span>Buku Catatan Kas Ranting Jatinom</span>
              </h3>
              <p class="text-xs text-slate-500">Seluruh riwayat arus kas masuk dan kas keluar organisasi</p>
            </div>

            <!-- Filter Jenis Kas & Pencarian -->
            <div class="flex items-center gap-2 w-full sm:w-auto">
              <select id="filter-jenis-kas" class="px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-lg text-xs font-semibold focus:ring-ansor">
                <option value="semua">Semua Transaksi</option>
                <option value="pemasukan">Hanya Pemasukan</option>
                <option value="pengeluaran">Hanya Pengeluaran</option>
              </select>

              <div class="relative w-full sm:w-48">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
                  <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" id="search-keuangan" class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-ansor focus:bg-white" placeholder="Cari transaksi...">
              </div>
            </div>
          </div>

          <!-- Tabel Responsif -->
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
              <thead class="bg-slate-50 text-slate-600 uppercase tracking-wider text-[11px] border-b">
                <tr>
                  <th class="py-3 px-3 w-10">No</th>
                  <th class="py-3 px-3">Tanggal</th>
                  <th class="py-3 px-3">Kategori</th>
                  <th class="py-3 px-3">Uraian / Keterangan</th>
                  <th class="py-3 px-3">PJ / Pencatat</th>
                  <th class="py-3 px-3 text-right">Pemasukan (Rp)</th>
                  <th class="py-3 px-3 text-right">Pengeluaran (Rp)</th>
                  <th class="py-3 px-3 text-right">Saldo Kas (Rp)</th>
                  <th class="py-3 px-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="tbody-keuangan" class="divide-y divide-slate-100">
                <!-- Injected via JS -->
              </tbody>
            </table>
          </div>
        </div>

      </section>

      <!-- ==================== 4.6. TAB: LAPORAN PERTANGGUNG JAWABAN (LPJ KERTAS F4) ==================== -->
      <section id="tab-lpj" class="tab-pane hidden fade-in-tab space-y-6">

        <!-- Banner LPJ Ranting -->
        <div id="lpj-banner-header" class="bg-gradient-to-r from-emerald-950 via-emerald-800 to-teal-900 text-white rounded-2xl shadow-md p-6 sm:p-7 flex flex-col md:flex-row items-center justify-between gap-5 relative overflow-hidden">
          <div class="relative z-10 space-y-1.5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold/20 border border-gold/40 text-gold text-xs font-black uppercase tracking-wider">
              <i class="fa-solid fa-file-invoice"></i>
              <span>Dokumen Pertanggungjawaban Resmi Ranting</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black tracking-tight text-white flex items-center gap-2">
              Laporan Pertanggung Jawaban (LPJ) F4
            </h2>
            <p class="text-xs sm:text-sm text-emerald-100/90 max-w-2xl leading-relaxed">
              Rekapitulasi terpadu seluruh roda organisasi: Struktur Organisasi & Pengurus, Basis Data Anggota, Rekapitulasi Kegiatan & Agenda, serta Pembukuan Kas Keuangan dalam satu dokumen cetak standar <strong>Kertas F4 / Folio (215 &times; 330 mm)</strong>.
            </p>
          </div>
          <div class="relative z-10 flex flex-wrap items-center gap-2 shrink-0">
            <span class="px-3 py-1.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 text-xs font-bold text-white flex items-center gap-2 shadow-xs">
              <i class="fa-solid fa-scroll text-gold"></i>
              <span>Ukuran: F4 / Folio (215&times;330 mm)</span>
            </span>
          </div>
        </div>

        <!-- Filter & Konfigurasi Parameter Dokumen LPJ -->
        <div id="lpj-filter-card" class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 sm:p-6 space-y-5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fa-solid fa-sliders text-ansor"></i>
              <span>Pengaturan Periode & Data Pengesahan LPJ</span>
            </h3>
            <span class="text-xs text-slate-500">Sesuaikan rentang tanggal dan nama pejabat penandatangan sebelum mencetak</span>
          </div>

          <form id="form-filter-lpj" class="space-y-4 text-xs">
            <!-- Baris 1: Filter Periode & Tanggal -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
              <div>
                <label class="block font-semibold text-slate-700 mb-1">Pilihan Cepat Periode:</label>
                <select id="lpj-filter-preset" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-medium focus:ring-2 focus:ring-ansor focus:bg-white">
                  <option value="semua" selected>Semua Data Terdata</option>
                  <option value="bulan_ini">Bulan Ini</option>
                  <option value="triwulan">Triwulan Berjalan</option>
                  <option value="semester">Semester Berjalan</option>
                  <option value="tahun_2026">Tahun Khidmat 2026</option>
                  <option value="custom">Kustom Rentang Tanggal</option>
                </select>
              </div>

              <div>
                <label class="block font-semibold text-slate-700 mb-1">Tanggal Mulai:</label>
                <input type="date" id="lpj-filter-start" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white">
              </div>

              <div>
                <label class="block font-semibold text-slate-700 mb-1">Tanggal Selesai:</label>
                <input type="date" id="lpj-filter-end" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white">
              </div>

              <div>
                <label class="block font-semibold text-slate-700 mb-1">Label Masa Khidmat / Periode:</label>
                <input type="text" id="lpj-filter-label" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-semibold focus:ring-2 focus:ring-ansor focus:bg-white" value="Masa Khidmat 2024 - 2026" placeholder="Contoh: Masa Khidmat 2024 - 2026">
              </div>
            </div>

            <!-- Baris 2: Pejabat & Legalitas Dokumen -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 pt-2 border-t border-slate-100">
              <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Ketua / Pimpinan:</label>
                <input type="text" id="lpj-nama-pimpinan" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-semibold focus:ring-2 focus:ring-ansor focus:bg-white" value="Muhammad Zainal Arifin">
              </div>

              <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Sekretaris:</label>
                <input type="text" id="lpj-nama-sekretaris" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-semibold focus:ring-2 focus:ring-ansor focus:bg-white" value="Ahmad Nur Sholihin">
              </div>

              <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Bendahara:</label>
                <input type="text" id="lpj-nama-bendahara" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-semibold focus:ring-2 focus:ring-ansor focus:bg-white" value="Abdul Wahid">
              </div>

              <div>
                <label class="block font-semibold text-slate-700 mb-1">Tempat & Tanggal Penetapan:</label>
                <input type="text" id="lpj-penetapan-tgl" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" value="Jatinom, 09 November 2026">
              </div>

              <div>
                <label class="block font-semibold text-slate-700 mb-1">Lembaga Pihak Terkait (Mengetahui):</label>
                <input type="text" id="lpj-mengetahui-org" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" value="PIMPINAN ANAK CABANG GP ANSOR KANIGORO">
              </div>

              <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Pihak Mengetahui (Ketua PAC):</label>
                <input type="text" id="lpj-mengetahui-nama" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" value="Sahabat Ahmad Fauzi, S.Pd.I">
              </div>
            </div>

            <!-- Baris 3: Teks Redaksi Khusus (Collapsible) -->
            <div class="pt-2 border-t border-slate-100">
              <button type="button" id="btn-toggle-redaksi-lpj" class="text-xs font-bold text-ansor hover:underline flex items-center gap-1.5 py-1">
                <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                <span id="label-toggle-redaksi">Kustomisasi Redaksi Pendahuluan & Penutup (Klik untuk Membuka)</span>
              </button>

              <div id="box-kustom-redaksi-lpj" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4 mt-3 p-4 bg-slate-50 rounded-xl border border-slate-200">
                <div>
                  <label class="block font-bold text-slate-700 mb-1">Teks Redaksi BAB I (Pendahuluan):</label>
                  <textarea id="lpj-text-bab1" rows="5" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs leading-relaxed" placeholder="Biarkan kosong untuk menggunakan teks pendahuluan baku"></textarea>
                  <span class="text-[10.5px] text-slate-500">Kosongkan untuk menggunakan narasi pengantar standar AD/ART Ansor.</span>
                </div>
                <div>
                  <label class="block font-bold text-slate-700 mb-1">Teks Redaksi BAB V (Penutup):</label>
                  <textarea id="lpj-text-bab5" rows="5" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs leading-relaxed" placeholder="Biarkan kosong untuk menggunakan teks penutup baku"></textarea>
                  <span class="text-[10.5px] text-slate-500">Kosongkan untuk menggunakan narasi penutup dan ucapan terima kasih standar.</span>
                </div>
              </div>
            </div>

            <!-- Baris 4: Tombol Aksi Kontrol -->
            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
              <div class="flex items-center gap-2 text-xs text-slate-600">
                <i class="fa-solid fa-circle-info text-ansor"></i>
                <span>Format cetak otomatis disesuaikan ke standar kertas <strong>Folio / F4 (215 &times; 330 mm)</strong></span>
              </div>

              <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" id="btn-preview-lpj" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-lg flex items-center gap-1.5 shadow transition">
                  <i class="fa-solid fa-arrows-rotate text-gold text-xs"></i>
                  <span>Perbarui Pratinjau</span>
                </button>

                <button type="button" id="btn-print-lpj" class="px-5 py-2 bg-ansor hover:bg-ansor-dark text-white font-bold rounded-lg flex items-center gap-2 shadow transition">
                  <i class="fa-solid fa-print text-gold"></i>
                  <span>Cetak Kertas F4 (Browser)</span>
                </button>

                <button type="button" id="btn-export-pdf-lpj" class="px-4 py-2 bg-rose-700 hover:bg-rose-800 text-white font-bold rounded-lg flex items-center gap-2 shadow transition">
                  <i class="fa-solid fa-file-pdf text-rose-200"></i>
                  <span>Unduh PDF Resmi (F4)</span>
                </button>
              </div>
            </div>
          </form>
        </div>

        <!-- Pratinjau Dokumen Cetak LPJ Kertas F4 -->
        <div class="space-y-3">
          <div class="flex items-center justify-between px-1">
            <h4 class="text-xs font-bold text-slate-600 uppercase tracking-wider flex items-center gap-2">
              <i class="fa-solid fa-file-lines text-ansor"></i>
              <span>Lembar Dokumen Laporan Pertanggung Jawaban (Pratinjau Kertas F4):</span>
            </h4>
            <span class="text-[11px] text-slate-500 italic">215 mm &times; 330 mm &bull; Margin 20-15-20-25 mm</span>
          </div>

          <!-- Wrapper Dokumen Kertas F4 -->
          <div id="lpj-print-wrapper" class="overflow-x-auto pb-4">
            <div id="lpj-paper" class="lpj-paper-preview space-y-4">
              <!-- Injected via JavaScript renderLpjDocument() -->
              <div class="text-center py-12 text-slate-400 italic">
                <i class="fa-solid fa-spinner fa-spin text-2xl mb-2 text-ansor"></i>
                <p>Memuat dan menyusun data Laporan Pertanggung Jawaban...</p>
              </div>
            </div>
          </div>
        </div>

      </section>

      <!-- ==================== 5. TAB: PROFIL RANTING (NAMA-NAMA PENGURUS + UPLOAD TTD & STEMPEL) ==================== -->
      <section id="tab-profil" class="tab-pane hidden fade-in-tab space-y-6">
        
        <!-- Header Banner Profil Ranting Jatinom -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-8 flex flex-col md:flex-row items-center gap-6 text-center md:text-left relative overflow-hidden">
          <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-emerald-50 rounded-full pointer-events-none"></div>

          <div class="w-24 h-24 sm:w-28 sm:h-28 bg-emerald-50 rounded-2xl p-2 border border-emerald-200 flex items-center justify-center shrink-0 shadow-inner">
            <div id="profil-big-logo" class="w-full h-full flex items-center justify-center">
              <!-- Injected via JS -->
            </div>
          </div>

          <div class="space-y-1.5 flex-1 relative z-10">
            <span class="text-xs font-extrabold text-ansor bg-emerald-100 px-3 py-1 rounded-full uppercase tracking-wider">
              Profil Resmi Pimpinan Ranting
            </span>
            <h2 class="text-xl sm:text-2xl font-black text-slate-800">
              GERAKAN PEMUDA ANSOR DESA JATINOM
            </h2>
            <p class="text-xs sm:text-sm font-semibold text-slate-600">
              Kecamatan Kanigoro, Kabupaten Blitar, Jawa Timur
            </p>
            <p class="text-xs text-slate-500 leading-relaxed max-w-3xl pt-1">
              Organisasi kepemudaan kemasyarakatan di bawah naungan Pengurus Ranting Nahdlatul Ulama Desa Jatinom. Mengemban amanah kaderisasi kepemudaan, tradisi keagamaan Ahlussunnah Wal Jama'ah An-Nahdliyyah, serta bela negara bersama Satkorkel Banser & MDS Rijalul Ansor.
            </p>
          </div>
        </div>

        <!-- ==================== FITUR UTAMA 1: DAFTAR NAMA-NAMA PENGURUS LENGKAP ==================== -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 space-y-5">
          <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-b pb-4">
            <div>
              <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-users-viewfinder text-ansor text-lg"></i>
                <span>Daftar Lengkap Susunan Nama-Nama Pengurus Ranting</span>
              </h3>
              <p class="text-xs text-slate-500">
                Pimpinan Ranting GP Ansor, Satkorkel BANSER, MDS Rijalul Ansor, Dewan Penasehat, & Biro
              </p>
            </div>
            
            <div class="flex items-center gap-2 w-full sm:w-auto">
              <button id="btn-tambah-pengurus" class="px-4 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-xl text-xs font-bold flex items-center gap-1.5 shadow transition">
                <i class="fa-solid fa-user-plus text-gold"></i>
                <span>Tambah / Edit Pengurus</span>
              </button>
            </div>
          </div>

          <!-- Toolbar Filter Pengurus by Banom -->
          <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-1.5 overflow-x-auto w-full sm:w-auto scrollbar-none" id="filter-pengurus-bar">
              <button data-banom="semua" class="btn-filter-pengurus active px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-ansor-dark border border-emerald-200">Semua</button>
              <button data-banom="Ansor" class="btn-filter-pengurus px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">GP Ansor</button>
              <button data-banom="Banser" class="btn-filter-pengurus px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">BANSER</button>
              <button data-banom="Rijalul Ansor" class="btn-filter-pengurus px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">MDS Rijalul Ansor</button>
              <button data-banom="Penasehat" class="btn-filter-pengurus px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">Penasehat NU</button>
              <button data-banom="Biro" class="btn-filter-pengurus px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">Biro & Siber</button>
            </div>

            <div class="w-full sm:w-64 relative">
              <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
                <i class="fa-solid fa-magnifying-glass"></i>
              </span>
              <input type="text" id="search-pengurus" class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-ansor focus:bg-white" placeholder="Cari nama atau jabatan...">
            </div>
          </div>

          <!-- Tabel Interaktif Nama-Nama Pengurus -->
          <div class="overflow-x-auto border border-slate-100 rounded-xl">
            <table class="w-full text-left text-xs">
              <thead class="bg-slate-50 text-slate-600 uppercase tracking-wider text-[11px] border-b">
                <tr>
                  <th class="py-3 px-3 w-10">No</th>
                  <th class="py-3 px-3">Jabatan Resmi</th>
                  <th class="py-3 px-3">Nama Lengkap Pengurus</th>
                  <th class="py-3 px-3">Badan Otonom</th>
                  <th class="py-3 px-3">NIA (No. Induk)</th>
                  <th class="py-3 px-3">Kontak / WA</th>
                  <th class="py-3 px-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="tbody-pengurus" class="divide-y divide-slate-100">
                <!-- Injected via JavaScript -->
              </tbody>
            </table>
          </div>
        </div>

        <!-- ==================== FITUR UTAMA 2: UPLOAD & PREVIEW TANDA TANGAN & STEMPEL ==================== -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 space-y-6">
          <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-b pb-4">
            <div>
              <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-stamp text-ansor text-lg"></i>
                <span>Upload & Tanda Tangan serta Stempel Resmi 3 Pilar Ranting</span>
              </h3>
              <p class="text-xs text-slate-500">
                Unggah file stempel dan tanda tangan PNG transparan untuk digunakan otomatis pada surat resmi dan sertifikat
              </p>
            </div>
            <span class="text-xs bg-emerald-100 text-ansor-dark px-3 py-1 rounded-full font-bold flex items-center gap-1">
              <i class="fa-solid fa-circle-check text-emerald-600"></i>
              Otomatis Masuk Cetak E-Surat
            </span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
            
            <!-- Box 1: GP Ansor (TTD Ketua, TTD Sekretaris, Stempel Ansor) -->
            <div class="p-5 bg-emerald-50/50 rounded-2xl border-2 border-emerald-200 space-y-4 shadow-sm">
              <div class="flex items-center gap-2 border-b border-emerald-200 pb-2.5">
                <div class="w-8 h-8 rounded-xl bg-ansor text-white flex items-center justify-center text-sm shadow">
                  <i class="fa-solid fa-pen-nib text-gold"></i>
                </div>
                <div>
                  <h4 class="font-black text-ansor-dark text-xs uppercase tracking-wide">1. Pimpinan Ranting GP Ansor</h4>
                  <p class="text-[10px] text-slate-500">Ketua, Sekretaris, & Stempel Ranting</p>
                </div>
              </div>

              <!-- TTD Ketua -->
              <div class="space-y-1.5">
                <label id="label-upload-ttd-ketua" class="font-bold text-slate-700 block">Tanda Tangan Ketua:</label>
                <div class="h-16 bg-white rounded-xl border border-dashed border-emerald-300 p-1 flex items-center justify-center relative overflow-hidden" id="box-preview-ttd-ketua">
                  <!-- Injected via JS -->
                </div>
                <input type="file" id="upload-ttd-ketua" accept="image/*" class="w-full text-[10px] text-slate-500 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-emerald-100 file:text-ansor file:font-bold hover:file:bg-emerald-200 cursor-pointer">
              </div>

              <!-- TTD Sekretaris -->
              <div class="space-y-1.5">
                <label id="label-upload-ttd-sekretaris" class="font-bold text-slate-700 block">Tanda Tangan Sekretaris:</label>
                <div class="h-16 bg-white rounded-xl border border-dashed border-emerald-300 p-1 flex items-center justify-center relative overflow-hidden" id="box-preview-ttd-sekretaris">
                  <!-- Injected via JS -->
                </div>
                <input type="file" id="upload-ttd-sekretaris" accept="image/*" class="w-full text-[10px] text-slate-500 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-emerald-100 file:text-ansor file:font-bold hover:file:bg-emerald-200 cursor-pointer">
              </div>

              <!-- Stempel Ansor -->
              <div class="space-y-1.5">
                <label class="font-bold text-slate-700 block">Stempel Resmi GP Ansor Jatinom:</label>
                <div class="h-20 bg-white rounded-xl border border-dashed border-emerald-300 p-1 flex items-center justify-center relative overflow-hidden" id="box-preview-stempel-ansor">
                  <!-- Injected via JS -->
                </div>
                <input type="file" id="upload-stempel-ansor" accept="image/*" class="w-full text-[10px] text-slate-500 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-emerald-100 file:text-ansor file:font-bold hover:file:bg-emerald-200 cursor-pointer">
              </div>
            </div>

            <!-- Box 2: BANSER (TTD Kasatkorkel, TTD Kasetma, Stempel Banser) -->
            <div class="p-5 bg-red-50/50 rounded-2xl border-2 border-red-200 space-y-4 shadow-sm">
              <div class="flex items-center gap-2 border-b border-red-200 pb-2.5">
                <div class="w-8 h-8 rounded-xl bg-banser text-white flex items-center justify-center text-sm shadow">
                  <i class="fa-solid fa-shield-halved text-gold"></i>
                </div>
                <div>
                  <h4 class="font-black text-red-800 text-xs uppercase tracking-wide">2. Satkorkel BANSER Jatinom</h4>
                  <p class="text-[10px] text-slate-500">Kasatkorkel, Kasetma & Stempel Satkorkel</p>
                </div>
              </div>

              <!-- TTD Kasatkorkel -->
              <div class="space-y-1.5">
                <label id="label-upload-ttd-kasatkorkel" class="font-bold text-slate-700 block">Tanda Tangan Kasatkorkel:</label>
                <div class="h-16 bg-white rounded-xl border border-dashed border-red-300 p-1 flex items-center justify-center relative overflow-hidden" id="box-preview-ttd-kasatkorkel">
                  <!-- Injected via JS -->
                </div>
                <input type="file" id="upload-ttd-kasatkorkel" accept="image/*" class="w-full text-[10px] text-slate-500 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-red-100 file:text-red-700 file:font-bold hover:file:bg-red-200 cursor-pointer">
              </div>

              <!-- TTD Kasetma -->
              <div class="space-y-1.5">
                <label id="label-upload-ttd-kasetma" class="font-bold text-slate-700 block">Tanda Tangan Kasetma:</label>
                <div class="h-16 bg-white rounded-xl border border-dashed border-red-300 p-1 flex items-center justify-center relative overflow-hidden" id="box-preview-ttd-kasetma">
                  <!-- Injected via JS -->
                </div>
                <input type="file" id="upload-ttd-kasetma" accept="image/*" class="w-full text-[10px] text-slate-500 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-red-100 file:text-red-700 file:font-bold hover:file:bg-red-200 cursor-pointer">
              </div>

              <!-- Stempel Banser -->
              <div class="space-y-1.5">
                <label class="font-bold text-slate-700 block">Stempel Satkorkel BANSER Jatinom:</label>
                <div class="h-20 bg-white rounded-xl border border-dashed border-red-300 p-1 flex items-center justify-center relative overflow-hidden" id="box-preview-stempel-banser">
                  <!-- Injected via JS -->
                </div>
                <input type="file" id="upload-stempel-banser" accept="image/*" class="w-full text-[10px] text-slate-500 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-red-100 file:text-red-700 file:font-bold hover:file:bg-red-200 cursor-pointer">
              </div>

              <div class="p-2.5 bg-red-100/60 rounded-xl text-[10.5px] text-red-900 leading-tight">
                Digunakan otomatis pada Surat Tugas Pengamanan (ST), Surat Mandat (SM), dan Apel Banser.
              </div>
            </div>

            <!-- Box 3: MDS Rijalul Ansor (TTD Ketua MDS, TTD Sekretaris MDS, Stempel MDS) -->
            <div class="p-5 bg-blue-50/50 rounded-2xl border-2 border-blue-200 space-y-4 shadow-sm">
              <div class="flex items-center gap-2 border-b border-blue-200 pb-2.5">
                <div class="w-8 h-8 rounded-xl bg-blue-900 text-gold flex items-center justify-center text-sm shadow">
                  <i class="fa-solid fa-book-quran"></i>
                </div>
                <div>
                  <h4 class="font-black text-blue-900 text-xs uppercase tracking-wide">3. MDS Rijalul Ansor</h4>
                  <p class="text-[10px] text-slate-500">Ketua, Sekretaris & Stempel MDS RA</p>
                </div>
              </div>

              <!-- TTD Ketua MDS -->
              <div class="space-y-1.5">
                <label id="label-upload-ttd-ketua-mds" class="font-bold text-slate-700 block">Tanda Tangan Ketua MDS:</label>
                <div class="h-16 bg-white rounded-xl border border-dashed border-blue-300 p-1 flex items-center justify-center relative overflow-hidden" id="box-preview-ttd-mds">
                  <!-- Injected via JS -->
                </div>
                <input type="file" id="upload-ttd-mds" accept="image/*" class="w-full text-[10px] text-slate-500 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-blue-100 file:text-blue-800 file:font-bold hover:file:bg-blue-200 cursor-pointer">
              </div>

              <!-- TTD Sekretaris MDS -->
              <div class="space-y-1.5">
                <label class="font-bold text-slate-700 block">Tanda Tangan Sekretaris MDS:</label>
                <div class="h-16 bg-white rounded-xl border border-dashed border-blue-300 p-1 flex items-center justify-center relative overflow-hidden" id="box-preview-ttd-sekretaris-mds">
                  <!-- Injected via JS -->
                </div>
                <input type="file" id="upload-ttd-sekretaris-mds" accept="image/*" class="w-full text-[10px] text-slate-500 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-blue-100 file:text-blue-800 file:font-bold hover:file:bg-blue-200 cursor-pointer">
              </div>

              <!-- Stempel MDS -->
              <div class="space-y-1.5">
                <label class="font-bold text-slate-700 block">Stempel MDS Rijalul Ansor Jatinom:</label>
                <div class="h-20 bg-white rounded-xl border border-dashed border-blue-300 p-1 flex items-center justify-center relative overflow-hidden" id="box-preview-stempel-mds">
                  <!-- Injected via JS -->
                </div>
                <input type="file" id="upload-stempel-mds" accept="image/*" class="w-full text-[10px] text-slate-500 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-blue-100 file:text-blue-800 file:font-bold hover:file:bg-blue-200 cursor-pointer">
              </div>

              <div class="p-2.5 bg-blue-100/60 rounded-xl text-[10.5px] text-blue-900 leading-tight">
                Digunakan otomatis pada Surat Undangan Rutinan (SU), Diba'an, dan jadwal Selapanan ranting.
              </div>
            </div>

          </div>
        </div>

        <!-- Visi & Misi Card (Editable & Tersimpan) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 space-y-4">
          <div class="flex items-center justify-between border-b pb-3">
            <div>
              <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-bullseye text-ansor text-lg"></i>
                <span>Visi & Misi Pimpinan Ranting</span>
              </h3>
              <p class="text-xs text-slate-500">Arah pergerakan, nilai perjuangan, dan cita-cita organisasi yang dapat disunting</p>
            </div>
            <button id="btn-edit-visi-misi" class="px-4 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-xl text-xs font-bold flex items-center gap-1.5 shadow transition">
              <i class="fa-solid fa-pen text-gold"></i>
              <span>Edit Visi Misi</span>
            </button>
          </div>

          <!-- Tampilan Statis (Default) -->
          <div id="display-visi-misi" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
              <div class="flex items-center gap-2 text-sm font-bold text-ansor">
                <i class="fa-solid fa-eye"></i>
                <h4>VISI RANTING JATINOM</h4>
              </div>
              <div id="text-visi" class="text-xs sm:text-sm text-slate-700 leading-relaxed font-serif italic bg-emerald-50/60 p-4 rounded-xl border border-emerald-100 min-h-[140px] flex items-center">
                <!-- Injected via JS -->
              </div>
            </div>

            <div class="space-y-2">
              <div class="flex items-center gap-2 text-sm font-bold text-amber-700">
                <i class="fa-solid fa-list-check"></i>
                <h4>MISI STRATEGIS RANTING</h4>
              </div>
              <div id="text-misi" class="text-xs sm:text-sm text-slate-700 leading-relaxed bg-amber-50/60 p-4 rounded-xl border border-amber-100 whitespace-pre-line min-h-[140px]">
                <!-- Injected via JS -->
              </div>
            </div>
          </div>

          <!-- Form Edit Visi Misi (Hidden by default) -->
          <div id="form-visi-misi" class="hidden space-y-4 pt-2 border-t border-slate-100">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Visi Organisasi Ranting:</label>
              <textarea id="input-visi" rows="3" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white text-xs leading-relaxed" placeholder="Tuliskan visi ranting..."></textarea>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Misi Organisasi Ranting (Poin 1, 2, dst per baris):</label>
              <textarea id="input-misi" rows="6" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white text-xs leading-relaxed font-mono" placeholder="Tuliskan misi ranting..."></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
              <button type="button" id="btn-batal-visi-misi" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">Batal</button>
              <button type="button" id="btn-simpan-visi-misi" class="px-5 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-xl text-xs font-bold flex items-center gap-1.5 shadow transition">
                <i class="fa-solid fa-floppy-disk text-gold"></i>
                <span>Simpan Visi Misi</span>
              </button>
            </div>
          </div>
        </div>

        <!-- 4 Identitas & Lambang Resmi di Ranting Jatinom -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 space-y-6">
          <div class="border-b pb-3">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
              <i class="fa-solid fa-shapes text-gold"></i>
              <span>5 Identitas & Lambang Resmi di Ranting Jatinom</span>
            </h3>
            <p class="text-xs text-slate-500">Makna dan filosofi lambang aplikasi dan lembaga yang digunakan pada surat serta kegiatan organisasi</p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Logo 0: Aplikasi SAHABAT Jatinom -->
            <div class="p-4 bg-gradient-to-b from-emerald-50/70 to-white rounded-xl border-2 border-emerald-300 text-center flex flex-col items-center shadow-xs">
              <div class="w-20 h-20 mb-3 flex items-center justify-center" id="galeri-logo-sahabat">
                <!-- Rendered via JS -->
              </div>
              <h4 class="font-bold text-emerald-900 text-xs uppercase tracking-wide">Logo SAHABAT Jatinom</h4>
              <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">
                Emblem integrasi tiga pilar: Ansor, Banser, dan MDS Rijalul Ansor sebagai pusat administrasi modern Ranting Jatinom.
              </p>
            </div>
            <!-- Logo 1: GP Ansor -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-center flex flex-col items-center">
              <div class="w-20 h-20 mb-3 flex items-center justify-center" id="galeri-logo-ansor">
                <!-- Rendered via JS -->
              </div>
              <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wide">Gerakan Pemuda Ansor</h4>
              <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                Segitiga hijau bintang sembilan melambangkan ketauhidan, keberanian, dan pengawalan Aswaja An-Nahdliyyah.
              </p>
            </div>

            <!-- Logo 2: Banser -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-center flex flex-col items-center">
              <div class="w-20 h-20 mb-3 flex items-center justify-center" id="galeri-logo-banser">
                <!-- Rendered via JS -->
              </div>
              <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wide">BANSER Satkorkel</h4>
              <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                Perisai merah bernafaskan semboyan <em>Nahnu Ansharullah</em> siap siaga membela Agama, Bangsa, dan Negeri.
              </p>
            </div>

            <!-- Logo 3: MDS Rijalul Ansor -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-center flex flex-col items-center">
              <div class="w-20 h-20 mb-3 flex items-center justify-center" id="galeri-logo-rijalul">
                <!-- Rendered via JS -->
              </div>
              <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wide">MDS Rijalul Ansor</h4>
              <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                Benteng spiritual dan wadah pelestarian shalawat Diba', tahlil, serta kajian kitab kuning karya Masyayikh NU.
              </p>
            </div>

            <!-- Logo 4: Badan Siber Jatinom -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-center flex flex-col items-center">
              <div class="w-20 h-20 mb-3 flex items-center justify-center" id="galeri-logo-siber">
                <!-- Rendered via JS -->
              </div>
              <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wide">Badan Siber Ranting</h4>
              <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                Mengawal ruang digital, tata kelola data keanggotaan modern, dan menangkal hoaks di wilayah Desa Jatinom.
              </p>
            </div>
          </div>
        </div>

      </section>

      <!-- ==================== 6. TAB: PENGATURAN (PENGATURAN 6 USER & IDENTITAS) ==================== -->
      <section id="tab-pengaturan" class="tab-pane hidden fade-in-tab space-y-6">
        
        <!-- Banner Pengaturan Tab 6 -->
        <div class="bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 text-white rounded-2xl shadow-md p-6 flex flex-col md:flex-row items-center justify-between gap-4">
          <div>
            <span class="text-xs bg-gold text-slate-900 px-2 py-0.5 rounded font-bold uppercase tracking-wider">Manajemen Akses & Konfigurasi</span>
            <h2 class="text-xl font-bold mt-1.5">PENGATURAN USER & IDENTITAS RANTING</h2>
            <p class="text-xs sm:text-sm text-emerald-100/90 mt-1 max-w-2xl">
              Kelola 6 akun pengurus resmi (Super Admin, Ketua Ansor, Sekretaris, Kasatkorkel, Ketua MDS Rijalul Ansor, dan Ketua Siber Ansor), hak akses, PIN sandi, serta logo ranting.
            </p>
          </div>
          <button id="btn-tambah-user-baru" class="px-4 py-2.5 bg-gold hover:bg-amber-400 text-slate-900 rounded-xl font-bold text-xs flex items-center gap-2 shadow transition shrink-0">
            <i class="fa-solid fa-user-shield"></i>
            <span>Pengaturan Akun</span>
          </button>
        </div>

        <!-- 6 KARTU USER ROLES RESMI GP ANSOR JATINOM -->
        <div class="space-y-4">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fa-solid fa-users text-ansor"></i>
              <span id="judul-daftar-akun">Daftar Akun Pengurus & Anggota Terdaftar:</span>
            </h3>
            <div class="flex items-center gap-2">
              <span class="text-[11px] text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full border border-amber-200 font-medium">
                <i class="fa-solid fa-user-shield text-[10px] mr-1"></i> Pengaturan Sandi/PIN Khusus Super Admin
              </span>
              <span class="text-xs text-slate-500 hidden md:inline">&bull; Beralih akun wajib melalui verifikasi sandi di Halaman Login</span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="container-user-cards">
            <!-- Injected via JavaScript -->
          </div>
        </div>

        <!-- Pengajuan Daftar Akun Anggota & Manajemen Akun Anggota -->
        <div id="section-pengajuan-anggota" class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 space-y-5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b pb-3">
            <div>
              <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-user-check text-blue-700"></i>
                <span>Pengajuan Daftar Akun Anggota &amp; Manajemen Sandi</span>
              </h3>
              <p class="text-[11px] text-slate-500 mt-0.5">
                Persetujuan pengajuan anggota dilakukan oleh <strong>Ketua Ansor</strong>, <strong>Sekretaris Ansor</strong>, atau <strong>Super Admin</strong>. <strong>Super Admin</strong> dapat melihat &amp; mereset password semua akun.
              </p>
            </div>
            <span id="badge-pending-anggota" class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 self-start sm:self-center">
              0 Menunggu Persetujuan
            </span>
          </div>

          <!-- Daftar Pengajuan Menunggu Persetujuan -->
          <div class="space-y-2.5">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600 flex items-center gap-1.5">
              <i class="fa-solid fa-clock text-amber-600"></i>
              <span>Pengajuan Menunggu Persetujuan</span>
            </h4>
            <div id="container-anggota-pending" class="grid grid-cols-1 md:grid-cols-2 gap-3">
              <!-- Injected via JS -->
            </div>
          </div>

          <!-- Daftar Akun Anggota Aktif -->
          <div class="space-y-2.5 pt-3 border-t border-slate-100">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600 flex items-center gap-1.5">
              <i class="fa-solid fa-users-line text-emerald-700"></i>
              <span>Daftar Akun Anggota Terdaftar (Aktif)</span>
            </h4>
            <div id="container-anggota-aktif" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
              <!-- Injected via JS -->
            </div>
          </div>
        </div>

        <!-- Form Identitas & Kontak Sekretariat -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 space-y-4">
          <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2 border-b pb-3">
            <i class="fa-solid fa-building text-ansor"></i>
            <span>Informasi Sekretariat Ranting Jatinom</span>
          </h3>

          <form id="form-settings-umum" class="space-y-4 text-xs">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block font-medium text-slate-700 mb-1">Nama Pimpinan Ranting:</label>
                <input type="text" id="set-nama-ranting" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-semibold" value="PIMPINAN RANTING DESA JATINOM">
              </div>
              <div>
                <label class="block font-medium text-slate-700 mb-1">Nomor WhatsApp Official:</label>
                <input type="text" id="set-wa-official" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg" value="081234567890">
              </div>
            </div>

            <div>
              <label class="block font-medium text-slate-700 mb-1">Alamat Sekretariat Lengkap:</label>
              <textarea id="set-alamat-sekretariat" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg leading-relaxed">Jl. Raya Jatinom, Kec. Kanigoro, Kab. Blitar 66171 | Email: ansor.jatinom@gmail.com</textarea>
            </div>

            <!-- Pengaturan Akun Media Sosial Resmi -->
            <div class="pt-3 border-t border-slate-200">
              <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                <i class="fa-solid fa-share-nodes text-emerald-600"></i>
                <span>Tautan Media Sosial Resmi (Tampil di Foot Page & Landing Page)</span>
              </h4>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label class="block font-medium text-slate-600 mb-1 flex items-center gap-1">
                    <i class="fa-brands fa-facebook text-blue-600"></i> Facebook:
                  </label>
                  <input type="text" id="set-medsos-facebook" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="https://facebook.com/..." value="https://facebook.com/ansor.jatinom">
                </div>
                <div>
                  <label class="block font-medium text-slate-600 mb-1 flex items-center gap-1">
                    <i class="fa-brands fa-instagram text-pink-600"></i> Instagram:
                  </label>
                  <input type="text" id="set-medsos-instagram" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="https://instagram.com/..." value="https://instagram.com/ansor_jatinom">
                </div>
                <div>
                  <label class="block font-medium text-slate-600 mb-1 flex items-center gap-1">
                    <i class="fa-brands fa-youtube text-red-600"></i> YouTube:
                  </label>
                  <input type="text" id="set-medsos-youtube" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="https://youtube.com/@..." value="https://youtube.com/@ansorjatinom">
                </div>
                <div>
                  <label class="block font-medium text-slate-600 mb-1 flex items-center gap-1">
                    <i class="fa-brands fa-tiktok text-slate-900"></i> TikTok:
                  </label>
                  <input type="text" id="set-medsos-tiktok" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="https://tiktok.com/@..." value="https://tiktok.com/@ansor_jatinom">
                </div>
              </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
              <button type="submit" class="px-5 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-lg font-bold flex items-center gap-1.5 shadow transition">
                <i class="fa-solid fa-floppy-disk text-gold"></i>
                <span>Simpan Pengaturan</span>
              </button>
            </div>
          </form>
        </div>

        <!-- Zona Administratif: Reset Data Riil ke Nol -->
        <div class="bg-white rounded-2xl shadow-sm border border-rose-200/80 p-6 space-y-4">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-rose-100 pb-3">
            <h3 class="text-sm font-bold text-rose-900 flex items-center gap-2">
              <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
              <span>Manajemen Data Riil (Mulai dari Nol)</span>
            </h3>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200">
              <i class="fa-solid fa-user-shield mr-1"></i> Khusus Super Admin
            </span>
          </div>

          <div class="space-y-2 text-xs text-slate-600 leading-relaxed">
            <p>Fitur ini digunakan untuk memastikan seluruh data simulasi dummy (daftar kader, agenda kegiatan, arsip surat, warta berita, catatan kas, dan notifikasi) telah dikosongkan menjadi <strong>0 (nol)</strong> agar Anda dapat mengisi data riil Pimpinan Ranting Desa Jatinom dari awal tanpa tercampur data simulasi.</p>
            <p class="text-slate-500 italic"><i class="fa-solid fa-shield-halved text-emerald-600 mr-1"></i> 6 Akun Pengurus resmi, pengaturan ranting, dan struktur organisasi tetap aman dan tidak akan terhapus.</p>
          </div>

          <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
            <div class="text-[11px] text-slate-500">
              <span class="font-semibold text-slate-700">Status Data:</span> Bersih &bull; Siap diisi data riil
            </div>
            <button id="btn-reset-data-nol" type="button" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-bold flex items-center gap-2 text-xs shadow transition">
              <i class="fa-solid fa-trash-can"></i>
              <span>Kosongkan Semua Data Dummy (Mulai dari Nol)</span>
            </button>
          </div>
        </div>

      </section>

    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer id="app-footer" class="bg-slate-900 text-slate-400 text-xs py-6 mt-12 border-t-2 border-gold">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="text-center md:text-left">
          <p class="font-extrabold text-white text-sm">
            SAHABAT JATINOM
          </p>
          <p class="text-[11px] text-slate-400 mt-0.5">
            Sistem Administrasi Hubungan Anggota Banser, Ansor, & Tradisi Rijalul Ansor
          </p>
          <p class="text-[10px] text-slate-500 mt-0.5">
            Pimpinan Ranting Desa Jatinom &bull; Kec. Kanigoro &bull; Kab. Blitar
          </p>
        </div>

        <!-- Social Media Icons Foot Page (Dashboard App) -->
        <div class="flex items-center gap-2" id="app-footer-medsos">
          <a href="https://facebook.com/ansor.jatinom" target="_blank" rel="noopener noreferrer" id="app-link-facebook" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-blue-600 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition shadow-xs" title="Facebook GP Ansor Jatinom">
            <i class="fa-brands fa-facebook-f text-xs"></i>
          </a>
          <a href="https://instagram.com/ansor_jatinom" target="_blank" rel="noopener noreferrer" id="app-link-instagram" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-gradient-to-tr hover:from-amber-600 hover:via-pink-600 hover:to-purple-600 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition shadow-xs" title="Instagram @ansor_jatinom">
            <i class="fa-brands fa-instagram text-xs"></i>
          </a>
          <a href="https://youtube.com/@ansorjatinom" target="_blank" rel="noopener noreferrer" id="app-link-youtube" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-red-600 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition shadow-xs" title="YouTube GP Ansor Jatinom">
            <i class="fa-brands fa-youtube text-xs"></i>
          </a>
          <a href="https://tiktok.com/@ansor_jatinom" target="_blank" rel="noopener noreferrer" id="app-link-tiktok" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition shadow-xs" title="TikTok @ansor_jatinom">
            <i class="fa-brands fa-tiktok text-xs"></i>
          </a>
        </div>

        <div class="flex items-center gap-4 text-center md:text-right">
          <div>
            <span class="block text-[11px] text-emerald-400 font-bold">Khidmah Aswaja An-Nahdliyyah</span>
            <span class="text-[10px] text-slate-500">&copy; 2026 GP Ansor Ranting Jatinom. Satu Komando.</span>
          </div>
        </div>
      </div>
    </footer>

  </div>

  <!-- ==================== MODAL: FORM TAMBAH / EDIT PENGURUS ==================== -->
  <div id="modal-pengurus" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-200">
      <div class="flex items-center justify-between border-b pb-3">
        <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
          <i class="fa-solid fa-user-pen text-ansor"></i>
          <span id="modal-pengurus-title">Form Data Pengurus Ranting</span>
        </h3>
        <button id="btn-close-modal-pengurus" class="text-slate-400 hover:text-slate-600">
          <i class="fa-solid fa-xmark text-sm"></i>
        </button>
      </div>

      <form id="form-modal-pengurus" class="space-y-3 text-xs">
        <input type="hidden" id="edit-pengurus-id" value="">

        <div>
          <label class="block font-medium text-slate-700 mb-1">Badan Otonom / Lembaga *</label>
          <select id="edit-pengurus-lembaga" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-medium focus:ring-2 focus:ring-ansor">
            <option value="Ansor">Pimpinan Ranting GP Ansor</option>
            <option value="Banser">Satkorkel BANSER</option>
            <option value="Rijalul Ansor">MDS Rijalul Ansor</option>
            <option value="Penasehat">Dewan Penasehat PR NU</option>
            <option value="Biro">Biro & Badan Siber</option>
          </select>
        </div>

        <div>
          <label class="block font-medium text-slate-700 mb-1">Jabatan Resmi *</label>
          <input type="text" id="edit-pengurus-jabatan" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-semibold focus:ring-2 focus:ring-ansor" placeholder="Contoh: Ketua PR GP Ansor Jatinom" required>
        </div>

        <div>
          <label class="block font-medium text-slate-700 mb-1">Nama Lengkap Pengurus *</label>
          <input type="text" id="edit-pengurus-nama" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-bold focus:ring-2 focus:ring-ansor" placeholder="Nama Lengkap" required>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-medium text-slate-700 mb-1">NIA (No. Induk Anggota)</label>
            <input type="text" id="edit-pengurus-nia" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-mono" placeholder="11.07.02.xxx">
          </div>
          <div>
            <label class="block font-medium text-slate-700 mb-1">No. WhatsApp / HP</label>
            <input type="text" id="edit-pengurus-kontak" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="08xxxxxxxx">
          </div>
        </div>

        <div>
          <label class="block font-medium text-slate-700 mb-1">Urutan Tampilan:</label>
          <input type="number" id="edit-pengurus-urutan" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-mono" value="10">
        </div>

        <div class="flex justify-end gap-2 pt-3 border-t">
          <button type="button" id="btn-batal-modal-pengurus" class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg font-bold hover:bg-slate-50 transition">
            Batal
          </button>
          <button type="submit" class="px-5 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-lg font-bold flex items-center gap-1.5 shadow transition">
            <i class="fa-solid fa-floppy-disk text-gold"></i>
            <span>Simpan Pengurus</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==================== MODAL: PREVIEW & CETAK SURAT (A4 PRINTABLE) ==================== -->
  <div id="modal-preview-surat" class="modal-backdrop hidden fixed inset-0 bg-slate-900/70 backdrop-blur-sm z-50 overflow-y-auto p-4 sm:p-6 flex items-start justify-center print:p-0 print:m-0 print:static print:bg-white print:overflow-visible print:block">
    <div class="modal-content-box bg-white rounded-2xl max-w-4xl w-full p-4 sm:p-8 space-y-6 shadow-2xl relative my-4 print:p-0 print:m-0 print:border-none print:shadow-none print:space-y-0 print:w-full print:max-w-none print:static">
      
      <!-- Toolbar Aksi Modal Preview -->
      <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-b pb-4 no-print">
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
          <h3 class="font-bold text-slate-800 text-sm sm:text-base">Pratinjau Surat Resmi Siap Cetak (A4 Standard)</h3>
        </div>
        
        <div class="flex items-center gap-2 w-full sm:w-auto">
          <button id="btn-print-surat" class="flex-1 sm:flex-none px-5 py-2.5 bg-ansor hover:bg-ansor-dark text-white rounded-xl text-xs font-bold flex items-center justify-center gap-2 shadow-lg transition">
            <i class="fa-solid fa-print text-gold"></i>
            <span>Cetak / Simpan PDF</span>
          </button>
          <button id="btn-close-preview" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
            Tutup
          </button>
        </div>
      </div>

      <!-- KERTAS SURAT RESMI (PRINT CANVAS) -->
      <div id="print-area-surat" class="surat-paper bg-white p-8 sm:p-12 border border-slate-300 text-slate-900 print:p-0 print:m-0 print:border-none print:shadow-none">
        
        <!-- KOP SURAT RESMI -->
        <div id="print-kop-container" class="kop-surat-container flex items-center justify-between mb-2">
          <div class="kop-logo-box shrink-0 flex flex-col items-center">
            <div class="kop-logo" id="print-kop-logo-left">
              <!-- Injected via JS -->
            </div>
            <div id="print-kop-kode-wilayah" class="kop-kode-wilayah text-[11px] font-bold text-slate-900 tracking-wider text-center mt-1">
              XII-11-07-02
            </div>
          </div>
          <div id="print-kop-teks" class="kop-teks text-right flex-1 pl-6">
            <h1 id="print-kop-subheading" class="text-xs sm:text-sm font-bold text-ansor uppercase tracking-wide">PIMPINAN RANTING</h1>
            <h2 id="print-kop-title" class="text-base sm:text-xl font-black text-ansor uppercase tracking-wider">GERAKAN PEMUDA ANSOR</h2>
            <h3 id="print-kop-unit" class="text-xs sm:text-sm font-bold text-slate-800 uppercase tracking-wide">DESA JATINOM KECAMATAN KANIGORO</h3>
            <p id="print-kop-alamat" class="text-[9.5px] sm:text-[10.5px] text-slate-500 mt-1 leading-tight">
              Jl. Raya Jatinom, Kec. Kanigoro, Kab. Blitar 66171 | Email: ansor.jatinom@gmail.com
            </p>
          </div>
          <div class="kop-logo-box shrink-0 hidden flex flex-col items-center" id="print-kop-logo-right">
            <!-- Injected via JS -->
          </div>
        </div>
        <!-- Pembatas Bawah KOP Surat (Garis Ganda Tebal-Tipis untuk Banser) -->
        <div id="print-kop-divider" class="kop-banser-divider hidden"></div>

        <!-- HEADER DATA SURAT (Nomor, Lampiran, Hal & Tanggal) -->
        <div class="flex justify-between items-start text-xs leading-normal mb-3 print-header-meta">
          <table class="w-auto">
            <tr>
              <td class="pr-2 font-semibold">Nomor</td>
              <td class="pr-2">:</td>
              <td id="print-nomor-surat" class="font-mono font-bold text-slate-900">001/PR-XII-11-07-02/SU-01/XI/2026</td>
            </tr>
            <tr>
              <td class="pr-2 font-semibold">Lamp.</td>
              <td class="pr-2">:</td>
              <td id="print-lampiran">-</td>
            </tr>
            <tr>
              <td class="pr-2 font-semibold">Hal</td>
              <td class="pr-2">:</td>
              <td id="print-perihal" class="font-bold underline">Undangan Rutinan MDS Rijalul Ansor</td>
            </tr>
          </table>

          <div class="text-right text-xs">
            <div id="print-tgl-hijriah" class="font-serif">14 Jumadil Ula 1448 H</div>
            <div id="print-tgl-masehi" class="font-semibold">04 November 2026 M</div>
          </div>
        </div>

        <!-- KEPADA YTH / TUJUAN SURAT -->
        <div class="text-xs leading-normal mb-3 print-tujuan-box">
          <p class="font-semibold">Kepada Yang Terhormat:</p>
          <div id="print-tujuan-surat" class="font-bold pl-0 mt-1 whitespace-pre-line text-slate-800">
            Seluruh Sahabat Pengurus & Anggota PR GP Ansor Jatinom
            Di - Jatinom
          </div>
        </div>

        <!-- ISI REDAKSI SURAT -->
        <div id="print-isi-surat" class="text-xs leading-normal text-justify space-y-1.5 font-serif">
          <!-- Injected via JS -->
        </div>

        <!-- TANDA TANGAN & STEMPEL RESMI -->
        <div class="mt-4 pt-1 text-xs print-ttd-container">
          <div class="text-center font-bold mb-2 tracking-wider text-slate-800 leading-tight" id="print-ttd-heading">
            <div>PIMPINAN RANTING</div>
            <div>GERAKAN PEMUDA ANSOR</div>
            <div>DESA JATINOM</div>
          </div>

          <div class="grid grid-cols-2 gap-8 text-center relative mt-2 print-ttd-grid">
            
            <!-- Kolom Kiri: Ketua (Ansor) / Kasatkorkel (Banser) -->
            <div class="flex flex-col items-center justify-start print-col-ttd">
              <span id="print-ttd1-jabatan" class="font-bold text-slate-800">Ketua Pimpinan Ranting,</span>
              
              <!-- Signature Area Kiri -->
              <div class="relative w-full h-24 flex items-center justify-center">
                <div id="print-img-ttd-sekretaris" class="w-32 h-16 flex items-center justify-center">
                  <!-- Injected via JS -->
                </div>
              </div>

              <div>
                <h4 id="print-ttd1-nama" class="font-bold text-slate-900 uppercase underline tracking-wide">MUHAMMAD ZAINAL ARIFIN</h4>
                <p id="print-ttd1-nia" class="text-[10px] font-mono text-slate-600">NIA: 11.07.02.001</p>
              </div>
            </div>

            <!-- Kolom Kanan: Sekretaris (Ansor) / Kasetma (Banser) + Stempel Basah -->
            <div class="flex flex-col items-center justify-start relative print-col-ttd">
              <span id="print-ttd2-jabatan" class="font-bold text-slate-800">Sekretaris,</span>
              
              <!-- Signature & Stempel Area Kanan -->
              <div class="relative w-full h-24 flex items-center justify-center">
                <!-- Stempel Ranting Menimpa TTD -->
                <div id="print-img-stempel" class="absolute top-0 w-20 h-20 pointer-events-none opacity-85 z-10 transform -rotate-12 stempel-overlap-left">
                  <!-- Injected via JS -->
                </div>

                <div id="print-img-ttd-ketua" class="w-32 h-16 flex items-center justify-center relative z-0">
                  <!-- Injected via JS -->
                </div>
              </div>

              <div>
                <h4 id="print-ttd2-nama" class="font-bold text-slate-900 uppercase underline tracking-wide">AHMAD NUR SHOLIHIN</h4>
                <p id="print-ttd2-nia" class="text-[10px] font-mono text-slate-600">NIA: 11.07.02.002</p>
              </div>
            </div>

          </div>

          <!-- Blok Mengetahui Ketua GP Ansor (Khusus E-Surat MDS RA) -->
          <div id="print-ttd-mengetahui-ansor" class="hidden mt-3 text-center">
            <div class="font-normal text-slate-800">Mengetahui,</div>
            <div class="font-bold text-slate-900 uppercase leading-tight">PIMPINAN RANTING GERAKAN PEMUDA ANSOR</div>
            <div class="font-bold text-slate-900 uppercase leading-tight">DESA JATINOM</div>
            <div class="font-bold text-slate-800 mt-0.5">Ketua</div>
            <div class="relative w-full h-20 flex items-center justify-center">
              <div id="print-img-stempel-mengetahui" class="w-20 h-20 pointer-events-none opacity-85 z-10 -mr-10 transform -rotate-12">
                <!-- Injected via JS -->
              </div>
              <div id="print-img-ttd-mengetahui" class="w-32 h-16 flex items-center justify-center relative z-0">
                <!-- Injected via JS -->
              </div>
            </div>
            <h4 id="print-ttd-mengetahui-nama" class="font-bold text-slate-900 tracking-wide">KETUA GP ANSOR</h4>
          </div>

          <!-- QR Code Verifikasi Keaslian E-Surat -->
          <div id="print-qr-verify-box" class="mt-3 pt-2 border-t border-slate-200/80 flex items-center justify-between gap-3 text-[9px] text-slate-500">
            <div class="leading-tight">
              <div class="font-bold text-slate-700"><i class="fa-solid fa-shield-check text-ansor mr-1"></i> Dokumen Resmi Terverifikasi Digital — SAHABAT Jatinom</div>
              <div>Pindai QR Code di samping untuk memverifikasi keaslian nomor surat pada portal resmi PR GP Ansor Desa Jatinom.</div>
            </div>
            <div id="print-qr-verify-code" class="w-14 h-14 bg-white p-0.5 border border-slate-200 rounded shrink-0 flex items-center justify-center"></div>
          </div>
        </div>

        <!-- HALAMAN 2: LAMPIRAN DAFTAR HADIR (KHUSUS E-SURAT MDS RA) -->
        <div id="print-page-2-daftar-hadir" class="hidden mds-daftar-hadir-page mt-10 pt-8 border-t-2 border-dashed border-slate-300 print:border-none print:mt-0 print:pt-0">
          <!-- Kop Halaman 2 (diisi otomatis dari Kop Surat Halaman 1) -->
          <div id="print-daftar-hadir-kop"></div>

          <!-- Info Kegiatan Daftar Hadir -->
          <table class="text-xs mb-3 w-auto border-collapse mt-3">
            <tr><td class="pr-3 py-0.5 font-semibold w-28">Tempat</td><td class="pr-2">:</td><td id="dh-tempat" class="font-medium">-</td></tr>
            <tr><td class="pr-3 py-0.5 font-semibold">Hari, Tanggal</td><td class="pr-2">:</td><td id="dh-hari-tgl" class="font-medium">-</td></tr>
            <tr><td class="pr-3 py-0.5 font-semibold">Waktu</td><td class="pr-2">:</td><td id="dh-waktu" class="font-medium">-</td></tr>
            <tr><td class="pr-3 py-0.5 font-semibold">Acara</td><td class="pr-2">:</td><td id="dh-acara" class="font-medium">-</td></tr>
          </table>

          <!-- Tabel Daftar Hadir 34 Baris -->
          <table class="w-full border-collapse border border-slate-900 text-[10.5px] mds-dh-table">
            <thead>
              <tr class="bg-slate-200/80 text-center font-bold">
                <th class="border border-slate-900 py-1 px-1.5 w-8">No</th>
                <th class="border border-slate-900 py-1 px-2">Nama Anggota</th>
                <th class="border border-slate-900 py-1 px-2">Jabatan</th>
                <th class="border border-slate-900 py-1 px-2">Alamat</th>
                <th class="border border-slate-900 py-1 px-2 w-40" colspan="2">Tanda Tangan</th>
              </tr>
            </thead>
            <tbody id="tbody-print-daftar-hadir">
              <!-- Diisi via JS -->
            </tbody>
          </table>
        </div>

      </div>

    </div>
  </div>

  <!-- ==================== MODAL: CATAT SURAT MASUK ==================== -->
  <div id="modal-surat-masuk" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-200">
      <div class="flex items-center justify-between border-b pb-3">
        <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
          <i class="fa-solid fa-inbox text-ansor"></i>
          <span>Catat Surat Masuk Baru</span>
        </h3>
        <button id="btn-close-surat-masuk" class="text-slate-400 hover:text-slate-600">
          <i class="fa-solid fa-xmark text-sm"></i>
        </button>
      </div>

      <form id="form-surat-masuk" class="space-y-3 text-xs">
        <div>
          <label class="block font-medium text-slate-700 mb-1">Nomor Surat Masuk *</label>
          <input type="text" id="masuk-nomor" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg font-mono focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Contoh: 045/PAC/SR-01/XI/2026" required>
        </div>

        <div>
          <label class="block font-medium text-slate-700 mb-1">Asal Pengirim / Instansi *</label>
          <input type="text" id="masuk-pengirim" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Contoh: PAC GP Ansor Kanigoro" required>
        </div>

        <div>
          <label class="block font-medium text-slate-700 mb-1">Perihal / Hal *</label>
          <input type="text" id="masuk-perihal" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" placeholder="Contoh: Undangan Konferensi Anak Cabang" required>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-medium text-slate-700 mb-1">Tanggal Surat *</label>
            <input type="date" id="masuk-tanggal" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white" required>
          </div>
          <div>
            <label class="block font-medium text-slate-700 mb-1">Klasifikasi Surat</label>
            <select id="masuk-jenis" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-ansor focus:bg-white">
              <option value="SU">Surat Undangan</option>
              <option value="SR">Surat Rutin / Biasa</option>
              <option value="SI">Surat Instruksi</option>
              <option value="SE">Surat Edaran</option>
              <option value="SM">Surat Mandat</option>
              <option value="SK">Surat Keputusan</option>
              <option value="Lainnya">Lain-lain</option>
            </select>
          </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t">
          <button type="button" id="btn-batal-surat-masuk" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-medium transition">
            Batal
          </button>
          <button type="submit" class="px-4 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-lg font-bold flex items-center gap-1.5 shadow transition">
            <i class="fa-solid fa-floppy-disk text-gold"></i>
            <span>Simpan ke Arsip</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==================== MODAL: BACA LENGKAP WARTA ==================== -->
  <div id="modal-baca-berita" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 overflow-y-auto p-4 flex items-center justify-center">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-8 space-y-4 shadow-2xl relative my-6 border border-slate-200">
      <div class="flex items-center justify-between border-b pb-3">
        <span id="baca-berita-kategori" class="text-xs font-bold px-3 py-1 bg-emerald-100 text-ansor-dark rounded-full uppercase">
          Kategori
        </span>
        <button id="btn-close-baca-berita" class="text-slate-400 hover:text-slate-600 p-1">
          <i class="fa-solid fa-xmark text-lg"></i>
        </button>
      </div>

      <div class="space-y-3">
        <h2 id="baca-berita-judul" class="text-lg sm:text-xl font-black text-slate-800 leading-snug">
          Judul Berita
        </h2>
        <div class="flex items-center gap-3 text-xs text-slate-500 pb-2 border-b">
          <span id="baca-berita-tanggal"><i class="fa-solid fa-calendar text-gold mr-1"></i> Tanggal</span>
          <span>&bull;</span>
          <span id="baca-berita-penulis"><i class="fa-solid fa-user-pen text-ansor mr-1"></i> Penulis</span>
        </div>

        <div id="baca-berita-gambar-container" class="rounded-xl overflow-hidden max-h-72 w-full bg-slate-100 hidden">
          <img id="baca-berita-gambar" src="" alt="Foto Warta" class="w-full h-full object-cover">
        </div>

        <div id="baca-berita-isi" class="text-xs sm:text-sm text-slate-700 leading-relaxed font-serif whitespace-pre-line space-y-3 pt-2">
          <!-- Isi Berita -->
        </div>
      </div>

      <div class="pt-4 border-t flex justify-end">
        <button id="btn-tutup-baca-berita-bottom" class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
          Tutup Berita
        </button>
      </div>
    </div>
  </div>

  <!-- ==================== MODAL: BACKUP & RESTORE ==================== -->
  <div id="modal-backup" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-5 shadow-2xl border border-slate-200">
      <div class="flex items-center justify-between border-b pb-3">
        <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
          <i class="fa-solid fa-database text-ansor"></i>
          <span>Backup & Sinkronisasi Data</span>
        </h3>
        <button id="btn-close-backup" class="text-slate-400 hover:text-slate-600">
          <i class="fa-solid fa-xmark text-sm"></i>
        </button>
      </div>

      <p class="text-xs text-slate-500">
        Cadangkan seluruh data persuratan, anggota kader, pengurus, warta, dan agenda ke file JSON cadangan untuk keamanan arsip.
      </p>

      <div class="space-y-3 pt-1">
        <button id="btn-download-backup-json" class="w-full py-2.5 bg-ansor hover:bg-ansor-dark text-white rounded-xl text-xs font-bold flex items-center justify-center gap-2 shadow transition">
          <i class="fa-solid fa-download text-gold"></i>
          <span>Unduh File Cadangan (JSON Backup)</span>
        </button>

        <div class="border-t pt-3">
          <label class="block text-xs font-medium text-slate-700 mb-1.5">Pulihkan Data dari File JSON:</label>
          <input type="file" id="input-file-restore" accept=".json" class="w-full text-xs text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-ansor file:font-semibold">
        </div>

        <div class="border-t pt-3">
          <button id="btn-reset-pabrik" class="w-full py-2 bg-red-50 hover:bg-red-100 text-red-700 rounded-xl text-xs font-bold border border-red-200 transition">
            <i class="fa-solid fa-triangle-exclamation mr-1"></i>
            Reset ke Data Awal Ranting Jatinom
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ==================== MODAL: UPLOAD LOGO ==================== -->
  <div id="modal-upload-logo" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-5 shadow-2xl border border-slate-200">
      <div class="flex items-center justify-between border-b pb-3">
        <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
          <i class="fa-solid fa-image text-ansor"></i>
          <span>Upload / Ganti Logo Aplikasi</span>
        </h3>
        <button id="btn-close-upload-logo" class="text-slate-400 hover:text-slate-600">
          <i class="fa-solid fa-xmark text-sm"></i>
        </button>
      </div>

      <p class="text-xs text-slate-500">Upload logo PNG/JPG untuk mengganti logo yang tampil di sidebar, header surat, dan login. Logo disimpan di perangkat ini.</p>

      <div class="grid grid-cols-2 gap-4">
        <!-- Ansor -->
        <div class="space-y-2">
          <p class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-full bg-ansor inline-block"></span> Logo Ansor
          </p>
          <div class="logo-upload-zone" onclick="document.getElementById('upload-logo-ansor').click()">
            <div id="preview-upload-ansor" class="w-16 h-16 mx-auto mb-2"><!-- preview --></div>
            <p class="text-[10px] text-slate-500">Klik untuk pilih gambar</p>
            <input type="file" id="upload-logo-ansor" accept="image/*" data-logo-type="ansor">
          </div>
        </div>

        <!-- Banser -->
        <div class="space-y-2">
          <p class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-full bg-red-600 inline-block"></span> Logo Banser
          </p>
          <div class="logo-upload-zone" onclick="document.getElementById('upload-logo-banser').click()">
            <div id="preview-upload-banser" class="w-16 h-16 mx-auto mb-2"><!-- preview --></div>
            <p class="text-[10px] text-slate-500">Klik untuk pilih gambar</p>
            <input type="file" id="upload-logo-banser" accept="image/*" data-logo-type="banser">
          </div>
        </div>

        <!-- Rijalul Ansor -->
        <div class="space-y-2">
          <p class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-full bg-blue-800 inline-block"></span> Logo MDS Rijalul Ansor
          </p>
          <div class="logo-upload-zone" onclick="document.getElementById('upload-logo-rijalul').click()">
            <div id="preview-upload-rijalul" class="w-16 h-16 mx-auto mb-2"><!-- preview --></div>
            <p class="text-[10px] text-slate-500">Klik untuk pilih gambar</p>
            <input type="file" id="upload-logo-rijalul" accept="image/*" data-logo-type="rijalul">
          </div>
        </div>

        <!-- Siber -->
        <div class="space-y-2">
          <p class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-full bg-slate-600 inline-block"></span> Logo Siber Ansor
          </p>
          <div class="logo-upload-zone" onclick="document.getElementById('upload-logo-siber').click()">
            <div id="preview-upload-siber" class="w-16 h-16 mx-auto mb-2"><!-- preview --></div>
            <p class="text-[10px] text-slate-500">Klik untuk pilih gambar</p>
            <input type="file" id="upload-logo-siber" accept="image/*" data-logo-type="siber">
          </div>
        </div>
      </div>

      <div class="flex justify-between gap-2 pt-2 border-t">
        <button id="btn-reset-logo-semua" class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 rounded-xl text-xs font-bold transition">
          <i class="fa-solid fa-rotate-left mr-1"></i> Reset ke SVG Default
        </button>
        <button id="btn-close-upload-logo-2" class="px-5 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-xl text-xs font-bold transition">
          <i class="fa-solid fa-check mr-1"></i> Selesai
        </button>
      </div>
    </div>
  </div>

  <!-- ==================== MODAL: WAJIB UBAH PASSWORD PERTAMA KALI ==================== -->
  <div id="modal-wajib-ubah-password" class="hidden fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border-2 border-amber-400">
      <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-6 py-4 text-white flex items-center gap-3">
        <div class="w-10 h-10 rounded-2xl bg-white/20 flex items-center justify-center text-lg shrink-0">
          <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div>
          <h3 class="font-black text-sm tracking-wide uppercase">Wajib Ubah Password</h3>
          <p class="text-[11px] text-amber-50">Keamanan Login Pertama Kali Akun Pengurus</p>
        </div>
      </div>

      <form id="form-wajib-ubah-password" class="p-6 space-y-4 text-xs">
        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 leading-relaxed">
          Akun <strong id="first-login-role-label">Pengurus</strong> masih menggunakan password default (<code>1234</code>). Demi keamanan, Anda <strong>wajib membuat password / PIN baru</strong> sebelum dapat masuk ke sistem.
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">Password / PIN Baru * <span class="font-normal text-slate-400">(minimal 4 karakter)</span></label>
          <input type="password" id="first-login-new-pin" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:bg-white font-mono text-sm" placeholder="Masukkan password baru" required minlength="4" autocomplete="new-password">
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">Konfirmasi Password / PIN Baru *</label>
          <input type="password" id="first-login-confirm-pin" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:bg-white font-mono text-sm" placeholder="Ulangi password baru" required minlength="4" autocomplete="new-password">
        </div>

        <div id="first-login-error" class="hidden p-2.5 rounded-xl bg-red-50 border border-red-200 text-red-700 font-semibold text-[11px]"></div>

        <button type="submit" class="w-full py-3 bg-gradient-to-r from-ansor to-emerald-700 hover:from-emerald-800 hover:to-emerald-900 text-white rounded-xl font-bold flex items-center justify-center gap-2 shadow-md transition text-sm">
          <i class="fa-solid fa-check-circle text-gold"></i>
          <span>Simpan Password Baru &amp; Masuk Dashboard</span>
        </button>
      </form>
    </div>
  </div>

  <!-- ==================== MODAL: KTA DIGITAL + QR CODE ==================== -->
  <div id="modal-kta-digital" class="hidden fixed inset-0 bg-slate-900/75 backdrop-blur-sm z-[90] flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border border-emerald-200 my-auto">
      <div class="bg-emerald-900 text-white px-5 py-3.5 flex items-center justify-between">
        <h3 class="font-bold text-sm flex items-center gap-2">
          <i class="fa-solid fa-id-card text-gold"></i>
          <span>Kartu Tanda Anggota (KTA) Digital</span>
        </h3>
        <button id="btn-close-kta" class="text-emerald-200 hover:text-white"><i class="fa-solid fa-xmark text-base"></i></button>
      </div>
      <div class="p-5 space-y-4">
        <div id="kta-card-preview" class="flex flex-col items-center gap-3">
          <!-- SISI DEPAN KTA (8,56 cm x 5,398 cm) -->
          <div class="kta-card-cr80 rounded-xl overflow-hidden shadow-lg border-2 border-gold/70 p-3.5 flex flex-col justify-between relative">
            <div class="flex items-center justify-between border-b border-white/20 pb-2">
              <div class="flex items-center gap-2">
                <div id="kta-logo-front" class="w-8 h-8 bg-white/15 rounded-lg p-1 flex items-center justify-center shrink-0"></div>
                <div class="leading-tight">
                  <div class="text-[8px] font-black tracking-wider text-gold uppercase">Kartu Tanda Anggota</div>
                  <div class="text-[10.5px] font-extrabold">PR GP ANSOR RANTING JATINOM</div>
                  <div class="text-[7.5px] text-emerald-100">Kec. Kanigoro, Kab. Blitar &bull; XII-11-07-02</div>
                </div>
              </div>
              <span id="kta-banom-badge" class="px-2 py-0.5 rounded-full text-[8px] font-black bg-gold text-slate-900 uppercase shrink-0">GP Ansor</span>
            </div>
            <div class="flex items-center justify-between gap-2.5 my-auto pt-1">
              <div class="space-y-0.5 text-[10px] flex-1 min-w-0">
                <div class="text-[8px] text-emerald-200 uppercase font-semibold">Nama Lengkap</div>
                <div id="kta-nama" class="text-[12px] font-black tracking-wide truncate">-</div>
                <div class="text-[8px] text-emerald-200 uppercase font-semibold pt-0.5">NIA / ID Kader</div>
                <div id="kta-nia" class="font-mono text-[10px] font-bold text-gold">-</div>
                <div class="text-[8.5px] text-emerald-100 truncate pt-0.5" id="kta-jabatan">-</div>
                <div class="text-[8px] text-emerald-100/90 truncate" id="kta-kaderisasi">-</div>
              </div>
              <div id="kta-qr-code" class="w-[62px] h-[62px] bg-white p-1 rounded-lg shrink-0 flex items-center justify-center shadow"></div>
            </div>
          </div>

          <!-- SISI BELAKANG KTA (8,56 cm x 5,398 cm) - VISI & MISI -->
          <div class="kta-card-cr80 rounded-xl overflow-hidden shadow-lg border-2 border-gold/70 p-3 flex flex-col justify-between relative">
            <div class="flex items-center justify-between border-b border-white/20 pb-1">
              <div class="flex items-center gap-1.5">
                <div id="kta-logo-back" class="w-5 h-5 bg-white/15 rounded p-0.5 flex items-center justify-center shrink-0"></div>
                <span class="text-[8.5px] font-black tracking-wider text-gold uppercase">Visi &amp; Misi PR GP. Ansor Ranting Jatinom</span>
              </div>
            </div>
            <div class="space-y-1 flex-1 overflow-hidden py-1 text-[7.2px] leading-[1.28] text-emerald-50">
              <div>
                <span class="font-black text-gold uppercase">Visi:</span>
                <span id="kta-back-visi">-</span>
              </div>
              <div>
                <span class="font-black text-gold uppercase block">Misi:</span>
                <div id="kta-back-misi" class="whitespace-pre-line">-</div>
              </div>
            </div>
            <div class="border-t border-white/15 pt-1 text-[6.5px] leading-[1.2] text-emerald-100 space-y-0.5">
              <div class="truncate" id="kta-back-alamat">Sekretariat: Jl. Raya Jatinom, Kec. Kanigoro, Kab. Blitar</div>
              <div class="truncate text-gold font-semibold" id="kta-back-medsos">IG: @ansor_jatinom &bull; FB: ansor.jatinom</div>
            </div>
          </div>
        </div>
        <div class="flex items-center justify-between gap-2">
          <span class="text-[10.5px] text-slate-500">Ukuran Standar KTA: <strong>8,56 cm &times; 5,398 cm</strong></span>
          <button type="button" id="btn-cetak-kta" class="px-4 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-xl text-xs font-bold flex items-center gap-1.5 shadow">
            <i class="fa-solid fa-print text-gold"></i>
            <span>Cetak / Simpan PDF</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ==================== MODAL: ABSENSI DIGITAL AGENDA ==================== -->
  <div id="modal-absensi-agenda" class="hidden fixed inset-0 bg-slate-900/75 backdrop-blur-sm z-[90] flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border border-slate-200 my-auto">
      <div class="bg-emerald-900 text-white px-5 py-4 flex items-center justify-between">
        <div>
          <h3 class="font-bold text-sm flex items-center gap-2">
            <i class="fa-solid fa-qrcode text-gold"></i>
            <span>Absensi Digital &amp; Presensi Kehadiran</span>
          </h3>
          <p id="absensi-agenda-subtitle" class="text-[11px] text-emerald-200 mt-0.5">-</p>
        </div>
        <button id="btn-close-absensi" class="text-emerald-200 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
      </div>
      <div class="p-5 space-y-4 text-xs max-h-[80vh] overflow-y-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center bg-slate-50 p-4 rounded-2xl border border-slate-200">
          <div class="flex flex-col items-center">
            <div id="absensi-agenda-qr" class="w-28 h-28 bg-white p-1.5 rounded-xl border border-slate-300 flex items-center justify-center shadow-xs"></div>
            <span class="text-[10px] text-slate-500 mt-1.5 font-semibold">QR Kegiatan</span>
          </div>
          <div class="md:col-span-2 space-y-2">
            <label class="block font-bold text-slate-700">Check-In Cepat Kader / Pengurus (Nama atau NIA):</label>
            <div class="flex gap-2">
              <select id="absensi-select-kader" class="flex-1 px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs font-semibold">
                <option value="">-- Pilih Kader untuk Dicatat Hadir --</option>
              </select>
              <button type="button" id="btn-checkin-kader" class="px-4 py-2 bg-ansor hover:bg-ansor-dark text-white rounded-xl font-bold shrink-0">
                <i class="fa-solid fa-check mr-1"></i> Hadir
              </button>
            </div>
            <p class="text-[10.5px] text-slate-500">Daftar kehadiran otomatis tersimpan ke database dan direkap pada Laporan Pertanggung Jawaban (LPJ).</p>
          </div>
        </div>
        <div>
          <div class="flex items-center justify-between mb-2">
            <h4 class="font-bold text-slate-800">Daftar Hadir Tercatat (<span id="absensi-total-hadir">0</span>)</h4>
          </div>
          <div id="absensi-list-container" class="space-y-1.5 max-h-56 overflow-y-auto"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ==================== MODAL: PREVIEW FOTO NOTA KEUANGAN ==================== -->
  <div id="modal-preview-nota" class="hidden fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[95] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl">
      <div class="px-5 py-3 bg-slate-900 text-white flex items-center justify-between">
        <span class="text-xs font-bold flex items-center gap-2"><i class="fa-solid fa-receipt text-gold"></i> Bukti Nota / Struk Transaksi</span>
        <button id="btn-close-preview-nota" class="text-slate-300 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <div class="p-4 bg-slate-100 flex items-center justify-center">
        <img id="img-preview-nota-full" src="" alt="Bukti Nota" class="max-h-[70vh] rounded-xl object-contain shadow">
      </div>
    </div>
  </div>

  <!-- ==================== MODAL: VERIFIKASI KEASLIAN E-SURAT ==================== -->
  <div id="modal-verify-surat" class="hidden fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[105] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border-2 border-emerald-500">
      <div class="bg-emerald-900 text-white px-5 py-4 flex items-center justify-between">
        <h3 class="font-bold text-sm flex items-center gap-2"><i class="fa-solid fa-shield-check text-gold"></i> Verifikasi Keaslian E-Surat</h3>
        <button id="btn-close-verify-surat" class="text-emerald-200 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <div id="verify-surat-body" class="p-6 text-xs space-y-3"></div>
    </div>
  </div>

  <!-- ==================== MODAL: PROFIL AKUN PENGGUNA ==================== -->
  <div id="modal-profil-akun" class="hidden fixed inset-0 bg-slate-900/75 backdrop-blur-sm z-[92] flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-emerald-200 my-auto">
      <div class="bg-gradient-to-r from-emerald-900 to-teal-900 text-white px-5 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gold text-slate-900 font-black flex items-center justify-center text-base shadow">
            <i class="fa-solid fa-user-shield"></i>
          </div>
          <div>
            <h3 class="font-bold text-sm" id="profil-akun-nama-header">Profil Akun</h3>
            <p class="text-[11px] text-emerald-200" id="profil-akun-role-header">Role &bull; @username</p>
          </div>
        </div>
        <button id="btn-close-profil-akun" class="text-emerald-200 hover:text-white p-1"><i class="fa-solid fa-xmark text-lg"></i></button>
      </div>

      <div class="p-5 space-y-4 text-xs max-h-[82vh] overflow-y-auto">
        <!-- Biodata Akun -->
        <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4 space-y-2">
          <h4 class="font-bold text-slate-800 flex items-center gap-1.5 border-b border-slate-200 pb-2">
            <i class="fa-solid fa-id-card-clip text-ansor"></i>
            <span>Biodata Akun</span>
          </h4>
          <div class="grid grid-cols-2 gap-2.5 text-[11.5px]">
            <div><span class="text-slate-400 block text-[10px]">Nama Akun / Lengkap</span><strong id="pa-nama" class="text-slate-800">-</strong></div>
            <div><span class="text-slate-400 block text-[10px]">Username</span><strong id="pa-username" class="font-mono text-slate-800">-</strong></div>
            <div><span class="text-slate-400 block text-[10px]">Role / Jabatan</span><strong id="pa-role" class="text-emerald-800">-</strong></div>
            <div><span class="text-slate-400 block text-[10px]">Kontak / Email / WA</span><strong id="pa-kontak" class="text-slate-700">-</strong></div>
            <div class="col-span-2"><span class="text-slate-400 block text-[10px]">Hak Akses</span><span id="pa-akses" class="text-slate-700 font-medium">-</span></div>
          </div>
        </div>

        <!-- Preview KTA Digital -->
        <div class="space-y-2">
          <div class="flex items-center justify-between">
            <h4 class="font-bold text-slate-800 flex items-center gap-1.5">
              <i class="fa-solid fa-id-card text-ansor"></i>
              <span>Preview KTA Digital</span>
            </h4>
            <button type="button" id="btn-pa-cetak-kta" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-ansor border border-emerald-200 rounded-lg text-[11px] font-bold flex items-center gap-1">
              <i class="fa-solid fa-print"></i> Cetak KTA
            </button>
          </div>
          <div id="pa-kta-preview" class="flex flex-col items-center gap-2.5 overflow-x-auto py-1">
            <!-- SISI DEPAN KTA (8,56 cm x 5,398 cm) -->
            <div class="kta-card-cr80 rounded-xl overflow-hidden shadow-md border-2 border-gold/70 p-3.5 flex flex-col justify-between">
              <div class="flex items-center justify-between border-b border-white/20 pb-2">
                <div class="flex items-center gap-2">
                  <div id="pa-kta-logo-front" class="w-8 h-8 bg-white/15 rounded-lg p-1 flex items-center justify-center shrink-0"></div>
                  <div class="leading-tight">
                    <div class="text-[8px] font-black tracking-wider text-gold uppercase">Kartu Tanda Anggota</div>
                    <div class="text-[10.5px] font-extrabold">PR GP ANSOR RANTING JATINOM</div>
                    <div class="text-[7.5px] text-emerald-100">Kec. Kanigoro, Kab. Blitar &bull; XII-11-07-02</div>
                  </div>
                </div>
                <span id="pa-kta-banom" class="px-2 py-0.5 rounded-full text-[8px] font-black bg-gold text-slate-900 uppercase shrink-0">GP Ansor</span>
              </div>
              <div class="flex items-center justify-between gap-2.5 my-auto pt-1">
                <div class="space-y-0.5 text-[10px] flex-1 min-w-0">
                  <div class="text-[8px] text-emerald-200 uppercase font-semibold">Nama Lengkap</div>
                  <div class="text-[12px] font-black truncate" id="pa-kta-nama">-</div>
                  <div class="text-[8px] text-emerald-200 uppercase font-semibold pt-0.5">NIA / ID</div>
                  <div class="font-mono text-[10px] font-bold text-gold" id="pa-kta-nia">-</div>
                  <div class="text-[8.5px] text-emerald-100 truncate pt-0.5" id="pa-kta-jabatan">-</div>
                </div>
                <div id="pa-kta-qr" class="w-[60px] h-[60px] bg-white p-1 rounded-lg shrink-0 flex items-center justify-center shadow"></div>
              </div>
            </div>

            <!-- SISI BELAKANG KTA (8,56 cm x 5,398 cm) -->
            <div class="kta-card-cr80 rounded-xl overflow-hidden shadow-md border-2 border-gold/70 p-3 flex flex-col justify-between">
              <div class="flex items-center justify-between border-b border-white/20 pb-1">
                <div class="flex items-center gap-1.5">
                  <div id="pa-kta-logo-back" class="w-5 h-5 bg-white/15 rounded p-0.5 flex items-center justify-center shrink-0"></div>
                  <span class="text-[8.5px] font-black tracking-wider text-gold uppercase">Visi &amp; Misi PR GP. Ansor Ranting Jatinom</span>
                </div>
              </div>
              <div class="space-y-1 flex-1 overflow-hidden py-1 text-[7.2px] leading-[1.28] text-emerald-50">
                <div>
                  <span class="font-black text-gold uppercase">Visi:</span>
                  <span id="pa-kta-back-visi">-</span>
                </div>
                <div>
                  <span class="font-black text-gold uppercase block">Misi:</span>
                  <div id="pa-kta-back-misi" class="whitespace-pre-line">-</div>
                </div>
              </div>
              <div class="border-t border-white/15 pt-1 text-[6.5px] leading-[1.2] text-emerald-100 space-y-0.5">
                <div class="truncate" id="pa-kta-back-alamat">Sekretariat: Jl. Raya Jatinom, Kec. Kanigoro, Kab. Blitar</div>
                <div class="truncate text-gold font-semibold" id="pa-kta-back-medsos">IG: @ansor_jatinom &bull; FB: ansor.jatinom</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Form Ubah Password Sendiri -->
        <form id="form-profil-akun-password" class="bg-amber-50/60 rounded-2xl border border-amber-200 p-4 space-y-2.5">
          <h4 class="font-bold text-amber-900 flex items-center gap-1.5">
            <i class="fa-solid fa-key text-amber-600"></i>
            <span>Ubah Password / PIN Akun</span>
          </h4>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <input type="password" id="pa-new-pin" class="px-3 py-2 bg-white border border-amber-300 rounded-xl font-mono text-xs focus:ring-2 focus:ring-amber-500" placeholder="Password baru (min 4 karakter)" required minlength="4" autocomplete="new-password">
            <input type="password" id="pa-confirm-pin" class="px-3 py-2 bg-white border border-amber-300 rounded-xl font-mono text-xs focus:ring-2 focus:ring-amber-500" placeholder="Ulangi password baru" required minlength="4" autocomplete="new-password">
          </div>
          <div id="pa-pin-msg" class="hidden text-[11px] font-semibold"></div>
          <button type="submit" class="w-full py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 shadow-xs transition">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Simpan Password Baru</span>
          </button>
        </form>

        <!-- Tombol Kembali ke Beranda & Logout -->
        <div class="grid grid-cols-2 gap-2.5 pt-2 border-t border-slate-200">
          <button type="button" id="btn-pa-beranda" class="py-2.5 px-3 bg-emerald-50 hover:bg-emerald-100 text-emerald-900 border border-emerald-200 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 transition">
            <i class="fa-solid fa-globe text-ansor"></i>
            <span>Kembali ke Beranda</span>
          </button>
          <button type="button" id="btn-pa-logout" class="py-2.5 px-3 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 transition">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout / Keluar</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- SCRIPT ENGINE -->
  <script src="js/app.js?v=<?= $vApp ?>"></script>
  <script src="js/ui.js?v=<?= $vUi ?>"></script>
</body>
</html>

