<?php
// Veritabanı Bağlantı Ayarları
// NEDEN bunları tanımlıyoruz? Çünkü her yerde aynı bilgileri kullanacağız

define('DB_HOST', 'localhost');      // Veritabanı sunucusu (XAMPP'te hep localhost)
define('DB_USER', 'root');           // Kullanıcı adı (XAMPP'te varsayılan root)
define('DB_PASS', '');               // Şifre (XAMPP'te varsayılan boş)
define('DB_NAME', 'todo_system');    // Veritabanı adımız

// Veritabanına Bağlanma
// mysqli = MySQL Improved (PHP'nin veritabanı bağlantı kütüphanesi)
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Bağlantı Kontrolü
// Eğer bağlantı başarısız olursa hata mesajı ver ve dur
if ($conn->connect_error) {
    die("Veritabanı bağlantı hatası: " . $conn->connect_error);
}

// Türkçe Karakter Desteği
// utf8mb4 = Türkçe karakterler, emoji vs. düzgün görünsün
$conn->set_charset("utf8mb4");

// Bu dosyayı include eden sayfalarda $conn değişkeni kullanılabilir olacak
?>
