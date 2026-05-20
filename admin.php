<?php 
ob_start(); // Çıktı tamponlamayı başlatır (Hata almamı engeller)
include 'baglan.php'; 
session_start();

// 1. GÜVENLİK KONTROLÜ
if (!isset($_SESSION['user_id']) || $_SESSION['user_yetki'] != 1) {
    header("Location: index.php"); 
    exit();
}

// 2. REZERVASYON ONAYLAMA İŞLEMİ
if (isset($_GET['onayla_id'])) {
    $id = (int)$_GET['onayla_id'];
    $guncelle = $db->prepare("UPDATE rezervasyonlar SET durum = 'Onaylandı' WHERE id = ?");
    if($guncelle->execute([$id])) {
        header("Location: admin.php?durum=basarili");
        exit();
    }
}

// 3. REZERVASYON SİLME İŞLEMİ (Yeni eklenen motor)
if (isset($_GET['rez_sil_id'])) {
    $rez_sil_id = (int)$_GET['rez_sil_id'];
    $rez_sil = $db->prepare("DELETE FROM rezervasyonlar WHERE id = ?");
    if($rez_sil->execute([$rez_sil_id])) {
        header("Location: admin.php?rez_silme=basarili");
        exit();
    }
}

// 4. YEMEK SİLME İŞLEMİ
if (isset($_GET['sil_id'])) {
    $sil_id = (int)$_GET['sil_id'];
    $sil = $db->prepare("DELETE FROM menu WHERE id = ?");
    if($sil->execute([$sil_id])) {
        header("Location: admin.php?silme=basarili");
        exit();
    }
}

// 5. LİNK TABANLI YEMEK EKLEME MOTORU
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['yemek_ekle'])) {
    $yemek_adi = htmlspecialchars($_POST['yemek_adi']);
    $aciklama = htmlspecialchars($_POST['aciklama']);
    $fiyat = floatval($_POST['fiyat']);
    $kategori = htmlspecialchars($_POST['kategori']);
    $ozel_gun = isset($_POST['ozel_gun_onerisi']) ? 1 : 0;
    $resim_yolu = htmlspecialchars($_POST['resim_yolu']); 
    
    if(empty($resim_yolu)) {
        $resim_yolu = "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=300&q=80";
    }

    $ekle = $db->prepare("INSERT INTO menu (yemek_adi, aciklama, fiyat, kategori, resim_yolu, ozel_gun_onerisi) VALUES (?, ?, ?, ?, ?, ?)");
    if ($ekle->execute([$yemek_adi, $aciklama, $fiyat, $kategori, $resim_yolu, $ozel_gun])) {
        header("Location: admin.php?yemek=basarili");
        exit();
    }
}

// 6. YEMEK DÜZENLEME (GÜNCELLEME) MOTORU
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['yemek_duzenle'])) {
    $id = (int)$_POST['id'];
    $yemek_adi = htmlspecialchars($_POST['yemek_adi']);
    $aciklama = htmlspecialchars($_POST['aciklama']);
    $fiyat = floatval($_POST['fiyat']);
    $kategori = htmlspecialchars($_POST['kategori']);
    $ozel_gun = isset($_POST['ozel_gun_onerisi']) ? 1 : 0;
    $resim_yolu = htmlspecialchars($_POST['resim_yolu']);

    $guncelle = $db->prepare("UPDATE menu SET yemek_adi=?, aciklama=?, fiyat=?, kategori=?, resim_yolu=?, ozel_gun_onerisi=? WHERE id=?");
    if ($guncelle->execute([$yemek_adi, $aciklama, $fiyat, $kategori, $resim_yolu, $ozel_gun, $id])) {
        header("Location: admin.php?guncelleme=basarili");
        exit();
    }
}

// 7. TASARIMI ÇAĞIR
include 'header.php'; 

// İstatistikleri Çek
$toplam_rez = $db->query("SELECT count(*) FROM rezervasyonlar")->fetchColumn();
$bekleyen_rez = $db->query("SELECT count(*) FROM rezervasyonlar WHERE durum = 'Beklemede'")->fetchColumn();
$ort_puan = $db->query("SELECT AVG(puan) FROM yorumlar")->fetchColumn();

