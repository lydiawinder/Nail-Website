<?php
// JSON endpoint for the logged-in user's saved pictures.
//   GET                       -> list
//   POST action=upload        -> files[] (multipart), saves uploaded images
//   POST action=add_site      -> path=Images/Something.jpg, saves a site picture
//   POST action=delete        -> id=<picture id>
// Every POST needs the csrf token.
require __DIR__ . '/auth.php';
header('Content-Type: application/json');

function fail(int $code, string $msg): void {
    http_response_code($code);
    echo json_encode(['error' => $msg]);
    exit;
}

$user = current_user();
if (!$user) {
    fail(401, 'Please log in.');
}
$uid = (int) $user['id'];

function list_pictures(int $uid): array {
    $stmt = db()->prepare('SELECT id, path FROM saved_pictures WHERE user_id = ? ORDER BY id DESC');
    $stmt->execute([$uid]);
    return $stmt->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        fail(403, 'Session expired. Refresh the page.');
    }
    $action = $_POST['action'] ?? '';
    $errors = [];

    if ($action === 'upload') {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
        $files = $_FILES['files'] ?? null;
        if (!$files || !is_array($files['name'])) {
            fail(400, 'No files received.');
        }
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $insert = db()->prepare('INSERT INTO saved_pictures (user_id, path, is_upload) VALUES (?, ?, 1)');

        foreach ($files['name'] as $i => $origName) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                $errors[] = $origName . ': upload failed.';
                continue;
            }
            if ($files['size'][$i] > 5 * 1024 * 1024) {
                $errors[] = $origName . ': larger than 5 MB.';
                continue;
            }
            $mime = $finfo->file($files['tmp_name'][$i]);
            if (!isset($allowed[$mime])) {
                $errors[] = $origName . ': not a JPG, PNG, GIF or WebP image.';
                continue;
            }
            $name = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
            if (!move_uploaded_file($files['tmp_name'][$i], __DIR__ . '/uploads/' . $name)) {
                $errors[] = $origName . ': could not be saved.';
                continue;
            }
            $insert->execute([$uid, 'uploads/' . $name]);
        }
    } elseif ($action === 'add_site') {
        $path = (string) ($_POST['path'] ?? '');
        // Only pictures that already exist in the site's Images folder.
        if (!preg_match('~^Images/[A-Za-z0-9_-]+\.(jpg|jpeg|png|gif|webp)$~', $path)
            || !is_file(__DIR__ . '/' . $path)) {
            fail(400, 'That picture is not on this site.');
        }
        $stmt = db()->prepare('INSERT IGNORE INTO saved_pictures (user_id, path, is_upload) VALUES (?, ?, 0)');
        $stmt->execute([$uid, $path]);
    } elseif ($action === 'delete') {
        $stmt = db()->prepare('SELECT path, is_upload FROM saved_pictures WHERE id = ? AND user_id = ?');
        $stmt->execute([(int) ($_POST['id'] ?? 0), $uid]);
        $row = $stmt->fetch();
        if (!$row) {
            fail(404, 'Picture not found.');
        }
        db()->prepare('DELETE FROM saved_pictures WHERE id = ? AND user_id = ?')
            ->execute([(int) $_POST['id'], $uid]);
        if ($row['is_upload']) {
            @unlink(__DIR__ . '/' . $row['path']);
        }
    } else {
        fail(400, 'Unknown action.');
    }

    echo json_encode(['pictures' => list_pictures($uid), 'errors' => $errors]);
    exit;
}

echo json_encode(['pictures' => list_pictures($uid), 'errors' => []]);
