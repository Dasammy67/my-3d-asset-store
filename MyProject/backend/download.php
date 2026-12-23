<?php
$modelsDir = __DIR__ . '/../models/';
$allowedExt = 'blend';
if (isset($_GET['file'])) {
    $file = basename($_GET['file']);
    $filePath = $modelsDir . $file;
    if (file_exists($filePath) && strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) === $allowedExt) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    } else {
        echo "File not found or invalid.";
        exit;
    }
} else {
    echo "No file specified.";
    exit;
}
?>
