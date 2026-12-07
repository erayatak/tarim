<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

yoneticiKontrol(); // Sadece yöneticiler ekipman üzerinde işlem yapabilir

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/ekipmanlar.php');
    exit;
}

$aksiyon = $_POST['aksiyon'] ?? '';

// 1. Yeni ekipman ekleme
if ($aksiyon === 'ekle') {
    $ad       = trim($_POST['ekipman_adi'] ?? '');
    $durum    = ($_POST['durum'] ?? 'musait') === 'bakimda' ? 'bakimda' : 'musait';
    $aciklama = trim($_POST['aciklama'] ?? '');

    if ($ad === '') {
        header('Location: /admin/ekipmanlar.php?hata=Ekipman adı boş bırakılamaz.');
        exit;
    }

    $sorgu = $pdo->prepare('INSERT INTO ekipmanlar (ekipman_adi, durum, aciklama) VALUES (?, ?, ?)');
    $sorgu->execute([$ad, $durum, $aciklama]);

    header('Location: /admin/ekipmanlar.php?mesaj=Ekipman başarıyla eklendi.');
    exit;
}

// 2. Ekipman durumunu Müsait <-> Bakımda olarak değiştirme
if ($aksiyon === 'durum_degistir') {
    $id        = (int)($_POST['ekipman_id'] ?? 0);
    $yeniDurum = ($_POST['yeni_durum'] ?? 'musait') === 'bakimda' ? 'bakimda' : 'musait';

    $sorgu = $pdo->prepare('UPDATE ekipmanlar SET durum = ? WHERE ekipman_id = ?');
    $sorgu->execute([$yeniDurum, $id]);

    header('Location: /admin/ekipmanlar.php?mesaj=Ekipman durumu güncellendi.');
    exit;
}

// 3. Ekipman silme (Üzerinde talep varsa Foreign Key RESTRICT engeller)
if ($aksiyon === 'sil') {
    $id = (int)($_POST['ekipman_id'] ?? 0);

    try {
        $sorgu = $pdo->prepare('DELETE FROM ekipmanlar WHERE ekipman_id = ?');
        $sorgu->execute([$id]);
        header('Location: /admin/ekipmanlar.php?mesaj=Ekipman silindi.');
    } catch (PDOException $e) {
        header('Location: /admin/ekipmanlar.php?hata=Bu ekipmana ait talep kayıtları olduğu için silinemez. İsterseniz bakıma alabilirsiniz.');
    }
    exit;
}

header('Location: /admin/ekipmanlar.php');
exit;
