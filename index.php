<?php
include 'koneksi.php';
$query   = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY id DESC");
$rows    = [];
while ($r = mysqli_fetch_assoc($query)) $rows[] = $r;

// Simpan total sebelum manipulasi array
$total_all = count($rows);

$featured  = array_shift($rows);          // kegiatan pertama → hero card besar
$secondary = array_splice($rows, 0, 2);   // 2 berikutnya → kolom tengah
// sisa $rows → grid bawah
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SMKN 1 Dlanggu</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700;1,900&family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
/* ═══════════════════════════════════════
   TOKENS — NAVY & GOLD THEME
═══════════════════════════════════════ */
:root {
  --bg:       #0a1120;
  --surface:  #0f1a2f;
  --surface2: #22385f;
  --navy:     #13315c;
  --border:   rgba(255,255,255,.07);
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

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }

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

/* ═══════════════════════════════════════
   NAV
═══════════════════════════════════════ */
.nav-bar {
  position: sticky; top: 0; z-index: 900;
  background: rgba(10,17,32,.85);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--border);
}
.nav-inner {
  max-width: 1280px; margin: auto;
  padding: 1rem 2rem;
  display: flex; align-items: center; justify-content: space-between;
  gap: 1rem;
}
.brand {
  display: flex; align-items: center; gap: .75rem;
  text-decoration: none;
}
.brand-mark {
  width: 34px; height: 34px;
  border: 1.5px solid var(--gold);
  border-radius: var(--r);
  display: flex; align-items: center; justify-content: center;
  color: var(--gold);
  font-size: .95rem;
  flex-shrink: 0;
}
.brand-text {
  font-family: 'Playfair Display', serif;
  font-size: .98rem;
  font-weight: 700;
  color: var(--white);
  line-height: 1.2;
}
.brand-text small {
  display: block;
  font-family: 'Sora', sans-serif;
  font-size: .58rem;
  font-weight: 500;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--muted);
}
.nav-links { display: flex; align-items: center; gap: .1rem; }
.nav-link {
  font-size: .78rem; font-weight: 500;
  color: var(--muted2);
  text-decoration: none;
  padding: .4rem .75rem;
  border-radius: var(--r2);
  transition: color .2s, background .2s;
  letter-spacing: .3px;
}
.nav-link:hover { color: var(--white); background: rgba(255,255,255,.05); }
.nav-btn {
  font-size: .75rem; font-weight: 600;
  color: var(--bg) !important;
  background: var(--gold);
  border: none;
  padding: .42rem 1rem;
  border-radius: var(--r);
  text-decoration: none;
  letter-spacing: .5px;
  text-transform: uppercase;
  margin-left: .5rem;
  transition: background .2s, transform .15s;
  display: inline-flex; align-items: center; gap: .35rem;
}
.nav-btn:hover { background: var(--gold2); transform: translateY(-1px); }

/* ═══════════════════════════════════════
   HERO — full-bleed editorial masthead
═══════════════════════════════════════ */
.masthead {
  min-height: 100svh;
  display: grid;
  grid-template-rows: 1fr auto;
  position: relative;
  overflow: hidden;
  border-bottom: 1px solid var(--border);
}
/* diagonal light sweep - navy/gold accent */
.masthead::before {
  content: '';
  position: absolute; inset: 0;
  background:
    radial-gradient(ellipse 80% 60% at 70% 50%, rgba(232,160,32,.07) 0%, transparent 70%),
    radial-gradient(ellipse 60% 80% at 10% 80%, rgba(255,255,255,.03) 0%, transparent 60%);
  pointer-events: none;
}
/* thin horizontal rule */
.masthead::after {
  content: '';
  position: absolute;
  left: 0; right: 0; bottom: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--gold), transparent);
  opacity: .45;
}

.mh-grid {
  max-width: 1280px; margin: auto;
  padding: 1rem 2rem 5rem;
  display: grid;
  grid-template-columns: 1fr 420px;
  gap: 4rem;
  align-items: end;
  position: relative; z-index: 2;
}

/* Left column — headline */
.mh-eyebrow {
  display: inline-flex; align-items: center; gap: .55rem;
  font-size: .65rem; font-weight: 700;
  letter-spacing: 3px; text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 1.6rem;
}
.mh-eyebrow::before {
  content: '';
  display: block;
  width: 28px; height: 1px;
  background: var(--gold);
}

