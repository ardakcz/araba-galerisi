# Araba Galerisi (İnternet Programcılığı I — Hafta 9, 11 ve 12)
- **Öğrenci:** Arda Kaçmaz (`222503074`)
- **Özellikler:**
  - **Hafta 9:** `ayarlar.php` `.gitignore` ile gizlenmiştir; depoda yalnızca şifresiz `ayarlar.ornek.php` bulunur.
  - **Hafta 11:** `ekle.php` içinde MIME tipi ve boyut doğrulamalı gerçek resim yükleme (`multipart/form-data`).
  - **Hafta 12:** `index.php` içinde yakıt filtresi, fiyata göre sıralama ve sayfalama (sayfa başı 6 araba).
  - **Güvenlik:** Tüm sorgular `PDO::prepare`, tüm çıktılar `e()`, silme işlemi `POST` + CSRF token ile korunur.
