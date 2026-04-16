<?php
session_start();
include 'koneksi.php';

if ($_SESSION['status'] != "login") {
    header("location:login.php");
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE id='$id'");
$d = mysqli_fetch_array($query);

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $nama_file = $_FILES['gambar']['name'];
    
    // Validasi jika upload gambar baru
    if ($nama_file != "") {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $file_extension = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        
        if (in_array($file_extension, $allowed_extensions)) {
            $source = $_FILES['gambar']['tmp_name'];
            $folder = './assets/img/';
            $nama_file_baru = time() . '_' . $nama_file;
            
            if (move_uploaded_file($source, $folder . $nama_file_baru)) {
                // Hapus gambar lama
                if (!empty($d['gambar']) && file_exists($folder . $d['gambar'])) {
                    unlink($folder . $d['gambar']);
                }
                
                $stmt = mysqli_prepare($koneksi, "UPDATE kegiatan SET judul=?, deskripsi=?, gambar=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, "sssi", $judul, $deskripsi, $nama_file_baru, $id);
                $update = mysqli_stmt_execute($stmt);
            } else {
                $error = "Gagal mengupload gambar.";
            }
        } else {
            $error = "Format file tidak didukung. Gunakan: JPG, JPEG, PNG, GIF";
        }
    } else {
        // Update tanpa mengganti gambar
        $stmt = mysqli_prepare($koneksi, "UPDATE kegiatan SET judul=?, deskripsi=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssi", $judul, $deskripsi, $id);
        $update = mysqli_stmt_execute($stmt);
    }
    
    if (isset($update) && $update) {
        header("location:admin_dashboard.php");
        exit();
    } elseif (!isset($update)) {
        header("location:admin_dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kegiatan — SMKN 1 Dlanggu</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Blue & Gold Theme */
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

        /* ── FORM CARD ── */
        .form-wrapper {
            padding: 0 32px 32px;
        }

        .form-card {
            background: var(--card-white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-light);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .form-card-header {
            padding: 24px 28px;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            background: var(--card-white);
        }

        .form-card-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-card-header h3 i {
            color: var(--gold);
            font-size: 1.3rem;
        }

        .btn-back {
            background: transparent;
            border: 1px solid var(--border-light);
            color: var(--text-soft);
            border-radius: 12px;
            padding: 8px 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: var(--navy-soft);
            color: var(--navy);
            border-color: var(--gold-light);
        }

        .form-card-body {
            padding: 32px 36px;
        }

        .form-group {
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
            display: block;
            letter-spacing: 0.3px;
        }

        .form-label i {
            color: var(--gold);
            margin-right: 8px;
            font-size: 0.9rem;
        }

        .required-star {
            color: var(--danger);
            margin-left: 3px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--border-light);
            border-radius: 12px;
            font-size: 0.85rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.25s ease;
            background: var(--card-white);
            color: var(--text-dark);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px var(--gold-soft);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 140px;
        }

        .form-text {
            font-size: 0.7rem;
            color: var(--text-muted);
            margin-top: 6px;
        }

        /* Current Image */
        .current-image-card {
            background: var(--navy-soft);
            border-radius: var(--radius-md);
            padding: 20px;
            margin-bottom: 24px;
        }

        .current-image-label {
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .current-image-wrapper {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .current-image-wrapper img {
            max-width: 140px;
            max-height: 110px;
            border-radius: 12px;
            border: 2px solid var(--card-white);
            box-shadow: var(--shadow-sm);
            background: var(--card-white);
            padding: 4px;
        }

        .file-info {
            font-size: 0.75rem;
            color: var(--text-soft);
            background: var(--card-white);
            padding: 6px 12px;
            border-radius: 20px;
        }

        /* Image Upload */
        .upload-area {
            border: 2px dashed var(--border-light);
            border-radius: var(--radius-md);
            padding: 30px;
            text-align: center;
            transition: all 0.25s ease;
            cursor: pointer;
            background: var(--bg-light);
        }

        .upload-area:hover {
            border-color: var(--gold);
            background: var(--gold-soft);
        }

        .upload-icon {
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 12px;
            display: block;
        }

        .upload-text {
            font-size: 0.85rem;
            color: var(--text-soft);
        }

        .upload-text span {
            color: var(--gold);
            font-weight: 600;
        }

        .file-input-hidden {
            display: none;
        }

        .image-preview-container {
            margin-top: 20px;
            padding: 20px;
            background: var(--navy-soft);
            border-radius: var(--radius-md);
            text-align: center;
            display: none;
        }

        .image-preview-container.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .image-preview {
            max-width: 250px;
            max-height: 200px;
            border-radius: 12px;
            border: 2px solid var(--card-white);
            box-shadow: var(--shadow-sm);
        }

        .btn-remove {
            background: var(--danger-light);
            color: var(--danger);
            border: none;
            border-radius: 10px;
            padding: 8px 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 12px;
            transition: all 0.2s;
        }

        .btn-remove:hover {
            background: var(--danger);
            color: white;
        }

        /* Divider */
        .form-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--border-light), transparent);
            margin: 24px 0;
        }

        /* Buttons */
        .form-actions {
            display: flex;
            gap: 16px;
            justify-content: flex-end;
            margin-top: 16px;
        }

        .btn-cancel {
            background: transparent;
            border: 1.5px solid var(--border-light);
            color: var(--text-soft);
            border-radius: 12px;
            padding: 10px 28px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-cancel:hover {
            background: var(--navy-soft);
            color: var(--navy);
            border-color: var(--gold-light);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 32px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30,58,95,0.3);
        }

        /* Alert */
        .alert-custom {
            background: var(--danger-light);
            border: 1px solid rgba(239,68,68,0.2);
            color: var(--danger);
            border-radius: 12px;
            padding: 14px 20px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-wrap {
                margin-left: 0;
            }
            .form-wrapper {
                padding: 0 20px 20px;
            }
            .topbar {
                padding: 20px;
                flex-direction: column;
                align-items: flex-start;
            }
            .form-card-body {
                padding: 24px;
            }
            .form-actions {
                flex-direction: column;
            }
            .btn-cancel, .btn-submit {
                justify-content: center;
            }
            .current-image-wrapper {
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
                <p>Administrator Panel</p>
            </div>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>
        <a href="admin_dashboard.php" class="nav-item">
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
            <h1>Edit Kegiatan ✏️</h1>
            <p>Perbarui informasi kegiatan sekolah</p>
        </div>
        <div class="admin-card">
            <div class="admin-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="admin-info">
                <div class="name">Administrator</div>
                <div class="role">Super Admin</div>
            </div>
        </div>
    </div>

    <!-- FORM SECTION -->
    <div class="form-wrapper">
        <div class="form-card">
            <div class="form-card-header">
                <h3>
                    <i class="bi bi-pencil-square"></i> Formulir Edit Kegiatan
                </h3>
                <a href="admin_dashboard.php" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>

            <div class="form-card-body">
                <!-- Alert Error -->
                <?php if (isset($error)): ?>
                    <div class="alert-custom">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data" id="formKegiatan">
                    
                    <!-- Judul Kegiatan -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-tag-fill"></i> Judul Kegiatan
                            <span class="required-star">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               name="judul" 
                               value="<?php echo htmlspecialchars($d['judul']); ?>"
                               placeholder="Masukkan judul kegiatan"
                               required>
                    </div>

                    <!-- Deskripsi Kegiatan -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-file-text-fill"></i> Deskripsi Kegiatan
                            <span class="required-star">*</span>
                        </label>
                        <textarea class="form-control" 
                                  name="deskripsi" 
                                  rows="5" 
                                  placeholder="Masukkan deskripsi kegiatan secara lengkap..."
                                  required><?php echo htmlspecialchars($d['deskripsi']); ?></textarea>
                    </div>

                    <!-- Current Image -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-image-fill"></i> Gambar Saat Ini
                        </label>
                        <div class="current-image-card">
                            <div class="current-image-label">
                                <i class="bi bi-folder-image"></i> File: <?php echo htmlspecialchars($d['gambar']); ?>
                            </div>
                            <div class="current-image-wrapper">
                                <?php if (!empty($d['gambar']) && file_exists('./assets/img/' . $d['gambar'])): ?>
                                    <img src="assets/img/<?php echo htmlspecialchars($d['gambar']); ?>" 
                                         alt="<?php echo htmlspecialchars($d['judul']); ?>"
                                         onerror="this.src='https://placehold.co/400x300/e2e8f0/d4af37?text=Image+Not+Found'">
                                <?php else: ?>
                                    <img src="https://placehold.co/400x300/e2e8f0/d4af37?text=Image+Not+Found">
                                <?php endif; ?>
                                <span class="file-info">
                                    <i class="bi bi-info-circle"></i> Kosongkan jika tidak ingin mengganti gambar.
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Gambar Baru -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-cloud-upload"></i> Ganti Gambar (Opsional)
                        </label>
                        
                        <div class="upload-area" id="uploadArea">
                            <i class="bi bi-cloud-upload upload-icon"></i>
                            <div class="upload-text">
                                <span>Klik untuk upload</span> atau drag and drop
                            </div>
                            <div class="form-text mt-2">
                                Format: JPG, JPEG, PNG, GIF (Maks. 2MB)
                            </div>
                        </div>
                        
                        <input type="file" 
                               class="file-input-hidden" 
                               name="gambar" 
                               id="gambarInput"
                               accept="image/jpeg,image/jpg,image/png,image/gif">
                        
                        <!-- Preview Gambar Baru -->
                        <div id="imagePreviewContainer" class="image-preview-container">
                            <img id="imagePreview" class="image-preview" alt="Preview Gambar Baru">
                            <br>
                            <button type="button" class="btn-remove" onclick="removeImage()">
                                <i class="bi bi-trash"></i> Hapus Pilihan
                            </button>
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    <!-- Tombol Aksi -->
                    <div class="form-actions">
                        <a href="admin_dashboard.php" class="btn-cancel">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>
                        <button type="submit" name="update" class="btn-submit">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('gambarInput');
    const previewContainer = document.getElementById('imagePreviewContainer');
    const preview = document.getElementById('imagePreview');

    // Click upload area to trigger file input
    uploadArea.addEventListener('click', function() {
        fileInput.click();
    });

    // Drag and drop functionality
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.style.borderColor = 'var(--gold)';
        uploadArea.style.background = 'var(--gold-soft)';
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadArea.style.borderColor = 'var(--border-light)';
        uploadArea.style.background = 'var(--bg-light)';
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.style.borderColor = 'var(--border-light)';
        uploadArea.style.background = 'var(--bg-light)';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            previewImage(fileInput);
        }
    });

    // Preview image when file selected
    fileInput.addEventListener('change', function() {
        previewImage(this);
    });

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const fileSize = file.size / 1024 / 1024;
            
            // Validasi ukuran file
            if (fileSize > 2) {
                alert('Ukuran file terlalu besar! Maksimal 2MB.');
                input.value = '';
                previewContainer.classList.remove('active');
                return;
            }
            
            // Validasi tipe file
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                alert('Format file tidak didukung! Gunakan: JPG, JPEG, PNG, GIF');
                input.value = '';
                previewContainer.classList.remove('active');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.add('active');
            }
            reader.readAsDataURL(file);
        }
    }
    
    function removeImage() {
        fileInput.value = '';
        previewContainer.classList.remove('active');
    }
</script>

</body>
</html>