// Rezervasyonları Çek
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT r.*, k.ad_soyad FROM rezervasyonlar r 
        JOIN kullanicilar k ON r.kullanici_id = k.id 
        WHERE k.ad_soyad LIKE :search ORDER BY r.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute([':search' => "%$search%"]);
$rezler = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mevcut Menüyü Çek
$menu_sorgu = $db->query("SELECT * FROM menu ORDER BY kategori ASC");
$tum_menu = $menu_sorgu->fetchAll(PDO::FETCH_ASSOC);

// Düzenlenecek yemeği seç
$duzenlenecek_yemek = null;
if (isset($_GET['duzenle_id'])) {
    $d_id = (int)$_GET['duzenle_id'];
    $d_sorgu = $db->prepare("SELECT * FROM menu WHERE id = ?");
    $d_sorgu->execute([$d_id]);
    $duzenlenecek_yemek = $d_sorgu->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="container my-5">
    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-dark text-white border-0 shadow-sm p-3">
                <small class="text-warning small fw-bold">TOPLAM REZERVASYON</small>
                <h2 class="fw-bold mb-0"><?php echo $toplam_rez; ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark border-0 shadow-sm p-3">
                <small class="fw-bold">BEKLEYEN ONAYLAR</small>
                <h2 class="fw-bold mb-0"><?php echo $bekleyen_rez; ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white border-0 shadow-sm p-3">
                <small class="fw-bold">ORTALAMA PUAN</small>
                <h2 class="fw-bold mb-0"><?php echo number_format($ort_puan, 1); ?> / 5</h2>
            </div>
        </div>
    </div>

    <?php if(isset($_GET['durum']) && $_GET['durum'] == 'basarili'): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4">Rezervasyon başarıyla onaylandı!</div>
    <?php endif; ?>
    <?php if(isset($_GET['rez_silme']) && $_GET['rez_silme'] == 'basarili'): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4">Rezervasyon sistemden silindi!</div>
    <?php endif; ?>
    <?php if(isset($_GET['yemek']) && $_GET['yemek'] == 'basarili'): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4">Yeni lezzet başarıyla menüye eklendi!</div>
    <?php endif; ?>
    <?php if(isset($_GET['silme']) && $_GET['silme'] == 'basarili'): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4">Yemek menüden başarıyla silindi!</div>
    <?php endif; ?>
    <?php if(isset($_GET['guncelleme']) && $_GET['guncelleme'] == 'basarili'): ?>
        <div class="alert alert-info border-0 shadow-sm mb-4">Yemek bilgileri başarıyla güncellendi!</div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Rezervasyon Yönetimi</h5>
                    <form class="d-flex" method="GET">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Müşteri ara..." value="<?php echo htmlspecialchars($search); ?>">
                        <button class="btn btn-dark btn-sm ms-2">Ara</button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Müşteri</th>
                                    <th>Tarih</th>
                                    <th>Kişi Sayısı</th> 
                                    <th>Durum</th>
                                    <th class="text-center">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($rezler as $r): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($r['ad_soyad']); ?></strong></td>
                                    <td><?php echo date("d.m.Y", strtotime($r['tarih'])); ?></td>
                                    <td><span class="badge bg-dark px-3 py-2"><?php echo isset($r['kisi_sayisi']) ? $r['kisi_sayisi'] : $r['kisi']; ?> Kişi</span></td>
                                    <td>
                                        <span class="badge <?php echo ($r['durum']=='Onaylandı' ? 'bg-success' : 'bg-warning text-dark'); ?>">
                                            <?php echo htmlspecialchars($r['durum']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if($r['durum'] == 'Beklemede'): ?>
                                            <a href="admin.php?onayla_id=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-outline-success px-2 me-1">
                                                Onayla
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small me-2">Onaylandı</span>
                                        <?php endif; ?>

                                        <a href="admin.php?rez_sil_id=<?php echo $r['id']; ?>" onclick="return confirm('Bu rezervasyonu silmek istediğinize emin misiniz?');" class="btn btn-sm btn-outline-danger px-2">
                                            <i class="fas fa-trash-alt"></i> Sil
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Mevcut Menü Listesi</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Görsel</th>
                                    <th>Yemek Adı</th>
                                    <th>Kategori</th>
                                    <th>Fiyat</th>
                                    <th class="text-center">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($tum_menu as $m): ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo $m['resim_yolu']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($m['yemek_adi']); ?></strong></td>
                                    <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($m['kategori']); ?></span></td>
                                    <td><?php echo $m['fiyat']; ?> TL</td>
                                    <td class="text-center">
                                        <a href="admin.php?duzenle_id=<?php echo $m['id']; ?>" class="btn btn-sm btn-warning px-2 me-1">
                                            <i class="fas fa-edit"></i> Düzenle
                                        </a>
                                        <a href="admin.php?sil_id=<?php echo $m['id']; ?>" onclick="return confirm('Bu yemeği silmek istediğinize emin misiniz?');" class="btn btn-sm btn-danger px-2">
                                            <i class="fas fa-trash-alt"></i> Sil
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px; z-index: 10;">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <?php echo $duzenlenecek_yemek ? 'Ürünü Düzenle' : 'Menüye Yeni Ürün Ekle'; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <?php if($duzenlenecek_yemek): ?>
                            <input type="hidden" name="id" value="<?php echo $duzenlenecek_yemek['id']; ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Yemek / İçecek Adı</label>
                            <input type="text" name="yemek_adi" class="form-control" required 
                                   value="<?php echo $duzenlenecek_yemek ? htmlspecialchars($duzenlenecek_yemek['yemek_adi']) : ''; ?>" placeholder="Örn: Lahmacun">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="Ana Yemek" <?php echo ($duzenlenecek_yemek && $duzenlenecek_yemek['kategori'] == 'Ana Yemek') ? 'selected' : ''; ?>>Ana Yemek</option>
                                <option value="Başlangıç" <?php echo ($duzenlenecek_yemek && $duzenlenecek_yemek['kategori'] == 'Başlangıç') ? 'selected' : ''; ?>>Başlangıç</option>
                                <option value="Makarna" <?php echo ($duzenlenecek_yemek && $duzenlenecek_yemek['kategori'] == 'Makarna') ? 'selected' : ''; ?>>Makarna</option>
                                <option value="Tatlı" <?php echo ($duzenlenecek_yemek && $duzenlenecek_yemek['kategori'] == 'Tatlı') ? 'selected' : ''; ?>>Tatlı</option>
                                <option value="İçecek" <?php echo ($duzenlenecek_yemek && $duzenlenecek_yemek['kategori'] == 'İçecek') ? 'selected' : ''; ?>>İçecek</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Fiyat (TL)</label>
                            <input type="number" step="0.01" name="fiyat" class="form-control" required 
                                   value="<?php echo $duzenlenecek_yemek ? $duzenlenecek_yemek['fiyat'] : ''; ?>" placeholder="0.00">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Açıklama / Malzemeler</label>
                            <textarea name="aciklama" class="form-control" rows="3" required placeholder="İçindekileri yazın..."><?php echo $duzenlenecek_yemek ? htmlspecialchars($duzenlenecek_yemek['aciklama']) : ''; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark"><i class="fas fa-link me-1"></i> Resim URL Adresi</label>
                            <input type="url" name="resim_yolu" class="form-control" required 
                                   value="<?php echo $duzenlenecek_yemek ? htmlspecialchars($duzenlenecek_yemek['resim_yolu']) : ''; ?>" placeholder="https://images.unsplash.com/...">
                        </div>

                        <div class="mb-4 form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="ozel_gun_onerisi" id="ozelGun" 
                                <?php echo ($duzenlenecek_yemek && $duzenlenecek_yemek['ozel_gun_onerisi'] == 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label small" for="ozelGun">Şefin Tavsiyesi Olarak İşaretle</label>
                        </div>

                        <?php if($duzenlenecek_yemek): ?>
                            <button type="submit" name="yemek_duzenle" class="btn btn-warning w-100 py-2 fw-bold text-dark mb-2">
                                <i class="fas fa-save me-1"></i> DEĞİŞİKLİKLERİ KAYDET
                            </button>
                            <a href="admin.php" class="btn btn-light w-100 py-2 fw-bold btn-sm">İptal Et</a>
                        <?php else: ?>
                            <button type="submit" name="yemek_ekle" class="btn btn-dark w-100 py-2 fw-bold">
                                <i class="fas fa-plus-circle me-1"></i> LİNK İLE MENÜYE EKLE
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>