.mh-h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(2.8rem, 6.5vw, 5.2rem);
  font-weight: 900;
  line-height: .98;
  letter-spacing: -1.5px;
  color: var(--white);
  margin-bottom: 1.8rem;
}
.mh-h1 em {
  font-style: italic;
  color: var(--gold);
  display: block;
}

.mh-sub {
  font-size: .9rem; font-weight: 300;
  color: var(--muted2);
  max-width: 380px;
  line-height: 1.85;
  margin-bottom: 2.5rem;
}

.mh-stats {
  display: flex; align-items: center; gap: 2.5rem;
}
.mh-stat-n {
  font-family: 'Playfair Display', serif;
  font-size: 2.2rem; font-weight: 700;
  color: var(--white); line-height: 1;
  margin-bottom: .1rem;
}
.mh-stat-l {
  font-size: .62rem; font-weight: 600;
  letter-spacing: 1.5px; text-transform: uppercase;
  color: var(--muted);
}
.mh-stat-div {
  width: 1px; height: 40px;
  background: var(--border2);
}

/* Right column — featured card */
.mh-card {
  background: var(--surface);
  border: 1px solid var(--border2);
  border-radius: var(--r2);
  overflow: hidden;
  text-decoration: none;
  color: inherit;
  display: block;
  position: relative;
  transition: border-color .3s, transform .3s, box-shadow .3s;
}
.mh-card::before {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(180deg, transparent 40%, rgba(10,17,32,.95) 100%);
  z-index: 1;
  transition: opacity .3s;
}
.mh-card:hover { border-color: var(--gold); transform: translateY(-3px); box-shadow: 0 20px 60px rgba(232,160,32,.12); }

.mh-card-img {
  height: 260px; overflow: hidden;
}
.mh-card-img img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .6s ease;
  display: block;
}
.mh-card:hover .mh-card-img img { transform: scale(1.06); }

.mh-card-body {
  padding: 1.4rem 1.5rem 1.6rem;
  position: relative; z-index: 2;
}
.mh-card-tag {
  font-size: .6rem; font-weight: 700;
  letter-spacing: 2px; text-transform: uppercase;
  color: var(--gold); margin-bottom: .7rem;
  display: flex; align-items: center; gap: .4rem;
}
.mh-card-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.2rem; font-weight: 700;
  line-height: 1.3;
  color: var(--white);
  margin-bottom: .65rem;
  transition: color .25s;
}
.mh-card:hover .mh-card-title { color: var(--gold2); }
.mh-card-desc {
  font-size: .8rem; color: var(--muted2);
  line-height: 1.7;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  margin-bottom: 1.1rem;
}
.mh-card-meta {
  font-size: .68rem; color: var(--muted);
  display: flex; align-items: center; gap: .4rem;
}
.read-more {
  display: inline-flex; align-items: center; gap: .4rem;
  font-size: .72rem; font-weight: 600;
  letter-spacing: .8px; text-transform: uppercase;
  color: var(--gold);
  text-decoration: none;
  margin-top: .9rem;
  transition: gap .2s;
}
.read-more:hover { gap: .7rem; color: var(--gold2); }


/* ═══════════════════════════════════════
   SECTION: Kegiatan Sekolah
═══════════════════════════════════════ */
.section { padding: 5.5rem 0; }
.section + .section { padding-top: 0; }

.s-head {
  max-width: 1280px; margin: auto;
  padding: 0 2rem 2.5rem;
  display: flex; align-items: flex-end; justify-content: space-between;
  gap: 1rem; flex-wrap: wrap;
}
.s-eyebrow {
  font-size: .62rem; font-weight: 700;
  letter-spacing: 3px; text-transform: uppercase;
  color: var(--gold);
  display: flex; align-items: center; gap: .5rem;
  margin-bottom: .5rem;
}
.s-eyebrow::before {
  content: ''; display: block;
  width: 22px; height: 1px; background: var(--gold);
}
.s-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.5rem, 3vw, 2rem);
  font-weight: 700; color: var(--white);
  letter-spacing: -.5px;
}
.s-pill {
  font-size: .7rem; font-weight: 600;
  color: var(--muted);
  background: var(--surface2);
  border: 1px solid var(--border2);
  padding: .32rem .8rem;
  border-radius: 20px;
}

/* ─── 2-column secondary row ─── */
.two-col {
  max-width: 1280px; margin: auto;
  padding: 0 2rem 1.5rem;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.2rem;
}

