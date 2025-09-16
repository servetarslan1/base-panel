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
    $cat_stmt = $db->query("SELECT id, name FROM product_categories ORDER BY name ASC");
    $product_categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Kategoriler yüklenemedi: " . $e->getMessage());
}

$edit_mode = false;
$product_id = $_GET['id'] ?? null;

// Form için başlangıç değerleri
$product = [
    'id' => '',
    'category_id' => null,
    'name' => '',
    'slug' => '',
    'description' => '',
    'price' => '0.00',
    'image_path' => '',
    'status' => 'draft'
];

if ($product_id) {
    $edit_mode = true;
    try {
        $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$product) die("Ürün bulunamadı!");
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
    $name = $_POST['name'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0.00;
    $image_path = $_POST['image_path'] ?? '';
    $status = $_POST['status'] ?? 'draft';

    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    }

    try {
        if ($edit_mode) {
            $sql = "UPDATE products SET category_id = ?, name = ?, slug = ?, description = ?, price = ?, image_path = ?, status = ? WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$category_id, $name, $slug, $description, $price, $image_path, $status, $product_id]);
        } else {
            $sql = "INSERT INTO products (category_id, name, slug, description, price, image_path, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$category_id, $name, $slug, $description, $price, $image_path, $status]);
        }
        redirect('products.php');
    } catch (PDOException $e) {
        $error_message = "Veritabanı hatası: " . $e->getMessage();
    }
}

$page_title = $edit_mode ? "Ürün Düzenle" : "Yeni Ürün Ekle";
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
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="name" class="form-label">Ürün Adı</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">URL (Slug)</label>
                            <input type="text" class="form-control" id="slug" name="slug" value="<?php echo htmlspecialchars($product['slug']); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Açıklama</label>
                            <textarea class="form-control" id="description" name="description" rows="15"><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">Kategori Seçin</option>
                                <?php foreach ($product_categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" <?php echo ($product['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Fiyat</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="image_path" class="form-label">Resim Yolu/URL</label>
                            <input type="text" class="form-control" id="image_path" name="image_path" value="<?php echo htmlspecialchars($product['image_path']); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Durum</label>
                            <select class="form-select" id="status" name="status">
                                <option value="draft" <?php echo ($product['status'] == 'draft') ? 'selected' : ''; ?>>Taslak</option>
                                <option value="published" <?php echo ($product['status'] == 'published') ? 'selected' : ''; ?>>Yayınlandı</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary"><?php echo $edit_mode ? 'Güncelle' : 'Oluştur'; ?></button>
                <a href="products.php" class="btn btn-secondary">İptal</a>
            </form>
        </div>
    </div>
</div>

<!-- TinyMCE Script -->
<script src="https://cdn.tiny.cloud/1/<?php echo TINYMCE_API_KEY; ?>/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({ selector: '#description' /* ... diğer ayarlar ... */ });
</script>

<?php require_once 'partials/footer.php'; ?>
