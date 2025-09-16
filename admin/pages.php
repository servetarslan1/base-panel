<?php
$page_title = "Pages";
require_once 'partials/header.php';

// Sayfaları veritabanından çek
try {
    $db = getDBConnection();
    $stmt = $db->query("SELECT id, title, slug, status, updated_at FROM pages ORDER BY updated_at DESC");
    $pages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Gerçek bir uygulamada burada daha detaylı hata yönetimi yapılmalıdır.
    die("Veritabanı hatası: " . $e->getMessage());
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Sayfalar</h1>
        <a href="edit_page.php" class="btn btn-primary">Yeni Sayfa Ekle</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Başlık</th>
                        <th>URL (Slug)</th>
                        <th>Durum</th>
                        <th>Son Güncelleme</th>
                        <th style="width: 15%;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($pages) > 0): ?>
                        <?php foreach ($pages as $page): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($page['title']); ?></td>
                                <td><?php echo htmlspecialchars($page['slug']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo ($page['status'] == 'published') ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($page['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d.m.Y H:i', strtotime($page['updated_at'])); ?></td>
                                <td>
                                    <a href="edit_page.php?id=<?php echo $page['id']; ?>" class="btn btn-sm btn-warning">Düzenle</a>
                                    <a href="delete_page.php?id=<?php echo $page['id']; ?>&token=<?php echo $_SESSION['csrf_token']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bu sayfayı silmek istediğinizden emin misiniz?');">Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Henüz hiç sayfa oluşturulmamış.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
