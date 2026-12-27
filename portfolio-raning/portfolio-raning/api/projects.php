<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$rows = db()->query('SELECT id, title, description, category, link, image FROM projects ORDER BY id DESC')->fetchAll();
foreach ($rows as &$r) {
    $r['id'] = (int)$r['id'];
}
json_out(['projects' => $rows]);
