<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
require_once 'config/koneksi.php';

// Ambil Statistik Real-time dari Database
$total_produk     = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk"));
$total_transaksi  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM penjualan"));
$total_user       = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users"));

// Ambil Total Pendapatan
$q_pendapatan     = mysqli_query($koneksi, "SELECT SUM(total_harga) AS total FROM penjualan");
$d_pendapatan     = mysqli_fetch_assoc($q_pendapatan);
$total_pendapatan = $d_pendapatan['total'] ?? 0;

// Ambil 5 Transaksi Terakhir
$recent_tx = mysqli_query($koneksi, "SELECT p.*, u.nama_lengkap FROM penjualan p LEFT JOIN users u ON p.id_user = u.id ORDER BY p.tanggal DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analytics - Hanan POS Premium</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #090d16;
            color: #f1f5f9;
            display: flex;
            min-height: 100vh;
            padding: 0;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 270px;
            background: #0f172a;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            padding: 32px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 100vh;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 36px;
            padding-left: 8px;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            color: #ffffff;
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.4);
        }

        .brand-text {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        .nav-section {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #475569;
            margin: 20px 0 10px 8px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 13.5px;
            transition: all 0.25s ease;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(99, 102, 241, 0.12);
            color: #818cf8;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .user-profile {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 16px;
        }

        .btn-logout {
            display: block;
            margin-top: 12px;
            text-align: center;
            padding: 9px;
            background: rgba(244, 63, 94, 0.12);
            border: 1px solid rgba(244, 63, 94, 0.25);
            color: #fb7185;
            border-radius: 10px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: #ffffff;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 40px;
            background: #090d16;
            overflow-y: auto;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 36px;
        }

        .page-title h1 {
            font-size: 26px;
            font-weight: 800;
            color: #ffffff;
        }

        .page-title p {
            font-size: 13.5px;
            color: #64748b;
            margin-top: 4px;
        }

        .quick-action-btn {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13.5px;
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
            transition: all 0.2s;
        }

        .quick-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(79, 70, 229, 0.5);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 36px;
        }

        .stat-card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 24px;
            position: relative;
            backdrop-filter: blur(12px);
        }

        .stat-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: #ffffff;
            margin-top: 8px;
        }

        .stat-tag {
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 99px;
            display: inline-block;
            margin-top: 10px;
        }

        /* Table Section */
        .content-card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 28px;
            backdrop-filter: blur(12px);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-header h3 {
            font-size: 17px;
            font-weight: 700;
            color: #ffffff;
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .modern-table th {
            padding: 12px 16px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .modern-table td {
            padding: 16px;
            font-size: 13.5px;
            color: #cbd5e1;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .modern-table tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }

        .status-badge {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
            padding: 4px 12px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 700;
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div>
            <div class="brand-logo">
                <div class="brand-icon">H</div>
                <span class="brand-text">KASIR HANAN</span>
            </div>

            <div class="nav-section">Main Menu</div>
            <nav class="nav-menu">
                <a href="dashboard.php" class="nav-item active">📊 Dashboard</a>
                <a href="kasir/index.php" class="nav-item">🛒 Transaksi Kasir</a>
                <a href="produk/index.php" class="nav-item">📦 Data Produk</a>
                <a href="transaksi/riwayat.php" class="nav-item">📜 Riwayat Penjualan</a>
                <a href="user/index.php" class="nav-item">👥 Manajemen User</a>
            </nav>
        </div>

        <div class="user-profile">
            <div style="font-size: 13px; font-weight: 700; color: #ffffff;"><?= $_SESSION['nama_lengkap']; ?></div>
            <div style="font-size: 11px; color: #64748b; margin-top: 2px; text-transform: capitalize;"><?= $_SESSION['role']; ?> Mode</div>
            <a href="logout.php" class="btn-logout">Keluar Sistem</a>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1>Overview Dashboard</h1>
                <p>Pantau performa penjualan dan inventaris toko Anda secara komprehensif.</p>
            </div>
            <a href="kasir/index.php" class="quick-action-btn">+Transaksi Baru</a>
        </div>

        <!-- 4 Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Omset</div>
                <div class="stat-value" style="color: #38bdf8;">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></div>
                <span class="stat-tag" style="background: rgba(56, 189, 248, 0.1); color: #38bdf8;">Real-time Total</span>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value" style="color: #818cf8;"><?= $total_transaksi; ?></div>
                <span class="stat-tag" style="background: rgba(129, 140, 248, 0.1); color: #818cf8;">Transaksi Sukses</span>
            </div>
            <div class="stat-card">
                <div class="stat-label">Jumlah Produk</div>
                <div class="stat-value" style="color: #34d399;"><?= $total_produk; ?></div>
                <span class="stat-tag" style="background: rgba(52, 211, 153, 0.1); color: #34d399;">Item Terdaftar</span>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pengguna Sistem</div>
                <div class="stat-value" style="color: #f472b6;"><?= $total_user; ?></div>
                <span class="stat-tag" style="background: rgba(244, 114, 182, 0.1); color: #f472b6;">Admin & Kasir</span>
            </div>
        </div>

        <!-- Tabel Transaksi Terbaru -->
        <div class="content-card">
            <div class="card-header">
                <h3>Transaksi Penjualan Terbaru</h3>
                <a href="transaksi/riwayat.php" style="color: #818cf8; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat Semua →</a>
            </div>

            <table class="modern-table">
                <thead>
                    <tr>
                        <th>No Faktur</th>
                        <th>Tanggal & Waktu</th>
                        <th>Kasir Bertugas</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($recent_tx) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($recent_tx)): ?>
                            <tr>
                                <td style="font-weight: 700; color: #ffffff;"><?= $row['no_faktur']; ?></td>
                                <td><?= date('d M Y - H:i', strtotime($row['tanggal'])); ?></td>
                                <td><?= $row['nama_lengkap'] ?? 'System'; ?></td>
                                <td style="font-weight: 700; color: #34d399;">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                <td><span class="status-badge">Selesai</span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b; padding: 24px;">Belum ada riwayat transaksi penjualan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>