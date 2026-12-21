# VizeGalata v2.5 Pro — PHP Vize Danışmanlık Sitesi & Operasyon Paneli

## Yeni Eklenen Özellikler
- **Ülkeye Göre Otomatik Kurum Seçimi:** `İtalya/Almanya → iDATA`, `Fransa/Hollanda/Kanada/Avusturya/Belçika/İsviçre/Portekiz/Çekya/Polonya/Norveç/İsveç/Danimarka/Finlandiya → VFS Global`, `Yunanistan → Kosmos Vize`, `İspanya → BLS International`, `İngiltere → TLScontact`, `Macaristan → AS Visa`, `ABD → Büyükelçilik / Konsolosluk`.
- **Atama Mantığı:** Yeni eklenen her müşteri kaydı kimseye atanmaz (`Boşta`); **Randevu Masası**'nda *"Üzerime al"* butonuna basan danışmana atanır.
- **Özel Yetki (Permission) Sistemi:** `yonetim/kullanicilar.php` sayfasından her personel için 10 ayrı yetki (müşteri ekleme, düzenleme, silme, belge yükleme, kuyruktan dosya alma, merkez yönetimi, mesajlar, CMS içerik yönetimi, kullanıcı yönetimi, genel ayarlar) tek tek açılıp kapatılabilir.
- **Site İçerik Yönetimi (CMS):** `yonetim/icerik.php` üzerinden duyuru bandı, hero başlık/istatistikler, hizmet kartları, Hakkımızda/KVKK/Gizlilik sayfaları ve SSS maddeleri canlı düzenlenir.

## Localhost Çalıştırma
```bash
php -S localhost:8000 router.php
```
XAMPP kullanıyorsanız klasörü `C:\xampp\htdocs\vizegalata` içine atıp `http://localhost/vizegalata/` açabilirsiniz.

## Demo Giriş Bilgileri
- **Admin:** `admin` / `VizeGalata2026!`
- **Personel:** `mehmet` / `Mehmet2026!`
