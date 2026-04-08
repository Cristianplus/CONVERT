<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_error('Acceso invalido.');
}

if (empty($_FILES['documento']) || $_FILES['documento']['error'] !== UPLOAD_ERR_OK) {
    $code = isset($_FILES['documento']['error']) ? $_FILES['documento']['error'] : -1;
    $codes = [
        UPLOAD_ERR_INI_SIZE   => 'El archivo supera upload_max_filesize.',
        UPLOAD_ERR_FORM_SIZE  => 'El archivo supera MAX_FILE_SIZE.',
        UPLOAD_ERR_PARTIAL    => 'El archivo se subio parcialmente.',
        UPLOAD_ERR_NO_FILE    => 'No se selecciono archivo.',
        UPLOAD_ERR_NO_TMP_DIR => 'Falta carpeta temporal.',
        UPLOAD_ERR_CANT_WRITE => 'No se pudo escribir.',
        UPLOAD_ERR_EXTENSION  => 'Extension PHP detuvo la subida.',
    ];
    redirect_error(isset($codes[$code]) ? $codes[$code] : 'Error al subir (' . $code . ').');
}

$formato = (isset($_POST['formato']) && in_array($_POST['formato'], ['pdf', 'docx'])) ? $_POST['formato'] : 'pdf';
$file = $_FILES['documento'];

if ($file['size'] > MAX_SIZE_B) {
    redirect_error('El archivo supera el limite de ' . MAX_SIZE_MB . ' MB.');
}

$original_name = clean_filename($file['name']);
$ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

if (!in_array($ext, ['docx', 'doc'])) {
    redirect_error('Solo se aceptan archivos .docx y .doc');
}

$formato = 'pdf';

if (!file_exists($lo_bin)) {
    redirect_error('LibreOffice no encontrado.');
}

if (!is_dir(UPLOAD_DIR))  mkdir(UPLOAD_DIR,  0755, true);
if (!is_dir(CONVERT_DIR)) mkdir(CONVERT_DIR, 0755, true);

purge_old_files(UPLOAD_DIR);
purge_old_files(CONVERT_DIR);

$base_name = pathinfo($original_name, PATHINFO_FILENAME);
$friendly_name = $base_name . '_convertido.' . $formato;

$temp_base = uniqid('tmp_', true);
$input_file = UPLOAD_DIR . $temp_base . '.' . $ext;

if (!move_uploaded_file($file['tmp_name'], $input_file)) {
    redirect_error('No se pudo guardar el archivo.');
}

$converted_file = CONVERT_DIR . $temp_base . '.' . $formato;

$cmd = 'set HOME=' . $user_profile_dir . ' && "' . $lo_bin . '" --headless --convert-to ' . $formato . ' --outdir "' . CONVERT_DIR . '" "' . $input_file . '"';

$descriptors = [
    0 => ['pipe', 'r'],
    1 => ['pipe', 'w'],
    2 => ['pipe', 'w']
];

$env = [
    'HOME' => $user_profile_dir,
    'USERPROFILE' => 'C:/Users/Cristian',
    'TEMP' => 'C:/Users/Cristian/AppData/Local/Temp',
    'TMP' => 'C:/Users/Cristian/AppData/Local/Temp'
];

$process = proc_open($cmd, $descriptors, $pipes, $lo_dir, $env);

if (is_resource($process)) {
    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $error = stream_get_contents($pipes[2]);
    fclose($pipes[2]);
    $return_value = proc_close($process);
} else {
    $output = '';
    $error = 'No se pudo iniciar proceso';
    $return_value = -1;
}

@unlink($input_file);

$found = false;

if (file_exists($converted_file) && filesize($converted_file) > 0) {
    $found = true;
}

if (!$found) {
    foreach (glob(CONVERT_DIR . $temp_base . '.*') as $f) {
        if (filesize($f) > 0) {
            $converted_file = $f;
            $found = true;
            break;
        }
    }
}

if (!$found) {
    $log_msg = "Comando: $cmd\nOutput: $output\nError: $error\nReturn: $return_value";
    @file_put_contents(CONVERT_DIR . 'last_error.log', $log_msg);
    redirect_error('La conversion fallo. Return: ' . $return_value);
}

$friendly_path = CONVERT_DIR . $friendly_name;

if (file_exists($friendly_path)) {
    @unlink($friendly_path);
}

if (!rename($converted_file, $friendly_path)) {
    redirect_error('No se pudo renombrar el archivo.');
}

header('Location: index.php?file=' . urlencode($friendly_name));
exit;
