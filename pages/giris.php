<?php
require_once __DIR__ . '/../php/auth.php';
misafirKontrol(); // Zaten giriş yaptıysa kendi paneline yönlendir

$sayfaBasligi = 'Giriş Yap';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="form-kutu">
    <h2>Giriş Yap</h2>

    <?php if (isset($_GET['kayit']) && $_GET['kayit'] === 'basarili'): ?>
        <div class="mesaj mesaj-basari">Kayıt başarılı! Şimdi giriş yapabilirsiniz.</div>
    <?php endif; ?>

    <?php if (isset($_GET['hata'])): ?>
        <div class="mesaj mesaj-hata"><?= htmlspecialchars($_GET['hata']) ?></div>
    <?php endif; ?>

    <form action="/php/login.php" method="POST">
        <div class="form-satir">
            <label>E-posta</label>
            <input type="email" name="e_posta" placeholder="ornek@mail.com" required>
        </div>

        <div class="form-satir">
            <label>Şifre</label>
            <input type="password" name="sifre" placeholder="Şifrenizi girin" required>
        </div>

        <button type="submit" class="form-btn">Giriş Yap</button>
    </form>

    <p class="form-alt-link">Hesabın yok mu? <a href="/pages/kayit.php">Kayıt Ol</a></p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
