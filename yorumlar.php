<?php 
include 'header.php'; 
include 'baglan.php'; 

// Eğer form gönderildiyse (Yorum Yap butonuna basıldıysa)
if ($_POST && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $mesaj   = $_POST['mesaj'];
    $puan    = $_POST['puan'];

    $ekle = $db->prepare("INSERT INTO yorumlar (kullanici_id, mesaj, puan) VALUES (?, ?, ?)");
    $ekle->execute([$user_id, $mesaj, $puan]);
    echo "<script>alert('Yorumunuz için teşekkürler!'); window.location.href='yorumlar.php';</script>";
}
?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 bg-light">
                <h4>Deneyiminizi Paylaşın</h4>
                <hr>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Mesajınız</label>
                            <textarea name="mesaj" class="form-control" rows="3" required placeholder="Yemekler nasıldı?"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Puanınız (1-5)</label>
                            <select name="puan" class="form-select">
                                <option value="5">5 - Mükemmel</option>
                                <option value="4">4 - Çok İyi</option>
                                <option value="3">3 - Orta</option>
                                <option value="2">2 - Kötü</option>
                                <option value="1">1 - Berbat</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 fw-bold">YORUMU GÖNDER</button>
                    </form>
                <?php else: ?>
                    <p class="text-danger small">Yorum yapabilmek için giriş yapmalısınız.</p>
                    <a href="giris.php" class="btn btn-dark btn-sm w-100">Giriş Yap</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-8">
            <h3 class="mb-4">Müşteri Yorumları</h3>
            <?php 
            // Bütün yorumları çekiyoruz
            $yorumlar = $db->query("SELECT * FROM yorumlar ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
            
            foreach($yorumlar as $y): 
                // Yine basit mantık: Kullanıcı ismini ID'den buluyoruz
                $k_id = $y['kullanici_id'];
                $k_bul = $db->query("SELECT ad_soyad FROM kullanicilar WHERE id = '$k_id'")->fetch();
            ?>
                <div class="border-bottom mb-4 pb-3">
                    <div class="d-flex justify-content-between">
                        <strong class="text-primary"><?php echo $k_bul['ad_soyad']; ?></strong>
                        <span class="text-warning">
                            <?php for($i=0; $i<$y['puan']; $i++) echo "★"; ?>
                        </span>
                    </div>
                    <p class="mt-2 mb-1"><?php echo htmlspecialchars($y['mesaj']); ?></p>
                    <small class="text-muted"><?php echo $y['tarih']; ?></small>
                </div>
            <?php endforeach; ?>

            <?php if(count($yorumlar) == 0) echo "<p class='text-muted'>Henüz yorum yapılmamış.</p>"; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>  