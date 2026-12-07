<?php
// Tüm admin sayfalarının ortak üst kısmı (vitrin header/footer'ından bağımsız)
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($sayfaBasligi ?? 'Yönetim Paneli') ?></title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <header class="ust-bar">
        <div class="marka">Tarım Sistemi | Yönetim</div>
        <nav class="menu">
            <a href="/">Ana sayfa</a>
            <a href="/admin/panel.php">Özet</a>
            <a href="/admin/ekipmanlar.php">Ekipmanlar</a>
            <a href="/admin/talepler.php">Talepler</a>
            <a href="/admin/kullanicilar.php">Kullanıcılar</a>
        </nav>
        <div class="kullanici-bilgi">
            <span><?= htmlspecialchars($_SESSION['ad_soyad'] ?? '') ?></span>
            <a class="cikis-btn" href="/php/logout.php">Çıkış</a>
        </div>
    </header>
    <main class="icerik">
