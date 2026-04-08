<?php
function redirect_error($msg) {
    header('Location: index.php?error=' . urlencode($msg));
    exit;
}

function clean_filename($name) {
    return preg_replace('/[^a-zA-Z0-9._\-]/', '', trim($name));
}

function purge_old_files($dir, $max_age = 3600) {
    if (!is_dir($dir)) return;
    foreach (glob($dir . '*') as $file) {
        if (is_file($file) && (time() - filemtime($file)) > $max_age) {
            @unlink($file);
        }
    }
}

function abort($msg) {
    http_response_code(404);
    echo '<html><head><meta charset="UTF-8"><title>Error</title></head><body>';
    echo '<h2>Error: ' . htmlspecialchars($msg) . '</h2>';
    echo '<p><a href="index.php">Volver al conversor</a></p>';
    echo '</body></html>';
    exit;
}
