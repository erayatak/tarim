<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

// Sadece giriş yapmış kullanıcılar işlem yapabilir
kullaniciKontrol();

// Sayfaya doğrudan adres çubuğundan (GET) girilirse geri gönder
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /user/talep-olustur.php');
    exit;
}

$aksiyon     = $_POST['aksiyon'] ?? '';
$kullaniciId = (int)$_SESSION['kullanici_id'];

// YENİ TALEP OLUŞTURMA VE ÇAKIŞMA KONTROLÜ
if ($aksiyon === 'olustur') {
    $ekipmanId = (int)($_POST['ekipman_id'] ?? 0);
    $baslangic = trim($_POST['baslangic_tarihi'] ?? '');
    $bitis     = trim($_POST['bitis_tarihi'] ?? '');
    $bugun     = date('Y-m-d');

    // 1. ADIM: Boş alan ve tarih mantığı kontrolü
    if ($ekipmanId <= 0 || $baslangic === '' || $bitis === '') {
        header('Location: /user/talep-olustur.php?hata=Lütfen ekipman ve tarih alanlarını doldurun.');
        exit;
    }

    if ($baslangic < $bugun) {
        header('Location: /user/talep-olustur.php?hata=Geçmiş bir tarih için talep oluşturulamaz.');
        exit;
    }

    if ($bitis < $baslangic) {
        header('Location: /user/talep-olustur.php?hata=Bitiş tarihi, başlangıç tarihinden önce olamaz.');
        exit;
    }

    // 2. ADIM: Ekipman veritabanında var mı ve durumu 'musait' mi?
    $ekipmanSorgu = $pdo->prepare('SELECT ekipman_adi, durum FROM ekipmanlar WHERE ekipman_id = ?');
    $ekipmanSorgu->execute([$ekipmanId]);
    $ekipman = $ekipmanSorgu->fetch();

    if (!$ekipman) {
        header('Location: /user/talep-olustur.php?hata=Seçilen ekipman bulunamadı.');
        exit;
    }

    if ($ekipman['durum'] !== 'musait') {
        header('Location: /user/talep-olustur.php?hata=Bu ekipman şu an bakımda olduğu için talep edilemez.');
        exit;
    }

    // 3. ADIM: ÇAKIŞMA KONTROLÜ (Projenin ana algoritması)
    // İki tarih aralığı şu şartta çakışır:
    // Mevcut talebin başlangıcı <= yeni bitiş VE mevcut talebin bitişi >= yeni başlangıç
    $cakismaSorgu = $pdo->prepare("
        SELECT baslangic_tarihi, bitis_tarihi
        FROM talepler
        WHERE ekipman_id = ?
          AND durum = 'onaylandi'
          AND baslangic_tarihi <= ?
          AND bitis_tarihi >= ?
        LIMIT 1
    ");
    $cakismaSorgu->execute([$ekipmanId, $bitis, $baslangic]);
    $cakisan = $cakismaSorgu->fetch();

    if ($cakisan) {
        $mesaj = "Çakışma var! {$ekipman['ekipman_adi']} ({$cakisan['baslangic_tarihi']} - {$cakisan['bitis_tarihi']}) tarihleri arasında dolu. Lütfen başka tarih seçin.";
        header('Location: /user/talep-olustur.php?hata=' . urlencode($mesaj));
        exit;
    }

    // 4. ADIM: Çakışma yok -> Talebi otomatik 'onaylandi' olarak kaydet
    $ekle = $pdo->prepare("
        INSERT INTO talepler (kullanici_id, ekipman_id, baslangic_tarihi, bitis_tarihi, durum)
        VALUES (?, ?, ?, ?, 'onaylandi')
    ");
    $ekle->execute([$kullaniciId, $ekipmanId, $baslangic, $bitis]);

    $basariMesaji = "Uygun! {$ekipman['ekipman_adi']} için ({$baslangic} - {$bitis}) talebiniz otomatik onaylandı.";
    header('Location: /user/talep-olustur.php?mesaj=' . urlencode($basariMesaji));
    exit;
}

header('Location: /user/talep-olustur.php');
exit;