/* ─── List card (secondary) ─── */
.lcard {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r2);
  overflow: hidden;
  display: grid;
  grid-template-columns: 170px 1fr;
  text-decoration: none; color: inherit;
  transition: border-color .25s, transform .25s, box-shadow .25s;
}
.lcard:hover {
  border-color: var(--border2);
  transform: translateY(-2px);
  box-shadow: 0 8px 32px rgba(0,0,0,.35);
}
.lcard-img { overflow: hidden; background: var(--surface2); }
.lcard-img img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .5s;
}
.lcard:hover .lcard-img img { transform: scale(1.07); }
.lcard-body {
  padding: 1.25rem 1.3rem;
  display: flex; flex-direction: column; justify-content: center;
}
.lcard-date {
  font-size: .62rem; font-weight: 600;
  letter-spacing: 1.2px; text-transform: uppercase;
  color: var(--gold); margin-bottom: .55rem;
  display: flex; align-items: center; gap: .35rem;
}
.lcard-title {
  font-family: 'Playfair Display', serif;
  font-size: .98rem; font-weight: 700;
  color: var(--white); line-height: 1.35;
  margin-bottom: .55rem;
  transition: color .2s;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.lcard:hover .lcard-title { color: var(--gold2); }
.lcard-desc {
  font-size: .78rem; color: var(--muted);
  line-height: 1.65;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* ─── Grid cards (remaining) ─── */
.g-grid {
  max-width: 1280px; margin: auto;
  padding: 0 2rem;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.2rem;
}
.gcard {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r2);
  overflow: hidden;
  text-decoration: none; color: inherit;
  display: flex; flex-direction: column;
  transition: border-color .25s, transform .25s, box-shadow .25s;
}
.gcard:hover {
  border-color: var(--border2);
  transform: translateY(-3px);
  box-shadow: 0 12px 40px rgba(0,0,0,.4);
}
.gcard-img {
  height: 175px; overflow: hidden;
  background: var(--surface2);
  position: relative;
}
.gcard-img::after {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(180deg, transparent 50%, rgba(10,17,32,.7) 100%);
  z-index: 1;
}
.gcard-img img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .5s;
}
.gcard:hover .gcard-img img { transform: scale(1.07); }
.gcard-body {
  padding: 1.1rem 1.2rem 1.3rem;
  flex: 1; display: flex; flex-direction: column;
}
.gcard-date {
  font-size: .6rem; font-weight: 600;
  letter-spacing: 1.5px; text-transform: uppercase;
  color: var(--gold); margin-bottom: .5rem;
  display: flex; align-items: center; gap: .3rem;
}
.gcard-title {
  font-family: 'Playfair Display', serif;
  font-size: .95rem; font-weight: 700;
  color: var(--white); line-height: 1.35;
  margin-bottom: .5rem; flex: 1;
  transition: color .2s;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.gcard:hover .gcard-title { color: var(--gold2); }
.gcard-line { height: 1px; background: var(--border); margin-bottom: .7rem; }
.gcard-desc {
  font-size: .75rem; color: var(--muted);
  line-height: 1.7;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  margin-bottom: .75rem;
}
.gcard-arrow {
  font-size: .68rem; font-weight: 600;
  letter-spacing: .8px; text-transform: uppercase;
  color: var(--gold);
  display: inline-flex; align-items: center; gap: .35rem;
  text-decoration: none; transition: gap .2s;
}
.gcard-arrow:hover { gap: .6rem; color: var(--gold2); }

/* empty */
.empty-sec {
  max-width: 1280px; margin: auto;
  padding: 5rem 2rem;
  text-align: center;
  color: var(--muted);
}
.empty-sec i { font-size: 2.5rem; display: block; margin-bottom: 1rem; opacity: .3; }

/* ═══════════════════════════════════════
   DIVIDER
═══════════════════════════════════════ */
.divider {
  max-width: 1280px; margin: 0 auto;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--border2), transparent);
}

/* ═══════════════════════════════════════
   CONTACT — navy themed
═══════════════════════════════════════ */
.contact-sec {
  padding: 5.5rem 0 5rem;
  position: relative; overflow: hidden;
}
.contact-sec::before {
  content: '';
  position: absolute; inset: 0;
  background:
    radial-gradient(ellipse 50% 70% at 90% 50%, rgba(232,160,32,.05) 0%, transparent 65%),
    radial-gradient(ellipse 40% 50% at 5% 30%,  rgba(232,160,32,.03) 0%, transparent 60%);
  pointer-events: none;
}
.c-inner {
  max-width: 1280px; margin: auto; padding: 0 2rem;
  position: relative; z-index: 2;
}

