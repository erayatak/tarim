<?php
require_once __DIR__ . '/../php/auth.php';
kullaniciKontrol(); // Sadece rolü 'kullanici' olanlar girebilir

$sayfaBasligi = 'Kullanıcı Paneli';
require_once __DIR__ . '/includes/ust.php';
?>

<h2>Kullanıcı Paneli</h2>
<p>Hoş geldin, <strong><?= htmlspecialchars($_SESSION['ad_soyad']) ?></strong>. Ekipmanların durumunu görebilir ve tarih seçerek talep oluşturabilirsin.</p>

<?php require_once __DIR__ . '/includes/alt.php'; ?>
