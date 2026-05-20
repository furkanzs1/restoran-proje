<?php 
include 'header.php'; 
include 'baglan.php'; 

// Eğer form gönderildiyse
if ($_POST) {
    $email = $_POST['email'];
    $sifre = $_POST['sifre'];

    // Veritabanında bu kullanıcıyı ara
    $sorgu = $db->prepare("SELECT * FROM kullanicilar WHERE email = ? AND sifre = ?");
    $sorgu->execute([$email, $sifre]);
    $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

    if ($kullanici) {
        // Bilgiler doğruysa oturum (session) başlat
        $_SESSION['user_id'] = $kullanici['id'];
        $_SESSION['user_name'] = $kullanici['ad_soyad'];
        $_SESSION['user_yetki'] = $kullanici['yetki']; // Admin mi değil mi burada anlıyoruz

        // Başarılı bildirimi için yönlendir
        echo "<script>window.location.href='index.php?durum=giris';</script>";
    } else {
        // Bilgiler yanlışsa hata bildirimi için yönlendir
        echo "<script>window.location.href='giris.php?durum=hata';</script>";
    }
}
?>

<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-4 p-5 bg-white shadow-lg rounded border-top border-warning border-4 text-center">
            <h3 class="mb-4 fw-bold">Tekrar Merhaba!</h3>
            <p class="text-muted small mb-4">Lütfen bilgilerinizi girerek sisteme erişin.</p>
            
            <form method="POST">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control form-control-lg rounded-0 border-0 bg-light" placeholder="E-posta Adresiniz" required style="font-size: 15px;">
                </div>

                <div class="mb-4">
                    <input type="password" name="sifre" class="form-control form-control-lg rounded-0 border-0 bg-light" placeholder="Şifreniz" required style="font-size: 15px;">
                </div>

                <button type="submit" class="btn btn-dark w-100 py-3 fw-bold rounded-0" style="background:#1a1a1a; border:1px solid #c5a059; color:#c5a059;">
                    GİRİŞ YAP
                </button>
            </form>

            <div class="mt-4">
                <p class="small text-muted">Henüz hesabınız yok mu? <a href="kayit.php" class="text-dark fw-bold">Hemen Kaydolun</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>