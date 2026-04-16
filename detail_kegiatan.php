<?php
include 'koneksi.php';

// 🔒 AMAN: Cast ke integer dan validasi
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Cegah ID negatif atau 0
if ($id <= 0) {
    header("location: index.php");
    exit();
}

// Query data kegiatan berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE id = $id");

// Cek error query
if (!$query) {
    header("location: index.php");
    exit();
}

$d = mysqli_fetch_array($query);

// Jika data tidak ditemukan, redirect ke halaman utama
if (!$d) {
    header("location: index.php");
    exit();
}

// Ambil data kegiatan lainnya (rekomendasi) - AMAN & EFISIEN
$query_lain = mysqli_query($koneksi, "SELECT id, judul, gambar, deskripsi, tanggal_input FROM kegiatan WHERE id != $id ORDER BY tanggal_input DESC LIMIT 3");

// Fungsi helper untuk validasi gambar detail
function getValidImagePath($gambar) {
    if (!empty($gambar) && file_exists('assets/img/' . $gambar)) {
        return 'assets/img/' . htmlspecialchars($gambar);
    }
    return 'https://placehold.co/1200x600/0f1a2f/e8a020?text=Gambar+Tidak+Tersedia';
}

// Fungsi helper untuk validasi gambar card
function getValidImagePathCard($gambar) {
    if (!empty($gambar) && file_exists('assets/img/' . $gambar)) {
        return 'assets/img/' . htmlspecialchars($gambar);
    }
    return 'https://placehold.co/600x400/0f1a2f/e8a020?text=Kegiatan';
}