/* horizontal contact layout */
.c-header {
  display: grid;
  grid-template-columns: 1fr auto;
  align-items: end;
  border-bottom: 1px solid var(--border);
  padding-bottom: 2rem;
  margin-bottom: 2.5rem;
  gap: 1.5rem;
}
.c-header-right {
  font-size: .75rem; color: var(--muted);
  text-align: right; line-height: 1.7;
  max-width: 260px;
}
.c-cards {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1px;
  background: var(--border);
  border: 1px solid var(--border);
  border-radius: var(--r2);
  overflow: hidden;
}
.c-card {
  background: var(--surface);
  padding: 2rem;
  position: relative;
  transition: background .25s;
}
.c-card:hover { background: var(--surface2); }
/* gold top border on hover */
.c-card::before {
  content: '';
  position: absolute; top: 0; left: 0; right: 0;
  height: 2px;
  background: var(--gold);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform .35s ease;
}
.c-card:hover::before { transform: scaleX(1); }

.c-num {
  font-family: 'Playfair Display', serif;
  font-size: 3rem; font-weight: 700;
  color: var(--border2);
  line-height: 1;
  margin-bottom: 1.2rem;
  user-select: none;
}
.c-icon-wrap {
  width: 40px; height: 40px;
  border: 1px solid var(--border2);
  border-radius: var(--r);
  display: flex; align-items: center; justify-content: center;
  color: var(--gold); font-size: .95rem;
  margin-bottom: 1rem;
}
.c-lbl {
  font-size: .6rem; font-weight: 700;
  letter-spacing: 2px; text-transform: uppercase;
  color: var(--gold); margin-bottom: .5rem;
}
.c-val {
  font-size: .85rem; color: var(--muted2);
  line-height: 1.75; font-weight: 300;
}

/* ═══════════════════════════════════════
   FOOTER
═══════════════════════════════════════ */
.foot {
  border-top: 1px solid var(--border);
  padding: 1.5rem 2rem;
  display: flex; align-items: center; justify-content: space-between;
  flex-wrap: wrap; gap: .75rem;
  max-width: 100%;
}
.foot-l {
  font-size: .72rem; color: var(--muted);
  display: flex; align-items: center; gap: .65rem;
}
.foot-brand {
  font-family: 'Playfair Display', serif;
  color: var(--white); font-size: .82rem;
}
.foot-r { font-size: .7rem; color: var(--muted); }
.foot-r a { color: var(--gold); text-decoration: none; }
.foot-r a:hover { color: var(--gold2); }

/* ═══════════════════════════════════════
   REVEAL ANIMATION
═══════════════════════════════════════ */
.reveal {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity .7s ease, transform .7s ease;
}
.reveal.in { opacity: 1; transform: none; }

/* ═══════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════ */
@media (max-width: 1024px) {
  .mh-grid { grid-template-columns: 1fr; gap: 2.5rem; }
  .mh-card { max-width: 500px; }
  .two-col { grid-template-columns: 1fr; }
  .g-grid  { grid-template-columns: repeat(2, 1fr); }
  .c-cards { grid-template-columns: 1fr; }
  .c-card  { border-bottom: 1px solid var(--border); }
}
@media (max-width: 640px) {
  .mh-grid { padding: 3.5rem 1.2rem 2rem; }
  .s-head, .two-col, .g-grid, .c-inner { padding-left: 1.2rem; padding-right: 1.2rem; }
  .g-grid { grid-template-columns: 1fr; }
  .lcard  { grid-template-columns: 1fr; }
  .lcard-img { height: 160px; }
  .nav-link { display: none; }
  .mh-h1 { letter-spacing: -1px; }
  .c-header { grid-template-columns: 1fr; }
  .c-header-right { text-align: left; max-width: 100%; }
  .foot { flex-direction: column; align-items: flex-start; }
}
</style>
</head>
<body>

