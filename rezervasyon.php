<?php 
include 'header.php'; 
include 'baglan.php'; 

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='giris.php?durum=hata';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$secili_tarih = isset($_GET['tarih_sec']) ? $_GET['tarih_sec'] : date('Y-m-d');

// --- VERİTABANINDAN TÜM AKTİF REZERVASYONLARI ÇEKME ---
$sorgu_rezler = $db->prepare("SELECT TIME_FORMAT(saat, '%H:%i') as saat_format, kisi_sayisi FROM rezervasyonlar WHERE tarih = ? AND durum != 'İptal'");
$sorgu_rezler->execute([$secili_tarih]);
$aktif_rezervasyonlar = $sorgu_rezler->fetchAll(PDO::FETCH_ASSOC);

// Gün içindeki tüm yarım saatlik dilimleri başlangıçta boş (false) kabul ediyoruz
$dolu_saatler = [];
for ($h = 12; $h <= 22; $h++) {
    $h_format = str_pad($h, 2, "0", STR_PAD_LEFT);
    $dolu_saatler["$h_format:00"] = false;
    $dolu_saatler["$h_format:30"] = false;
}

// 1. AŞAMA: Tekil dolulukları ve kalabalık grupların 3 blokluk (1.5 saat) yayılımını hesapla
foreach ($aktif_rezervasyonlar as $rez) {
    $baslangic_saati = $rez['saat_format'];
    $kisi = (int)$rez['kisi_sayisi'];
    
    if (isset($dolu_saatler[$baslangic_saati])) {
        $dolu_saatler[$baslangic_saati] = true;
    }
    
    if ($kisi >= 6) {
        $blok_sayaci = 0;
        foreach ($dolu_saatler as $dilim => $durum) {
            if (strtotime($dilim) >= strtotime($baslangic_saati) && $blok_sayaci < 3) {
                $dolu_saatler[$dilim] = true;
                $blok_sayaci++;
            }
        }
    }
}

// 2. AŞAMA (YENİ ALGORİTMA): Zaman Sıkışması Kontrolü (Gelecek Blok Analizi)
$kalabalik_yasakli_saatler = [];
$zaman_anahtarlari = array_keys($dolu_saatler);

for ($i = 0; $i < count($zaman_anahtarlari); $i++) {
    $su_anki_saat = $zaman_anahtarlari[$i];
    
    if ($dolu_saatler[$su_anki_saat] === true) {
        continue;
    }
    
    $ileride_dolu_var_mi = false;
    for ($j = 0; $j < 3; $j++) {
        if (isset($zaman_anahtarlari[$i + $j])) {
            $kontrol_edilen_saat = $zaman_anahtarlari[$i + $j];
            if ($dolu_saatler[$kontrol_edilen_saat] === true) {
                $ileride_dolu_var_mi = true;
            }
        } else {
            $ileride_dolu_var_mi = true;
        }
    }
    
    if ($ileride_dolu_var_mi) {
        $kalabalik_yasakli_saatler[] = $su_anki_saat;
    }
}

// 1. İŞLEM: Rezervasyon İptal Etme
if (isset($_GET['iptal_id'])) {
    $iptal_id = (int)$_GET['iptal_id'];
    $sil = $db->prepare("DELETE FROM rezervasyonlar WHERE id = ? AND kullanici_id = ? AND durum = 'Beklemede'");
    if($sil->execute([$iptal_id, $user_id])) {
        header("Location: rezervasyon.php?durum=iptal_tamam");
        exit();
    }
}

// 2. İŞLEM: Rezervasyon Düzenleme
if (isset($_POST['rez_guncelle'])) {
    $rez_id = (int)$_POST['rez_id'];
    $g_tarih = $_POST['g_tarih'];
    $g_saat = $_POST['g_saat'];
    $g_kisi = (int)$_POST['g_kisi_sayisi'];
    
    $guncelle_sorgu = $db->prepare("UPDATE rezervasyonlar SET tarih = ?, saat = ?, kisi_sayisi = ? WHERE id = ? AND kullanici_id = ? AND durum = 'Beklemede'");
    if($guncelle_sorgu->execute([$g_tarih, $g_saat, $g_kisi, $rez_id, $user_id])) {
        header("Location: rezervasyon.php?durum=basarili");
        exit();
    }
}

// 3. İŞLEM: Yeni Rezervasyon Kaydetme
if (isset($_POST['rez_kaydet'])) {
    $tarih   = $_POST['tarih'];
    $saat    = $_POST['saat'];
    $kisi    = (int)$_POST['kisi_sayisi'];

    if (isset($dolu_saatler[$saat]) && $dolu_saatler[$saat] === true) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({icon: 'error', title: 'Masa Dolu', text: 'Üzgünüz, seçtiğiniz saat dilimi doludur.'});
            });
        </script>";
    } 
    else if ($kisi >= 6 && in_array($saat, $kalabalik_yasakli_saatler)) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({icon: 'warning', title: 'Zaman Kısıtlaması', text: 'Seçtiğiniz saatten sonraki zaman dilimleri dolu olduğu için 6+ kişilik kalabalık grupları bu aralıkta ağırlayamıyoruz. Lütfen daha geniş bir boş zaman dilimi seçiniz.'});
            });
        </script>";
    } 
    else {
        $sorgu = $db->prepare("INSERT INTO rezervasyonlar (kullanici_id, tarih, saat, kisi_sayisi, durum) VALUES (?, ?, ?, ?, 'Beklemede')");
        if($sorgu->execute([$user_id, $tarih, $saat, $kisi])) {
            header("Location: rezervasyon.php?durum=basarili");
            exit();
        }
    }
}

