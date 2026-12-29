<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Country;
use App\Models\Faq;
use App\Models\Page;
use App\Models\ProductGroup;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * İlk yayın içeriği. Var olan kayıtlara dokunmaz (slug / iso2 / ad üzerinden kontrol eder),
 * böylece panelde yapılan değişiklikler tekrar çalıştırmada ezilmez.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->groups();
        $this->certificates();
        $this->countries();
        $this->faqs();
        $this->pages();
    }

    /** database/seeders/assets içindeki dosyayı public/uploads/<dir> altına kopyalar, yolu döndürür. */
    protected function asset(string $file, string $dir): string
    {
        $target = public_path("uploads/$dir");
        File::ensureDirectoryExists($target);
        if (! File::exists("$target/$file")) {
            File::copy(database_path("seeders/assets/$file"), "$target/$file");
        }

        return "$dir/$file";
    }

    protected function settings(): void
    {
        $defaults = [
            'contact' => [
                'phone' => '(0242) 321 48 35',
                'whatsapp' => '905548829717',
                'email' => 'info@harotkozmetik.com',
                'address' => "Topçular, Aspendos Blv. No:157\n07300 Muratpaşa / Antalya",
                'hours' => ['tr' => 'Pzt–Cuma 09:00–17:00', 'en' => 'Mon–Fri 09:00–17:00 (GMT+3)', 'ru' => 'Пн–Пт 09:00–17:00 (GMT+3)', 'ar' => 'الإثنين–الجمعة 09:00–17:00 (GMT+3)'],
            ],
            'video' => [
                'mp4' => $this->asset('uretim.mp4', 'video'),
                'poster' => $this->asset('uretim-poster.jpg', 'video'),
                'youtube' => 'https://www.youtube.com/shorts/TTPYhhm4Mso',
            ],
        ];
        foreach ($defaults as $key => $value) {
            if (! Setting::where('key', $key)->exists()) {
                Setting::put($key, $value);
            }
        }
    }

    protected function groups(): void
    {
        $groups = [
            ['cilt-bakim', 'cilt-bakim.webp', '#EAF2B8',
                ['tr' => 'Cilt Bakım', 'en' => 'Skin Care'],
                ['tr' => 'Serum, krem, tonik, maske ve göz çevresi bakımı.', 'en' => 'Serums, creams, toners, masks and eye care.'],
                ['tr' => '<p>Yüz serumları, nemlendirici ve onarıcı kremler, tonikler, temizleme jelleri, kil ve kağıt maskeler ile göz çevresi ürünleri üretiyoruz. Hyaluronik asit, niasinamid, C vitamini, kolajen ve bitkisel özler içeren hazır formüllerimizden seçebilir ya da size özel formül geliştirebiliriz.</p><p>Damlalıklı şişe, airless pompa, tüp ve kavanoz seçenekleri mevcuttur.</p>',
                    'en' => '<p>We manufacture facial serums, moisturising and repair creams, toners, cleansing gels, clay and sheet masks, and eye care products. Choose from our ready formulas with hyaluronic acid, niacinamide, vitamin C, collagen and botanical extracts, or let us develop a custom formula for you.</p><p>Dropper bottles, airless pumps, tubes and jars are available.</p>']],
            ['sac-bakim', 'sac-bakim.webp', '#E3EFD3',
                ['tr' => 'Saç Bakım', 'en' => 'Hair Care'],
                ['tr' => 'Şampuan, saç kremi, bakım yağları ve serumlar.', 'en' => 'Shampoos, conditioners, hair oils and serums.'],
                ['tr' => '<p>Bitkisel özlü şampuanlar, saç kremleri, durulanmayan bakım ürünleri, saç maskeleri, saç serumları ve bakım yağları üretiyoruz. Sülfatsız, parabensiz ve vegan formül seçenekleri sunuyoruz.</p>',
                    'en' => '<p>We produce herbal shampoos, conditioners, leave-in treatments, hair masks, hair serums and oils. Sulphate-free, paraben-free and vegan formula options are available.</p>']],
            ['sabunlar', 'sabunlar.webp', '#F6E3DC',
                ['tr' => 'Sabunlar', 'en' => 'Soaps'],
                ['tr' => 'Katı, doğal ve süngerli sabunlar.', 'en' => 'Bar, natural and sponge soaps.'],
                ['tr' => '<p>Zeytinyağlı, keçi sütlü, nar, defne ve kil gibi doğal içerikli katı sabunlar ile süngerli ve hamam sabunları üretiyoruz. Kutulu, kağıt sargılı ya da çıplak ambalaj seçenekleri vardır.</p>',
                    'en' => '<p>We make bar soaps with natural ingredients such as olive oil, goat milk, pomegranate, laurel and clay, as well as sponge and hammam soaps. Boxed, paper-wrapped or unwrapped options are available.</p>']],
            ['bakim-yaglari', 'bakim-yaglari.webp', '#F7EDC8',
                ['tr' => 'Bakım Yağları', 'en' => 'Care Oils'],
                ['tr' => 'Kantaron, argan ve bitkisel yağ karışımları.', 'en' => 'St John\'s wort, argan and botanical oil blends.'],
                ['tr' => '<p>Kantaron, argan, çörek otu, badem ve bitkisel yağ karışımlarından cilt, saç ve vücut bakım yağları üretiyoruz. Damlalıklı ve sprey şişe seçenekleri mevcuttur.</p>',
                    'en' => '<p>We produce skin, hair and body oils from St John\'s wort, argan, black seed, almond and botanical oil blends. Dropper and spray bottle options are available.</p>']],
            ['gunes-koruyucu', 'gunes-koruyucu.webp', '#DDEDF0',
                ['tr' => 'Güneş Koruyucu', 'en' => 'Sun Care'],
                ['tr' => 'SPF 30 ve SPF 50+ losyon ve kremler.', 'en' => 'SPF 30 and SPF 50+ lotions and creams.'],
                ['tr' => '<p>SPF 30 ve SPF 50+ güneş koruyucu krem ve losyonlar, renkli güneş kremleri ve güneş sonrası bakım ürünleri üretiyoruz.</p>',
                    'en' => '<p>We manufacture SPF 30 and SPF 50+ sunscreen creams and lotions, tinted sunscreens and after-sun care products.</p>']],
            ['yuz-ve-vucut-kremleri', 'yuz-ve-vucut-kremleri.webp', '#EFE3EE',
                ['tr' => 'Yüz ve Vücut Kremleri', 'en' => 'Face and Body Creams'],
                ['tr' => 'Kavanoz ve tüp formunda bakım kremleri.', 'en' => 'Care creams in jars and tubes.'],
                ['tr' => '<p>Yüz ve dekolte kremleri, el ve vücut kremleri, vücut losyonları ve peelingler üretiyoruz. Kavanoz, tüp ve pompalı şişe seçenekleri mevcuttur.</p>',
                    'en' => '<p>We produce face and décolleté creams, hand and body creams, body lotions and scrubs, in jars, tubes and pump bottles.</p>']],
        ];
        foreach ($groups as $i => [$slug, $img, $bg, $name, $summary, $body]) {
            ProductGroup::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'summary' => $summary, 'body' => $body,
                'image' => $this->asset($img, 'groups'), 'bg_color' => $bg, 'sort' => $i,
            ]);
        }
    }

    protected function certificates(): void
    {
        $certs = [
            ['iso-22716', ['tr' => 'ISO 22716 GMP', 'en' => 'ISO 22716 GMP']],
            ['gmp-2023', ['tr' => 'GMP 2023', 'en' => 'GMP 2023']],
            ['iso-9001', ['tr' => 'ISO 9001', 'en' => 'ISO 9001']],
            ['helal-kozmetik', ['tr' => 'Helal Kozmetik', 'en' => 'Halal Cosmetics']],
            ['eurofins', ['tr' => 'Eurofins Test Raporu', 'en' => 'Eurofins Test Report']],
            ['ab-marka-tescili', ['tr' => 'AB Marka Tescili', 'en' => 'EU Trademark Registration']],
        ];
        foreach ($certs as $i => [$file, $name]) {
            if (! Certificate::where('image', "certificates/cert-$file.webp")->exists()) {
                Certificate::create(['name' => $name, 'image' => $this->asset("cert-$file.webp", 'certificates'), 'sort' => $i]);
            }
        }
    }

    protected function countries(): void
    {
        $list = [
            'DE' => ['Almanya', 'Germany', 'ألمانيا', 'Германия'],
            'AL' => ['Arnavutluk', 'Albania', 'ألبانيا', 'Албания'],
            'NL' => ['Hollanda', 'Netherlands', 'هولندا', 'Нидерланды'],
            'GB' => ['İngiltere', 'United Kingdom', 'المملكة المتحدة', 'Великобритания'],
            'PL' => ['Polonya', 'Poland', 'بولندا', 'Польша'],
            'RO' => ['Romanya', 'Romania', 'رومانيا', 'Румыния'],
            'RU' => ['Rusya', 'Russia', 'روسيا', 'Россия'],
            'KZ' => ['Kazakistan', 'Kazakhstan', 'كازاخستان', 'Казахстан'],
            'KG' => ['Kırgızistan', 'Kyrgyzstan', 'قيرغيزستان', 'Киргизия'],
            'AE' => ['Birleşik Arap Emirlikleri', 'United Arab Emirates', 'الإمارات العربية المتحدة', 'ОАЭ'],
            'KW' => ['Kuveyt', 'Kuwait', 'الكويت', 'Кувейт'],
            'LB' => ['Lübnan', 'Lebanon', 'لبنان', 'Ливан'],
            'DO' => ['Dominik Cumhuriyeti', 'Dominican Republic', 'جمهورية الدومينيكان', 'Доминиканская Республика'],
        ];
        $i = 0;
        foreach ($list as $iso => [$tr, $en, $ar, $ru]) {
            Country::firstOrCreate(['iso2' => $iso], ['name' => compact('tr', 'en', 'ar', 'ru'), 'sort' => $i++]);
        }
    }

    protected function faqs(): void
    {
        if (Faq::exists()) {
            return;
        }
        $faqs = [
            [['tr' => 'Minimum sipariş adedi nedir?', 'en' => 'What is the minimum order quantity?'],
                ['tr' => '<p>Minimum adet; ürün tipine, ambalaja ve formülün hazır ya da özel olmasına göre değişir. Ürününüzü ve hedef adedinizi teklif formunda belirtin, size net bilgi verelim.</p>',
                    'en' => '<p>The minimum quantity depends on the product type, the packaging and whether you choose a ready or a custom formula. Tell us your product and target quantity in the quote form and we will give you a clear answer.</p>']],
            [['tr' => 'Numune süreci nasıl işliyor?', 'en' => 'How does the sampling process work?'],
                ['tr' => '<p>Seçtiğiniz hazır formülden ya da sizin için geliştirdiğimiz formülden numune hazırlıyoruz. Numuneyi deneyip onayladıktan sonra ambalaj ve üretim planlamasına geçiyoruz. Gerekirse formülde düzeltme yapılır.</p>',
                    'en' => '<p>We prepare samples from the ready formula you choose or from a formula we develop for you. Once you have tested and approved the sample, we move on to packaging and production planning. The formula is adjusted if needed.</p>']],
            [['tr' => 'Ambalajı siz mi tedarik ediyorsunuz?', 'en' => 'Do you supply the packaging?'],
                ['tr' => '<p>Evet. Şişe, kavanoz, tüp, damlalık, pompa, kutu ve etiket tedarikini biz yapabiliriz. Kendi ambalajınızı göndermeniz de mümkündür.</p>',
                    'en' => '<p>Yes. We can source bottles, jars, tubes, droppers, pumps, boxes and labels. You can also send us your own packaging.</p>']],
            [['tr' => 'İhracat belgelerini hazırlıyor musunuz?', 'en' => 'Do you prepare export documents?'],
                ['tr' => '<p>Ürünlerimiz birçok ülkeye ihraç ediliyor. Ürün bilgi dosyası, analiz raporları ve ihracat için gereken belgelerin hazırlanmasında destek veriyoruz.</p>',
                    'en' => '<p>Our products are exported to many countries. We support you in preparing the product information file, test reports and the documents required for export.</p>']],
            [['tr' => 'Kendi markam için etiket tasarımı yapıyor musunuz?', 'en' => 'Can you design the label for my brand?'],
                ['tr' => '<p>Etiket ve kutu tasarımında yönlendirme yapıyor, yasal olarak bulunması gereken bilgileri sizinle birlikte kontrol ediyoruz. Hazır tasarımınız varsa baskıya uygunluğunu kontrol ederiz.</p>',
                    'en' => '<p>We guide you on label and box design and check the legally required information with you. If you already have a design, we check that it is ready for print.</p>']],
        ];
        foreach ($faqs as $i => [$q, $a]) {
            Faq::create(['question' => $q, 'answer' => $a, 'sort' => $i]);
        }
    }

    protected function pages(): void
    {
        // Sabit sayfaların düzenlenebilir metinleri. Boş bırakılan alanda şablondaki varsayılan metin görünür.
        Page::firstOrCreate(['slug' => 'kurumsal'], ['title' => ['tr' => 'Hakkımızda', 'en' => 'About us'], 'sort' => 0]);
        Page::firstOrCreate(['slug' => 'fason-uretim'], ['title' => ['tr' => 'Formülden kolilemeye tek çatı altında', 'en' => 'From formula to carton, under one roof'], 'sort' => 1]);
        Page::firstOrCreate(['slug' => 'uretim-tesisi'], ['title' => ['tr' => 'Güvenli, hijyenik ve yüksek teknolojili üretim', 'en' => 'Safe, hygienic, high-tech production'], 'sort' => 2]);

        // Hukuki metinler taslak olarak, yayında değil: hukuk kontrolünden sonra panelden yayına alınmalı.
        Page::firstOrCreate(['slug' => 'kvkk'], [
            'title' => ['tr' => 'KVKK Aydınlatma Metni', 'en' => 'Privacy Notice'],
            'body' => ['tr' => '<p>[Taslak: Bu metin hukuk danışmanınız tarafından hazırlanıp buraya eklenmelidir.]</p>', 'en' => '<p>[Draft: to be provided by your legal adviser.]</p>'],
            'is_active' => false, 'sort' => 10,
        ]);
        Page::firstOrCreate(['slug' => 'cerez-politikasi'], [
            'title' => ['tr' => 'Çerez Politikası', 'en' => 'Cookie Policy'],
            'body' => ['tr' => '<p>Bu site yalnızca çalışması için zorunlu oturum ve güvenlik çerezlerini kullanır. Reklam ya da takip çerezi kullanılmaz.</p>', 'en' => '<p>This site only uses session and security cookies that are strictly necessary for it to work. No advertising or tracking cookies are used.</p>'],
            'sort' => 11,
        ]);
    }
}
