<?php 
include 'header.php'; 
include 'baglan.php'; 

// Veritabanından dinamik veriler çekelim
$yemek_sayisi = $db->query("SELECT count(*) FROM menu")->fetchColumn();
$rez_sayisi = $db->query("SELECT count(*) FROM rezervasyonlar")->fetchColumn();
$populer_yemekler = $db->query("SELECT * FROM menu WHERE ozel_gun_onerisi = 1 LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    /* Karşılama Alanı (Hero Section) */
    .hero-wrap {
        height: 100vh;
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.pexels.com/photos/1267320/pexels-photo-1267320.jpeg?auto=compress&cs=tinysrgb&w=1600');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        text-align: center;
        color: white;
    }
    .hero-text h1 { font-size: clamp(3rem, 10vw, 5.5rem); font-family: 'Playfair Display', serif; font-weight: 900; line-height: 1.1; }
    .hero-text p { font-size: 1.1rem; letter-spacing: 5px; color: #c5a059; text-transform: uppercase; font-weight: 500; }

    /* İstatistik Bölümü */
    .stat-box {
        background: #1a1a1a;
        color: white;
        padding: 80px 0;
        border-bottom: 4px solid #c5a059;
    }
    .stat-number { font-size: 3.5rem; font-weight: 800; color: #c5a059; font-family: 'Playfair Display'; }
    .stat-label { text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; opacity: 0.7; }

    /* Yemek Kartları */
    .featured-card {
        border: none;
        transition: 0.5s;
        border-radius: 0;
        background: #fff;
        padding: 50px 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .featured-card:hover { transform: translateY(-15px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); border-bottom: 3px solid #c5a059; }
    
    .section-title {
        font-family: 'Playfair Display', serif;
        position: relative;
        padding-bottom: 20px;
        margin-bottom: 50px;
        font-size: 3rem;
        font-weight: 800;
    }
    .section-title::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 2px;
        background: #c5a059;
    }

    /* Alt Görsel Ayarı */
    .about-img {
        width: 100%;
        height: 500px;
        object-fit: cover;
        box-shadow: 20px 20px 0px #f8f9fa;
        border-radius: 4px;
    }
</style>

<section class="hero-wrap">
    <div class="container hero-text">
        <p data-aos="fade-up">Bir Akşamın Hikayesi</p>
        <h1 data-aos="fade-up" data-aos-delay="200">HATIRALARA <br> <span style="color:#c5a059; font-style: italic; font-weight: 400;">TAT</span> KATIN.</h1>
        <div class="mt-5">
            <a href="rezervasyon.php" class="btn btn-warning btn-lg px-5 py-3 rounded-0 me-3 shadow fw-bold" style="background:#c5a059; border:none; color:white;">BİR MASA AYIR</a>
            <a href="menu.php" class="btn btn-outline-light btn-lg px-5 py-3 rounded-0 fw-bold">KEŞFET</a>
        </div>
    </div>
</section>

<section class="stat-box text-center">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-number"><?php echo $yemek_sayisi; ?></div>
                <div class="stat-label">Eşsiz Lezzet</div>
            </div>
            <div class="col-md-4 border-start border-end border-secondary">
                <div class="stat-number"><?php echo $rez_sayisi + 340; ?></div>
                <div class="stat-label">Mutlu Misafir</div>
            </div>
            <div class="col-md-4">
                <div class="stat-number">12</div>
                <div class="stat-label">Uzman Şef</div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white shadow-sm">
    <div class="container py-5 text-center">
        <span style="color:#c5a059; font-weight: 700; letter-spacing: 4px; font-size: 0.8rem;">İnce Dokunuşlar</span>
        <h2 class="section-title mt-2">Şefin Masasından</h2>
        <div class="row g-4 mt-2">
            <?php foreach($populer_yemekler as $p): ?>
            <div class="col-md-4">
                <div class="card featured-card h-100">
                    <div class="text-warning mb-4" style="font-size: 0.8rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h4 class="fw-bold mb-3"><?php echo $p['yemek_adi']; ?></h4>
                    <p class="text-muted small mb-4" style="line-height: 1.8;"><?php echo $p['aciklama']; ?></p>
                    <div class="fw-bold mt-auto h5" style="color:#c5a059"><?php echo $p['fiyat']; ?> TL</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="container py-5 my-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <img src="https://images.pexels.com/photos/2290740/pexels-photo-2290740.jpeg?auto=compress&cs=tinysrgb&w=1200" class="about-img" alt="Fine Art Kitchen">
        </div>
        <div class="col-md-6 ps-md-5 mt-5 mt-md-0">
            <span style="color:#c5a059; font-weight: 700; letter-spacing: 5px; font-size: 0.7rem;">ÖZÜMÜZ</span>
            <h2 class="section-title text-start mt-3 mb-4">Ateşle Yazılan <br> <span style="font-style: italic; font-weight: 400;">Bir Masal.</span></h2>
            <p class="text-muted lead" style="line-height: 2;">Mutfak bizim için bir iş yeri değil, bir sahnedir. Biz burada sadece yemek pişirmiyoruz; her tabakta unutulmaz bir akşamın ilk cümlesini kuruyoruz. Taze, duru ve sadece size özel.</p>
            
            <div class="mt-5 pt-4 border-top">
                <h5 class="fw-bold" style="font-family: 'Playfair Display'; color: #1a1a1a;">"Lezzet, kalbin anımsadığı bir duygudur."</h5>
                <p class="text-muted small">Çünkü her misafirimiz, bizim için yeni bir ilham kaynağıdır.</p>
            </div>
            
            <a href="rezervasyon.php" class="btn btn-dark mt-4 px-5 py-3 rounded-0 fw-bold shadow-lg" style="letter-spacing: 2px; border-left: 5px solid #c5a059;">HİKAYEMİZE KATILIN</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>