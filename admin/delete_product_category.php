<?php
require_once __DIR__ . '/../config.php';

// Güvenlik: Kullanıcı giriş yapmamışsa login sayfasına yönlendir
if (!isLoggedIn()) {
    redirect('/admin/login.php');
}

// Gelen ID ve Token'ı al
$id = $_GET['id'] ?? null;
$token = $_GET['token'] ?? null;

// CSRF token kontrolü
if (!$token || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    die("Geçersiz veya eksik güvenlik anahtarı! İşlem iptal edildi.");
}

if (!$id) {
    redirect('product_categories.php');
}

// Veritabanından silme işlemi
try {
    $db = getDBConnection();
    $stmt = $db->prepare("DELETE FROM product_categories WHERE id = ?");
    $stmt->execute([$id]);
} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e->getMessage());
}

redirect('product_categories.php');
