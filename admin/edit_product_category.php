<?php
require_once 'partials/header.php';

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$db = getDBConnection();

$edit_mode = false;
$category_id = $_GET['id'] ?? null;

// Form için başlangıç değerleri
$category = [
    'id' => '',
    'name' => '',
    'slug' => '',
    'description' => ''
];

if ($category_id) {
    $edit_mode = true;
    try {
        $stmt = $db->prepare("SELECT * FROM product_categories WHERE id = ?");
        $stmt->execute([$category_id]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$category) {
            die("Kategori bulunamadı!");
        }
    } catch (PDOException $e) {
        die("Veritabanı hatası: " . $e->getMessage());
    }
}

// Form gönderildi mi?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($csrf_token, $_POST['csrf_token'])) {
        die("Geçersiz CSRF token!");
    }

    $name = $_POST['name'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $description = $_POST['description'] ?? '';

    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    }

    try {
        if ($edit_mode) {
            $stmt = $db->prepare("UPDATE product_categories SET name = ?, slug = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $slug, $description, $category_id]);
        } else {
            $stmt = $db->prepare("INSERT INTO product_categories (name, slug, description) VALUES (?, ?, ?)");
            $stmt->execute([$name, $slug, $description]);
        }
        redirect('product_categories.php');
    } catch (PDOException $e) {
        $error_message = "Veritabanı hatası: " . $e->getMessage();
    }
}

$page_title = $edit_mode ? "Kategori Düzenle" : "Yeni Kategori Ekle";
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
                    <label for="name" class="form-label">Kategori Adı</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">URL (Slug)</label>
                    <input type="text" class="form-control" id="slug" name="slug" value="<?php echo htmlspecialchars($category['slug']); ?>">
                    <small class="form-text text-muted">Boş bırakırsanız otomatik olarak kategori adından oluşturulur.</small>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Açıklama</label>
                    <textarea class="form-control" id="description" name="description" rows="5"><?php echo htmlspecialchars($category['description']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary"><?php echo $edit_mode ? 'Güncelle' : 'Oluştur'; ?></button>
                <a href="product_categories.php" class="btn btn-secondary">İptal</a>
            </form>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
