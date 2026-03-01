<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

require_guest();

$error = '';
$name  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password =      $_POST['password'] ?? '';
    $confirm  =      $_POST['confirm']  ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'An account with that email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins  = db()->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $ins->execute([$name, $email, $hash]);
            $newId = (int) db()->lastInsertId();

            $photoPath = null;
            $photoUrl  = null;

            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK && !empty($_FILES['photo']['tmp_name'])) {
                $file    = $_FILES['photo'];
                $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
                $finfo   = finfo_open(FILEINFO_MIME_TYPE);
                $mime    = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);

                if (in_array($mime, $allowed) && $file['size'] <= 5 * 1024 * 1024) {
                    $uploadDir = __DIR__ . '/uploads/avatars/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                        file_put_contents($uploadDir . '.htaccess', "Options -Indexes\nphp_flag engine off\n");
                    }
                    $ext      = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'][$mime];
                    $filename = 'avatar_' . $newId . '_' . time() . '.' . $ext;
                    if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                        $photoPath = 'uploads/avatars/' . $filename;
                    }
                }
            } elseif (!empty($_POST['photo_url'])) {
                $url = trim($_POST['photo_url']);
                if (filter_var($url, FILTER_VALIDATE_URL)) $photoUrl = $url;
            }

            if ($photoPath || $photoUrl) {
                db()->prepare('UPDATE users SET photo_path=?, photo_url=? WHERE id=?')
                    ->execute([$photoPath, $photoUrl, $newId]);
            }

            $_SESSION['user_id']   = $newId;
            $_SESSION['user_name'] = $name;
            header('Location: dashboard.php');
            exit;
        }
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account — DayMap</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/app.css">
    <style>
        /* Hero background */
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

        /* Card — warm beige */
        .auth-card {
            position: relative; z-index: 1;
            background: #faf8f4;
            border: 1px solid rgba(255,255,255,.1);
            box-shadow:
                0 24px 80px rgba(0,0,0,.55),
                0 0 0 1px rgba(255,255,255,.06),
                inset 0 1px 0 rgba(255,255,255,.6);
        }

        /* Logo */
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

        /* Beige card text & input tweaks */
        .auth-tagline { color: #7a7268; }
        .form-label   { color: #5a5248; }
        .form-control { background: #fff; border-color: #ddd8cf; }
        .form-control:focus { background: #fff; border-color: var(--border-focus); }
        .auth-switch  { color: #7a7268; }
        .auth-switch a { color: var(--primary); }

        /* Photo upload widgets on beige */
        .photo-section  { border-color: #ddd8cf; }
        .photo-tabs     { border-color: #ddd8cf; }
        .photo-tab      { background: #f0ece6; color: #7a7268; border-color: #ddd8cf; }
        .photo-tab.active { background: var(--primary); color: #fff; }
        .photo-tab-body { background: #faf8f4; }
        .avatar-drop    { border-color: #ddd8cf; color: #7a7268; background: transparent; }
        .avatar-drop:hover, .avatar-drop.dragging {
            border-color: var(--primary); color: var(--primary);
            background: var(--primary-light);
        }
    </style>
</head>
<body>
<div class="auth-page">
    <div class="auth-bg-orb auth-bg-orb-1"></div>
    <div class="auth-bg-orb auth-bg-orb-2"></div>
    <div class="auth-bg-orb auth-bg-orb-3"></div>
    <div class="auth-bg-grid"></div>
    <div class="auth-bg-noise"></div>

    <div class="auth-card" style="max-width:440px">

        <a href="index.php" class="auth-logo">
            <img src="assets/img/logo.png" alt="DayMap" class="auth-logo-img">
            <span class="auth-logo-text">DayMap</span>
        </a>
        <div class="auth-tagline">Create your account</div>

        <?php if ($error): ?>
        <div class="auth-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="signup.php" enctype="multipart/form-data" novalidate id="signupForm">

            <!-- Profile photo (optional) -->
            <div class="form-group">
                <label class="form-label">Profile photo <span style="color:#aaa49a">(optional)</span></label>
                <div class="photo-section">
                    <div class="photo-tabs">
                        <button type="button" class="photo-tab active" data-tab="file" onclick="switchPhotoTab('file')">Upload file</button>
                        <button type="button" class="photo-tab" data-tab="url" onclick="switchPhotoTab('url')">Image URL</button>
                    </div>

                    <div class="photo-tab-body" id="photoFileWrap">
                        <label class="avatar-drop" id="avatarDrop" for="photoFile">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            <span id="avatarDropText">Click to choose a photo or drag &amp; drop</span>
                            <div style="font-size:.72rem;margin-top:4px;opacity:.7">JPEG, PNG, GIF or WebP · max 5 MB</div>
                        </label>
                        <input type="file" id="photoFile" name="photo" accept="image/*" style="display:none">
                        <div class="photo-preview-wrap" id="filePreviewWrap">
                            <img id="photoPreview" class="photo-preview-img" alt="Preview" src="">
                            <span class="photo-preview-name" id="photoPreviewName"></span>
                            <button type="button" class="photo-clear-btn" onclick="clearFilePhoto()">Remove photo</button>
                        </div>
                    </div>

                    <div class="photo-tab-body" id="photoUrlWrap" style="display:none">
                        <input class="form-control" type="url" name="photo_url" id="photoUrlInput"
                            placeholder="https://example.com/photo.jpg"
                            oninput="previewUrl(this)">
                        <div class="photo-preview-wrap" id="urlPreviewWrap" style="margin-top:8px">
                            <img id="photoUrlPreview" class="photo-preview-img" alt="Preview" src="">
                            <button type="button" class="photo-clear-btn" onclick="clearUrlPhoto()">Remove</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="name">Full name</label>
                <input class="form-control" type="text" id="name" name="name"
                    value="<?= htmlspecialchars($name) ?>"
                    placeholder="Your name" required autocomplete="name">
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email address</label>
                <input class="form-control" type="email" id="email" name="email"
                    value="<?= htmlspecialchars($email) ?>"
                    placeholder="you@example.com" required autocomplete="email">
            </div>
            <div class="form-row">
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" type="password" id="password" name="password"
                        placeholder="Min. 8 characters" required autocomplete="new-password">
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label" for="confirm">Confirm</label>
                    <input class="form-control" type="password" id="confirm" name="confirm"
                        placeholder="Repeat password" required autocomplete="new-password">
                </div>
            </div>
            <button type="submit" class="btn btn-primary"
                style="width:100%;justify-content:center;margin-top:18px">
                Create account
            </button>
        </form>
        <div class="auth-switch">Already have an account? <a href="login.php">Sign in</a></div>
    </div>
</div>
<script>
function switchPhotoTab(mode) {
    document.querySelectorAll('.photo-tab').forEach(t => t.classList.toggle('active', t.dataset.tab === mode));
    document.getElementById('photoFileWrap').style.display = mode === 'file' ? '' : 'none';
    document.getElementById('photoUrlWrap').style.display  = mode === 'url'  ? '' : 'none';
}
function previewPhoto(file) {
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('photoPreview').src = e.target.result;
        document.getElementById('photoPreviewName').textContent = file.name;
        document.getElementById('filePreviewWrap').classList.add('visible');
        document.getElementById('avatarDrop').style.display = 'none';
    };
    reader.readAsDataURL(file);
}
function clearFilePhoto() {
    document.getElementById('photoFile').value = '';
    document.getElementById('photoPreview').src = '';
    document.getElementById('photoPreviewName').textContent = '';
    document.getElementById('filePreviewWrap').classList.remove('visible');
    document.getElementById('avatarDrop').style.display = '';
}
function previewUrl(input) {
    const prev = document.getElementById('photoUrlPreview');
    const wrap = document.getElementById('urlPreviewWrap');
    if (input.value.trim()) { prev.src = input.value.trim(); wrap.classList.add('visible'); }
    else { wrap.classList.remove('visible'); }
}
function clearUrlPhoto() {
    document.getElementById('photoUrlInput').value = '';
    document.getElementById('urlPreviewWrap').classList.remove('visible');
}
document.getElementById('photoFile').addEventListener('change', function() {
    if (this.files && this.files[0]) previewPhoto(this.files[0]);
});
const drop = document.getElementById('avatarDrop');
drop.addEventListener('dragover', e => { e.preventDefault(); drop.classList.add('dragging'); });
drop.addEventListener('dragleave', () => drop.classList.remove('dragging'));
drop.addEventListener('drop', e => {
    e.preventDefault(); drop.classList.remove('dragging');
    const file = e.dataTransfer.files[0];
    if (!file) return;
    const dt = new DataTransfer(); dt.items.add(file);
    document.getElementById('photoFile').files = dt.files;
    previewPhoto(file);
});
</script>
</body>
</html>
