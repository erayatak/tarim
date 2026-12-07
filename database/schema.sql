-- Tarım Ekipmanları Kullanım Planlama Sistemi
-- Veritabanı Kurulum Şeması (MySQL 8+)

CREATE DATABASE IF NOT EXISTS tarim_ekipman_sistemi
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE tarim_ekipman_sistemi;

-- 1. Kullanıcılar Tablosu
CREATE TABLE IF NOT EXISTS kullanicilar (
    kullanici_id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(100) NOT NULL,
    e_posta VARCHAR(100) NOT NULL UNIQUE,
    sifre VARCHAR(255) NOT NULL,
    rol ENUM('kullanici', 'yonetici') NOT NULL DEFAULT 'kullanici',
    olusturma_tarihi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Ekipmanlar Tablosu
CREATE TABLE IF NOT EXISTS ekipmanlar (
    ekipman_id INT AUTO_INCREMENT PRIMARY KEY,
    ekipman_adi VARCHAR(100) NOT NULL,
    durum ENUM('musait', 'bakimda') NOT NULL DEFAULT 'musait',
    aciklama TEXT NULL
) ENGINE=InnoDB;

-- 3. Talepler Tablosu (İlişkisel Foreign Key Bağlantıları ile)
CREATE TABLE IF NOT EXISTS talepler (
    talep_id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT NOT NULL,
    ekipman_id INT NOT NULL,
    baslangic_tarihi DATE NOT NULL,
    bitis_tarihi DATE NOT NULL,
    durum ENUM('onaylandi', 'tamamlandi', 'iptal') NOT NULL DEFAULT 'onaylandi',
    olusturma_tarihi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_talepler_kullanici
        FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(kullanici_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_talepler_ekipman
        FOREIGN KEY (ekipman_id) REFERENCES ekipmanlar(ekipman_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Örnek Başlangıç Ekipmanları (İsteğe Bağlı)
INSERT INTO ekipmanlar (ekipman_adi, durum, aciklama) VALUES
    ('Traktör', 'musait', 'Ana tarla sürüm ve çekme işleri için ortak traktör'),
    ('Römork', 'musait', 'Hasat ve malzeme taşıma römorku'),
    ('İlaçlama Makinesi', 'bakimda', 'Periyodik bakım aşamasında');
