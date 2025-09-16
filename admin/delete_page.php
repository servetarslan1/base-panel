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

// ID geçerli mi?
if (!$id) {
    redirect('pages.php');
}

// Veritabanından silme işlemi
try {
    $db = getDBConnection();
    $stmt = $db->prepare("DELETE FROM pages WHERE id = ?");
    $stmt->execute([$id]);
} catch (PDOException $e) {
    // Hata durumunda kullanıcıyı bilgilendir (isteğe bağlı)
    // Örnek: $_SESSION['error_message'] = "Sayfa silinirken bir hata oluştu.";
    die("Veritabanı hatası: " . $e->getMessage());
}

// Başarılı silme sonrası sayfalar listesine yönlendir
// Örnek: $_SESSION['success_message'] = "Sayfa başarıyla silindi.";
redirect('pages.php');
