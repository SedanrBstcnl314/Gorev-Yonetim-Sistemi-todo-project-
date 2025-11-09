<?php
// Session başlat
session_start();

// Kullanıcı giriş yapmamışsa login'e yönlendir
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Veritabanı bağlantısını dahil et
require_once '../config/database.php';

// GET ile task_id geldi mi kontrol et
if (isset($_GET['id'])) {

    $task_id = intval($_GET['id']);  // Güvenlik için integer'a çevir
    $user_id = $_SESSION['user_id'];

    // GÜVENLĐK: Bu görev bu kullanıcıya ait mi kontrol et!
    $check_sql = "SELECT id FROM tasks WHERE id = ? AND user_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $task_id, $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows === 1) {
        // Görev bu kullanıcıya ait, silebilir

        $delete_sql = "DELETE FROM tasks WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $task_id);

        if ($delete_stmt->execute()) {
            $_SESSION['success'] = "Görev başarıyla silindi! 🗑️";
        } else {
            $_SESSION['error'] = "Silme sırasında bir hata oluştu!";
        }

        $delete_stmt->close();

    } else {
        // Görev bu kullanıcıya ait değil veya bulunamadı
        $_SESSION['error'] = "Bu görevi silme yetkiniz yok!";
    }

    $check_stmt->close();
    $conn->close();

} else {
    $_SESSION['error'] = "Geçersiz görev ID'si!";
}

// Dashboard'a geri dön
header("Location: ../dashboard.php");
exit();
?>