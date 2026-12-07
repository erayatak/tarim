<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/auth.php';

// Sadece normal kullanıcılar kendi taleplerini görebilir
kullaniciKontrol();

$kullaniciId = (int)$_SESSION['kullanici_id'];

// Sadece giriş yapan kullanıcının taleplerini ekipman adıyla birlikte çek
$sorgu = $pdo->prepare("
    SELECT t.talep_id, t.baslangic_tarihi, t.bitis_tarihi, t.durum, t.olusturma_tarihi, e.ekipman_adi
    FROM talepler t
    INNER JOIN ekipmanlar e ON t.ekipman_id = e.ekipman_id
    WHERE t.kullanici_id = ?
    ORDER BY t.talep_id DESC
");
$sorgu->execute([$kullaniciId]);
$talepler = $sorgu->fetchAll();

$sayfaBasligi = 'Taleplerim';
require_once __DIR__ . '/includes/ust.php';
?>

<h2>Taleplerim</h2>
<p>Oluşturduğun ekipman kullanım taleplerini buradan takip edebilir veya aktif taleplerini iptal edebilirsin.</p>

<?php if (isset($_GET['mesaj'])): ?>
    <div class="mesaj mesaj-basari"><?= htmlspecialchars($_GET['mesaj']) ?></div>
<?php endif; ?>

<div class="kutu">
    <?php if (empty($talepler)): ?>
        <p>Henüz hiç talebin yok. <a href="/user/talep-olustur.php">Buradan ilk talebini oluşturabilirsin.</a></p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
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
                                <form action="/php/reservations.php" method="POST" style="display:inline;" onsubmit="return confirm('Bu talebi iptal etmek istediğine emin misin?');">
                                    <input type="hidden" name="aksiyon" value="kullanici_iptal">
                                    <input type="hidden" name="talep_id" value="<?= $t['talep_id'] ?>">
                                    <button type="submit" class="btn btn-kirmizi">İptal Et</button>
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
