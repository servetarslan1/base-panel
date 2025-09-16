<?php
$page_title = "Homepage Settings";
require_once 'partials/header.php';

$db = getDBConnection();

// Ayarları veritabanından çek
try {
    $stmt = $db->prepare("SELECT setting_key, setting_value FROM settings WHERE setting_group = ?");
    $stmt->execute(['homepage']);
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
        $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ? AND setting_group = 'homepage'");
        foreach ($posted_settings as $key => $value) {
            $stmt->execute([$value, $key]);
        }
        $db->commit();
        $_SESSION['success_message'] = "Ana Sayfa Ayarları başarıyla güncellendi!";
        redirect('homepage.php');
    } catch (PDOException $e) {
        $db->rollBack();
        $error_message = "Veritabanı hatası: " . $e->getMessage();
    }
}

?>

<div class="container-fluid">
    <h1>Ana Sayfa Ayarları</h1>
    <p class="text-muted">Bu bölümdeki içerikler ana sayfanızdaki "Hero" alanını kontrol eder.</p>
    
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
                    <label for="hero_title" class="form-label">Ana Başlık (Hero Title)</label>
                    <input type="text" class="form-control" id="hero_title" name="settings[hero_title]" value="<?php echo htmlspecialchars($settings_raw['hero_title'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="hero_subtitle" class="form-label">Alt Başlık (Hero Subtitle)</label>
                    <input type="text" class="form-control" id="hero_subtitle" name="settings[hero_subtitle]" value="<?php echo htmlspecialchars($settings_raw['hero_subtitle'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="hero_button_text" class="form-label">Buton Metni</label>
                    <input type="text" class="form-control" id="hero_button_text" name="settings[hero_button_text]" value="<?php echo htmlspecialchars($settings_raw['hero_button_text'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="hero_button_url" class="form-label">Buton Linki (URL)</label>
                    <input type="text" class="form-control" id="hero_button_url" name="settings[hero_button_url]" value="<?php echo htmlspecialchars($settings_raw['hero_button_url'] ?? ''); ?>">
                </div>

                <button type="submit" class="btn btn-primary">Ayarları Kaydet</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
