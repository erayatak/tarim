<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/auth.php';

// Sadece normal kullanıcılar talep oluşturabilir
kullaniciKontrol();

// Ekipmanlar sayfasından tıklanıp gelindiyse seçili ekipman ID'sini al
$seciliEkipmanId = (int)($_GET['ekipman_id'] ?? 0);

// Sadece durumu 'musait' olan ekipmanları seçilebilir olarak listele
$musaitEkipmanlar = $pdo->query("SELECT * FROM ekipmanlar WHERE durum = 'musait' ORDER BY ekipman_adi ASC")->fetchAll();

// Kullanıcının dolu günleri görebilmesi için bugünden sonraki onaylı talepleri çek
$doluTarihler = $pdo->query("
    SELECT t.baslangic_tarihi, t.bitis_tarihi, e.ekipman_adi
    FROM talepler t
    INNER JOIN ekipmanlar e ON t.ekipman_id = e.ekipman_id
    WHERE t.durum = 'onaylandi' AND t.bitis_tarihi >= CURDATE()
    ORDER BY t.baslangic_tarihi ASC
")->fetchAll();

// Takvimde bugünden önceki günlerin seçilmesini engellemek için bugünün tarihi
$bugun = date('Y-m-d');

$sayfaBasligi = 'Talep Oluştur';
require_once __DIR__ . '/includes/ust.php';
?>

<h2>Yeni Ekipman Talebi Oluştur</h2>
<p>Ekipmanı ve kullanmak istediğin tarih aralığını seç. Sistem uygunluğu anında kontrol edip otomatik onaylar.</p>

<!-- Sunucudan (reservations.php) dönen başarı veya hata mesajı -->
<?php if (isset($_GET['mesaj'])): ?>
    <div class="mesaj mesaj-basari"><?= htmlspecialchars($_GET['mesaj']) ?></div>
<?php endif; ?>

<?php if (isset($_GET['hata'])): ?>
    <div class="mesaj mesaj-hata"><?= htmlspecialchars($_GET['hata']) ?></div>
<?php endif; ?>

<div class="iki-sutun">
    <!-- Sol Kutu: Talep Formu -->
    <div class="kutu">
        <h3>Talep Formu</h3>

        <?php if (empty($musaitEkipmanlar)): ?>
            <p>Şu an müsait ekipman bulunmuyor.</p>
        <?php else: ?>
            <form action="/php/reservations.php" method="POST">
                <input type="hidden" name="aksiyon" value="olustur">

                <div class="form-satir">
                    <label>Ekipman Seçin</label>
                    <select name="ekipman_id" required>
                        <option value="">-- Ekipman Seçin --</option>
                        <?php foreach ($musaitEkipmanlar as $e): ?>
                            <option value="<?= $e['ekipman_id'] ?>" <?= $seciliEkipmanId === (int)$e['ekipman_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($e['ekipman_adi']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-satir">
                    <label>Başlangıç Tarihi</label>
                    <input type="date" name="baslangic_tarihi" min="<?= $bugun ?>" required>
                </div>

                <div class="form-satir">
                    <label>Bitiş Tarihi</label>
                    <input type="date" name="bitis_tarihi" min="<?= $bugun ?>" required>
                </div>

                <button type="submit" class="btn btn-yesil">Talep Gönder</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Sağ Kutu: Mevcut Dolu Tarihler (Çakışma yaşamamak için bilgi amaçlı) -->
    <div class="kutu">
        <h3>Mevcut Dolu Tarihler</h3>
        <?php if (empty($doluTarihler)): ?>
            <p>Şu an için dolu tarih bulunmuyor. İstediğin uygun tarihi seçebilirsin.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Ekipman</th>
                        <th>Başlangıç</th>
                        <th>Bitiş</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($doluTarihler as $dolu): ?>
                        <tr>
                            <td><?= htmlspecialchars($dolu['ekipman_adi']) ?></td>
                            <td><?= htmlspecialchars($dolu['baslangic_tarihi']) ?></td>
                            <td><?= htmlspecialchars($dolu['bitis_tarihi']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/alt.php'; ?>
