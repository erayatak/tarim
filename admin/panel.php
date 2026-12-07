<?php
require_once __DIR__ . '/../php/auth.php';
yoneticiKontrol(); // Sadece rolü 'yonetici' olanlar girebilir

$sayfaBasligi = 'Yönetim Paneli';
require_once __DIR__ . '/includes/ust.php';
?>

<h2>Yönetim Paneli</h2>
<p>Hoş geldin, <strong><?= htmlspecialchars($_SESSION['ad_soyad']) ?></strong>. Üst menüden ekipmanları, talepleri ve kullanıcıları yönetebilirsin.</p>

<?php require_once __DIR__ . '/includes/alt.php'; ?>
