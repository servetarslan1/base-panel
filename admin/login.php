<?php
require_once '../config.php';

// Eğer zaten giriş yapmışsa, admin paneline yönlendir
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF kontrolü
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = 'Güvenlik doğrulaması başarısız!';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Boş alan kontrolü
        if (empty($username) || empty($password)) {
            $error = 'Kullanıcı adı ve şifre gereklidir!';
        } else {
            try {
                $db = getDBConnection();
                
                // Kullanıcı adına göre kullanıcıyı bul
                $stmt = $db->prepare("SELECT id, username, password, failed_attempts, last_failed_attempt FROM users WHERE username = ? LIMIT 1");
                $stmt->execute([$username]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user) {
                    // Başarısız giriş denemesi kontrolü
                    if ($user['failed_attempts'] >= 5 && time() - strtotime($user['last_failed_attempt']) < 900) { // 15 dakika
                        $error = 'Çok fazla başarısız deneme. Lütfen 15 dakika sonra tekrar deneyin.';
                    } else {
                        // Şifre kontrolü
                        if (password_verify($password, $user['password'])) {
                            // Başarılı giriş - failed_attempts sıfırla
                            $stmt = $db->prepare("UPDATE users SET failed_attempts = 0, last_failed_attempt = NULL WHERE id = ?");
                            $stmt->execute([$user['id']]);

                            // Session'ı yenile (Session Fixation koruması)
                            session_regenerate_id(true);
                            
                            // Kullanıcı bilgilerini session'a kaydet
                            $_SESSION['user_id'] = $user['id'];
                            $_SESSION['username'] = $user['username'];
                            $_SESSION['last_activity'] = time();
                            
                            // Başarılı giriş logu
                            $ip = $_SERVER['REMOTE_ADDR'];
                            $stmt = $db->prepare("INSERT INTO login_logs (user_id, ip_address, status) VALUES (?, ?, 'success')");
                            $stmt->execute([$user['id'], $ip]);

                            redirect('index.php');
                        } else {
                            // Başarısız giriş - failed_attempts artır
                            $stmt = $db->prepare("UPDATE users SET failed_attempts = failed_attempts + 1, last_failed_attempt = NOW() WHERE id = ?");
                            $stmt->execute([$user['id']]);

                            // Başarısız giriş logu
                            $ip = $_SERVER['REMOTE_ADDR'];
                            $stmt = $db->prepare("INSERT INTO login_logs (user_id, ip_address, status) VALUES (?, ?, 'failed')");
                            $stmt->execute([$user['id'], $ip]);

                            $error = 'Geçersiz kullanıcı adı veya şifre!';
                        }
                    }
                } else {
                    $error = 'Geçersiz kullanıcı adı veya şifre!';
                }
            } catch(PDOException $e) {
                $error = 'Sistem hatası oluştu. Lütfen daha sonra tekrar deneyin.';
                error_log('Login error: ' . $e->getMessage());
            }
        }
    }
}

// CSRF token oluştur
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #eee;
            border-top-left-radius: 10px !important;
            border-top-right-radius: 10px !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center mb-0">Admin Panel</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST" autocomplete="off">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">Kullanıcı Adı</label>
                            <input type="text" class="form-control" id="username" name="username" required 
                                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Şifre</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Giriş Yap</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 