<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/auth.php';

// Sadece normal kullanıcılar bu sayfayı görebilir
kullaniciKontrol();

// Veritabanındaki tüm ekipmanları isim sırasına göre çek
$ekipmanlar = $pdo->query('SELECT * FROM ekipmanlar ORDER BY ekipman_adi ASC')->fetchAll();

$sayfaBasligi = 'Ekipmanlar';
require_once __DIR__ . '/includes/ust.php';
?>

<h2>Tarım Ekipmanları</h2>
<p>Müsait durumdaki ekipmanlar için hemen kullanım talebi oluşturabilirsin.</p>

<div class="kutu">
    <?php if (empty($ekipmanlar)): ?>
        <p>Sistemde henüz kayıtlı ekipman bulunmuyor.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Ekipman Adı</th>
                    <th>Durum</th>
                    <th>Açıklama</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ekipmanlar as $ekipman): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($ekipman['ekipman_adi']) ?></strong></td>
                        <td>
                            <span class="durum durum-<?= $ekipman['durum'] ?>">
                                <?= $ekipman['durum'] === 'musait' ? 'Müsait' : 'Bakımda' ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($ekipman['aciklama'] ?? '-') ?></td>
                        <td>
                            <?php if ($ekipman['durum'] === 'musait'): ?>
                                <!-- Tıklayınca talep oluşturma sayfasında bu ekipman seçili açılır -->
                                <a class="btn btn-yesil" href="/user/talep-olustur.php?ekipman_id=<?= $ekipman['ekipman_id'] ?>">
                                    Talep Oluştur
                                </a>
                            <?php else: ?>
                                <span style="color: #888;">Bakımda - Seçilemez</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/alt.php'; ?>