$liste_sorgu = $db->prepare("SELECT * FROM rezervasyonlar WHERE kullanici_id = ? ORDER BY id DESC");
$liste_sorgu->execute([$user_id]);
$rezervasyonlar = $liste_sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .rez-card { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .form-label-custom { font-size: 0.75rem; font-weight: 700; color: #888; text-transform: uppercase; letter-spacing: 1px; }
    .status-badge { padding: 5px 12px; border-radius: 50px; font-size: 10px; font-weight: 700; }
    .dolu-option { background-color: #ffe5e5 !important; color: #d9534f !important; font-weight: bold; }
</style>

<div class="container my-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card rez-card border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4" style="color: #c5a059;"><i class="fas fa-concierge-bell me-2"></i>Masa Ayırt</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label-custom">Tarih</label>
                            <input type="date" name="tarih" class="form-control border-0 bg-light py-2" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo $secili_tarih; ?>" onchange="location.href='rezervasyon.php?tarih_sec=' + this.value">
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Zaman Aralığı</label>
                            <select name="saat" class="form-select border-0 bg-light py-2" required>
                                <option value="" disabled selected>Saat Seçiniz...</option>
                                <?php 
                                foreach ($dolu_saatler as $dilim => $durum) {
                                    if ($durum === true) {
                                        echo "<option value='$dilim' disabled class='dolu-option'>$dilim (DOLU)</option>";
                                    } else {
                                        echo "<option value='$dilim'>$dilim</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label-custom">Misafir Sayısı</label>
                            <input type="number" name="kisi_sayisi" class="form-control border-0 bg-light py-2" min="1" max="20" value="2" required>
                        </div>
                        <button type="submit" name="rez_kaydet" class="btn btn-dark w-100 fw-bold py-3 shadow-sm" style="background: #1a1a1a; border-radius: 8px; border: 1px solid #c5a059; color:#c5a059;">KAYDET</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card rez-card border-0 h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4"><i class="fas fa-history me-2 text-muted"></i>Rezervasyonlarım</h4>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light border-0 text-muted small">
                                <tr><th>TARİH / SAAT</th><th>KİŞİ</th><th>DURUM</th><th class="text-end">İŞLEM</th></tr>
                            </thead>
                            <tbody class="small">
                                <?php foreach($rezervasyonlar as $rez): ?>
                                <tr>
                                    <td>
                                        <span class="fw-bold"><?php echo date("d.m.Y", strtotime($rez['tarih'])); ?></span>
                                        <span class="text-warning ms-2"><?php echo substr($rez['saat'], 0, 5); ?></span>
                                    </td>
                                    <td><?php echo $rez['kisi_sayisi']; ?> Kişi</td>
                                    <td>
                                        <span class="status-badge <?php echo $rez['durum']=='Beklemede'?'bg-warning text-dark':'bg-success text-white'; ?>">
                                            <?php echo htmlspecialchars($rez['durum']); ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <?php if($rez['durum'] == 'Beklemede'): ?>
                                            <button type="button" class="btn btn-sm btn-outline-dark me-2" onclick="editRezerv(<?php echo $rez['id']; ?>, '<?php echo $rez['tarih']; ?>', '<?php echo substr($rez['saat'],0,5); ?>', <?php echo $rez['kisi_sayisi']; ?>)">Düzenle</button>
                                            <a href="rezervasyon.php?iptal_id=<?php echo $rez['id']; ?>" onclick="return confirm('Bu rezervasyonu iptal etmek istediğinize emin misiniz?');" class="text-danger fw-bold text-decoration-none" style="font-size: 11px;">İPTAL</a>
                                        <?php else: ?>
                                            <i class="fas fa-check-circle text-muted"></i>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="editModalLabel">Rezervasyon Güncelle</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="rez_id" id="mod_id">
        <div class="mb-3">
            <label class="small fw-bold text-muted">Tarih</label>
            <input type="date" name="g_tarih" id="mod_tarih" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="mb-3">
            <label class="small fw-bold text-muted">Saat</label>
            <select name="g_saat" id="mod_saat" class="form-select" required>
                <?php 
                for ($h = 12; $h <= 22; $h++) {
                    $h_format = str_pad($h, 2, "0", STR_PAD_LEFT);
                    echo "<option value='$h_format:00'>$h_format:00</option>";
                    echo "<option value='$h_format:30'>$h_format:30</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="small fw-bold text-muted">Kişi Sayısı</label>
            <input type="number" name="g_kisi_sayisi" id="mod_kisi" class="form-control" min="1" max="20" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
        <button type="submit" name="rez_guncelle" class="btn btn-dark">Değişiklikleri Kaydet</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function editRezerv(id, tarih, saat, kisi) {
    document.getElementById('mod_id').value = id;
    document.getElementById('mod_tarih').value = tarih;
    document.getElementById('mod_saat').value = saat;
    document.getElementById('mod_kisi').value = kisi;
    
    var myModal = new bootstrap.Modal(document.getElementById('editModal'));
    myModal.show();
}
</script>

<?php if(isset($_GET['durum'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const d = "<?php echo $_GET['durum']; ?>";
        if(d == "basarili") Swal.fire({ icon: 'success', title: 'Başarılı', text: 'Rezervasyon başarıyla güncellendi.' });
        if(d == "iptal_tamam") Swal.fire({ icon: 'info', title: 'İptal Edildi', text: 'Rezervasyon kaydı silindi.' });
    });
</script>
<?php endif; ?>

<?php include 'footer.php'; ?>