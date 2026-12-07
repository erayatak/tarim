<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/auth.php';

// Sadece yöneticiler girebilir
yoneticiKontrol();

// Dashboard özet sayıları (COUNT sorguları)
$toplamEkipman  = $pdo->query('SELECT COUNT(*) FROM ekipmanlar')->fetchColumn();
$bakimdaEkipman = $pdo->query("SELECT COUNT(*) FROM ekipmanlar WHERE durum = 'bakimda'")->fetchColumn();
$aktifTalep     = $pdo->query("SELECT COUNT(*) FROM talepler WHERE durum = 'onaylandi'")->fetchColumn();
$toplamKullanici = $pdo->query('SELECT COUNT(*) FROM kullanicilar')->fetchColumn();

// Son 5 talebi özet tablo için çek
$sonTalepler = $pdo->query("
    SELECT t.talep_id, t.baslangic_tarihi, t.bitis_tarihi, t.durum, k.ad_soyad, e.ekipman_adi
    FROM talepler t
    INNER JOIN kullanicilar k ON t.kullanici_id = k.kullanici_id
    INNER JOIN ekipmanlar e ON t.ekipman_id = e.ekipman_id
    ORDER BY t.talep_id DESC
    LIMIT 5
")->fetchAll();

$sayfaBasligi = 'Yönetim Paneli';
require_once __DIR__ . '/includes/ust.php';
?>

<h2>Yönetim Paneli</h2>
<p>Hoş geldin, <strong><?= htmlspecialchars($_SESSION['ad_soyad']) ?></strong>. Sistemin güncel özeti aşağıdadır.</p>

<!-- Özet İstatistik Kartları -->
<div class="kart-izgara">
    <div class="kart">
        <h4>Toplam Ekipman</h4>
        <div class="kart-sayi"><?= $toplamEkipman ?></div>
    </div>
    <div class="kart">
        <h4>Bakımdaki Ekipman</h4>
        <div class="kart-sayi"><?= $bakimdaEkipman ?></div>
    </div>
    <div class="kart">
        <h4>Aktif Talepler</h4>
        <div class="kart-sayi"><?= $aktifTalep ?></div>
    </div>
    <div class="kart">
        <h4>Kayıtlı Kullanıcı</h4>
        <div class="kart-sayi"><?= $toplamKullanici ?></div>
    </div>
</div>

<!-- Son Talepler Özeti -->
<div class="kutu">
    <h3>Son 5 Talep</h3>
    <?php if (empty($sonTalepler)): ?>
        <p>Sistemde henüz talep kaydı yok.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kullanıcı</th>
                    <th>Ekipman</th>
                    <th>Tarih Aralığı</th>
                    <th>Durum</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sonTalepler as $t): ?>
                    <tr>
                        <td>#<?= $t['talep_id'] ?></td>
                        <td><?= htmlspecialchars($t['ad_soyad']) ?></td>
                        <td><?= htmlspecialchars($t['ekipman_adi']) ?></td>
                        <td><?= htmlspecialchars($t['baslangic_tarihi']) ?> / <?= htmlspecialchars($t['bitis_tarihi']) ?></td>
                        <td>
                            <span class="durum durum-<?= $t['durum'] ?>">
                                <?php
                                if ($t['durum'] === 'onaylandi') echo 'Onaylandı';
                                elseif ($t['durum'] === 'tamamlandi') echo 'Tamamlandı';
                                else echo 'İptal';
                                ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/alt.php'; ?>
