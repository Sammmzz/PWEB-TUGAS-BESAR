<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="brand-logo" aria-label="Logo Nada">
                <i class="bi bi-music-note-beamed"></i>
                </div>
                <span class="brand-name">Admin Panel</span>
            </div>

            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item active">
                    <span>Dashboard</span>
                </a>
                <a href="produk.php" class="nav-item">
                    <span>Produk</span>
                </a>
                <a href="testimoni.php" class="nav-item">
                    <span>Testimoni</span>
                </a>
                <a href="contact.php" class="nav-item">
                    <span>Contact</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="../auth/logout.php" class="logout-btn">Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="topbar">
                <div>
                    <h2>Selamat datang, Admin</h2>
                    <p class="subtitle">Kelola data produk, testimoni, dan pesan masuk dari satu tempat.</p>
                </div>
                <div class="user-badge">Admin</div>
            </header>

            <!-- Kartu Ringkasan -->
            <section class="stats-grid">
                <div class="stat-card">
                    <span class="stat-label">Total Produk</span>
                    <h3 class="stat-value">24</h3>
                    <a href="produk.php" class="stat-link">Kelola Produk &rarr;</a>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Total Testimoni</span>
                    <h3 class="stat-value">18</h3>
                    <a href="testimoni.php" class="stat-link">Kelola Testimoni &rarr;</a>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Pesan Contact</span>
                    <h3 class="stat-value">7</h3>
                    <a href="contact.php" class="stat-link">Lihat Pesan &rarr;</a>
                </div>
            </section>

            <!-- Area Konten Utama -->
            <section class="content-card">
                <div class="card-header">
                    <h3>Ringkasan Aktivitas</h3>
                </div>
                <p class="card-text">
                    Pilih salah satu menu di sidebar sebelah kiri untuk menambah, mengubah, atau menghapus data <strong>Produk</strong>, <strong>Testimoni</strong>, maupun melihat pesan dari halaman <strong>Contact</strong>.
                </p>
            </section>
        </main>
    </div>
</body>
</html>