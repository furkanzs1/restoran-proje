<?php 
include 'header.php'; 
include 'baglan.php'; 

// Arama İşlemi
$ara = isset($_GET['ara']) ? $_GET['ara'] : '';
$sorgu = $db->prepare("SELECT * FROM menu WHERE yemek_adi LIKE ? ORDER BY kategori ASC");
$sorgu->execute(["%$ara%"]);
$yemekler = $sorgu->fetchAll(PDO::FETCH_ASSOC);

$kategoriler = [];
foreach($yemekler as $y) {
    $kategoriler[$y['kategori']][] = $y;
}
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Poppins:wght@300;400;600&display=swap');

    body { font-family: 'Poppins', sans-serif; background-color: #fff; }
    
    .menu-hero {
        height: 400px;
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=1600&q=80');
        background-attachment: fixed;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
    }

    .menu-hero h1 { font-family: 'Playfair Display', serif; font-size: 4rem; margin-bottom: 10px; }

    .category-section { margin-bottom: 60px; }
    
    .category-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
    }

    .category-header h2 {
        font-family: 'Playfair Display', serif;
        display: inline-block;
        padding: 0 20px;
        background: #fff;
        position: relative;
        z-index: 2;
        color: #1a1a1a;
        font-weight: 700;
        text-transform: capitalize;
    }

    .category-header::after {
        content: "";
        position: absolute;
        width: 100%;
        height: 1px;
        background: #e0e0e0;
        left: 0;
        top: 50%;
        z-index: 1;
    }

    .menu-item-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 25px;
        border-radius: 12px;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        cursor: default;
        border: 1px solid transparent;
    }

    .menu-item-box:hover {
        background: #fdfaf3;
        border-color: #f1e6d0;
        transform: scale(1.02);
        box-shadow: 0 10px 30px rgba(197, 160, 89, 0.1);
    }

    .item-img {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        object-fit: cover;
        margin-right: 20px;
        border: 1px solid #f1e6d0;
    }

    .item-info { flex: 1; }
    
    .item-title-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-bottom: 5px;
    }

    .item-name {
        font-size: 1.25rem;
        font-weight: 600;
        color: #222;
        border-bottom: 2px solid transparent;
        transition: 0.3s;
    }

    .menu-item-box:hover .item-name { color: #c5a059; border-color: #c5a059; }

    .item-dots {
        flex: 1;
        border-bottom: 1px dotted #ccc;
        margin: 0 15px;
        height: 1.2rem;
    }

    .item-price {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 1.3rem;
        color: #1a1a1a;
    }

    .item-description {
        font-size: 0.9rem;
        color: #777;
        line-height: 1.6;
        padding-right: 40px;
    }

    .badge-chef {
        font-size: 0.7rem;
        background: #c5a059;
        color: #fff;
        padding: 3px 10px;
        border-radius: 50px;
        margin-left: 10px;
        letter-spacing: 1px;
    }

    .search-container {
        max-width: 600px;
        margin: -40px auto 50px;
        background: white;
        padding: 10px;
        border-radius: 100px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    }

    .search-container input {
        border: none;
        border-radius: 100px;
        padding-left: 30px;
    }

    .search-container input:focus { box-shadow: none; }

    .btn-search {
        background: #1a1a1a;
        color: #c5a059;
        border-radius: 100px;
        padding: 10px 30px;
        font-weight: 600;
        border: none;
        transition: 0.3s;
    }

    .btn-search:hover { background: #c5a059; color: #fff; }
</style>

<div class="menu-hero">
    <div>
        <p class="text-uppercase small mb-2" style="letter-spacing: 5px; color: #c5a059;">Hoş Geldiniz</p>
        <h1>Damak Tadınıza Hitap Eden <br> Seviyeli <span style="font-style: italic;">Lezzetler</span></h1>
    </div>
</div>

<div class="container">
    <div class="search-container">
        <form method="GET" class="d-flex">
            <input type="text" name="ara" class="form-control" placeholder="Bir lezzet ismi yazın..." value="<?php echo htmlspecialchars($ara); ?>">
            <button type="submit" class="btn-search">KEŞFET</button>
        </form>
    </div>

    <?php if(empty($kategoriler)): ?>
        <div class="text-center py-5">
            <i class="fas fa-search-minus fa-3x mb-3 text-muted"></i>
            <p class="lead text-muted">Maalesef aradığınız lezzeti mutfağımızda bulamadık.</p>
            <a href="menu.php" class="text-decoration-none fw-bold" style="color:#c5a059">TÜM MENÜYE GÖZ AT</a>
        </div>
    <?php else: ?>
        <?php foreach($kategoriler as $k_adi => $urunler): ?>
            <div class="category-section">
                <div class="category-header">
                    <h2><?php echo $k_adi; ?></h2>
                </div>
                
                <div class="row g-2">
                    <?php foreach($urunler as $u): ?>
                        <div class="col-md-6">
                            <div class="menu-item-box">
                                
                                <?php 
                                $resim_yolu = (!empty($u['resim_yolu'])) ? $u['resim_yolu'] : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=300&q=80'; 
                                ?>
                                <img src="<?php echo $resim_yolu; ?>" class="item-img" alt="<?php echo $u['yemek_adi']; ?>">
                                
                                <div class="item-info">
                                    <div class="item-title-row">
                                        <span class="item-name"><?php echo $u['yemek_adi']; ?></span>
                                        <?php if($u['ozel_gun_onerisi']): ?>
                                            <span class="badge-chef"><i class="fas fa-star me-1"></i> ŞEFİN TAVSİYESİ</span>
                                        <?php endif; ?>
                                        <div class="item-dots"></div>
                                        <span class="item-price"><?php echo $u['fiyat']; ?> TL</span>
                                    </div>
                                    <p class="item-description mb-0"><?php echo $u['aciklama']; ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="text-center mt-5 mb-5 py-5 border-top">
        <h3 style="font-family: 'Playfair Display', serif;">Sizin İçin Bir Masa Hazırlayalım mı?</h3>
        <p class="text-muted">Özel günleriniz ve unutulmaz akşam yemekleriniz için yanınızdayız.</p>
        <a href="rezervasyon.php" class="btn mt-3 px-5 py-3 shadow-lg fw-bold" style="background:#1a1a1a; color:#c5a059; border-radius: 0;">
            HEMEN REZERVASYON YAP
        </a>
    </div>
</div>

<?php include 'footer.php'; ?>