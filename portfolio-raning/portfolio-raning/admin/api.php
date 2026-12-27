<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (!is_admin()) {
    json_out(['ok' => false, 'message' => 'Silakan login terlebih dahulu.'], 401);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['ok' => false, 'message' => 'Metode tidak diizinkan.'], 405);
}
if (!csrf_valid($_POST['csrf'] ?? null)) {
    json_out(['ok' => false, 'message' => 'Sesi tidak valid. Muat ulang halaman.'], 419);
}

$action = $_POST['action'] ?? '';
$pdo = db();

function clean(string $key, int $max): string
{
    return mb_substr(trim((string)($_POST[$key] ?? '')), 0, $max);
}

switch ($action) {

    case 'save_profile': {
        $name = clean('name', 120);
        if ($name === '') {
            json_out(['ok' => false, 'message' => 'Nama wajib diisi.'], 422);
        }
        $photo = upload_image($_FILES['photo'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
        if (isset($photo['error'])) {
            json_out(['ok' => false, 'message' => $photo['error']], 422);
        }

        $current = get_profile();
        $photoPath = $current['photo'] ?? null;
        if ($photo['path']) {
            delete_upload($photoPath);
            $photoPath = $photo['path'];
        }

        $stmt = $pdo->prepare(
            'UPDATE profile SET name=?, tagline=?, bio=?, photo=?, prodi=?, kampus=?, org=?, org_role=?,
             job=?, job_desc=?, phone=?, instagram=?, skills=? WHERE id = 1'
        );
        $stmt->execute([
            $name,
            clean('tagline', 200),
            clean('bio', 2000),
            $photoPath,
            clean('prodi', 120),
            clean('kampus', 120),
            clean('org', 160),
            clean('org_role', 200),
            clean('job', 120),
            clean('job_desc', 255),
            clean('phone', 30),
            ltrim(clean('instagram', 60), '@'),
            clean('skills', 500),
        ]);
        json_out(['ok' => true, 'message' => 'Profil berhasil disimpan ✨']);
    }

    case 'add_project': {
        $title = clean('title', 200);
        $description = clean('description', 5000);
        if ($title === '' || $description === '') {
            json_out(['ok' => false, 'message' => 'Judul dan deskripsi wajib diisi.'], 422);
        }
        $link = clean('link', 255);
        if ($link !== '' && !filter_var($link, FILTER_VALIDATE_URL)) {
            json_out(['ok' => false, 'message' => 'Format link tidak valid.'], 422);
        }
        $image = upload_image($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
        if (isset($image['error'])) {
            json_out(['ok' => false, 'message' => $image['error']], 422);
        }

        $stmt = $pdo->prepare('INSERT INTO projects (title, description, category, link, image) VALUES (?,?,?,?,?)');
        $stmt->execute([
            $title,
            $description,
            clean('category', 80),
            $link ?: null,
            $image['path'],
        ]);
        json_out(['ok' => true, 'message' => 'Proyek berhasil diupload 🌷', 'id' => (int)$pdo->lastInsertId()]);
    }

    case 'delete_project': {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT image FROM projects WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) {
            json_out(['ok' => false, 'message' => 'Proyek tidak ditemukan.'], 404);
        }
        delete_upload($row['image']);
        $pdo->prepare('DELETE FROM projects WHERE id = ?')->execute([$id]);
        json_out(['ok' => true, 'message' => 'Proyek dihapus.']);
    }

    default:
        json_out(['ok' => false, 'message' => 'Aksi tidak dikenal.'], 400);
}
