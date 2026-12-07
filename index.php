<?php
// Ana sayfa (Herkese açık tanıtım / vitrin ekranı)
$sayfaBasligi = 'Ana Sayfa - Tarım Ekipmanları Kullanım Planlama Sistemi';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Üst Karşılama Bölümü -->
<section class="ust-kisim">
    <h2 class="ana-baslik">Tarım Ekipmanları Kullanım Planlama Sistemi</h2>
    <p class="alt-aciklama">
        Ortak kullanılan tarım ekipmanlarının kullanım planını düzenli şekilde yöneten,
        tarih çakışmalarını otomatik önleyen web tabanlı otomasyon sistemi.
    </p>

    
    <?php
    if
    (!isset($_SESSION['kullanici_id'])): ?>
    <div class="buton-grup">
        <a href="/pages/giris.php" class="btn-ana">Giriş Yap</a>
        <a href="/pages/kayit.php" class="btn-ikincil">Kayıt Ol</a>
    </div>
    <?php endif; ?>
</section>

<!-- Özellikler Bölümü -->
<section id="ozellikler" class="bolum">
    <h3>Sistem Özellikleri</h3>
    <div class="ozellik-izgara">
        <div class="ozellik-kart">
            <h4>Anlık Çakışma Kontrolü</h4>
            <p>Aynı ekipman aynı tarih aralığında iki farklı kullanıcıya tahsis edilmez; sistem veritabanından anında kontrol eder.</p>
        </div>
        <div class="ozellik-kart">
            <h4>Otomatik Onay Akışı</h4>
            <p>Ekipman müsaitse ve seçilen tarihler uygunsa talep yönetici onayı beklenmeden otomatik olarak onaylanır.</p>
        </div>
        <div class="ozellik-kart">
            <h4>Bakım ve Durum Takibi</h4>
            <p>Yöneticiler ekipman ekleyebilir, bakıma alabilir ve tüm kullanım taleplerini tek panelden izleyebilir.</p>
        </div>
    </div>
</section>

<!-- Hakkında Bölümü -->
<section id="hakkinda" class="bolum hakkinda">
    <h3>Proje Hakkında</h3>
    <p>
        Bu sistem, Sistem Analizi ve Tasarımı dersi kapsamında geliştirilmiştir.
        HTML, CSS, JavaScript, PHP ve MySQL teknolojileri kullanılarak 3 katmanlı mimariyle tasarlanmıştır.
    </p>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
