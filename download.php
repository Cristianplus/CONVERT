<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$file = isset($_GET['file']) ? $_GET['file'] : '';
if (empty($file)) abort('No se especifico archivo.');

$file = preg_replace('/[^a-zA-Z0-9._\-]/', '', urldecode($file));

$real_path = CONVERT_DIR . $file;

if (!file_exists($real_path)) {
    abort('El archivo no existe. Nombre: ' . $file);
}

$ext = strtolower(pathinfo($real_path, PATHINFO_EXTENSION));
switch ($ext) {
    case 'pdf':
        $mime = 'application/pdf';
        break;
    case 'docx':
        $mime = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
        break;
    case 'doc':
        $mime = 'application/msword';
        break;
    default:
        $mime = 'application/octet-stream';
}

header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . addslashes($file) . '"');
header('Content-Length: ' . filesize($real_path));
header('Cache-Control: no-store, no-cache');

readfile($real_path);
exit;
