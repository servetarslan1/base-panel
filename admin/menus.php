<?php
$page_title = "Menus";
require_once 'partials/header.php';

// Menü konumlarını veritabanından çek
try {
    $db = getDBConnection();
    $stmt = $db->query("SELECT id, name, location FROM menus ORDER BY name ASC");
    $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e->getMessage());
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Menü Yönetimi</h1>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Menü Konumları</h5>
        </div>
        <div class="card-body">
            <p>Aşağıdaki menü konumlarına link eklemek veya düzenlemek için "Yönet" butonuna tıklayın.</p>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Menü Adı</th>
                        <th>Konum (Location)</th>
                        <th style="width: 15%;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($menus) > 0): ?>
                        <?php foreach ($menus as $menu): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($menu['name']); ?></td>
                                <td><code><?php echo htmlspecialchars($menu['location']); ?></code></td>
                                <td>
                                    <a href="edit_menu.php?id=<?php echo $menu['id']; ?>" class="btn btn-sm btn-primary">Linkleri Yönet</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">Hiç menü konumu bulunamadı.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
