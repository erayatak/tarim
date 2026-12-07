<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/auth.php';

// Sadece yöneticiler kullanıcı listesini görebilir
yoneticiKontrol();

// Şifre sütununu çekmeden sadece gerekli kullanıcı bilgilerini listele
$kullanicilar = $pdo->query("
    SELECT kullanici_id, ad_soyad, e_posta, rol, olusturma_tarihi
    FROM kullanicilar
    ORDER BY kullanici_id ASC
")->fetchAll();

$sayfaBasligi = 'Kullanıcılar';
require_once __DIR__ . '/includes/ust.php';
?>

<h2>Kayıtlı Kullanıcılar (<?= count($kullanicilar) ?>)</h2>
<p>Sisteme kayıtlı tüm çiftçi/kullanıcı ve yönetici hesapları aşağıda listelenir.</p>

<div class="kutu">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ad Soyad</th>
                <th>E-posta</th>
                <th>Rol</th>
                <th>Kayıt Tarihi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kullanicilar as $k): ?>
                <tr>
                    <td>#<?= $k['kullanici_id'] ?></td>
                    <td><strong><?= htmlspecialchars($k['ad_soyad']) ?></strong></td>
                    <td><?= htmlspecialchars($k['e_posta']) ?></td>
                    <td>
                        <span class="durum <?= $k['rol'] === 'yonetici' ? 'durum-bakimda' : 'durum-musait' ?>">
                            <?= $k['rol'] === 'yonetici' ? 'Yönetici' : 'Kullanıcı' ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($k['olusturma_tarihi']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/alt.php'; ?>
