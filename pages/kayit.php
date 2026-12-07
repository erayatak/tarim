<?php
require_once __DIR__ . '/../php/auth.php';
misafirKontrol(); // Zaten giriş yaptıysa kendi paneline yönlendir

$sayfaBasligi = 'Kayıt Ol';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="form-kutu">
    <h2>Kayıt Ol</h2>

    <?php if (isset($_GET['hata'])): ?>
        <div class="mesaj mesaj-hata"><?= htmlspecialchars($_GET['hata']) ?></div>
    <?php endif; ?>

    <form action="/php/register.php" method="POST">
        <div class="form-satir">
            <label>Ad Soyad</label>
            <input type="text" name="ad_soyad" placeholder="Adınız Soyadınız" required>
        </div>

        <div class="form-satir">
            <label>E-posta</label>
            <input type="email" name="e_posta" placeholder="ornek@mail.com" required>
        </div>

        <div class="form-satir">
            <label>Şifre</label>
            <input type="password" name="sifre" minlength="6" placeholder="En az 6 karakter" required>
        </div>

        <button type="submit" class="form-btn">Kayıt Ol</button>
    </form>

    <p class="form-alt-link">Zaten hesabın var mı? <a href="/pages/giris.php">Giriş Yap</a></p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