<!-- ══════════════════════════ NAVBAR ══════════════════════════ -->
<nav class="nav-bar">
  <div class="nav-inner">
    <a href="index.php" class="brand">
      <div class="brand-mark"><i class="bi bi-mortarboard-fill"></i></div>
      <div class="brand-text">SMKN 1 Dlanggu <small>Portal Informasi Resmi</small></div>
    </a>
    <div class="nav-links">
      <a href="index.php" class="nav-link">Home</a>
      <a href="#kegiatan" class="nav-link">Kegiatan</a>
      <a href="#hubungi"  class="nav-link">Kontak</a>
      <a href="login.php" class="nav-btn"><i class="bi bi-lock"></i> Admin</a>
    </div>
  </div>
</nav>

<!-- ══════════════════════════ MASTHEAD ══════════════════════════ -->
<section id="home" class="masthead">
  <div class="mh-grid">

    <!-- Headline -->
    <div>
      <div class="mh-eyebrow">Portal Informasi Resmi</div>
      <h1 class="mh-h1">
        Informasi<br>
        &amp; Kegiatan<br>
        <em>SMK Negeri 1<br>Dlanggu</em>
      </h1>
      <p class="mh-sub">Temukan berita, agenda, dan pencapaian terbaru sekolah kami di Mojokerto, Jawa Timur.</p>
      <div class="mh-stats">
        <div>
          <div class="mh-stat-n"><?php echo $total_all; ?></div>
          <div class="mh-stat-l">Kegiatan</div>
        </div>
        <div class="mh-stat-div"></div>
        <div>
          <div class="mh-stat-n">7</div>
          <div class="mh-stat-l">Jurusan</div>
        </div>
        <div class="mh-stat-div"></div>
        <div>
          <div class="mh-stat-n"><?php echo date('Y') - 2000; ?>th</div>
          <div class="mh-stat-l">Berdiri</div>
        </div>
      </div>
    </div>

    <!-- Featured card -->
    <?php if ($featured): ?>
    <a href="detail_kegiatan.php?id=<?php echo $featured['id']; ?>" class="mh-card">
      <div class="mh-card-img">
        <img src="assets/img/<?php echo htmlspecialchars($featured['gambar']); ?>"
             alt="<?php echo htmlspecialchars($featured['judul']); ?>"
             onerror="this.src='https://placehold.co/420x260/0f1a2f/e8a020?text=Kegiatan'">
      </div>
      <div class="mh-card-body">
        <div class="mh-card-tag"><i class="bi bi-star-fill"></i> Kegiatan Sekolah</div>
        <div class="mh-card-title"><?php echo htmlspecialchars($featured['judul']); ?></div>
        <div class="mh-card-desc"><?php echo htmlspecialchars($featured['deskripsi']); ?></div>
        <div class="mh-card-meta"><i class="bi bi-calendar3"></i><?php echo date('d F Y', strtotime($featured['tanggal_input'])); ?></div>
        <div class="read-more">Baca Selengkapnya <i class="bi bi-arrow-right"></i></div>
      </div>
    </a>
    <?php endif; ?>

  </div>

</section>

