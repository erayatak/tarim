<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/auth.php';

// Sadece yöneticiler tüm talepleri görebilir ve yönetebilir
yoneticiKontrol();

// Tüm talepleri kullanıcı ve ekipman isimleriyle birleştirerek (JOIN) çek
$talepler = $pdo->query("
    SELECT t.talep_id, t.baslangic_tarihi, t.bitis_tarihi, t.durum, t.olusturma_tarihi,
           k.ad_soyad, k.e_posta, e.ekipman_adi
    FROM talepler t
    INNER JOIN kullanicilar k ON t.kullanici_id = k.kullanici_id
    INNER JOIN ekipmanlar e ON t.ekipman_id = e.ekipman_id
    ORDER BY t.talep_id DESC
")->fetchAll();

$sayfaBasligi = 'Tüm Talepler';
require_once __DIR__ . '/includes/ust.php';
?>

<h2>Tüm Talepler</h2>
<p>Kullanıcıların oluşturduğu tüm kullanım taleplerini buradan izleyebilir, tamamlandı olarak işaretleyebilir veya iptal edebilirsin.</p>

<?php if (isset($_GET['mesaj'])): ?>
    <div class="mesaj mesaj-basari"><?= htmlspecialchars($_GET['mesaj']) ?></div>
<?php endif; ?>

<?php if (isset($_GET['hata'])): ?>
    <div class="mesaj mesaj-hata"><?= htmlspecialchars($_GET['hata']) ?></div>
<?php endif; ?>

<div class="kutu">
    <?php if (empty($talepler)): ?>
        <p>Henüz kayıtlı bir talep bulunmuyor.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kullanıcı</th>
                    <th>Ekipman</th>
                    <th>Başlangıç</th>
                    <th>Bitiş</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($talepler as $t): ?>
                    <tr>
                        <td>#<?= $t['talep_id'] ?></td>
                        <td><?= htmlspecialchars($t['ad_soyad']) ?></td>
                        <td><strong><?= htmlspecialchars($t['ekipman_adi']) ?></strong></td>
                        <td><?= htmlspecialchars($t['baslangic_tarihi']) ?></td>
                        <td><?= htmlspecialchars($t['bitis_tarihi']) ?></td>
                        <td>
                            <span class="durum durum-<?= $t['durum'] ?>">
                                <?php
                                if ($t['durum'] === 'onaylandi') echo 'Onaylandı';
                                elseif ($t['durum'] === 'tamamlandi') echo 'Tamamlandı';
                                else echo 'İptal';
                                ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($t['durum'] === 'onaylandi'): ?>
                                <!-- Tamamlandı yap -->
                                <form action="/php/reservations.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="aksiyon" value="admin_durum">
                                    <input type="hidden" name="talep_id" value="<?= $t['talep_id'] ?>">
                                    <input type="hidden" name="yeni_durum" value="tamamlandi">
                                    <button type="submit" class="btn btn-yesil">Tamamlandı</button>
                                </form>

                                <!-- İptal et -->
                                <form action="/php/reservations.php" method="POST" style="display:inline;" onsubmit="return confirm('Bu talebi iptal etmek istediğine emin misin?');">
                                    <input type="hidden" name="aksiyon" value="admin_durum">
                                    <input type="hidden" name="talep_id" value="<?= $t['talep_id'] ?>">
                                    <input type="hidden" name="yeni_durum" value="iptal">
                                    <button type="submit" class="btn btn-kirmizi">İptal</button>
                                </form>
                            <?php else: ?>
                                <span style="color: #888;">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/alt.php'; ?>
