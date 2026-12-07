<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/auth.php';

// Sadece rolü 'kullanici' olanlar girebilir
kullaniciKontrol();

$kullaniciId = (int)$_SESSION['kullanici_id'];

// Paneldeki özet kartlar için veritabanından sayıları çek
$musaitEkipmanSayisi = $pdo->query("SELECT COUNT(*) FROM ekipmanlar WHERE durum = 'musait'")->fetchColumn();

$aktifTalepSorgu = $pdo->prepare("SELECT COUNT(*) FROM talepler WHERE kullanici_id = ? AND durum = 'onaylandi'");
$aktifTalepSorgu->execute([$kullaniciId]);
$aktifTalepSayisi = $aktifTalepSorgu->fetchColumn();

$toplamTalepSorgu = $pdo->prepare("SELECT COUNT(*) FROM talepler WHERE kullanici_id = ?");
$toplamTalepSorgu->execute([$kullaniciId]);
$toplamTalepSayisi = $toplamTalepSorgu->fetchColumn();

$sayfaBasligi = 'Kullanıcı Paneli';
require_once __DIR__ . '/includes/ust.php';
?>

<h2>Hoş geldin, <?= htmlspecialchars($_SESSION['ad_soyad']) ?></h2>
<p>Buradan müsait tarım ekipmanlarını görebilir ve çakışma olmadan kullanım talebi oluşturabilirsin.</p>

<!-- Özet Sayı Kartları -->
<div class="kart-izgara">
    <div class="kart">
        <h4>Müsait Ekipman</h4>
        <div class="kart-sayi"><?= $musaitEkipmanSayisi ?></div>
    </div>
    <div class="kart">
        <h4>Aktif Taleplerim</h4>
        <div class="kart-sayi"><?= $aktifTalepSayisi ?></div>
    </div>
    <div class="kart">
        <h4>Toplam Taleplerim</h4>
        <div class="kart-sayi"><?= $toplamTalepSayisi ?></div>
    </div>
</div>

<!-- Hızlı Erişim Butonları -->
<div class="kutu">
    <h3>Hızlı İşlemler</h3>
    <a href="/user/talep-olustur.php" class="btn btn-yesil">Yeni Talep Oluştur</a>
    <a href="/user/ekipmanlar.php" class="btn btn-yesil" style="margin-left: 8px;">Ekipmanları Gör</a>
    <a href="/user/taleplerim.php" class="btn btn-yesil" style="margin-left: 8px;">Taleplerimi İncele</a>
</div>

<?php require_once __DIR__ . '/includes/alt.php'; ?>
