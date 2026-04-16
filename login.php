<?php
session_start();
include 'koneksi.php';

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "Dlanggu") {
        $_SESSION['status'] = "login";
        header("location:admin_dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah. Silakan coba lagi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SMKN 1 Dlanggu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700;1,900&family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg:       #ece6e6;
            --surface:  #1b2a47;
            --surface2: #142542;
            --navy:     #f9f6f6;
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
            background: linear-gradient(135deg, var(--bg) 0%, var(--navy) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow-x: hidden;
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

        /* decorative blobs */
        .blob-1 {
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(232,160,32,.08) 0%, transparent 70%);
            top: -150px;
            right: -150px;
            pointer-events: none;
        }
        .blob-2 {
            position: fixed;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(232,160,32,.05) 0%, transparent 70%);
            bottom: -100px;
            left: -100px;
            pointer-events: none;
        }

        /* LOGIN CARD */
        .login-card {
            max-width: 440px;
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 2.5rem 2rem;
            backdrop-filter: blur(10px);
            transition: all .3s ease;
            position: relative;
            z-index: 10;
        }
        .login-card:hover {
            border-color: var(--border2);
            box-shadow: 0 25px 50px rgba(0,0,0,.3);
            transform: translateY(-5px);
        }

        /* Header / Brand */
        .brand-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .logo-icon {
            width: 70px;
            height: 70px;
            background: var(--gold);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.2rem;
            font-size: 2rem;
            color: var(--bg);
            box-shadow: 0 10px 25px rgba(232,160,32,.3);
        }
        .brand-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 0.3rem;
            letter-spacing: -0.5px;
        }
        .brand-header h1 span {
            color: var(--gold);
        }
        .brand-header p {
            font-size: 0.8rem;
            color: var(--muted);
        }
        .badge-admin {
            display: inline-block;
            background: var(--gold-dim);
            color: var(--gold);
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 0.25rem 1rem;
            border-radius: 30px;
            margin-top: 0.8rem;
            border: 1px solid rgba(232,160,32,.25);
        }

        /* FORM */
        .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 0.5rem;
            display: block;
        }
        .input-group-custom {
            position: relative;
            margin-bottom: 1.3rem;
        }
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gold);
            font-size: 1rem;
            z-index: 2;
            opacity: 0.7;
        }
        .form-control-custom {
            width: 100%;
            padding: 0.85rem 2.8rem 0.85rem 2.8rem;
            border: 1.5px solid var(--border);
            border-radius: 14px;
            font-size: 0.9rem;
            font-family: 'Sora', sans-serif;
            background: var(--surface2);
            color: var(--white);
            transition: all 0.25s ease;
            outline: none;
        }
        .form-control-custom::placeholder {
            color: var(--muted);
            font-size: 0.8rem;
        }
        .form-control-custom:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px var(--gold-dim);
        }
        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 1rem;
            padding: 0;
            z-index: 2;
            transition: color 0.2s;
        }
        .toggle-pw:hover {
            color: var(--gold);
        }

        /* ALERT ERROR */
        .alert-error {
            background: rgba(220, 38, 38, 0.12);
            border: 1px solid rgba(220, 38, 38, 0.3);
            color: #f87171;
            border-radius: 12px;
            padding: 0.85rem 1rem;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1.5rem;
            animation: shake 0.4s ease;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* BUTTON */
        .btn-submit {
            width: 100%;
            padding: 0.9rem;
            background: var(--gold);
            color: var(--bg);
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            border: none;
            border-radius: 14px;
            font-family: 'Sora', sans-serif;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
        }
        .btn-submit:hover {
            background: var(--gold2);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(232, 160, 32, 0.25);
        }
        .btn-submit:active {
            transform: translateY(0);
        }

        /* BACK LINK */
        .back-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.8rem;
            color: var(--muted);
            text-decoration: none;
        }
        .back-link a {
            color: var(--gold);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link a:hover {
            color: var(--gold2);
            text-decoration: underline;
        }
        
        .divider-text {
            text-align: center;
            margin: 1.2rem 0 0.5rem;
            font-size: 0.65rem;
            color: var(--muted);
            opacity: 0.6;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            .login-card {
                padding: 1.8rem 1.5rem;
            }
            .brand-header h1 {
                font-size: 1.3rem;
            }
            .logo-icon {
                width: 55px;
                height: 55px;
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>

<div class="blob-1"></div>
<div class="blob-2"></div>

<div class="login-card">
    
    <!-- Header: SMKN 1 Dlanggu -->
    <div class="brand-header">
        <div class="logo-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <h1>SMKN 1 <span>Dlanggu</span></h1>
        <span class="badge-admin">
            <i class="bi bi-shield-lock-fill me-1"></i> Area Admin
        </span>
    </div>

    <!-- Error Alert -->
    <?php if (!empty($error)): ?>
    <div class="alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>

    <!-- Form Login -->
    <form action="" method="POST" autocomplete="off">
        <div>
            <label class="form-label" for="username">
                <i class="bi bi-person me-1"></i> Username
            </label>
            <div class="input-group-custom">
                <i class="bi bi-person input-icon"></i>
                <input type="text" id="username" name="username" 
                       class="form-control-custom" 
                       placeholder="Masukkan username"
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                       required autocomplete="username">
            </div>
        </div>

        <div>
            <label class="form-label" for="password">
                <i class="bi bi-lock me-1"></i> Password
            </label>
            <div class="input-group-custom">
                <i class="bi bi-key input-icon"></i>
                <input type="password" id="password" name="password" 
                       class="form-control-custom" 
                       placeholder="Masukkan password"
                       required autocomplete="current-password">
                <button type="button" class="toggle-pw" onclick="togglePassword()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>

        <button type="submit" name="login" class="btn-submit">
            <i class="bi bi-box-arrow-in-right"></i> Masuk
        </button>
    </form>

    <p class="back-link">
        <a href="index.php"><i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Utama</a>
    </p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword() {
        const pw = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        if (pw.type === 'password') {
            pw.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            pw.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('username').focus();
    });
</script>
</body>
</html>