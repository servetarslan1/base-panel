<?php
require_once '../config.php';

if (!isLoggedIn()) {
    http_response_code(403);
    die('Unauthorized');
}

if (!isset($_FILES['file'])) {
    http_response_code(400);
    die('No file uploaded');
}

$file = $_FILES['file'];
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
$maxSize = 5 * 1024 * 1024; // 5MB

if (!in_array($file['type'], $allowedTypes)) {
    http_response_code(400);
    die('Invalid file type');
}

if ($file['size'] > $maxSize) {
    http_response_code(400);
    die('File too large');
}

$uploadDir = '../uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$filename = uniqid() . '_' . basename($file['name']);
$targetPath = $uploadDir . $filename;

if (move_uploaded_file($file['tmp_name'], $targetPath)) {
    // Başarılı yanıt
    header('Content-Type: application/json');
    echo json_encode([
        'location' => '../uploads/' . $filename
    ]);
} else {
    http_response_code(500);
    die('Failed to upload file');
} 