<?php
// Yeni kullanıcı kaydını veritabanına işleyen sunucu dosyası
require_once __DIR__ . '/config.php';

// Doğrudan GET isteğiyle açılırsa kayıt formuna geri gönder
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/kayit.php');
    exit;
}

// Form verilerini al ve kenar boşluklarını temizle
$adSoyad = trim($_POST['ad_soyad'] ?? '');
$ePosta  = trim($_POST['e_posta'] ?? '');
$sifre   = $_POST['sifre'] ?? '';

// Temel alan ve minimum şifre uzunluğu kontrolü
if ($adSoyad === '' || $ePosta === '' || strlen($sifre) < 6) {
    header('Location: /pages/kayit.php?hata=Lütfen tüm alanları geçerli doldurun.');
    exit;
}

// Aynı e-posta adresiyle daha önce kayıt yapılmış mı kontrol et
$kontrol = $pdo->prepare('SELECT kullanici_id FROM kullanicilar WHERE e_posta = ?');
$kontrol->execute([$ePosta]);

if ($kontrol->fetch()) {
    header('Location: /pages/kayit.php?hata=Bu e-posta zaten kayıtlı.');
    exit;
}

// Şifreyi düz metin yerine güvenli tek yönlü hash formatına çevir
$sifreHash = password_hash($sifre, PASSWORD_DEFAULT);

// Yeni kaydı varsayılan olarak 'kullanici' rolüyle ekle
$ekle = $pdo->prepare('INSERT INTO kullanicilar (ad_soyad, e_posta, sifre, rol) VALUES (?, ?, ?, "kullanici")');
$ekle->execute([$adSoyad, $ePosta, $sifreHash]);

// Kayıt tamamlandı, giriş sayfasına yönlendir
header('Location: /pages/giris.php?kayit=basarili');
exit;
