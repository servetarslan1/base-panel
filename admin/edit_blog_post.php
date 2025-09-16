<?php
require_once 'partials/header.php';

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$db = getDBConnection();

// Kategori dropdown'ı için tüm kategorileri çek
try {
    $cat_stmt = $db->query("SELECT id, name FROM blog_categories ORDER BY name ASC");
    $blog_categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Kategoriler yüklenemedi: " . $e->getMessage());
}

$edit_mode = false;
$post_id = $_GET['id'] ?? null;

// Form için başlangıç değerleri
$post = [
    'id' => '',
    'category_id' => null,
    'title' => '',
    'slug' => '',
    'content' => '',
    'status' => 'draft'
];

if ($post_id) {
    $edit_mode = true;
    try {
        $stmt = $db->prepare("SELECT * FROM blog_posts WHERE id = ?");
        $stmt->execute([$post_id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$post) die("Yazı bulunamadı!");
    } catch (PDOException $e) {
        die("Veritabanı hatası: " . $e->getMessage());
    }
}

// Form gönderildi mi?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($csrf_token, $_POST['csrf_token'])) {
        die("Geçersiz CSRF token!");
    }

    // Form verilerini al
    $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
    $title = $_POST['title'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $content = $_POST['content'] ?? '';
    $status = $_POST['status'] ?? 'draft';
    $author_id = $_SESSION['user_id']; // Giriş yapmış kullanıcının ID'si

    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    }

    try {
        if ($edit_mode) {
            $sql = "UPDATE blog_posts SET category_id = ?, title = ?, slug = ?, content = ?, status = ? WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$category_id, $title, $slug, $content, $status, $post_id]);
        } else {
            $sql = "INSERT INTO blog_posts (author_id, category_id, title, slug, content, status) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$author_id, $category_id, $title, $slug, $content, $status]);
        }
        redirect('blog_posts.php');
    } catch (PDOException $e) {
        $error_message = "Veritabanı hatası: " . $e->getMessage();
    }
}

$page_title = $edit_mode ? "Yazı Düzenle" : "Yeni Yazı Ekle";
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
                    <label for="title" class="form-label">Başlık</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">URL (Slug)</label>
                    <input type="text" class="form-control" id="slug" name="slug" value="<?php echo htmlspecialchars($post['slug']); ?>">
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Kategori Seçin</option>
                        <?php foreach ($blog_categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo ($post['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">İçerik</label>
                    <textarea class="form-control" id="content" name="content" rows="15"><?php echo htmlspecialchars($post['content']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Durum</label>
                    <select class="form-select" id="status" name="status">
                        <option value="draft" <?php echo ($post['status'] == 'draft') ? 'selected' : ''; ?>>Taslak</option>
                        <option value="published" <?php echo ($post['status'] == 'published') ? 'selected' : ''; ?>>Yayınlandı</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary"><?php echo $edit_mode ? 'Güncelle' : 'Oluştur'; ?></button>
                <a href="blog_posts.php" class="btn btn-secondary">İptal</a>
            </form>
        </div>
    </div>
</div>

<!-- TinyMCE Script -->
<script src="https://cdn.tiny.cloud/1/<?php echo TINYMCE_API_KEY; ?>/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({ selector: '#content' /* ... diğer ayarlar ... */ });
</script>

<?php require_once 'partials/footer.php'; ?>
