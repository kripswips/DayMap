<?php

require_once 'includes/auth.php';
require_once 'includes/db.php';

require_login();
header('Content-Type: application/json');

$uid = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'POST only']);
    exit;
}

/* URL-based photo  */
if (!empty($_POST['photo_url'])) {
    $url = trim($_POST['photo_url']);
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        echo json_encode(['error' => 'Invalid URL']);
        exit;
    }
    $pdo = db();
    $pdo->prepare('UPDATE users SET photo_url=?, photo_path=NULL WHERE id=?')
        ->execute([$url, $uid]);
    echo json_encode(['success' => true, 'url' => $url, 'type' => 'url']);
    exit;
}

/* File upload */
if (empty($_FILES['photo'])) {
    echo json_encode(['error' => 'No file received']);
    exit;
}

$file    = $_FILES['photo'];
$allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$finfo   = finfo_open(FILEINFO_MIME_TYPE);
$mime    = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mime, $allowed)) {
    echo json_encode(['error' => 'Only JPEG, PNG, GIF or WebP allowed']);
    exit;
}
if ($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['error' => 'File too large (max 5 MB)']);
    exit;
}

$uploadDir = __DIR__ . '/uploads/avatars/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
    // Prevent direct PHP execution in uploads folder
    file_put_contents($uploadDir . '.htaccess',
        "Options -Indexes\nphp_flag engine off\n");
}

$ext      = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'][$mime];
$filename = 'avatar_' . $uid . '_' . time() . '.' . $ext;
$destPath = $uploadDir . $filename;
$webPath  = 'uploads/avatars/' . $filename;

// Remove old file if exists
$pdo  = db();
$stmt = $pdo->prepare('SELECT photo_path FROM users WHERE id=? LIMIT 1');
$stmt->execute([$uid]);
$old  = $stmt->fetchColumn();
if ($old && file_exists(__DIR__ . '/' . $old)) {
    @unlink(__DIR__ . '/' . $old);
}

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    echo json_encode(['error' => 'Upload failed']);
    exit;
}

$pdo->prepare('UPDATE users SET photo_path=?, photo_url=NULL WHERE id=?')
    ->execute([$webPath, $uid]);

echo json_encode(['success' => true, 'url' => $webPath, 'type' => 'file']);
