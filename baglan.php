<?php
// Veritabanı bilgilerimiz
$host = "localhost";
$kullanici = "root";
$sifre = "";
$veritabanı_adi = "restoran_db";

try {
    // PHP'nin veritabanına bağlanma komutu 
    $db = new PDO("mysql:host=$host;dbname=$veritabanı_adi;charset=utf8", $kullanici, $sifre);
    
    // Hata modunu Exception (İstisna) olarak ayarlıyoruz ki Try-Catch yakalayabilsin
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // AKADEMİK REVİZE: Hataları canlı sunucu mantığına uygun olarak arka planda logluyoruz
    // 3 parametresi, hatayı ekrana basmadan belirttiğimiz dosyaya yazdırmaya yarar.
    error_log("[" . date("Y-m-d H:i:s") . "] Veritabanı Hatası: " . $e->getMessage() . "\n", 3, "hata.log");
    
    // Kullanıcıya teknik detay göstermeden güvenli ve profesyonel bir mesaj veriyoruz
    die("Sistemsel bir bağlantı hatası oluştu. Lütfen daha sonra tekrar deneyiniz.");
}
?>