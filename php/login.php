<?php
// Kullanıcı giriş işlemlerini kontrol eden sunucu dosyası
require_once __DIR__ . '/config.php';

// Sadece POST yöntemiyle formdan gelen isteklere izin ver
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/giris.php');
    exit;
}

// Formdan gelen e-posta ve şifre bilgilerini al
$ePosta = trim($_POST['e_posta'] ?? '');
$sifre  = $_POST['sifre'] ?? '';

// E-postaya göre kullanıcıyı veritabanında ara (SQL Injection'a karşı prepare kullanılır)
$sorgu = $pdo->prepare('SELECT kullanici_id, ad_soyad, sifre, rol FROM kullanicilar WHERE e_posta = ?');
$sorgu->execute([$ePosta]);
$kullanici = $sorgu->fetch();

// Kullanıcı yoksa veya girilen şifre veritabanındaki hash ile eşleşmiyorsa hata dön
if (!$kullanici || !password_verify($sifre, $kullanici['sifre'])) {
    header('Location: /pages/giris.php?hata=E-posta veya şifre hatalı.');
    exit;
}

// Giriş başarılı: Kullanıcı bilgilerini oturuma (Session) kaydet
$_SESSION['kullanici_id'] = $kullanici['kullanici_id'];
$_SESSION['ad_soyad']     = $kullanici['ad_soyad'];
$_SESSION['rol']          = $kullanici['rol'];

// Kullanıcının rolüne göre ilgili panele yönlendir
if ($kullanici['rol'] === 'yonetici') {
    header('Location: /admin/panel.php');
} else {
    header('Location: /user/panel.php');
}
exit;
