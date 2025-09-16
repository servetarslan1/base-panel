<?php
$page_title = "SEO Settings";
require_once 'partials/header.php';

$db = getDBConnection();

// Ayarları veritabanından çek
try {
    $stmt = $db->prepare("SELECT setting_key, setting_value FROM settings WHERE setting_group = ?");
    $stmt->execute(['seo']);
    $settings_raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    die("Ayarlar yüklenemedi: " . $e->getMessage());
}

// Form gönderildi mi?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Geçersiz CSRF token!");
    }

    $posted_settings = $_POST['settings'] ?? [];
    try {
        $db->beginTransaction();
        $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ? AND setting_group = 'seo'");
        foreach ($posted_settings as $key => $value) {
            $stmt->execute([$value, $key]);
        }
        $db->commit();
        $_SESSION['success_message'] = "SEO Ayarları başarıyla güncellendi!";
        redirect('seo_settings.php');
    } catch (PDOException $e) {
        $db->rollBack();
        $error_message = "Veritabanı hatası: " . $e->getMessage();
    }
}

?>

<div class="container-fluid">
    <h1>SEO Ayarları</h1>
    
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
                    <label for="meta_description" class="form-label">Site Meta Açıklaması</label>
                    <textarea class="form-control" id="meta_description" name="settings[meta_description]" rows="3"><?php echo htmlspecialchars($settings_raw['meta_description'] ?? ''); ?></textarea>
                    <small class="form-text text-muted">Arama motorlarında sitenizin altında görünecek kısa açıklama.</small>
                </div>

                <div class="mb-3">
                    <label for="meta_keywords" class="form-label">Site Anahtar Kelimeleri</label>
                    <input type="text" class="form-control" id="meta_keywords" name="settings[meta_keywords]" value="<?php echo htmlspecialchars($settings_raw['meta_keywords'] ?? ''); ?>">
                    <small class="form-text text-muted">Virgülle ayırarak anahtar kelimeleri girin (örn: kurumsal, yazılım, teknoloji).</small>
                </div>

                <button type="submit" class="btn btn-primary">Ayarları Kaydet</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
