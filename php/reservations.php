<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

// Giriş yapmış herkes (kullanıcı veya yönetici) kendi yetkisindeki aksiyonu çalıştırabilir
girisKontrol();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php');
    exit;
}

$aksiyon     = $_POST['aksiyon'] ?? '';
$kullaniciId = (int)$_SESSION['kullanici_id'];
$rol         = $_SESSION['rol'] ?? '';

// =======================================================
// 1. KULLANICI: YENİ TALEP OLUŞTURMA VE ÇAKIŞMA KONTROLÜ
// =======================================================
if ($aksiyon === 'olustur') {
    if ($rol !== 'kullanici') {
        header('Location: /admin/panel.php');
        exit;
    }

    $ekipmanId = (int)($_POST['ekipman_id'] ?? 0);
    $baslangic = trim($_POST['baslangic_tarihi'] ?? '');
    $bitis     = trim($_POST['bitis_tarihi'] ?? '');
    $bugun     = date('Y-m-d');

    // Tarih kontrolleri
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

    // Ekipman gerçekten var mı ve müsait mi?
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

    // Çakışma kontrolü (Mevcut başlangıç <= yeni bitiş VE mevcut bitiş >= yeni başlangıç)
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

    // Çakışma yok -> Otomatik 'onaylandi' olarak kaydet
    $ekle = $pdo->prepare("
        INSERT INTO talepler (kullanici_id, ekipman_id, baslangic_tarihi, bitis_tarihi, durum)
        VALUES (?, ?, ?, ?, 'onaylandi')
    ");
    $ekle->execute([$kullaniciId, $ekipmanId, $baslangic, $bitis]);

    $basari = "Uygun! {$ekipman['ekipman_adi']} için ({$baslangic} - {$bitis}) talebiniz otomatik onaylandı.";
    header('Location: /user/talep-olustur.php?mesaj=' . urlencode($basari));
    exit;
}

// =======================================================
// 2. KULLANICI: KENDİ TALEBİNİ İPTAL ETME
// =======================================================
if ($aksiyon === 'kullanici_iptal') {
    if ($rol !== 'kullanici') {
        header('Location: /admin/panel.php');
        exit;
    }

    $talepId = (int)($_POST['talep_id'] ?? 0);

    // Sadece kendi talebini iptal edebilmesi için WHERE içinde kullanici_id şartı var
    $iptal = $pdo->prepare("
        UPDATE talepler
        SET durum = 'iptal'
        WHERE talep_id = ? AND kullanici_id = ? AND durum = 'onaylandi'
    ");
    $iptal->execute([$talepId, $kullaniciId]);

    header('Location: /user/taleplerim.php?mesaj=' . urlencode('Talebiniz iptal edildi.'));
    exit;
}

// =======================================================
// 3. YÖNETİCİ: TALEP DURUMU GÜNCELLEME (TAMAMLANDI / İPTAL)
// =======================================================
if ($aksiyon === 'admin_durum') {
    if ($rol !== 'yonetici') {
        header('Location: /user/panel.php');
        exit;
    }

    $talepId   = (int)($_POST['talep_id'] ?? 0);
    $yeniDurum = $_POST['yeni_durum'] ?? '';

    // Sadece geçerli durum değerlerine izin ver
    if (!in_array($yeniDurum, ['tamamlandi', 'iptal'], true)) {
        header('Location: /admin/talepler.php?hata=Geçersiz durum.');
        exit;
    }

    $guncelle = $pdo->prepare('UPDATE talepler SET durum = ? WHERE talep_id = ?');
    $guncelle->execute([$yeniDurum, $talepId]);

    header('Location: /admin/talepler.php?mesaj=' . urlencode('Talep durumu güncellendi.'));
    exit;
}

header('Location: /index.php');
exit;
