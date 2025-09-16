<?php
require_once __DIR__ . '/../config.php';

// Güvenlik: Kullanıcı giriş yapmamışsa login sayfasına yönlendir
if (!isLoggedIn()) {
    redirect('/admin/login.php');
}

$id = $_GET['id'] ?? null;
$token = $_GET['token'] ?? null;

// CSRF token kontrolü
if (!$token || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    die("Geçersiz veya eksik güvenlik anahtarı! İşlem iptal edildi.");
}

if (!$id) {
    redirect('menus.php');
}

$db = getDBConnection();

try {
    // Yönlendirme için önce öğenin ait olduğu menünün ID'sini al
    $stmt = $db->prepare("SELECT menu_id FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($item) {
        // Silme işlemini yap
        $delete_stmt = $db->prepare("DELETE FROM menu_items WHERE id = ?");
        $delete_stmt->execute([$id]);
        // Ana menü düzenleme sayfasına geri dön
        redirect('edit_menu.php?id=' . $item['menu_id']);
    } else {
        // Öğe bulunamazsa ana menü listesine yönlendir
        redirect('menus.php');
    }
} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e->getMessage());
}
