<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bacapedia - Perpustakaan Digital</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-dark: #090d16;
            --bg-card: rgba(18, 24, 38, 0.75);
            --bg-card-hover: rgba(28, 36, 56, 0.85);
            --border-color: rgba(255, 255, 255, 0.08);
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --secondary: #8b5cf6;
            --accent: #06b6d4;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
            background-image: 
                radial-gradient(circle at 15% 15%, rgba(99, 102, 241, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 85% 85%, rgba(139, 92, 246, 0.12) 0%, transparent 40%);
            background-attachment: fixed;
        }

        h1, h2, h3, h4, .brand-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Glassmorphism Classes */
        .glass {
            background: var(--bg-card);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-color);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        /* Navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }

        .brand-name {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff 30%, var(--text-muted));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 1rem;
            list-style: none;
        }

        .nav-link {
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.06);
        }

        .nav-link.active {
            border-bottom: 2px solid var(--primary);
        }

        .user-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            padding: 0.6rem 1.3rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.25s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
        }

        .btn-outline {
            background: transparent;
            color: var(--text-main);
            border: 1px solid var(--border-color);
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.82rem;
            border-radius: 8px;
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.4rem 0.8rem;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .role-pill {
            font-size: 0.7rem;
            padding: 0.15rem 0.5rem;
            border-radius: 12px;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .role-Admin { background: rgba(239, 68, 68, 0.2); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.4); }
        .role-Petugas { background: rgba(245, 158, 11, 0.2); color: #fde68a; border: 1px solid rgba(245, 158, 11, 0.4); }
        .role-Anggota { background: rgba(16, 185, 129, 0.2); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.4); }

        /* Container Main */
        .container {
            max-width: 1280px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* Hero Banner */
        .hero {
            border-radius: 24px;
            padding: 3rem;
            margin-bottom: 2.5rem;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(139, 92, 246, 0.15));
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .hero-content {
            max-width: 650px;
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #ffffff 50%, #cbd5e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-desc {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .stat-card {
            padding: 1rem 1.2rem;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: white;
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        /* Control Bar (Search & Filter) */
        .control-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 0.6rem 1.2rem;
            flex: 1;
            min-width: 280px;
        }

        .search-box input {
            background: transparent;
            border: none;
            outline: none;
            color: white;
            width: 100%;
            font-size: 0.95rem;
        }

        .filter-select {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-color);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            outline: none;
            cursor: pointer;
        }

        .filter-select option {
            background: var(--bg-dark);
            color: white;
        }

        /* Book Grid */
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .book-card {
            border-radius: 20px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
            position: relative;
        }

        .book-card:hover {
            transform: translateY(-6px);
            background: var(--bg-card-hover);
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        }

        .book-badge {
            align-self: flex-start;
            padding: 0.3rem 0.7rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(99, 102, 241, 0.2);
            color: #a5b4fc;
            margin-bottom: 1rem;
            border: 1px solid rgba(99, 102, 241, 0.3);
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: white;
            line-height: 1.3;
        }

        .book-author {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .book-meta {
            font-size: 0.82rem;
            color: #64748b;
            margin-bottom: 1rem;
        }

        .book-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        .stock-tag {
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .stock-available { color: var(--success); }
        .stock-empty { color: var(--danger); }

        /* Table Styling */
        .table-container {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: rgba(255, 255, 255, 0.04);
            padding: 1rem 1.5rem;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-color);
        }

        td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.95rem;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }

        /* Modal Dialog */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .modal {
            width: 100%;
            max-width: 480px;
            border-radius: 24px;
            padding: 2rem;
            transform: scale(0.95);
            transition: transform 0.3s ease;
        }

        .modal-overlay.active .modal {
            transform: scale(1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .modal-title {
            font-size: 1.4rem;
            font-weight: 700;
        }

        .close-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 1.2rem;
            cursor: pointer;
        }

        .close-btn:hover { color: white; }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 0.4rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: white;
            outline: none;
            font-size: 0.95rem;
            transition: border-color 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
        }

        /* Toast Container */
        #toast-container {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 200;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .toast {
            padding: 1rem 1.5rem;
            border-radius: 14px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            color: white;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            animation: slideIn 0.3s forwards;
        }

        .toast-success { border-left: 4px solid var(--success); }
        .toast-error { border-left: 4px solid var(--danger); }
        .toast-info { border-left: 4px solid var(--accent); }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .hidden { display: none !important; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar glass">
        <a href="#" class="logo-container">
            <div class="logo-icon">
                <i class="fa-solid fa-book-open"></i>
            </div>
            <span class="brand-name">Bacapedia</span>
        </a>

        <ul class="nav-links">
            <li><a class="nav-link active" onclick="switchTab('buku')"><i class="fa-solid fa-book"></i> Katalog Buku</a></li>
            <li id="nav-kategori-item" class="hidden"><a class="nav-link" onclick="switchTab('kategori')"><i class="fa-solid fa-list-check"></i> Kategori</a></li>
            <li id="nav-anggota-item" class="hidden"><a class="nav-link" onclick="switchTab('anggota')"><i class="fa-solid fa-users"></i> Kelola Anggota</a></li>
            <li><a class="nav-link" onclick="switchTab('riwayat')"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Pinjam</a></li>
        </ul>

        <div class="user-actions">
            <div id="auth-buttons">
                <button class="btn btn-outline" onclick="openModal('modal-login')">Login</button>
                <button class="btn btn-primary" onclick="openModal('modal-register')">Daftar</button>
            </div>
            <div id="user-profile" class="user-badge hidden">
                <div class="user-avatar" id="avatar-initial">U</div>
                <div>
                    <div style="font-weight: 600; font-size: 0.9rem;" id="user-name-display">User</div>
                    <span class="role-pill" id="user-role-display">Role</span>
                </div>
                <button class="btn btn-outline btn-sm" onclick="logout()" title="Logout" style="margin-left: 0.5rem;">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">

        <!-- Hero Section -->
        <div class="hero glass">
            <div class="hero-content">
                <h1 class="hero-title">Perpustakaan Digital Bacapedia</h1>
                <p class="hero-desc">
                    Jelajahi ribuan koleksi buku digital, nikmati peminjaman instan, dan pantau status transaksi peminjaman serta pengembalian buku Anda dengan mudah.
                </p>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number" id="stat-total-buku">0</div>
                        <div class="stat-label">Total Koleksi Buku</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="stat-total-kategori">0</div>
                        <div class="stat-label">Kategori Tersedia</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="stat-pinjam-aktif">0</div>
                        <div class="stat-label">Peminjaman Aktif</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 1: Katalog Buku -->
        <div id="tab-buku" class="tab-content">
            <div class="control-bar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass" style="color: var(--text-muted);"></i>
                    <input type="text" id="search-buku" placeholder="Cari judul buku, penulis, atau penerbit..." oninput="filterBuku()">
                </div>
                <select id="filter-kategori" class="filter-select" onchange="filterBuku()">
                    <option value="">Semua Kategori</option>
                </select>
                <button id="btn-tambah-buku" class="btn btn-primary hidden" onclick="openModal('modal-tambah-buku')">
                    <i class="fa-solid fa-plus"></i> Tambah Buku
                </button>
            </div>

            <div class="book-grid" id="book-list-container">
                <!-- Loaded via JS -->
            </div>
        </div>

        <!-- Section 2: Kategori (Admin Only) -->
        <div id="tab-kategori" class="tab-content hidden">
            <div class="control-bar">
                <h2>Manajemen Kategori Buku</h2>
                <button class="btn btn-primary" onclick="openModal('modal-tambah-kategori')">
                    <i class="fa-solid fa-plus"></i> Tambah Kategori
                </button>
            </div>

            <div class="table-container glass">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="kategori-table-body">
                        <!-- Loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 3: Riwayat Peminjaman -->
        <div id="tab-riwayat" class="tab-content hidden">
            <div class="control-bar">
                <h2>Riwayat Peminjaman & Pengembalian</h2>
                <button class="btn btn-outline" onclick="loadRiwayat()"><i class="fa-solid fa-arrows-rotate"></i> Refresh</button>
            </div>

            <div class="table-container glass">
                <table>
                    <thead>
                        <tr>
                            <th>ID Peminjaman</th>
                            <th>Detail Buku</th>
                            <th id="th-peminjam">Peminjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="riwayat-table-body">
                        <!-- Loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 4: Kelola Anggota (Admin Only) -->
        <div id="tab-anggota" class="tab-content hidden">
            <div class="control-bar">
                <h2>Kelola Data Anggota</h2>
                <button class="btn btn-outline" onclick="loadAnggota()"><i class="fa-solid fa-arrows-rotate"></i> Refresh</button>
            </div>

            <div class="table-container glass">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="anggota-table-body">
                        <!-- Loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Modals -->

    <!-- Modal Login -->
    <div id="modal-login" class="modal-overlay">
        <div class="modal glass">
            <div class="modal-header">
                <h3 class="modal-title">Login ke Bacapedia</h3>
                <button class="close-btn" onclick="closeModal('modal-login')">&times;</button>
            </div>
            <form onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" id="login-email" class="form-control" required placeholder="admin@bacapedia.id">
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" id="login-password" class="form-control" required placeholder="password123">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Masuk</button>
                <div style="margin-top: 1rem; text-align: center; font-size: 0.85rem; color: var(--text-muted);">
                    Belum punya akun? <a href="#" style="color: var(--accent); font-weight: 600; text-decoration: none;" onclick="closeModal('modal-login'); openModal('modal-register'); return false;">Daftar di sini</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Register -->
    <div id="modal-register" class="modal-overlay">
        <div class="modal glass">
            <div class="modal-header">
                <h3 class="modal-title">Registrasi Akun Baru</h3>
                <button class="close-btn" onclick="closeModal('modal-register')">&times;</button>
            </div>
            <form onsubmit="handleRegister(event)">
                <div class="form-group">
                    <label class="form-label">User ID (Unique)</label>
                    <input type="text" id="reg-user-id" class="form-control" required placeholder="ANG-005">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" id="reg-nama" class="form-control" required placeholder="Budi Santoso">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" id="reg-email" class="form-control" required placeholder="budi@example.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" id="reg-password" class="form-control" required placeholder="minimal 6 karakter">
                </div>
                <div class="form-group">
                    <label class="form-label">Role</label>
                    <select id="reg-role" class="form-control">
                        <option value="Anggota">Anggota</option>
                        <option value="Petugas">Petugas</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Daftar Akun</button>
                <div style="margin-top: 1rem; text-align: center; font-size: 0.85rem; color: var(--text-muted);">
                    Sudah punya akun? <a href="#" style="color: var(--accent); font-weight: 600; text-decoration: none;" onclick="closeModal('modal-register'); openModal('modal-login'); return false;">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Buku (Admin) -->
    <div id="modal-tambah-buku" class="modal-overlay">
        <div class="modal glass">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Buku Baru</h3>
                <button class="close-btn" onclick="closeModal('modal-tambah-buku')">&times;</button>
            </div>
            <form onsubmit="handleTambahBuku(event)">
                <div class="form-group">
                    <label class="form-label">Buku ID (Unique)</label>
                    <input type="text" id="buku-id" class="form-control" required placeholder="BK-005">
                </div>
                <div class="form-group">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" id="buku-judul" class="form-control" required placeholder="Pemrograman Web Modern">
                </div>
                <div class="form-group">
                    <label class="form-label">Penulis</label>
                    <input type="text" id="buku-penulis" class="form-control" required placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label class="form-label">Penerbit</label>
                    <input type="text" id="buku-penerbit" class="form-control" required placeholder="Informatika Press">
                </div>
                <div class="form-group">
                    <label for="buku-kategori-id" class="form-label">Kategori</label>
                    <select id="buku-kategori-id" name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                    </select>
                </div>
                <div class="form-row" style="display: flex; gap: 1rem;">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label">Stok</label>
                        <input type="number" id="buku-stok" class="form-control" min="1" required value="5">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" id="buku-tahun" class="form-control" required value="2024">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Simpan Buku</button>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Kategori (Admin) -->
    <div id="modal-tambah-kategori" class="modal-overlay">
        <div class="modal glass">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Kategori Baru</h3>
                <button class="close-btn" onclick="closeModal('modal-tambah-kategori')">&times;</button>
            </div>
            <form onsubmit="handleTambahKategori(event)">
                <div class="form-group">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" id="kategori-nama" class="form-control" required placeholder="Sains Data & AI">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Simpan Kategori</button>
            </form>
        </div>
    </div>

    <!-- Toast Notifications Container -->
    <div id="toast-container"></div>

    <!-- JavaScript Application Logic -->
    <script>
        const API_BASE = '/api';
        let allBooks = [];
        let allCategories = [];
        let currentUser = null;
        let authToken = localStorage.getItem('bacapedia_token') || null;

        document.addEventListener('DOMContentLoaded', () => {
            checkAuth();
            loadKoleksiBuku();
            loadKategoriOptions();
        });

        // Toast Helper
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            const icon = type === 'success' ? 'fa-check-circle' : (type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle');
            toast.innerHTML = `<i class="fa-solid ${icon}"></i> <span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // Modal Handlers
        function openModal(id) { 
            if (id === 'modal-tambah-buku') {
                loadKategoriOptions();
            }
            document.getElementById(id).classList.add('active'); 
        }
        function closeModal(id) { document.getElementById(id).classList.remove('active'); }

        // Auth Logic
        async function checkAuth() {
            if (!authToken) {
                renderGuestState();
                return;
            }
            try {
                const res = await fetch(`${API_BASE}/user`, {
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${authToken}`
                    }
                });
                if (res.ok) {
                    currentUser = await res.json();
                    renderAuthState();
                } else {
                    logoutSilently();
                }
            } catch (e) {
                logoutSilently();
            }
        }

        function renderAuthState() {
            document.getElementById('auth-buttons').classList.add('hidden');
            document.getElementById('user-profile').classList.remove('hidden');
            document.getElementById('user-name-display').innerText = currentUser.nama;
            document.getElementById('user-role-display').innerText = currentUser.role;
            document.getElementById('user-role-display').className = `role-pill role-${currentUser.role}`;
            document.getElementById('avatar-initial').innerText = currentUser.nama.charAt(0).toUpperCase();

            loadKategoriOptions();

            // Admin only features
            if (currentUser.role === 'Admin') {
                document.getElementById('nav-kategori-item').classList.remove('hidden');
                document.getElementById('nav-anggota-item').classList.remove('hidden');
                document.getElementById('btn-tambah-buku').classList.remove('hidden');
            } else {
                document.getElementById('nav-kategori-item').classList.add('hidden');
                document.getElementById('nav-anggota-item').classList.add('hidden');
                document.getElementById('btn-tambah-buku').classList.add('hidden');
            }

            // Re-render buku list for borrowing permissions
            renderBookGrid(allBooks);
        }

        function renderGuestState() {
            currentUser = null;
            authToken = null;
            localStorage.removeItem('bacapedia_token');
            document.getElementById('auth-buttons').classList.remove('hidden');
            document.getElementById('user-profile').classList.add('hidden');
            document.getElementById('nav-kategori-item').classList.add('hidden');
            document.getElementById('nav-anggota-item').classList.add('hidden');
            document.getElementById('btn-tambah-buku').classList.add('hidden');
            renderBookGrid(allBooks);
        }

        function logoutSilently() {
            renderGuestState();
        }

        async function logout() {
            if (authToken) {
                try {
                    await fetch(`${API_BASE}/logout`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${authToken}`
                        }
                    });
                } catch (e) {}
            }
            renderGuestState();
            showToast('Anda telah logout');
        }

        async function handleLogin(e) {
            e.preventDefault();
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;

            try {
                const res = await fetch(`${API_BASE}/login`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                const data = await res.json();
                if (res.ok) {
                    authToken = data.access_token;
                    currentUser = data.data;
                    localStorage.setItem('bacapedia_token', authToken);
                    closeModal('modal-login');
                    renderAuthState();
                    showToast(`Selamat datang kembali, ${currentUser.nama}!`);
                } else {
                    let msg = data.message || 'Login gagal';
                    if (data.errors) {
                        const errKeys = Object.keys(data.errors);
                        if (errKeys.length > 0) msg = data.errors[errKeys[0]][0];
                    }
                    showToast(msg, 'error');
                }
            } catch (err) {
                showToast('Terjadi kesalahan jaringan', 'error');
            }
        }

        async function handleRegister(e) {
            e.preventDefault();
            const payload = {
                user_id: document.getElementById('reg-user-id').value,
                nama: document.getElementById('reg-nama').value,
                email: document.getElementById('reg-email').value,
                password: document.getElementById('reg-password').value,
                role: document.getElementById('reg-role').value
            };

            try {
                const res = await fetch(`${API_BASE}/register`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (res.ok) {
                    authToken = data.access_token;
                    currentUser = data.data;
                    localStorage.setItem('bacapedia_token', authToken);
                    closeModal('modal-register');
                    renderAuthState();
                    showToast('Registrasi berhasil!');
                } else {
                    let msg = data.message || 'Registrasi gagal';
                    if (data.errors) {
                        const errKeys = Object.keys(data.errors);
                        if (errKeys.length > 0) msg = data.errors[errKeys[0]][0];
                    }
                    showToast(msg, 'error');
                }
            } catch (err) {
                showToast('Gagal mendaftar akun', 'error');
            }
        }

        // Tab Navigation
        function switchTab(tabName) {
            document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));

            const allLinks = document.querySelectorAll('.nav-link');

            if (tabName === 'buku') {
                document.getElementById('tab-buku').classList.remove('hidden');
                allLinks[0].classList.add('active');
            } else if (tabName === 'kategori') {
                document.getElementById('tab-kategori').classList.remove('hidden');
                allLinks[1].classList.add('active');
                loadKategoriTable();
            } else if (tabName === 'anggota') {
                document.getElementById('tab-anggota').classList.remove('hidden');
                allLinks[2].classList.add('active');
                loadAnggota();
            } else if (tabName === 'riwayat') {
                document.getElementById('tab-riwayat').classList.remove('hidden');
                const riwayatIdx = currentUser && currentUser.role === 'Admin' ? 3 : 1;
                if (allLinks[riwayatIdx]) allLinks[riwayatIdx].classList.add('active');
                loadRiwayat();
            }
        }

        // Load Books & Categories
        async function loadKoleksiBuku() {
            try {
                const headers = { 'Accept': 'application/json' };
                if (authToken) headers['Authorization'] = `Bearer ${authToken}`;

                const res = await fetch(`${API_BASE}/buku`, { headers });
                const json = await res.json();
                if (res.ok) {
                    allBooks = json.data || [];
                    document.getElementById('stat-total-buku').innerText = allBooks.length;
                    renderBookGrid(allBooks);
                }
            } catch (e) {}
        }

        async function loadKategoriOptions() {
            try {
                const headers = { 'Accept': 'application/json' };
                if (authToken) headers['Authorization'] = `Bearer ${authToken}`;

                const res = await fetch(`${API_BASE}/kategori`, { headers });
                if (res.ok) {
                    const json = await res.json();
                    allCategories = json.data || [];
                } else {
                    // Fallback: Kumpulkan kategori unik dari daftar buku yang ada
                    const catMap = new Map();
                    allBooks.forEach(b => {
                        if (b.kategori && b.kategori.id) {
                            catMap.set(b.kategori.id, b.kategori);
                        }
                    });
                    allCategories = Array.from(catMap.values());
                }

                document.getElementById('stat-total-kategori').innerText = allCategories.length;

                // Populate filters & dropdowns
                const filter = document.getElementById('filter-kategori');
                const formSelect = document.getElementById('buku-kategori-id');
                filter.innerHTML = '<option value="">Semua Kategori</option>';
                formSelect.innerHTML = '<option value="">-- Pilih Kategori --</option>';

                allCategories.forEach(cat => {
                    filter.innerHTML += `<option value="${cat.id}">${cat.nama_kategori}</option>`;
                    formSelect.innerHTML += `<option value="${cat.id}">${cat.nama_kategori}</option>`;
                });
            } catch (e) {}
        }

        function renderBookGrid(books) {
            const container = document.getElementById('book-list-container');
            if (!books || books.length === 0) {
                container.innerHTML = `<div style="grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 3rem;">Belum ada buku tersedia.</div>`;
                return;
            }

            container.innerHTML = books.map(buku => {
                const categoryName = buku.kategori ? buku.kategori.nama_kategori : 'Umum';
                const isAvailable = buku.stok > 0;
                
                return `
                    <div class="book-card glass">
                        <div>
                            <span class="book-badge">${categoryName}</span>
                            <h3 class="book-title">${buku.judul}</h3>
                            <div class="book-author"><i class="fa-solid fa-user-pen"></i> ${buku.penulis}</div>
                            <div class="book-meta">Penerbit: ${buku.penerbit} (${buku.tahun_terbit})</div>
                        </div>

                        <div class="book-footer">
                            <span class="stock-tag ${isAvailable ? 'stock-available' : 'stock-empty'}">
                                <i class="fa-solid ${isAvailable ? 'fa-box' : 'fa-circle-xmark'}"></i>
                                ${isAvailable ? `Stok: ${buku.stok}` : 'Stok Habis'}
                            </span>
                            
                            <button class="btn btn-primary btn-sm" ${!isAvailable ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''} onclick="pinjamBuku(${buku.id})">
                                <i class="fa-solid fa-hand-holding-hand"></i> Pinjam
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function filterBuku() {
            const search = document.getElementById('search-buku').value.toLowerCase();
            const catId = document.getElementById('filter-kategori').value;

            const filtered = allBooks.filter(b => {
                const matchSearch = b.judul.toLowerCase().includes(search) || 
                                    b.penulis.toLowerCase().includes(search) || 
                                    b.penerbit.toLowerCase().includes(search);
                const matchCat = catId === '' || b.kategori_id == catId;
                return matchSearch && matchCat;
            });

            renderBookGrid(filtered);
        }

        // Pinjam Buku Action
        async function pinjamBuku(bukuId) {
            if (!authToken) {
                showToast('Silakan login terlebih dahulu untuk meminjam buku', 'info');
                openModal('modal-login');
                return;
            }

            try {
                const res = await fetch(`${API_BASE}/pinjam`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${authToken}`
                    },
                    body: JSON.stringify({ buku_id: bukuId })
                });
                const data = await res.json();
                if (res.ok) {
                    showToast('Peminjaman buku berhasil!');
                    loadKoleksiBuku();
                } else {
                    showToast(data.message || 'Peminjaman gagal', 'error');
                }
            } catch (err) {
                showToast('Gagal memproses peminjaman', 'error');
            }
        }

        // Admin: Tambah Buku
        async function handleTambahBuku(e) {
            e.preventDefault();
            const payload = {
                buku_id: document.getElementById('buku-id').value,
                judul: document.getElementById('buku-judul').value,
                penulis: document.getElementById('buku-penulis').value,
                penerbit: document.getElementById('buku-penerbit').value,
                kategori_id: parseInt(document.getElementById('buku-kategori-id').value),
                stok: parseInt(document.getElementById('buku-stok').value),
                tahun_terbit: parseInt(document.getElementById('buku-tahun').value)
            };

            try {
                const res = await fetch(`${API_BASE}/buku`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${authToken}`
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (res.ok) {
                    showToast('Buku baru berhasil ditambahkan!');
                    closeModal('modal-tambah-buku');
                    loadKoleksiBuku();
                } else {
                    showToast(data.message || 'Gagal menambah buku', 'error');
                }
            } catch (err) {
                showToast('Gagal menambah buku', 'error');
            }
        }

        // Admin: Kategori Table
        async function loadKategoriTable() {
            try {
                const res = await fetch(`${API_BASE}/kategori`, {
                    headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${authToken}` }
                });
                const json = await res.json();
                if (res.ok) {
                    const tbody = document.getElementById('kategori-table-body');
                    tbody.innerHTML = (json.data || []).map(cat => `
                        <tr>
                            <td>${cat.id}</td>
                            <td><strong>${cat.nama_kategori}</strong></td>
                            <td>
                                <button class="btn btn-danger btn-sm" onclick="hapusKategori(${cat.id})">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    `).join('');
                }
            } catch (e) {}
        }

        async function handleTambahKategori(e) {
            e.preventDefault();
            const nama = document.getElementById('kategori-nama').value;
            try {
                const res = await fetch(`${API_BASE}/kategori`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${authToken}`
                    },
                    body: JSON.stringify({ nama_kategori: nama })
                });
                const data = await res.json();
                if (res.ok) {
                    showToast('Kategori baru berhasil ditambahkan!');
                    closeModal('modal-tambah-kategori');
                    loadKategoriTable();
                    loadKategoriOptions();
                } else {
                    showToast(data.message || 'Gagal membuat kategori', 'error');
                }
            } catch (e) {}
        }

        // Admin: Kelola Anggota
        async function loadAnggota() {
            if (!authToken) return;
            try {
                const res = await fetch(`${API_BASE}/anggota`, {
                    headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${authToken}` }
                });
                const json = await res.json();
                if (res.ok) {
                    const tbody = document.getElementById('anggota-table-body');
                    const users = json.data || [];
                    if (users.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:2rem;">Belum ada anggota terdaftar.</td></tr>`;
                        return;
                    }
                    tbody.innerHTML = users.map(u => {
                        const roleClass = `role-${u.role}`;
                        const joinDate = new Date(u.created_at).toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' });
                        return `
                            <tr>
                                <td>${u.id}</td>
                                <td><code style="background:rgba(255,255,255,0.08);padding:0.2rem 0.5rem;border-radius:6px;font-size:0.85rem;">${u.user_id}</code></td>
                                <td><strong>${u.nama}</strong></td>
                                <td style="color:var(--text-muted);">${u.email}</td>
                                <td><span class="role-pill ${roleClass}">${u.role}</span></td>
                                <td style="color:var(--text-muted);font-size:0.85rem;">${joinDate}</td>
                                <td style="display:flex;gap:0.5rem;">
                                    <select class="filter-select" style="font-size:0.8rem;padding:0.3rem 0.5rem;border-radius:8px;" onchange="updateRoleAnggota(${u.id}, this.value)">
                                        <option ${u.role==='Admin'?'selected':''}>Admin</option>
                                        <option ${u.role==='Petugas'?'selected':''}>Petugas</option>
                                        <option ${u.role==='Anggota'?'selected':''}>Anggota</option>
                                    </select>
                                    <button class="btn btn-danger btn-sm" onclick="hapusAnggota(${u.id})">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    }).join('');
                } else {
                    showToast(json.message || 'Gagal memuat data anggota', 'error');
                }
            } catch (e) {
                showToast('Gagal memuat data anggota', 'error');
            }
        }

        async function updateRoleAnggota(userId, newRole) {
            try {
                const res = await fetch(`${API_BASE}/anggota/${userId}`, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'Authorization': `Bearer ${authToken}` },
                    body: JSON.stringify({ role: newRole })
                });
                const data = await res.json();
                if (res.ok) {
                    showToast(`Role berhasil diubah menjadi ${newRole}`);
                } else {
                    showToast(data.message || 'Gagal mengubah role', 'error');
                    loadAnggota();
                }
            } catch (e) {
                showToast('Gagal mengubah role', 'error');
            }
        }

        async function hapusAnggota(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus anggota ini?')) return;
            try {
                const res = await fetch(`${API_BASE}/anggota/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${authToken}` }
                });
                const data = await res.json();
                if (res.ok) {
                    showToast('Anggota berhasil dihapus!');
                    loadAnggota();
                } else {
                    showToast(data.message || 'Gagal menghapus anggota', 'error');
                }
            } catch (e) {}
        }

        async function hapusKategori(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus kategori ini?')) return;
            try {
                const res = await fetch(`${API_BASE}/kategori/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${authToken}` }
                });
                if (res.ok) {
                    showToast('Kategori berhasil dihapus!');
                    loadKategoriTable();
                    loadKategoriOptions();
                }
            } catch (e) {}
        }

        // Riwayat Peminjaman & Pengembalian
        async function loadRiwayat() {
            if (!authToken) {
                document.getElementById('riwayat-table-body').innerHTML = `<tr><td colspan="8" style="text-align: center; color: var(--text-muted);">Silakan login terlebih dahulu untuk melihat riwayat.</td></tr>`;
                return;
            }

            try {
                const res = await fetch(`${API_BASE}/riwayat`, {
                    headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${authToken}` }
                });
                const json = await res.json();
                if (res.ok) {
                    const list = json.data || [];
                    const activeLoans = list.filter(item => item.status === 'Dipinjam').length;
                    document.getElementById('stat-pinjam-aktif').innerText = activeLoans;

                    const tbody = document.getElementById('riwayat-table-body');
                    if (list.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="8" style="text-align: center; color: var(--text-muted); padding: 2rem;">Belum ada transaksi peminjaman.</td></tr>`;
                        return;
                    }

                    tbody.innerHTML = list.map(item => {
                        const isBorrowed = item.status === 'Dipinjam';
                        const statusBadge = isBorrowed 
                            ? `<span style="padding: 0.25rem 0.6rem; border-radius: 8px; font-size: 0.8rem; background: rgba(245, 158, 11, 0.2); color: #fcd34d;">Dipinjam</span>`
                            : `<span style="padding: 0.25rem 0.6rem; border-radius: 8px; font-size: 0.8rem; background: rgba(16, 185, 129, 0.2); color: #6ee7b7;">Dikembalikan</span>`;

                        const formattedDenda = item.denda > 0 ? `Rp ${item.denda.toLocaleString('id-ID')}` : 'Rp 0';
                        const dendaClass = item.denda > 0 ? 'style="color: var(--danger); font-weight: 700;"' : '';

                        return `
                            <tr>
                                <td>#${item.id}</td>
                                <td>
                                    <strong>${item.buku ? item.buku.judul : '-'}</strong><br>
                                    <small style="color: var(--text-muted);">${item.buku ? item.buku.penulis : ''}</small>
                                </td>
                                <td>${item.user ? `${item.user.nama} (${item.user.role})` : '-'}</td>
                                <td>${item.tanggal_pinjam}</td>
                                <td>${item.tanggal_jatuh_tempo}</td>
                                <td>${statusBadge}</td>
                                <td ${dendaClass}>${formattedDenda}</td>
                                <td>
                                    ${isBorrowed ? `
                                        <button class="btn btn-primary btn-sm" onclick="kembalikanBuku(${item.id})">
                                            <i class="fa-solid fa-rotate-left"></i> Kembalikan
                                        </button>
                                    ` : '<span style="color: var(--text-muted); font-size: 0.85rem;"><i class="fa-solid fa-check"></i> Selesai</span>'}
                                </td>
                            </tr>
                        `;
                    }).join('');
                }
            } catch (e) {}
        }

        async function kembalikanBuku(peminjamId) {
            try {
                const res = await fetch(`${API_BASE}/kembali/${peminjamId}`, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${authToken}` }
                });
                const data = await res.json();
                if (res.ok) {
                    const message = data.data && data.data.denda > 0 
                        ? `Buku berhasil dikembalikan! Denda Keterlambatan: Rp ${data.data.denda.toLocaleString('id-ID')}`
                        : 'Buku berhasil dikembalikan!';
                    showToast(message);
                    loadRiwayat();
                    loadKoleksiBuku();
                } else {
                    showToast(data.message || 'Pengembalian gagal', 'error');
                }
            } catch (e) {
                showToast('Gagal memproses pengembalian', 'error');
            }
        }
    </script>
</body>
</html>
