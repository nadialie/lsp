<?php
session_start();
include 'koneksi.php';

if ($_SESSION['status'] != "login") {
    header("location:login.php");
}

$data = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY id DESC");
$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — SMKN 1 Dlanggu</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Blue & Gold Theme - Light & Elegant */
            --bg-light:     #f0f4f8;
            --card-white:   #ffffff;
            --navy:         #1e3a5f;
            --navy-light:   #2c4e7a;
            --navy-soft:    #e8f0f8;
            --gold:         #d4af37;
            --gold-light:   #f5e6a3;
            --gold-soft:    #fef8e7;
            --text-dark:    #1e293b;
            --text-soft:    #5b6e8c;
            --text-muted:   #8ba0bc;
            --border-light: #e2e8f0;
            --danger:       #ef4444;
            --danger-light: #fee2e2;
            --success:      #10b981;
            --success-light:#d1fae5;
            --shadow-sm:    0 2px 8px rgba(0,0,0,0.04);
            --shadow-md:    0 8px 24px rgba(0,0,0,0.06);
            --shadow-lg:    0 16px 40px rgba(0,0,0,0.08);
            --radius-sm:    12px;
            --radius-md:    16px;
            --radius-lg:    20px;
            --sidebar-w:    270px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--card-white);
            z-index: 100;
            border-right: 1px solid var(--border-light);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 28px 24px;
            border-bottom: 1px solid var(--border-light);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: var(--gold);
            box-shadow: var(--shadow-sm);
        }

        .brand-text h3 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
            letter-spacing: -0.3px;
        }

        .brand-text p {
            font-size: 0.65rem;
            color: var(--text-soft);
            margin: 0;
            font-weight: 500;
        }

        .sidebar-nav {
            padding: 24px 16px;
            flex: 1;
        }

        .nav-label {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--text-muted);
            text-transform: uppercase;
            padding: 8px 12px;
            margin-bottom: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-soft);
            text-decoration: none;
            transition: all 0.25s ease;
            margin-bottom: 6px;
        }

        .nav-item i {
            font-size: 1.2rem;
            width: 24px;
        }

        .nav-item:hover {
            background: var(--navy-soft);
            color: var(--navy);
        }

        .nav-item.active {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            color: white;
            box-shadow: var(--shadow-sm);
        }

        .nav-item.active i {
            color: var(--gold);
        }

        .sidebar-footer {
            padding: 20px 16px;
            border-top: 1px solid var(--border-light);
        }

        .logout-btn {
            color: var(--danger);
        }

        .logout-btn:hover {
            background: var(--danger-light);
            color: var(--danger);
        }

        /* ── MAIN CONTENT ── */
        .main-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            padding: 24px 32px;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .greeting h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
            letter-spacing: -0.5px;
        }

        .greeting p {
            font-size: 0.8rem;
            color: var(--text-soft);
            margin: 4px 0 0;
        }

        .admin-card {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--card-white);
            padding: 8px 20px 8px 16px;
            border-radius: 50px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
        }

        .admin-avatar {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--gold) 0%, var(--navy) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1rem;
        }

        .admin-info {
            text-align: right;
        }

        .admin-info .name {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--navy);
        }

        .admin-info .role {
            font-size: 0.65rem;
            color: var(--text-muted);
        }

        /* ── STAT CARDS ── */

        .stat-card {
            background: var(--card-white);
            border-radius: var(--radius-md);
            padding: 24px;
            border: 1px solid var(--border-light);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--gold) 0%, var(--navy) 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-header span {
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .stat-icon.blue-soft { background: var(--navy-soft); color: var(--navy); }
        .stat-icon.gold-soft { background: var(--gold-soft); color: var(--gold); }
        .stat-icon.green-soft { background: var(--success-light); color: var(--success); }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--navy);
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--text-soft);
            font-weight: 500;
        }

        /* ── TABLE CARD ── */
        .table-wrapper {
            padding: 0 32px 32px;
        }

        .table-card {
            background: var(--card-white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-light);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .table-header {
            padding: 24px 28px;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .table-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-header h3 i {
            color: var(--gold);
            font-size: 1.3rem;
        }

        .count-badge {
            background: var(--gold-soft);
            color: var(--gold);
            font-size: 0.7rem;
            font-weight: 600;
            padding: 2px 10px;
            border-radius: 30px;
            margin-left: 8px;
        }

        .btn-add {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 22px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30,58,95,0.3);
            color: white;
        }

        .btn-view {
            background: transparent;
            border: 1px solid var(--border-light);
            color: var(--text-soft);
            border-radius: 12px;
            padding: 8px 18px;
            font-size: 0.75rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-view:hover {
            background: var(--navy-soft);
            color: var(--navy);
            border-color: var(--gold-light);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: var(--bg-light);
            color: var(--text-soft);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border-light);
        }

        .table tbody td {
            padding: 16px 20px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-light);
            font-size: 0.85rem;
            color: var(--text-dark);
        }

        .table tbody tr:hover {
            background: var(--bg-light);
        }

        .activity-title {
            font-weight: 600;
            color: var(--navy);
        }

        .date-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.7rem;
            background: var(--bg-light);
            padding: 4px 12px;
            border-radius: 30px;
            color: var(--text-soft);
        }

        .desc-cell {
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: var(--text-soft);
        }

        .img-preview {
            width: 56px;
            height: 48px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--border-light);
        }

        .btn-edit {
            background: var(--gold-soft);
            color: var(--gold);
            border: none;
            border-radius: 10px;
            padding: 6px 14px;
            font-size: 0.7rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-edit:hover {
            background: var(--gold);
            color: white;
        }

        .btn-delete {
            background: var(--danger-light);
            color: var(--danger);
            border: none;
            border-radius: 10px;
            padding: 6px 14px;
            font-size: 0.7rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 3.5rem;
            color: var(--gold-light);
            margin-bottom: 16px;
            display: block;
        }

        .empty-state p {
            color: var(--text-soft);
            margin-bottom: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-wrap {
                margin-left: 0;
            }
            .topbar {
                padding: 20px;
                flex-direction: column;
                align-items: flex-start;
            }
            .table-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<!-- ═══ SIDEBAR ═══ -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo">
            <div class="logo-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="brand-text">
                <h3>SMKN 1 Dlanggu</h3>
                <p>Admin Panel</p>
            </div>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>
        <a href="admin_dashboard.php" class="nav-item active">
            <i class="bi bi-grid-3x3-gap-fill"></i> Dashboard
        </a>
        <a href="index.php" target="_blank" class="nav-item">
            <i class="bi bi-eye"></i> Lihat Website
        </a>
    </div>

    <div class="sidebar-footer">
        <a href="logout.php" class="nav-item logout-btn">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</aside>

<!-- ═══ MAIN CONTENT ═══ -->
<div class="main-wrap">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="greeting">
            <h1>SMKN 1 Dlanggu ✨</h1>
            <p>Kelola dan pantau seluruh kegiatan sekolah</p>
        </div>
        <div class="admin-card">
            <div class="admin-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="admin-info">
                <div class="name">Admin</div>
                <div class="role">Super Admin</div>
            </div>
        </div>
    </div>


    <!-- TABLE SECTION -->
    <div class="table-wrapper">
        <div class="table-card">
            <div class="table-header">
                <h3>
                    <i class="bi bi-table"></i> Data Kegiatan
                    <span class="count-badge"><?php echo $total; ?> item</span>
                </h3>
                <div style="display: flex; gap: 12px;">
                    <a href="tambah_kegiatan.php" class="btn-add">
                        <i class="bi bi-plus-lg"></i> Tambah Kegiatan
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50px">No</th>
                            <th>Judul Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Gambar</th>
                            <th style="width: 140px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total == 0): ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <p>Belum ada data kegiatan. Yuk tambah kegiatan pertama!</p>
                                        <a href="tambah_kegiatan.php" class="btn-add">
                                            <i class="bi bi-plus-lg"></i> Tambah Kegiatan
                                        </a>
                                    </div>
                                  </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; while ($d = mysqli_fetch_array($data)) : ?>
                            <tr>
                                <td class="text-muted"><?php echo $no++; ?></td>
                                <td>
                                    <div class="activity-title"><?php echo htmlspecialchars($d['judul']); ?></div>
                                </td>
                                <td>
                                    <span class="date-chip">
                                        <i class="bi bi-calendar3"></i>
                                        <?php echo date('d M Y', strtotime($d['tanggal_input'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="desc-cell" title="<?php echo htmlspecialchars($d['deskripsi']); ?>">
                                        <?php echo htmlspecialchars(substr($d['deskripsi'], 0, 55)) . (strlen($d['deskripsi']) > 55 ? '...' : ''); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($d['gambar'])): ?>
                                        <img src="assets/img/<?php echo htmlspecialchars($d['gambar']); ?>"
                                             class="img-preview"
                                             alt="<?php echo htmlspecialchars($d['judul']); ?>"
                                             onerror="this.src='https://placehold.co/56x48/e2e8f0/d4af37?text=📷'">
                                    <?php else: ?>
                                        <img src="https://placehold.co/56x48/e2e8f0/d4af37?text=📷" class="img-preview">
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="edit_kegiatan.php?id=<?php echo $d['id']; ?>" class="btn-edit">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="hapus_kegiatan.php?id=<?php echo $d['id']; ?>"
                                           class="btn-delete"
                                           onclick="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>