<!-- ══════════════════════════ KEGIATAN ══════════════════════════ -->
<section class="section" id="kegiatan">

  <?php if (!$featured && empty($secondary) && empty($rows)): ?>
  <div class="empty-sec">
    <i class="bi bi-inbox"></i>
    <p>Belum ada kegiatan yang dipublikasikan.</p>
  </div>
  <?php else: ?>

  <!-- Section header -->
  <div id="home" class="s-head reveal">
    <div>
      <div class="s-eyebrow">Informasi</div>
      <div class="s-title">Kegiatan Sekolah</div>
    </div>
    <?php if ($total_all > 0): ?>
    <span class="s-pill"><?php echo $total_all; ?> kegiatan</span>
    <?php endif; ?>
  </div>

  <!-- 2-column secondary row -->
  <?php if (!empty($secondary)): ?>
  <div class="two-col">
    <?php foreach ($secondary as $i => $d): ?>
    <a href="detail_kegiatan.php?id=<?php echo $d['id']; ?>" class="lcard reveal" style="transition-delay:<?php echo ($i * 0.1); ?>s">
      <div class="lcard-img">
        <img src="assets/img/<?php echo htmlspecialchars($d['gambar']); ?>"
             alt="<?php echo htmlspecialchars($d['judul']); ?>"
             onerror="this.src='https://placehold.co/170x200/0f1a2f/e8a020?text=Kegiatan'">
      </div>
      <div class="lcard-body">
        <div class="lcard-date"><i class="bi bi-calendar3"></i><?php echo date('d M Y', strtotime($d['tanggal_input'])); ?></div>
        <div class="lcard-title"><?php echo htmlspecialchars($d['judul']); ?></div>
        <div class="lcard-desc"><?php echo htmlspecialchars($d['deskripsi']); ?></div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- Grid remaining -->
  <?php if (!empty($rows)): ?>
  <div style="max-width:1280px;margin:1.2rem auto 0;padding:0 2rem .3rem;">
    <div class="divider"></div>
  </div>
  <div style="max-width:1280px;margin:auto;padding:1.5rem 2rem 0;">
    <div class="s-eyebrow" style="margin-bottom:.4rem">Lainnya</div>
  </div>
  <div class="g-grid">
    <?php foreach ($rows as $i => $d): ?>
    <a href="detail_kegiatan.php?id=<?php echo $d['id']; ?>" class="gcard reveal" style="transition-delay:<?php echo (($i % 3) * 0.1); ?>s">
      <div class="gcard-img">
        <img src="assets/img/<?php echo htmlspecialchars($d['gambar']); ?>"
             alt="<?php echo htmlspecialchars($d['judul']); ?>"
             onerror="this.src='https://placehold.co/400x175/0f1a2f/e8a020?text=Kegiatan'">
      </div>
      <div class="gcard-body">
        <div class="gcard-date"><i class="bi bi-calendar3"></i><?php echo date('d M Y', strtotime($d['tanggal_input'])); ?></div>
        <div class="gcard-title"><?php echo htmlspecialchars($d['judul']); ?></div>
        <div class="gcard-line"></div>
        <div class="gcard-desc"><?php echo htmlspecialchars($d['deskripsi']); ?></div>
        <span class="gcard-arrow">Baca <i class="bi bi-arrow-right"></i></span>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php endif; ?>
</section>

<!-- ══════════════════════════ CONTACT ══════════════════════════ -->
<div class="divider" style="max-width:1280px;margin:0 auto;"></div>
<section id="hubungi" class="contact-sec">
  <div class="c-inner">

    <div class="c-header reveal">
      <div>
        <div class="s-eyebrow">Kontak</div>
        <div class="s-title">Hubungi Kami</div>
      </div>
      <div class="c-header-right">
        SMK Negeri 1 Dlanggu siap melayani<br>informasi seputar kegiatan sekolah.
      </div>
    </div>

    <div class="c-cards reveal">
      <div class="c-card">
        <div class="c-num">01</div>
        <div class="c-icon-wrap"><i class="bi bi-geo-alt-fill"></i></div>
        <div class="c-lbl">Alamat</div>
        <div class="c-val">Jl. A. Yani No. 1 Ds. Pohkecik<br>Kec. Dlanggu, Kab. Mojokerto Prov. Jawa Timur</div>
      </div>
      <div class="c-card">
        <div class="c-num">02</div>
        <div class="c-icon-wrap"><i class="bi bi-telephone-fill"></i></div>
        <div class="c-lbl">Call Center</div>
        <div class="c-val">(0321) 123456<br>cs@smkn1dlanggu.sch.id</div>
      </div>
      <div class="c-card">
        <div class="c-num">03</div>
        <div class="c-icon-wrap"><i class="bi bi-person-badge-fill"></i></div>
        <div class="c-lbl">Web Programmer</div>
        <div class="c-val">Nadia Nisrina Dzun Nuraini | XII RPL3 | No. 25<br>Email : nsrnansrnanadia@gmail.com</div>
      </div>
    </div>

  </div>
</section>

<!-- ══════════════════════════ FOOTER ══════════════════════════ -->
<footer class="foot">
  <div class="foot-l">
    <span class="foot-brand">SMKN 1 Dlanggu</span>
    <span>&mdash;</span>
    <span>&copy; <?php echo date('Y'); ?> Mojokerto, Jawa Timur</span>
  </div>
  <div class="foot-r">
    Dibuat oleh <a href="#">Nadia Nisrina Dzun Nuraini</a>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Scroll reveal
const obs = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); obs.unobserve(e.target); } });
}, { threshold: 0.07, rootMargin: '0px 0px -50px 0px' });
document.querySelectorAll('.reveal').forEach(el => obs.observe(el));

// Smooth anchor
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const t = document.querySelector(a.getAttribute('href'));
    if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
  });
});
</script>
</body>
</html>