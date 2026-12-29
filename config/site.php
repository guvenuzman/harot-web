<?php

return [
    // Sitenin markası: 'harot' veya 'harems'. Ön yüz şablonu ve varsayılanlar buna göre seçilir.
    'brand' => env('SITE_BRAND', 'harot'),

    // Desteklenen tüm diller. Yayında olanlar SITE_LOCALES ile seçilir (örn. "tr,en" sonra "tr,en,ar,ru").
    'locales' => [
        'tr' => ['name' => 'Türkçe', 'short' => 'TR', 'dir' => 'ltr'],
        'en' => ['name' => 'English', 'short' => 'EN', 'dir' => 'ltr'],
        'ar' => ['name' => 'العربية', 'short' => 'AR', 'dir' => 'rtl'],
        'ru' => ['name' => 'Русский', 'short' => 'RU', 'dir' => 'ltr'],
    ],

    'enabled_locales' => array_filter(explode(',', env('SITE_LOCALES', 'tr,en,ar,ru'))),

    'default_locale' => 'tr',

    // Form bildirimlerinin varsayılan alıcısı (panelden değiştirilebilir).
    'form_recipient' => env('SITE_FORM_RECIPIENT', 'info@haremskozmetik.com'),

    // Panelde sosyal medya boş bırakılırsa kullanılan varsayılan bağlantılar.
    'social' => [
        'instagram' => 'https://www.instagram.com/haremskozmetik/',
        'facebook' => 'https://www.facebook.com/harotkozmetik',
    ],

    // Dile göre çevrilen adres parçaları. AR ve RU, İngilizce adresleri kullanır.
    'slugs' => [
        'production' => ['tr' => 'fason-uretim', 'en' => 'contract-manufacturing'],
        'groups' => ['tr' => 'urun-gruplari', 'en' => 'product-groups'],
        'quality' => ['tr' => 'kalite-ve-belgeler', 'en' => 'quality-and-certificates'],
        'about' => ['tr' => 'kurumsal', 'en' => 'about-us'],
        'contact' => ['tr' => 'iletisim', 'en' => 'contact'],
        'quote' => ['tr' => 'teklif-al', 'en' => 'get-a-quote'],
    ],

    // Yüklenen dosyalar için public/uploads (cPanel'de symlink gerekmez).
    'upload_disk' => 'uploads',
];
