# Harot Kozmetik web sitesi

Laravel 13 + Filament 5 ile yazılmış kurumsal site ve yönetim paneli.

- Ön yüz: TR (kök), EN (`/en`); AR ve RU altyapısı hazır, `SITE_LOCALES` ile açılır.
- Panel: `/admin` (içerik, sertifikalar, ülkeler, SSS, fuarlar, başvurular, site ayarları).
- Fason teklif formu: kayıt panelde, bildirim e-postası ve otomatik yanıt.
- Derleme (npm/Vite) gerekmez: stiller `public/css`, betik `public/js`.

## Gereksinimler

PHP 8.3 veya üstü (cPanel > MultiPHP Manager), MySQL 5.7+ / MariaDB 10.3+, PHP eklentileri: intl, mbstring, pdo_mysql, fileinfo, gd, zip.

## Yerelde çalıştırma

```bash
composer install
cp .env.example .env   # APP_ENV=local, DB_CONNECTION=sqlite yapın
php artisan key:generate
php artisan migrate --seed
php artisan serve
php artisan test
```

cPanel kurulum rehberi ayrıca teslim edilecek.
