# Tarım Ekipmanları Kullanım Planlama Sistemi

Ortak kullanılan tarım ekipmanlarının (traktör, römork, ilaçlama makinesi vb.) kullanım planını yönetmek, tarih çakışmalarını otomatik olarak engellemek ve ekipman durumlarını tek merkezden izlemek amacıyla geliştirilmiş web tabanlı planlama sistemidir.

---

## Temel Özellikler

- **Rol Bazlı Yetkilendirme:** Normal kullanıcı (`kullanici`) ve yönetici (`yonetici`) için birbirinden tamamen ayrılmış paneller ve oturum kontrolü.
- **Otomatik Çakışma Kontrolü:** Aynı ekipman aynı tarih aralığında iki farklı kullanıcıya tahsis edilmez. Ekipman müsaitse ve tarih çakışması yoksa talep yönetici onayı beklenmeden otomatik onaylanır.
- **Bakım Durumu Yönetimi:** Yöneticiler ekipman ekleyebilir, silebilir (üzerinde talep kaydı olan ekipmanlar `ON DELETE RESTRICT` ile korunur) ve tek tıkla `Müsait ↔ Bakımda` durumuna alabilir.
- **Talep Takibi:** Kullanıcılar kendi taleplerini görebilir ve aktif taleplerini iptal edebilir; yöneticiler tüm talepleri izleyip `Tamamlandı` veya `İptal` olarak güncelleyebilir.

---

## Mimari ve Teknolojiler

Sistem **3 katmanlı mimari** ile geliştirilmiştir:

| Katman | Teknoloji | Görev |
| --- | --- | --- |
| **Arayüz (Frontend)** | HTML5, CSS3, JavaScript | Ekranların gösterimi, form ve tarih alanlarının temel doğrulaması |
| **Sunucu (Backend)** | PHP 8.4 (PDO) | Oturum yönetimi, rol bazlı erişim kontrolü, çakışma algoritması ve iş kuralları |
| **Veritabanı (Database)** | MySQL 8.4 (InnoDB) | Kullanıcı, ekipman ve talep kayıtlarının ilişkisel olarak saklanması |

---

## Klasör Yapısı

```text
├── index.php                  # Herkese açık tanıtım / ana sayfa
├── database/
│   └── schema.sql             # Veritabanı tablo ve ilişki kurulum dosyası
├── includes/                  # Vitrin sayfaları ortak üst/alt bileşenleri
│   ├── header.php
│   └── footer.php
├── pages/                     # Giriş ve kayıt sayfaları
│   ├── giris.php
│   └── kayit.php
├── php/                       # Sunucu tarafı iş mantığı ve veritabanı bağlantısı
│   ├── config.php             # PDO MySQL bağlantısı ve session başlatma
│   ├── auth.php               # girisKontrol, kullaniciKontrol, yoneticiKontrol, misafirKontrol
│   ├── register.php           # Yeni kullanıcı kaydı (password_hash)
│   ├── login.php              # Giriş kontrolü (password_verify) ve rol yönlendirmesi
│   ├── logout.php             # Oturum sonlandırma
│   ├── equipments.php         # Yönetici ekipman ekleme / durum değiştirme / silme
│   └── reservations.php       # Çakışma kontrolü, otomatik onay, iptal ve durum güncelleme
├── admin/                     # Yönetici paneli (bağımsız şablon ve stil)
│   ├── includes/ (ust.php, alt.php)
│   ├── panel.php              # Özet istatistikler ve son talepler
│   ├── ekipmanlar.php         # Ekipman yönetimi
│   ├── talepler.php           # Tüm taleplerin yönetimi
│   └── kullanicilar.php       # Kayıtlı kullanıcı listesi
├── user/                      # Kullanıcı paneli (bağımsız şablon ve stil)
│   ├── includes/ (ust.php, alt.php)
│   ├── panel.php              # Kullanıcı özet kartları
│   ├── ekipmanlar.php         # Ekipman listesi ve durumları
│   ├── talep-olustur.php      # Talep formu ve mevcut dolu tarihler
│   └── taleplerim.php         # Kullanıcının kendi talepleri ve iptal işlemi
├── css/                       # style.css (vitrin), admin.css, user.css
└── js/                        # script.js, admin.js, user.js
```

