<?php
session_start(); // Önce oturumu açıyoruz ki hangisini kapatacağımızı bilelim
session_destroy(); // Bilgisayardaki tüm giriş bilgilerini siliyoruz
header("Location: index.php"); // Seni ana sayfaya geri gönderiyoruz
exit();
?>