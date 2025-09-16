<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'panel');  // cPanel'de oluşturduğunuz veritabanı adı
define('DB_USER', 'root');   // cPanel'de oluşturduğunuz kullanıcı adı
define('DB_PASS', 'root');               // cPanel'de oluşturduğunuz şifre

// Application configuration
define('SITE_URL', 'http://domain.com');
define('UPLOAD_PATH', __DIR__ . '/uploads/');
define('TINYMCE_API_KEY', getenv('TINYMCE_API_KEY') ?: 'YOUR_TINYMCE_API_KEY');

// Session configuration
session_start();
// Session timeout süresi (30 dakika)
define('SESSION_TIMEOUT', 1800);

// Database connection
function getDBConnection() {
    static $db = null;
    
    if ($db === null) {
        try {
            $db = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch(PDOException $e) {
            error_log('Database connection error: ' . $e->getMessage());
            die('Veritabanına bağlanılamadı!');
        }
    }
    
    return $db;
}

// Helper functions
function isLoggedIn() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['last_activity'])) {
        return false;
    }

    // Session timeout kontrolü
    if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
        session_destroy();
        return false;
    }

    // Son aktivite zamanını güncelle
    $_SESSION['last_activity'] = time();
    return true;
}

function redirect($path) {
    header("Location: $path");
    exit;
}

// XSS koruması için HTML temizleme
function cleanHTML($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Güvenli şifre oluşturma
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
}

// IP adresi kontrolü
function getIPAddress() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return filter_var($ip, FILTER_VALIDATE_IP);
}

// Güvenlik kontrolleri
function securityChecks() {
    // HTTP Only cookie
    ini_set('session.cookie_httponly', 1);
    
    // SSL varsa Secure cookie
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', 1);
    }
    
    // Session hijacking koruması
    if (isset($_SESSION['user_agent'])) {
        if ($_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
            session_destroy();
            redirect('login.php');
        }
    } else {
        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
    }
}

// Güvenlik kontrollerini çalıştır
securityChecks(); 