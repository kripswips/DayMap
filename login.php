<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

require_guest();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = db()->prepare('SELECT id, name, password FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Incorrect email or password.';
        }
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in — DayMap</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/img/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="assets/img/android-chrome-512x512.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/app.css">
    <style>
        /* ── Hero background (matches landing hero exactly) ── */
        .auth-page {
            background: #08090f;
            position: relative;
            overflow: hidden;
        }
        .auth-bg-orb {
            position: absolute; border-radius: 50%;
            filter: blur(80px); pointer-events: none;
        }
        .auth-bg-orb-1 { width:600px;height:600px;background:#4f46e5;opacity:.18;top:-200px;left:-150px; }
        .auth-bg-orb-2 { width:350px;height:350px;background:#e85d04;opacity:.10;bottom:-80px;left:40%; }
        .auth-bg-orb-3 { width:280px;height:280px;background:#7c3aed;opacity:.12;top:40%;right:-60px; }
        .auth-bg-grid {
            position: absolute; inset: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .auth-bg-noise {
            position: absolute; inset: 0; pointer-events: none; opacity: .025;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }

        /* ── Card — warm beige ── */
        .auth-card {
            position: relative; z-index: 1;
            background: #faf8f4;
            border: 1px solid rgba(255,255,255,.1);
            box-shadow:
                0 24px 80px rgba(0,0,0,.55),
                0 0 0 1px rgba(255,255,255,.06),
                inset 0 1px 0 rgba(255,255,255,.6);
        }

        /* ── Logo — rounded square icon + Playfair wordmark ── */
        .auth-logo {
            display: flex; align-items: center; gap: 11px;
            text-decoration: none; width: fit-content;
            margin-bottom: 2px;
        }
        .auth-logo-img {
            height: 38px; width: 38px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 2px 10px rgba(79,70,229,.3), 0 0 0 1px rgba(79,70,229,.15);
        }
        .auth-logo-text {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 1.6rem; font-weight: 700;
            color: var(--primary);
            letter-spacing: -.025em;
            line-height: 1;
        }

        /* Subtle tweaks for beige card */
        .auth-tagline { color: #7a7268; }
        .form-label   { color: #5a5248; }
        .form-control {
            background: #fff;
            border-color: #ddd8cf;
        }
        .form-control:focus {
            background: #fff;
            border-color: var(--border-focus);
        }
        .auth-switch { color: #7a7268; }
        .auth-switch a { color: var(--primary); }
    </style>
</head>
<body>
<div class="auth-page">
    <div class="auth-bg-orb auth-bg-orb-1"></div>
    <div class="auth-bg-orb auth-bg-orb-2"></div>
    <div class="auth-bg-orb auth-bg-orb-3"></div>
    <div class="auth-bg-grid"></div>
    <div class="auth-bg-noise"></div>

    <div class="auth-card">
        <a href="index.php" class="auth-logo">
            <img src="assets/img/logo.png" alt="DayMap" class="auth-logo-img">
            <span class="auth-logo-text">DayMap</span>
        </a>
        <div class="auth-tagline">Sign in to continue</div>

        <?php if ($error): ?>
        <div class="auth-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php" novalidate>
            <div class="form-group">
                <label class="form-label" for="email">Email address</label>
                <input class="form-control" type="email" id="email" name="email"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    placeholder="you@example.com" required autocomplete="email">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password"
                    placeholder="Your password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary"
                style="width:100%;justify-content:center;margin-top:4px">
                Sign in
            </button>
        </form>

        <div class="auth-switch">
            No account? <a href="signup.php">Create one</a>
        </div>
    </div>
</div>
</body>
</html>
