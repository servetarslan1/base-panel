<?php
$page_title = "General Settings";
require_once 'partials/header.php';

$db = getDBConnection();

// Ayarları veritabanından çek
try {
    $stmt = $db->prepare("SELECT setting_key, setting_value FROM settings WHERE setting_group = ?");
    $stmt->execute(['general']);
    $settings_raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    die("Ayarlar yüklenemedi: " . $e->getMessage());
}

// Form gönderildi mi?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Geçersiz CSRF token!");
    }

    // Ayarları güncellemek için gelen verileri döngüye al
    $posted_settings = $_POST['settings'] ?? [];
    try {
        $db->beginTransaction();
        $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ? AND setting_group = 'general'");
        foreach ($posted_settings as $key => $value) {
            $stmt->execute([$value, $key]);
        }
        $db->commit();
        // Sayfayı başarı mesajıyla yeniden yükle
        $_SESSION['success_message'] = "Ayarlar başarıyla güncellendi!";
        redirect('general_settings.php');
    } catch (PDOException $e) {
        $db->rollBack();
        $error_message = "Veritabanı hatası: " . $e->getMessage();
    }
}

?>

<div class="container-fluid">
    <h1>Genel Ayarlar</h1>
    
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <div class="mb-3">
                    <label for="site_title" class="form-label">Site Başlığı</label>
                    <input type="text" class="form-control" id="site_title" name="settings[site_title]" value="<?php echo htmlspecialchars($settings_raw['site_title'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="site_tagline" class="form-label">Site Sloganı</label>
                    <input type="text" class="form-control" id="site_tagline" name="settings[site_tagline]" value="<?php echo htmlspecialchars($settings_raw['site_tagline'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="site_logo" class="form-label">Logo Yolu</label>
                    <input type="text" class="form-control" id="site_logo" name="settings[site_logo]" value="<?php echo htmlspecialchars($settings_raw['site_logo'] ?? ''); ?>">
                    <small class="form-text text-muted">Örn: /src/assets/images/logo.png</small>
                </div>

                <div class="mb-3">
                    <label for="contact_email" class="form-label">İletişim E-postası</label>
                    <input type="email" class="form-control" id="contact_email" name="settings[contact_email]" value="<?php echo htmlspecialchars($settings_raw['contact_email'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="footer_text" class="form-label">Footer Metni</label>
                    <input type="text" class="form-control" id="footer_text" name="settings[footer_text]" value="<?php echo htmlspecialchars($settings_raw['footer_text'] ?? ''); ?>">
                </div>

                <button type="submit" class="btn btn-primary">Ayarları Kaydet</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
