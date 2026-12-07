<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/auth.php';
yoneticiKontrol();

// Tüm ekipmanları en son eklenen üstte olacak şekilde çek
$ekipmanlar = $pdo->query('SELECT * FROM ekipmanlar ORDER BY ekipman_id DESC')->fetchAll();

$sayfaBasligi = 'Ekipman Yönetimi';
require_once __DIR__ . '/includes/ust.php';
?>

<h2>Ekipman Yönetimi</h2>

<?php if (isset($_GET['mesaj'])): ?>
    <div class="mesaj mesaj-basari"><?= htmlspecialchars($_GET['mesaj']) ?></div>
<?php endif; ?>

<?php if (isset($_GET['hata'])): ?>
    <div class="mesaj mesaj-hata"><?= htmlspecialchars($_GET['hata']) ?></div>
<?php endif; ?>

<!-- Yeni Ekipman Ekleme Formu -->
<div class="kutu">
    <h3>Yeni Ekipman Ekle</h3>
    <form action="/php/equipments.php" method="POST">
        <input type="hidden" name="aksiyon" value="ekle">

        <div class="form-satir">
            <label>Ekipman Adı</label>
            <input type="text" name="ekipman_adi" placeholder="Örn: Traktör, Römork, İlaçlama Makinesi" required>
        </div>

        <div class="form-satir">
            <label>Başlangıç Durumu</label>
            <select name="durum">
                <option value="musait">Müsait</option>
                <option value="bakimda">Bakımda</option>
            </select>
        </div>

        <div class="form-satir">
            <label>Açıklama (İsteğe Bağlı)</label>
            <textarea name="aciklama" rows="2" placeholder="Kısa teknik bilgi veya not..."></textarea>
        </div>

        <button type="submit" class="btn btn-yesil">Ekipman Ekle</button>
    </form>
</div>

<!-- Mevcut Ekipmanlar Tablosu -->
<div class="kutu">
    <h3>Kayıtlı Ekipmanlar (<?= count($ekipmanlar) ?>)</h3>
    <?php if (empty($ekipmanlar)): ?>
        <p>Henüz kayıtlı ekipman yok. Yukarıdaki formdan ilk ekipmanı ekleyebilirsin.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ekipman Adı</th>
                    <th>Durum</th>
                    <th>Açıklama</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ekipmanlar as $e): ?>
                    <tr>
                        <td><?= $e['ekipman_id'] ?></td>
                        <td><strong><?= htmlspecialchars($e['ekipman_adi']) ?></strong></td>
                        <td>
                            <span class="durum durum-<?= $e['durum'] ?>">
                                <?= $e['durum'] === 'musait' ? 'Müsait' : 'Bakımda' ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($e['aciklama'] ?? '-') ?></td>
                        <td>
                            <!-- Müsait <-> Bakımda değiştir -->
                            <form action="/php/equipments.php" method="POST" style="display:inline;">
                                <input type="hidden" name="aksiyon" value="durum_degistir">
                                <input type="hidden" name="ekipman_id" value="<?= $e['ekipman_id'] ?>">
                                <input type="hidden" name="yeni_durum" value="<?= $e['durum'] === 'musait' ? 'bakimda' : 'musait' ?>">
                                <button type="submit" class="btn btn-sari">
                                    <?= $e['durum'] === 'musait' ? 'Bakıma Al' : 'Müsait Yap' ?>
                                </button>
                            </form>

                            <!-- Sil -->
                            <form action="/php/equipments.php" method="POST" style="display:inline;" onsubmit="return confirm('Bu ekipmanı silmek istediğine emin misin?');">
                                <input type="hidden" name="aksiyon" value="sil">
                                <input type="hidden" name="ekipman_id" value="<?= $e['ekipman_id'] ?>">
                                <button type="submit" class="btn btn-kirmizi">Sil</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/alt.php'; ?>
