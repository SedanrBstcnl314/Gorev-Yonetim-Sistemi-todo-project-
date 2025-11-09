<?php
// Session başlat
session_start();

// Tüm session verilerini temizle
session_unset();

// Session'ı yok et
session_destroy();

// Ana sayfaya yönlendir
header("Location: index.php");
exit();
?>