---

## Veritabanı Tabloları ve İlişkileri

- **`kullanicilar` (`1 — N` → `talepler`):** `kullanici_id (PK)`, `ad_soyad`, `e_posta (UNIQUE)`, `sifre`, `rol`, `olusturma_tarihi`
- **`ekipmanlar` (`1 — N` → `talepler`):** `ekipman_id (PK)`, `ekipman_adi`, `durum`, `aciklama`
- **`talepler`:** `talep_id (PK)`, `kullanici_id (FK - ON DELETE CASCADE)`, `ekipman_id (FK - ON DELETE RESTRICT)`, `baslangic_tarihi`, `bitis_tarihi`, `durum`, `olusturma_tarihi`

### Çakışma Kontrol Mantığı
İki tarih aralığı şu şart sağlanıyorsa çakışır:
`mevcut_baslangic <= yeni_bitis AND mevcut_bitis >= yeni_baslangic` (`durum = 'onaylandi'` kayıtları içinde).

---

## Kurulum ve Yerel Çalıştırma

### 1. Veritabanını Oluşturma
MySQL sunucusu çalışırken `database/schema.sql` dosyasını içe aktarın:
```powershell
mysql -u root < database/schema.sql
```
*(Alternatif olarak phpMyAdmin üzerinden "İçe Aktar / Import" sekmesinden `database/schema.sql` dosyasını seçebilirsiniz.)*

### 2. Veritabanı Ayarları
`php/config.php` dosyasındaki `$host`, `$dbname`, `$username` ve `$password` bilgilerini kendi ortamınıza göre düzenleyin (varsayılan yerel ayarlar: `127.0.0.1`, `tarim_ekipman_sistemi`, `root`, boş şifre).

### 3. Sunucuları Başlatma (Yerel Geliştirme)
1. **MySQL Sunucusu:**
   ```powershell
   mysqld --datadir="C:\Users\Eray\mysql-data" --port=3306 --console
   ```
2. **PHP Geliştirme Sunucusu (Proje dizininde):**
   ```powershell
   php -S localhost:8000
   ```
   Tarayıcıdan açın: `http://localhost:8000`
3. **phpMyAdmin (İsteğe Bağlı):**
   ```powershell
   php -S localhost:8081 -t "C:\Users\Eray\phpmyadmin"
   ```
   Tarayıcıdan açın: `http://localhost:8081`

### 4. Yönetici Hesabı Oluşturma
İlk kullanıcıyı `/pages/kayit.php` üzerinden normal kullanıcı olarak oluşturduktan sonra MySQL/phpMyAdmin'de `kullanicilar` tablosundan ilgili satırın `rol` değerini `yonetici` yapabilirsiniz.

---

## Veritabanı Yedekleme ve Başka Sunucuya Taşıma

### Dışa Aktarma (Export / Yedek Alma)
Mevcut veritabanını tüm tabloları ve verileriyle birlikte tek bir `.sql` dosyasına almak için:
```powershell
mysqldump -u root tarim_ekipman_sistemi > yedek.sql
```
*(phpMyAdmin üzerinden: Veritabanını seç → **Dışa Aktar (Export)** → SQL formatında indir.)*

### Başka Bilgisayara / Sunucuya Yükleme (Import)
Hedef makinede MySQL'de boş veritabanını oluşturup yedek dosyasını yükleyin:
```powershell
mysql -u root -e "CREATE DATABASE IF NOT EXISTS tarim_ekipman_sistemi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root tarim_ekipman_sistemi < yedek.sql
```
Ardından hedef sunucudaki `php/config.php` dosyasında yeni sunucunun `$host`, `$username` ve `$password` bilgilerini güncellemek yeterlidir.
