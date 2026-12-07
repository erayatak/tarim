<?php
// Tüm kullanıcı paneli sayfalarının ortak üst kısmı (vitrin header/footer'ından bağımsız)
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($sayfaBasligi ?? 'Kullanıcı Paneli') ?></title>
    <link rel="stylesheet" href="/css/user.css">
</head>
<body>
    <header class="ust-bar">
        <div class="marka">Tarım Sistemi | Kullanıcı</div>
        <nav class="menu">
            <a href="/">Ana sayfa</a>
            <a href="/user/panel.php">Panel</a>
            <a href="/user/ekipmanlar.php">Ekipmanlar</a>
            <a href="/user/talep-olustur.php">Talep Oluştur</a>
            <a href="/user/taleplerim.php">Taleplerim</a>
        </nav>
        <div class="kullanici-bilgi">
            <span><?= htmlspecialchars($_SESSION['ad_soyad'] ?? '') ?></span>
            <a class="cikis-btn" href="/php/logout.php">Çıkış</a>
        </div>
    </header>
    <main class="icerik">
