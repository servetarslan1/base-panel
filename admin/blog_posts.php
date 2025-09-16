<?php
$page_title = "Blog Posts";
require_once 'partials/header.php';

// Yazıları, kategori ve yazar adlarıyla birlikte çek
try {
    $db = getDBConnection();
    $sql = "SELECT p.id, p.title, p.status, p.updated_at, c.name AS category_name, u.username AS author_name
            FROM blog_posts AS p 
            LEFT JOIN blog_categories AS c ON p.category_id = c.id 
            LEFT JOIN users AS u ON p.author_id = u.id
            ORDER BY p.updated_at DESC";
    $stmt = $db->query($sql);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e->getMessage());
}

// CSRF token (silme işlemi için)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Blog Yazıları</h1>
        <a href="edit_blog_post.php" class="btn btn-primary">Yeni Yazı Ekle</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Başlık</th>
                        <th>Yazar</th>
                        <th>Kategori</th>
                        <th>Durum</th>
                        <th>Son Güncelleme</th>
                        <th style="width: 15%;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($posts) > 0): ?>
                        <?php foreach ($posts as $post): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($post['title']); ?></td>
                                <td><?php echo htmlspecialchars($post['author_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($post['category_name'] ?? 'Kategorisiz'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo ($post['status'] == 'published') ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($post['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d.m.Y H:i', strtotime($post['updated_at'])); ?></td>
                                <td>
                                    <a href="edit_blog_post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-warning">Düzenle</a>
                                    <a href="delete_blog_post.php?id=<?php echo $post['id']; ?>&token=<?php echo $csrf_token; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bu yazıyı silmek istediğinizden emin misiniz?');">Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Henüz hiç yazı oluşturulmamış.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
