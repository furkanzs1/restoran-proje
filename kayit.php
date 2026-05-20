<?php include 'header.php'; ?>
<?php 
include 'baglan.php'; 

if ($_POST) {
    $adsoyad = $_POST['ad_soyad'];
    $email   = $_POST['email'];
    $sifre   = $_POST['sifre'];

    // E-posta daha önce kayıt edilmiş mi kontrol edelim (Güvenlik için)
    $kontrol = $db->prepare("SELECT * FROM kullanicilar WHERE email = ?");
    $kontrol->execute([$email]);

    if ($kontrol->rowCount() > 0) {
        // Eğer bu mail varsa hata ver
        echo "<script>window.location.href='kayit.php?durum=hata';</script>";
    } else {
        // Yoksa yeni kullanıcıyı ekle (Yetki varsayılan olarak 0 yani Müşteri olur)
        $ekle = $db->prepare("INSERT INTO kullanicilar (ad_soyad, email, sifre, yetki) VALUES (?, ?, ?, 0)");
        $sonuc = $ekle->execute([$adsoyad, $email, $sifre]);

        if ($sonuc) {
            // Kayıt başarılıysa giriş sayfasına yönlendir ve bildirim tetikle
            echo "<script>window.location.href='giris.php?durum=basarili';</script>";
        } else {
            echo "<script>window.location.href='kayit.php?durum=hata';</script>";
        }
    }
}
?>

<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 p-5 bg-white shadow-lg rounded border-top border-warning border-4">
            <h3 class="text-center mb-4 fw-bold">Yeni Üyelik</h3>
            <p class="text-muted text-center small mb-4">Lezzet Restoran ailesine katılmak için formu doldurun.</p>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold text-muted text-uppercase">Ad Soyad</label>
                    <input type="text" name="ad_soyad" class="form-control form-control-lg rounded-0" placeholder="Örn: Ahmet Yılmaz" required>
                </div>

                <div class="mb-3">
                    <label class="small fw-bold text-muted text-uppercase">E-Posta Adresi</label>
                    <input type="email" name="email" class="form-control form-control-lg rounded-0" placeholder="ornek@mail.com" required>
                </div>

                <div class="mb-4">
                    <label class="small fw-bold text-muted text-uppercase">Şifre Oluşturun</label>
                    <input type="password" name="sifre" class="form-control form-control-lg rounded-0" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-3 fw-bold rounded-0" style="background:#1a1a1a; border:1px solid #c5a059; color:#c5a059;">
                    HESABIMI OLUŞTUR
                </button>
            </form>

            <div class="mt-4 text-center">
                <p class="small text-muted">Zaten üye misiniz? <a href="giris.php" class="text-dark fw-bold">Giriş Yapın</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>