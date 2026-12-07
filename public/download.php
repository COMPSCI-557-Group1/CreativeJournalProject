<?php
require __DIR__ . '/common.php';
requireProject($id);
$file = query('SELECT file_name, storage_path FROM Files WHERE project_id=? AND file_id=?',
    [$id, (int) ($_GET['file'] ?? 0)])->fetch();
if (!$file) stop('File not found.');

$directory = realpath($uploadDirectory);
$path = $directory && $file['storage_path'] !== ''
    ? realpath($directory . '/' . $file['storage_path'])
    : false;
if (!$path || strpos($path, $directory . DIRECTORY_SEPARATOR) !== 0 || !is_file($path)) {
    stop('File not found.');
}
header('Content-Type: application/octet-stream');
header('X-Content-Type-Options: nosniff');
header("Content-Disposition: attachment; filename*=UTF-8''" . rawurlencode($file['file_name']));
readfile($path);
