<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Giriş yapmamışsa kullanıcıyı giriş sayfasına at
function girisKontrol() {
    if (!isset($_SESSION['kullanici_id'])) {
        header('Location: /pages/giris.php');
        exit;
    }
}

// Giriş yapmış ama yönetici değilse kendi paneline at
function yoneticiKontrol() {
    girisKontrol();
    if ($_SESSION['rol'] !== 'yonetici') {
        header('Location: /user/panel.php');
        exit;
    }
}

function kullaniciKontrol() {
    girisKontrol();
    if ($_SESSION['rol'] !== 'kullanici') {
        header('Location: /admin/panel.php');
        exit;
    }
}

// Giriş yapmış kullanıcıyı giriş/kayıt sayfasına sokma, kendi paneline yönlendir
function misafirKontrol() {
    if (isset($_SESSION['kullanici_id'])) {
        if ($_SESSION['rol'] === 'yonetici') {
            header('Location: /admin/panel.php');
        } else {
            header('Location: /user/panel.php');
        }
        exit;
    }
}