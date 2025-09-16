<?php
require_once 'partials/header.php';

// CSRF token oluşturma ve doğrulama
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$db = getDBConnection();

// Düzenleme modunda mıyız? (URL'de id var mı?)
$edit_mode = false;
$page_id = $_GET['id'] ?? null;

// Form için başlangıç değerleri
$page = [
    'id' => '',
    'title' => '',
    'slug' => '',
    'content' => '',
    'status' => 'draft'
];

if ($page_id) {
    $edit_mode = true;
    try {
        $stmt = $db->prepare("SELECT * FROM pages WHERE id = ?");
        $stmt->execute([$page_id]);
        $page = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$page) {
            die("Sayfa bulunamadı!");
        }
    } catch (PDOException $e) {
        die("Veritabanı hatası: " . $e->getMessage());
    }
}

// Form gönderildi mi?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF token kontrolü
    if (!isset($_POST['csrf_token']) || !hash_equals($csrf_token, $_POST['csrf_token'])) {
        die("Geçersiz CSRF token!");
    }

    $title = $_POST['title'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $content = $_POST['content'] ?? '';
    $status = $_POST['status'] ?? 'draft';

    // Slug boşsa başlıktan oluştur
    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    }

    try {
        if ($edit_mode) {
            // Güncelleme
            $stmt = $db->prepare("UPDATE pages SET title = ?, slug = ?, content = ?, status = ? WHERE id = ?");
            $stmt->execute([$title, $slug, $content, $status, $page_id]);
        } else {
            // Ekleme
            $stmt = $db->prepare("INSERT INTO pages (title, slug, content, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $slug, $content, $status]);
        }
        // Başarılı işlem sonrası sayfalar listesine yönlendir
        redirect('pages.php');
    } catch (PDOException $e) {
        $error_message = "Veritabanı hatası: " . $e->getMessage();
    }
}

$page_title = $edit_mode ? "Sayfa Düzenle" : "Yeni Sayfa Ekle";

?>

<div class="container-fluid">
    <h1><?php echo $page_title; ?></h1>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="mb-3">
                    <label for="title" class="form-label">Sayfa Başlığı</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($page['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">URL (Slug)</label>
                    <input type="text" class="form-control" id="slug" name="slug" value="<?php echo htmlspecialchars($page['slug']); ?>">
                    <small class="form-text text-muted">Boş bırakırsanız otomatik olarak başlıktan oluşturulur.</small>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">İçerik</label>
                    <textarea class="form-control" id="content" name="content" rows="15"><?php echo htmlspecialchars($page['content']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Durum</label>
                    <select class="form-select" id="status" name="status">
                        <option value="draft" <?php echo ($page['status'] == 'draft') ? 'selected' : ''; ?>>Taslak</option>
                        <option value="published" <?php echo ($page['status'] == 'published') ? 'selected' : ''; ?>>Yayınlandı</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary"><?php echo $edit_mode ? 'Güncelle' : 'Oluştur'; ?></button>
                <a href="pages.php" class="btn btn-secondary">İptal</a>
            </form>
        </div>
    </div>
</div>

<!-- TinyMCE Script -->
<script src="https://cdn.tiny.cloud/1/<?php echo TINYMCE_API_KEY; ?>/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: '#content',
        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
        images_upload_url: 'upload.php',
        images_upload_handler: function (blobInfo, progress) {
            return new Promise((resolve, reject) => {
                var xhr, formData;
                xhr = new XMLHttpRequest();
                xhr.withCredentials = false;
                xhr.open('POST', 'upload.php');
                
                xhr.onload = function() {
                    var json;
                    if (xhr.status !== 200) {
                        reject('HTTP Error: ' + xhr.status);
                        return;
                    }
                    try {
                        json = JSON.parse(xhr.responseText);
                    } catch (e) {
                        reject('Invalid JSON: ' + xhr.responseText);
                        return;
                    }
                    if (!json || typeof json.location != 'string') {
                        reject('Invalid JSON: ' + xhr.responseText);
                        return;
                    }
                    resolve(json.location);
                };
                
                xhr.onerror = function () {
                    reject('Image upload failed due to a XHR Transport error. Code: ' + xhr.status);
                };
                
                formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                xhr.send(formData);
            });
        }
    });
</script>

<?php require_once 'partials/footer.php'; ?>
