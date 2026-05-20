<?php 
// Oturum zaten açılmış mı kontrol et, açılmamışsa aç (Hata almamı engeller)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'baglan.php'; 

// Ortalama puanı veritabanından çekiyoruz (Menüde göstermek için)
$puan_sorgu = $db->query("SELECT AVG(puan) as ortalama FROM yorumlar")->fetch(PDO::FETCH_ASSOC);
$genel_puan = number_format(($puan_sorgu['ortalama'] ?? 0), 1);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lezzet Restoran | Gurme Deneyimi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --gold: #c5a059; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: #1a1a1a !important; padding: 15px 0; border-bottom: 2px solid var(--gold); }
        .navbar-brand { color: var(--gold) !important; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
        .nav-link { color: #fff !important; margin-left: 15px; font-size: 13px; font-weight: 600; text-transform: uppercase; transition: 0.3s; }
        .nav-link:hover { color: var(--gold) !important; }
        .puan-rozeti { background: var(--gold); color: #fff; padding: 3px 10px; border-radius: 50px; font-weight: bold; font-size: 12px; }
        .btn-gold { background-color: var(--gold); color: white; border: none; font-weight: 600; transition: 0.3s; }
        .btn-gold:hover { background-color: #b08d4a; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow">
    <div class="container">
        <a class="navbar-brand" href="index.php">LEZZET <span style="color:white">RESTORAN</span></a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Ana Sayfa</a></li>
                <li class="nav-item"><a class="nav-link" href="menu.php">Menü</a></li>
                <li class="nav-item"><a class="nav-link" href="rezervasyon.php">Rezervasyon</a></li>
                <li class="nav-item">
                    <a class="nav-link" href="yorumlar.php">Yorumlar <span class="puan-rozeti">★ <?php echo $genel_puan; ?></span></a>
                </li>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if(isset($_SESSION['user_yetki']) && $_SESSION['user_yetki'] == 1): ?>
                        <li class="nav-item">
                            <a class="nav-link text-danger fw-bold border border-danger px-2 ms-lg-3 rounded" href="admin.php">ADMİN PANEL</a>
                        </li>
                    <?php endif; ?>
                    
                    <li class="nav-item ms-lg-3">
                        <span class="nav-link text-warning small fw-normal">Selam, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm ms-2 px-3 rounded-pill" href="cikis.php">Çıkış Yap</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="kayit.php">Kayıt Ol</a></li>
                    <li class="nav-item">
                        <a class="btn btn-gold btn-sm ms-lg-3 px-4 rounded-pill shadow-sm" href="giris.php">Giriş Yap</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php if(isset($_GET['durum'])): ?>
<script>
    const durum = "<?php echo $_GET['durum']; ?>";
    if(durum == "basarili") {
        Swal.fire({ icon: 'success', title: 'İşlem Başarılı!', showConfirmButton: false, timer: 1500 });
    } else if(durum == "hata") {
        Swal.fire({ icon: 'error', title: 'Bir Hata Oluştu!', text: 'Lütfen bilgileri kontrol edin.' });
    } else if(durum == "giris") {
        Swal.fire({ 
            icon: 'success', 
            title: 'Hoş Geldiniz!', 
            text: 'Başarıyla giriş yaptınız.', 
            timer: 2000, 
            showConfirmButton: false 
        });
    }
</script>
<?php endif; ?>