// Fungsi untuk format tanggal yang aman
function safeDateFormat($dateString, $format = 'd F Y') {
    $timestamp = strtotime($dateString);
    if ($timestamp === false || $timestamp <= 0) {
        return date($format);
    }
    return date($format, $timestamp);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($d['judul']); ?> - SMKN 1 Dlanggu</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700;1,900&family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg:       #0a1120;
            --surface:  #0f1a2f;
            --surface2: #142542;
            --navy:     #13315c;
            --border:   rgba(255,255,255,.1);
            --border2:  rgba(255,255,255,.12);
            --gold:     #e8a020;
            --gold2:    #f0b340;
            --gold-dim: rgba(232,160,32,.12);
            --white:    #f0ede8;
            --muted:    #7a7d8a;
            --muted2:   #a0a3b1;
            --r:        4px;
            --r2:       10px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Sora', sans-serif;
            background: var(--bg);
            color: var(--white);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* subtle grain */
        body::after {
            content: '';
            position: fixed; inset: 0;
            pointer-events: none;
            z-index: 9998;
            opacity: .035;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='g'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23g)'/%3E%3C/svg%3E");
            background-size: 180px;
        }

        /* ── NAVBAR ── */
        .navbar-custom {
            background: rgba(10,17,32,.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 0.85rem 0;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .navbar-brand-text {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--white) !important;
            letter-spacing: -.3px;
        }
        .navbar-brand-text span { color: var(--gold); }
        .nav-link-custom {
            color: rgba(255,255,255,.78) !important;
            font-weight: 500;
            font-size: .85rem;
            padding: .4rem .85rem !important;
            border-radius: 8px;
            transition: background .2s, color .2s;
        }
        .nav-link-custom:hover { background: rgba(255,255,255,.08); color: var(--white) !important; }
        .btn-login {
            background: var(--gold);
            color: var(--bg) !important;
            font-weight: 700;
            border-radius: 8px;
            padding: .4rem 1.1rem !important;
            font-size: .85rem;
            transition: all .2s;
        }
        .btn-login:hover { background: var(--gold2); transform: translateY(-1px); }

        /* ── DETAIL IMAGE ── */
        .detail-image-wrapper {
            text-align: center;
            width: 100%;
            max-width: 100%;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, var(--surface) 0%, var(--surface2) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            border-radius: 24px;
            border: 1px solid var(--border);
        }

        .detail-image {
            width: auto;
            max-width: 100%;
            height: auto;
            max-height: 500px;
            object-fit: contain;
            border-radius: 12px;
            transition: filter .3s ease;
        }

        .detail-image:hover {
            filter: brightness(1.08);
        }

        /* ── DETAIL CONTENT ── */
        .detail-container {
            background: linear-gradient(135deg, var(--surface) 0%, var(--surface2) 100%);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 2.5rem;
            margin: 0;
            transition: all .4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .detail-container::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(232,160,32,.05) 0%, transparent 70%);
            pointer-events: none;
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, -30px); }
        }

        .detail-container > * {
            position: relative;
            z-index: 1;
        }

        .detail-date {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--gold-dim), rgba(232,160,32,.08));
            color: var(--gold);
            font-size: .8rem;
            font-weight: 600;
            padding: .6rem 1.2rem;
            border-radius: 30px;
            letter-spacing: .6px;
            margin-bottom: 1.8rem;
            border: 1px solid rgba(232,160,32,.3);
            backdrop-filter: blur(10px);
        }

        .detail-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 900;
            color: var(--white);
            margin-bottom: 1.8rem;
            line-height: 1.1;
            text-shadow: 0 2px 10px rgba(0,0,0,.3);
        }

        .detail-description {
            font-size: 1.05rem;
            line-height: 1.9;
            color: var(--muted2);
            text-align: justify;
        }
        .detail-description p { 
            margin-bottom: 1.4rem;
            opacity: 0;
            animation: fadeInText .6s ease forwards;
        }

        .detail-description p:nth-child(1) { animation-delay: .1s; }
        .detail-description p:nth-child(2) { animation-delay: .2s; }
        .detail-description p:nth-child(3) { animation-delay: .3s; }
        .detail-description p:nth-child(4) { animation-delay: .4s; }
        .detail-description p:nth-child(n+5) { animation-delay: .5s; }

        @keyframes fadeInText {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(232,160,32,.1);
            color: var(--gold);
            border: 1.5px solid var(--gold);
            border-radius: 40px;
            padding: 12px 28px;
            font-weight: 600;
            font-size: .9rem;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 1.5rem;
        }
        .btn-back:hover {
            background: var(--gold);
            color: var(--bg);
            transform: translateX(-8px);
            box-shadow: 0 10px 30px rgba(232,160,32,.3);
        }

        /* Divider */
        .divider-custom {
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            margin: 3rem 0;
        }

        /* Card Kegiatan Lain */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 14px;
            text-shadow: 0 2px 8px rgba(0,0,0,.2);
        }
        .section-title i { 
            color: var(--gold); 
            font-size: 2rem;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        
        .card-kegiatan {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            transition: all .4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            text-decoration: none;
            display: block;
            position: relative;
        }

        .card-kegiatan::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(232,160,32,.1) 0%, transparent 100%);
            opacity: 0;
            transition: opacity .3s ease;
            pointer-events: none;
        }

        .card-kegiatan:hover {
            border-color: var(--gold);
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 20px 50px rgba(232,160,32,.2), 0 0 40px rgba(232,160,32,.1);
        }

        .card-kegiatan:hover::after {
            opacity: 1;
        }

        .card-img-wrap {
            overflow: hidden;
            height: 200px;
            background: var(--surface2);
            position: relative;
        }
        .card-img-wrap::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(180deg, transparent 50%, rgba(10,17,32,.9) 100%);
            pointer-events: none;
            z-index: 1;
        }
        .card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-kegiatan:hover .card-img-wrap img { 
            transform: scale(1.08) rotate(1deg);
        }
        .card-body-custom { 
            padding: 1.5rem; 
        }
        .card-date {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--gold);
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: .8rem;
        }
        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--white);
            line-height: 1.35;
            margin-bottom: .7rem;
            transition: color .2s;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .card-kegiatan:hover .card-title { 
            color: var(--gold2);
        }
        .card-desc {
            font-size: .85rem;
            color: var(--muted);
            line-height: 1.7;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 1rem;
        }
        .btn-read-more-sm {
            background: transparent;
            color: var(--gold);
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-read-more-sm:hover {
            gap: 14px;
            color: var(--gold2);
        }

        /* Empty state */
        .empty-recommend {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, var(--surface) 0%, var(--surface2) 100%);
            border: 1px solid var(--border);
            border-radius: 18px;
            color: var(--muted);
        }

        .empty-recommend i {
            font-size: 3rem;
            opacity: .4;
            margin-bottom: 1rem;
        }

        /* ── FOOTER ── */
        .footer {
            border-top: 1px solid var(--border);
            background: var(--bg);
            color: var(--muted);
            text-align: center;
            font-size: .8rem;
            padding: 2rem 0;
            margin-top: 4rem;
        }
        .footer a { 
            color: var(--gold); 
            text-decoration: none; 
            transition: all .2s;
            font-weight: 600;
        }
        .footer a:hover { 
            color: var(--gold2);
        }

        /* ── ANIMATIONS ── */
        .fade-up {
            opacity: 0;
            transform: translateY(40px);
            animation: fadeUp .7s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
        .delay-1 { animation-delay: 0s; }
        .delay-2 { animation-delay: .15s; }
        .delay-3 { animation-delay: .3s; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .detail-image-wrapper {
                padding: 1.5rem;
            }
            .detail-container { 
                padding: 1.8rem;
                border-radius: 20px;
            }
            .detail-container::before {
                width: 400px;
                height: 400px;
            }
            .detail-title { 
                font-size: 1.8rem;
            }
            .section-title { 
                font-size: 1.4rem;
            }
            .card-img-wrap { 
                height: 180px;
            }
            .nav-link-custom:not(.btn-login) { 
                display: none;
            }
        }

        @media (max-width: 480px) {
            .detail-image-wrapper {
                padding: 1rem;
            }
            .detail-container {
                padding: 1.5rem;
            }
            .detail-title {
                font-size: 1.5rem;
            }
            .btn-back {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<!-- ═══════════════════════════ NAVBAR ═══════════════════════════ -->
<nav class="navbar-custom">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="index.php" class="navbar-brand-text text-decoration-none">
            <i class="bi bi-mortarboard-fill me-2"></i>SMKN&nbsp;1&nbsp;<span>Dlanggu</span>
        </a>
        <div class="d-flex align-items-center gap-1">
            <a href="index.php" class="nav-link-custom"><i class="bi bi-house me-1"></i>Home</a>
            <a href="index.php#hubungi" class="nav-link-custom"><i class="bi bi-telephone me-1"></i>Hubungi</a>
            <a href="login.php" class="nav-link-custom btn-login ms-2"><i class="bi bi-box-arrow-in-right me-1"></i>Admin</a>
        </div>
    </div>
</nav>

<!-- ═══════════════════════════ DETAIL KEGIATAN ═══════════════════════════ -->
<section class="container my-4">
    <a href="index.php" class="btn-back fade-up">
        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
    </a>

    <div class="detail-image-wrapper fade-up delay-1" style="margin: 0 auto;">
        <img src="<?php echo getValidImagePath($d['gambar']); ?>" 
            class="detail-image" 
            alt="<?php echo htmlspecialchars($d['judul']); ?>"
            loading="lazy"
            onerror="this.src='https://placehold.co/1200x600/0f1a2f/e8a020?text=Kegiatan'">
    </div>

    <div class="detail-container fade-up delay-2">
        
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 1.5rem; flex-wrap: wrap;">
            <div class="detail-date">
                <i class="bi bi-calendar3"></i>
                <span><?php echo safeDateFormat($d['tanggal_input']); ?></span>
            </div>
            <div class="detail-date" style="background: rgba(19,49,92,.3); color: var(--white); border: 1px solid var(--border);">
                <i class="bi bi-clock"></i>
                <span><?php echo safeDateFormat($d['tanggal_input'], 'H:i'); ?> WIB</span>
            </div>
        </div>
        
        <h1 class="detail-title"><?php echo htmlspecialchars($d['judul']); ?></h1>
        
        <div class="detail-description">
            <?php 
            if (!empty($d['deskripsi'])) {
                $desc = htmlspecialchars($d['deskripsi']);
                $paragraphs = array_filter(array_map('trim', explode("\n", $desc)));
                if (count($paragraphs) > 0) {
                    foreach ($paragraphs as $para) {
                        if (!empty($para)) {
                            echo '<p>' . nl2br($para) . '</p>';
                        }
                    }
                } else {
                    echo '<p>' . nl2br($desc) . '</p>';
                }
            } else {
                echo '<p class="text-muted">Tidak ada deskripsi untuk kegiatan ini.</p>';
            }
            ?>
        </div>
    </div>

    <!-- Kegiatan Lainnya -->
    <?php if(mysqli_num_rows($query_lain) > 0): ?>
    <div class="divider-custom"></div>
    
    <div class="mt-4 fade-up delay-2">
        <h3 class="section-title">
            <i class="bi bi-newspaper"></i> 
            Kegiatan Lainnya
        </h3>
        <div class="row g-4">
            <?php 
            $delay = 3;
            while($lain = mysqli_fetch_array($query_lain)): 
                $delay_class = 'delay-' . min($delay, 3);
            ?>
            <div class="col-12 col-sm-6 col-lg-4 fade-up <?php echo $delay_class; ?>">
                <a href="detail_kegiatan.php?id=<?php echo $lain['id']; ?>" class="card-kegiatan">
                    <div class="card-img-wrap">
                        <img src="<?php echo getValidImagePathCard($lain['gambar']); ?>"
                             alt="<?php echo htmlspecialchars($lain['judul']); ?>"
                             loading="lazy"
                             onerror="this.src='https://placehold.co/600x400/0f1a2f/e8a020?text=Kegiatan'">
                    </div>
                    <div class="card-body-custom">
                        <div class="card-date">
                            <i class="bi bi-calendar3"></i>
                            <?php echo safeDateFormat($lain['tanggal_input']); ?>
                        </div>
                        <h4 class="card-title"><?php echo htmlspecialchars($lain['judul']); ?></h4>
                        <p class="card-desc">
                            <?php 
                            $desc_short = htmlspecialchars(substr(strip_tags($lain['deskripsi']), 0, 100));
                            echo $desc_short . (strlen(strip_tags($lain['deskripsi'])) > 100 ? '...' : '');
                            ?>
                        </p>
                        <span class="btn-read-more-sm">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>
                </a>
            </div>
            <?php 
            $delay++;
            endwhile; 
            ?>
        </div>
    </div>
    <?php else: ?>
    <div class="empty-recommend fade-up delay-2">
        <i class="bi bi-inbox" style="font-size: 2rem; opacity: .5;"></i>
        <p class="mt-2">Belum ada kegiatan lainnya.</p>
    </div>
    <?php endif; ?>
</section>

<!-- ═══════════════════════════ FOOTER ═══════════════════════════ -->
<footer class="footer">
    <div class="container">
        &copy; <?php echo date('Y'); ?> SMK Negeri 1 Dlanggu — Mojokerto.
        Dibuat oleh <a href="#">Nadia Nisrina Dzun Nuraini</a>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>