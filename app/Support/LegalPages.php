<?php

namespace App\Support;

/**
 * KVKK aydınlatma metni ve çerez politikası.
 * Türkçe metin esastır; EN/RU/AR çeviridir.
 */
class LegalPages
{
    public const UPDATED = '29.12.2026';

    public const ADDRESS = "Topçular, Aspendos Blv. No:157\n07300 Muratpaşa / Antalya";

    public const EMAIL = 'info@harotkozmetik.com';

    public const CONTROLLER = 'Harot Kozmetik Ltd. Şti.';

    /** @return list<array<string, mixed>> */
    public static function records(): array
    {
        return [self::kvkk(), self::cookies()];
    }

    /** @return array<string, mixed> */
    public static function kvkk(): array
    {
        return [
            'slug' => 'kvkk',
            'title' => [
                'tr' => 'KVKK Aydınlatma Metni',
                'en' => 'Privacy Notice (KVKK)',
                'ru' => 'Уведомление о защите персональных данных (KVKK)',
                'ar' => 'إشعار حماية البيانات الشخصية (KVKK)',
            ],
            'excerpt' => [
                'tr' => '6698 sayılı Kanun kapsamında kişisel verilerinizin işlenmesine ilişkin aydınlatma.',
                'en' => 'Notice on the processing of personal data under Turkish Law No. 6698. The Turkish text prevails.',
                'ru' => 'Уведомление об обработке персональных данных по Закону Турции № 6698. Преимущественную силу имеет турецкий текст.',
                'ar' => 'إشعار بشأن معالجة البيانات الشخصية وفق القانون التركي رقم 6698. النص التركي هو المعتمد.',
            ],
            'seo_title' => [
                'tr' => 'KVKK Aydınlatma Metni',
                'en' => 'Privacy Notice (KVKK)',
                'ru' => 'Уведомление KVKK',
                'ar' => 'إشعار KVKK',
            ],
            'seo_description' => [
                'tr' => 'Harot Kozmetik Ltd. Şti. kişisel verilerin korunması aydınlatma metni.',
                'en' => 'Privacy notice of Harot Kozmetik Ltd. Şti. under Turkish data protection law.',
                'ru' => 'Уведомление Harot Kozmetik Ltd. Şti. о защите персональных данных.',
                'ar' => 'إشعار Harot Kozmetik Ltd. Şti. بشأن حماية البيانات الشخصية.',
            ],
            'body' => [
                'tr' => self::kvkkTr(),
                'en' => self::kvkkEn(),
                'ru' => self::kvkkRu(),
                'ar' => self::kvkkAr(),
            ],
            'is_active' => true,
            'sort' => 10,
        ];
    }

    /** @return array<string, mixed> */
    public static function cookies(): array
    {
        return [
            'slug' => 'cerez-politikasi',
            'title' => [
                'tr' => 'Çerez Politikası',
                'en' => 'Cookie Policy',
                'ru' => 'Политика использования файлов cookie',
                'ar' => 'سياسة ملفات تعريف الارتباط',
            ],
            'excerpt' => [
                'tr' => 'Sitenin gerçekten kullandığı çerezler, amaçları ve tarayıcı ayarları.',
                'en' => 'Cookies this site actually uses, their purposes, and browser controls. The Turkish text prevails.',
                'ru' => 'Файлы cookie, которые сайт действительно использует, их цели и настройки браузера. Преимущественную силу имеет турецкий текст.',
                'ar' => 'ملفات تعريف الارتباط التي يستخدمها الموقع فعلياً وأغراضها وإعدادات المتصفح. النص التركي هو المعتمد.',
            ],
            'seo_title' => [
                'tr' => 'Çerez Politikası',
                'en' => 'Cookie Policy',
                'ru' => 'Политика cookie',
                'ar' => 'سياسة ملفات تعريف الارتباط',
            ],
            'seo_description' => [
                'tr' => 'Harot Kozmetik sitesinde kullanılan zorunlu oturum ve güvenlik çerezleri.',
                'en' => 'Strictly necessary session and security cookies used on the Harot Kozmetik website.',
                'ru' => 'Обязательные сессионные cookie и cookie безопасности на сайте Harot Kozmetik.',
                'ar' => 'ملفات تعريف الارتباط الضرورية للجلسة والأمان على موقع Harot Kozmetik.',
            ],
            'body' => [
                'tr' => self::cookiesTr(),
                'en' => self::cookiesEn(),
                'ru' => self::cookiesRu(),
                'ar' => self::cookiesAr(),
            ],
            'is_active' => true,
            'sort' => 11,
        ];
    }

    protected static function kvkkTr(): string
    {
        return <<<'HTML'
<p><strong>Son güncelleme: 29.12.2026</strong></p>
<p>Bu aydınlatma metni, 6698 sayılı Kişisel Verilerin Korunması Kanunu’nun 10. maddesi ile Aydınlatma Yükümlülüğünün Yerine Getirilmesinde Uyulacak Usul ve Esaslar Hakkında Tebliğ uyarınca hazırlanmıştır.</p>

<h2>1. Veri sorumlusu</h2>
<p>Veri sorumlusu: <strong>Harot Kozmetik Ltd. Şti.</strong><br>
Adres: Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya<br>
E-posta: <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a><br>
Telefon: (0242) 321 48 35<br>
Web: https://www.harotkozmetik.com.tr</p>
<p>Bu metinde MERSİS numarası, vergi kimlik numarası, KEP adresi veya VERBİS bilgisi yer almaz; bu bilgiler sitede yayımlanmamıştır.</p>

<h2>2. İşlenen kişisel veriler</h2>
<p>Site, ziyaretçiden yalnızca aşağıdaki kanallarda görünen verileri alır. Kamuya açık formlarda dosya yükleme alanı yoktur.</p>
<ul>
<li><strong>Fason teklif formu</strong> (ana sayfa, fason üretim ve teklif sayfaları): ad soyad, firma, e-posta, telefon, ülke (isteğe bağlı), ürün tipi, tahmini adet, formül tercihi (isteğe bağlı), mesaj (isteğe bağlı), formun doldurulduğu dil, gönderim IP adresi ve KVKK kutusunun işaretlendiği bilgisi.</li>
<li><strong>E-posta, telefon ve WhatsApp:</strong> Bize yazdığınızda veya aradığınızda paylaştığınız kimlik, iletişim ve talep içeriği. WhatsApp yazışması sitede tutulmaz; bağlantı sizi WhatsApp’a yönlendirir.</li>
<li><strong>Çerezler ve oturum:</strong> Sitenin çalışması için zorunlu oturum ve güvenlik çerezleri. Ayrıntı için <a href="/cerez-politikasi">Çerez Politikası</a>’na bakınız.</li>
<li><strong>Sunucu ve uygulama kayıtları:</strong> Barındırma sunucusu ve uygulama, güvenlik ve hata ayıklama için IP adresi, tarih-saat, istenen adres ve tarayıcı bilgisi gibi teknik kayıtlar tutabilir. Form e-postası gönderilemezse hata kaydına başvuru numarası yazılır.</li>
</ul>
<p>Özel nitelikli kişisel veri (sağlık, biyometri vb.) talep edilmez. Mesaj alanına bu tür bir bilgi yazarsanız, yalnızca talebinize dönüş için işlenir.</p>

<h2>3. İşleme amaçları</h2>
<ul>
<li>Fason üretim, numune ve fiyat taleplerini almak, değerlendirmek ve size dönüş yapmak</li>
<li>E-posta, telefon veya WhatsApp üzerinden gelen soruları yanıtlamak</li>
<li>Form güvenliğini sağlamak, kötüye kullanımı önlemek</li>
<li>Sitenin çalışması, dil sürümünün sunulması ve oturum güvenliği</li>
<li>Hukuki yükümlülüklerin yerine getirilmesi ve olası uyuşmazlıklarda hakkın korunması</li>
</ul>
<p>Site üzerinden pazarlama listesi oluşturulmaz; reklam veya profilleme yapılmaz.</p>

<h2>4. Hukuki sebepler</h2>
<p>Kişisel verileriniz, Kanun’un 5. maddesindeki şu sebeplere dayanılarak işlenir:</p>
<ul>
<li><strong>md. 5/2-c:</strong> Teklif veya bilgi talebiniz üzerine sözleşmenin kurulması veya ifasıyla doğrudan ilgili olması kaydıyla işlemenin gerekli olması</li>
<li><strong>md. 5/2-ç:</strong> Hukuki yükümlülüklerin yerine getirilmesi</li>
<li><strong>md. 5/2-e:</strong> Bir hakkın tesisi, kullanılması veya korunması</li>
<li><strong>md. 5/2-f:</strong> Temel hak ve özgürlüklerinize zarar vermemek kaydıyla; talebinize dönüş, form güvenliği ve sitenin işletilmesi için meşru menfaat</li>
</ul>
<p>Kanun’un 6. maddesindeki özel nitelikli veriler için sitede ayrı bir işleme faaliyeti yürütülmez. Formdaki onay kutusu, aydınlatma metninin okunduğunu kayda geçirmek içindir. Aydınlatma yükümlülüğü, açık rızadan ayrıdır.</p>

<h2>5. Aktarım ve alıcılar</h2>
<p>Verileriniz, amaçla sınırlı olarak şu alıcı gruplarına aktarılabilir:</p>
<ul>
<li>Harot Kozmetik Ltd. Şti. içinde talebi karşılayan yetkili kişiler</li>
<li>Form bildirimlerinin gönderildiği, işletmenin belirlediği e-posta adresi. Uygulama varsayılanında bu adres grup şirketine ait bir kutu olabilir; güncel alıcı panel ayarından yönetilir.</li>
<li>Barındırma, e-posta gönderimi ve teknik bakım hizmeti alınan tedarikçiler</li>
<li>Yetkili kamu kurumları; hukuken zorunlu olduğunda</li>
</ul>
<p>Sitede Google Fonts, gömülü Google Harita veya gömülü YouTube oynatıcı yoktur. Yazı tipleri siteden sunulur. Üretim videosu sitede barındırılan dosya olarak oynatılır. “Yol tarifi al” bağlantısı Google Haritalar’ı, WhatsApp bağlantısı WhatsApp’ı yeni sekmede açar. Bu hizmetlere geçtiğinizde ilgili sağlayıcının kendi koşulları uygulanır.</p>
<p><strong>Yurt dışına aktarım (md. 9):</strong> Site, ziyaretçi verisini kendiliğinden yurt dışındaki bir reklam veya analitik hizmetine göndermez. WhatsApp veya Google Haritalar’a sizin tıklamanızla geçmeniz, barındırma veya e-posta sağlayıcısının yurt dışında bulunması ya da form bildiriminin yurt dışındaki bir alıcıya gitmesi halinde md. 9 gündeme gelebilir. Güncel sağlayıcı ve alıcı bilgisi başvuru üzerine paylaşılır.</p>

<h2>6. Toplama yöntemi</h2>
<p>Veriler; teklif formunun elektronik ortamda doldurulması, e-posta, telefon, WhatsApp, çerezler ve sunucu kayıtları yoluyla otomatik veya kısmen otomatik yollarla toplanır.</p>

<h2>7. Saklama süresi</h2>
<p>Veriler, işleme amacı için gerekli süre ve ilgili mevzuattaki zamanaşımı süreleri boyunca saklanır. Süre sonunda silinir, yok edilir veya anonim hale getirilir. Teklif kayıtları için sitede otomatik silme süresi tanımlanmamıştır; kayıtlar panelden silinene veya işletme tarafından imha edilene kadar tutulabilir. Kesin saklama süreleri işletmenin iç politikasıyla netleştirilmelidir. Oturum kayıtları, oturum süresi dolduktan sonra geçerliliğini yitirir.</p>

<h2>8. Kanun’un 11. maddesindeki haklarınız</h2>
<p>Veri sorumlusuna başvurarak:</p>
<ul>
<li>Kişisel verinizin işlenip işlenmediğini öğrenme</li>
<li>İşlenmişse buna ilişkin bilgi talep etme</li>
<li>İşleme amacını ve amaca uygun kullanılıp kullanılmadığını öğrenme</li>
<li>Yurt içinde veya yurt dışında aktarıldığı üçüncü kişileri bilme</li>
<li>Eksik veya yanlış işlenmişse düzeltilmesini isteme</li>
<li>Kanun’un 7. maddesindeki şartlarda silinmesini veya yok edilmesini isteme</li>
<li>Düzeltme, silme veya yok etme işlemlerinin aktarılan üçüncü kişilere bildirilmesini isteme</li>
<li>Münhasıran otomatik sistemlerle analiz edilmesi suretiyle aleyhinize bir sonucun ortaya çıkmasına itiraz etme</li>
<li>Kanuna aykırı işleme nedeniyle zarara uğramanız hâlinde zararın giderilmesini talep etme</li>
</ul>
<p>haklarına sahipsiniz.</p>

<h2>9. Başvuru yöntemi</h2>
<p>Haklarınıza ilişkin taleplerinizi, Veri Sorumlusuna Başvuru Usul ve Esasları Hakkında Tebliğ’e uygun olarak:</p>
<ul>
<li>yazılı olarak <strong>Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya</strong> adresine, veya</li>
<li>kayıtlı e-posta adresinizden <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a> adresine</li>
</ul>
<p>iletebilirsiniz. Başvuruda ad soyad, T.C. kimlik numarası (yabancılar için uyruğu, pasaport numarası veya kimlik numarası), tebligata esas adres, varsa bildirime esas e-posta veya telefon, talep konusu ve kimliği doğrulayan belgeler bulunmalıdır.</p>
<p>Başvurunuz, niteliğine göre en kısa sürede ve en geç <strong>otuz gün</strong> içinde ücretsiz sonuçlandırılır. İşlemin ayrıca bir maliyet gerektirmesi hâlinde Kurul tarifesindeki ücret alınabilir. Başvurunuz reddedilir, yanıt yetersiz bulunursa veya süresinde yanıt verilmezse, yanıtı öğrendiğiniz tarihten itibaren otuz gün ve her hâlde başvuru tarihinden itibaren altmış gün içinde Kişisel Verileri Koruma Kurulu’na şikâyette bulunabilirsiniz.</p>
HTML;
    }

    protected static function cookiesTr(): string
    {
        return <<<'HTML'
<p><strong>Son güncelleme: 29.12.2026</strong></p>
<p>Bu politika, https://www.harotkozmetik.com.tr sitesinin ziyaret sırasında tarayıcınıza gerçekten yerleştirdiği çerezleri açıklar. Veri sorumlusu <strong>Harot Kozmetik Ltd. Şti.</strong>’dir. İletişim: Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya · <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a>.</p>
<p>Kişisel verilerin işlenmesine ilişkin genel aydınlatma için <a href="/kvkk">KVKK Aydınlatma Metni</a>’ne bakınız.</p>

<h2>1. Çerez nedir?</h2>
<p>Çerez, siteyi ziyaret ettiğinizde tarayıcınıza kaydedilen küçük bir metin dosyasıdır. Bu sitede çerezler reklam, ölçüm veya profilleme için kullanılmaz.</p>

<h2>2. Sitenin kullandığı çerezler</h2>
<p>Canlı sitede yapılan kontrolde kamuya açık sayfalar yalnızca aşağıdaki birinci taraf çerezleri göndermektedir. Dil seçimi adres yolundan yapılır; ayrı bir dil çerezi yoktur.</p>
<div class="table-wrap"><table>
<thead>
<tr><th>Çerez</th><th>Amaç</th><th>Tür</th><th>Süre</th></tr>
</thead>
<tbody>
<tr><td><code>harot-kozmetik-session</code></td><td>Oturumu sürdürmek, form güvenliği ve gönderim sonrası bildirimleri taşımak. HttpOnly ve Secure olarak işaretlenir.</td><td>Zorunlu, birinci taraf, oturum/güvenlik</td><td>120 dakika (işlem yapılmazsa)</td></tr>
<tr><td><code>XSRF-TOKEN</code></td><td>Form gönderiminde siteler arası istek sahteciliğini (CSRF) önlemek. Secure olarak işaretlenir.</td><td>Zorunlu, birinci taraf, güvenlik</td><td>120 dakika (işlem yapılmazsa)</td></tr>
</tbody>
</table></div>
<p>Yönetim paneli (<code>/admin</code>) aynı Laravel oturum ve güvenlik çerezlerini kullanır. Sitede Google Analytics, reklam pikseli, gömülü harita veya gömülü video çerezi tespit edilmemiştir. WhatsApp ve Google Haritalar bağlantıları sizi ilgili siteye götürür; çerezleri o siteler kendi alan adlarında koyabilir.</p>

<h2>3. Hukuki sebep ve onay</h2>
<p>Bu iki çerez, sitenin ve formların çalışması için zorunludur. Zorunlu olmayan çerez kullanılmadığı için sitede ayrı bir çerez onay bandı bulunmamaktadır. İleride ölçüm veya pazarlama çerezi eklenirse, bunlar onayınız olmadan yerleştirilmemelidir.</p>

<h2>4. Çerezleri tarayıcıdan yönetme</h2>
<p>Tarayıcınızın ayarlarından çerezleri silebilir, engelleyebilir veya yalnızca belirli sitelere izin verebilirsiniz. Zorunlu çerezleri kapatırsanız form gönderimi ve oturum güvenliği çalışmayabilir.</p>
<ul>
<li>Chrome: Ayarlar → Gizlilik ve güvenlik → Üçüncü taraf çerezleri / Site ayarları</li>
<li>Firefox: Ayarlar → Gizlilik ve Güvenlik → Çerezler ve Site Verileri</li>
<li>Safari: Ayarlar → Gizlilik → Çerezler ve web sitesi verileri</li>
<li>Edge: Ayarlar → Çerezler ve site izinleri</li>
</ul>
<p>Çerez tercihleriniz ve kişisel verileriniz hakkında <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a> adresine yazabilirsiniz.</p>
HTML;
    }

    protected static function kvkkEn(): string
    {
        return <<<'HTML'
<p><strong>Last updated: 29.12.2026</strong></p>
<p>The Turkish text of this notice is authoritative. This English version is a translation for convenience.</p>
<p>This notice is issued under Article 10 of Turkish Personal Data Protection Law No. 6698 (KVKK) and the Communiqué on the Procedures and Principles to be Followed in Fulfilling the Disclosure Obligation.</p>

<h2>1. Data controller</h2>
<p>Controller: <strong>Harot Kozmetik Ltd. Şti.</strong><br>
Address: Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya, Türkiye<br>
Email: <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a><br>
Phone: (0242) 321 48 35<br>
Web: https://www.harotkozmetik.com.tr</p>
<p>MERSIS number, tax number, KEP address and VERBIS details are not stated here because they are not published on the site.</p>

<h2>2. Personal data processed</h2>
<p>The site collects only the data visible in the channels below. Public forms have no file-upload field.</p>
<ul>
<li><strong>Contract-manufacturing quote form</strong> (home, production and quote pages): full name, company, email, phone, country (optional), product type, estimated quantity, formula preference (optional), message (optional), form language, sender IP address, and the fact that the KVKK box was ticked.</li>
<li><strong>Email, phone and WhatsApp:</strong> identity, contact and request details you share when you write or call. WhatsApp chats are not stored on this site; the link takes you to WhatsApp.</li>
<li><strong>Cookies and session:</strong> strictly necessary session and security cookies. See the <a href="/en/cerez-politikasi">Cookie Policy</a>.</li>
<li><strong>Server and application logs:</strong> the host and the application may keep technical logs such as IP address, date-time, requested URL and browser information for security and troubleshooting. If a form email cannot be sent, the submission number is written to the error log.</li>
</ul>
<p>Special-category data (health, biometrics and similar) is not requested. If you type such information in the message field, it is processed only to respond to your request.</p>

<h2>3. Purposes</h2>
<ul>
<li>Receiving, assessing and answering contract-manufacturing, sample and quotation requests</li>
<li>Answering questions sent by email, phone or WhatsApp</li>
<li>Protecting form security and preventing abuse</li>
<li>Operating the site, serving the language version and keeping the session secure</li>
<li>Meeting legal obligations and protecting rights in a dispute</li>
</ul>
<p>The site does not build a marketing list and does not run advertising or profiling.</p>

<h2>4. Legal bases</h2>
<p>Your data is processed on the following grounds in Article 5 of Law No. 6698:</p>
<ul>
<li><strong>Art. 5/2-c:</strong> processing necessary for the conclusion or performance of a contract, where it relates directly to your quote or information request</li>
<li><strong>Art. 5/2-ç:</strong> compliance with a legal obligation</li>
<li><strong>Art. 5/2-e:</strong> establishment, exercise or protection of a right</li>
<li><strong>Art. 5/2-f:</strong> legitimate interests in answering your request, securing the form and operating the site, provided your fundamental rights are not harmed</li>
</ul>
<p>The site does not run a separate processing activity for special-category data under Article 6. The form checkbox records that the notice was read. The duty to inform is separate from explicit consent.</p>

<h2>5. Recipients and transfers</h2>
<p>Data may be shared, limited to the purpose, with:</p>
<ul>
<li>Authorised staff of Harot Kozmetik Ltd. Şti. who handle the request</li>
<li>The email address configured by the business for form notifications. The application default may be a group-company inbox; the live recipient is managed in admin settings.</li>
<li>Hosting, email-delivery and technical-maintenance providers</li>
<li>Competent public authorities where legally required</li>
</ul>
<p>The site does not load Google Fonts, an embedded Google Map or an embedded YouTube player. Fonts are served from this site. The production video is a file hosted on this site. “Get directions” opens Google Maps, and the WhatsApp link opens WhatsApp, in a new tab. Those providers’ own terms then apply.</p>
<p><strong>Transfer abroad (Art. 9):</strong> The site does not itself send visitor data to an overseas advertising or analytics service. Article 9 may become relevant if you click through to WhatsApp or Google Maps, if the hosting or email provider is abroad, or if a form notification is sent to a recipient abroad. Current provider and recipient details are shared on request.</p>

<h2>6. Method of collection</h2>
<p>Data is collected by automated or partly automated means through the quote form, email, phone, WhatsApp, cookies and server logs.</p>

<h2>7. Retention</h2>
<p>Data is kept for as long as the purpose requires and for statutory limitation periods, then deleted, destroyed or anonymised. The site has no automatic deletion period for quote records; they may remain until deleted in the admin panel or destroyed by the business. Exact retention periods should be confirmed in the company’s internal policy. Session records expire when the session ends.</p>

<h2>8. Your rights under Article 11</h2>
<p>You may apply to the controller to:</p>
<ul>
<li>Learn whether your personal data is processed</li>
<li>Request information if it has been processed</li>
<li>Learn the purpose of processing and whether data is used accordingly</li>
<li>Know the third parties in Türkiye or abroad to whom data is transferred</li>
<li>Request correction of incomplete or inaccurate data</li>
<li>Request deletion or destruction under Article 7</li>
<li>Request that correction, deletion or destruction be notified to third parties to whom data was transferred</li>
<li>Object to a result against you arising solely from automated analysis</li>
<li>Claim compensation if you suffer damage because of unlawful processing</li>
</ul>

<h2>9. How to apply</h2>
<p>You may send requests, in line with the Communiqué on the Procedures and Principles of Application to the Data Controller:</p>
<ul>
<li>in writing to <strong>Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya, Türkiye</strong>, or</li>
<li>from your registered email address to <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a></li>
</ul>
<p>The application should include your full name, Turkish ID number (or nationality, passport or ID number if you are not a Turkish citizen), an address for notification, email or phone if you want a reply by those channels, the subject of the request, and documents that confirm your identity.</p>
<p>Applications are concluded free of charge as soon as possible and within <strong>thirty days</strong> at the latest. If the process requires an extra cost, the fee in the Board’s tariff may apply. If the request is refused, the reply is insufficient, or no reply is given in time, you may complain to the Personal Data Protection Board within thirty days of learning the reply and in any event within sixty days of the application date.</p>
HTML;
    }

    protected static function cookiesEn(): string
    {
        return <<<'HTML'
<p><strong>Last updated: 29.12.2026</strong></p>
<p>The Turkish text of this policy is authoritative. This English version is a translation for convenience.</p>
<p>This policy describes the cookies that https://www.harotkozmetik.com.tr actually sets in your browser. The controller is <strong>Harot Kozmetik Ltd. Şti.</strong> Contact: Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya, Türkiye · <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a>.</p>
<p>For the general privacy notice, see the <a href="/en/kvkk">Privacy Notice (KVKK)</a>.</p>

<h2>1. What is a cookie?</h2>
<p>A cookie is a small text file stored in your browser when you visit a site. This site does not use cookies for advertising, measurement or profiling.</p>

<h2>2. Cookies this site uses</h2>
<p>A check of the live public pages showed only the following first-party cookies. Language is taken from the URL path; there is no separate language cookie.</p>
<div class="table-wrap"><table>
<thead>
<tr><th>Cookie</th><th>Purpose</th><th>Type</th><th>Duration</th></tr>
</thead>
<tbody>
<tr><td><code>harot-kozmetik-session</code></td><td>Keeps the session, form security and post-submit messages. Marked HttpOnly and Secure.</td><td>Strictly necessary, first-party, session/security</td><td>120 minutes if idle</td></tr>
<tr><td><code>XSRF-TOKEN</code></td><td>Protects form posts against cross-site request forgery (CSRF). Marked Secure.</td><td>Strictly necessary, first-party, security</td><td>120 minutes if idle</td></tr>
</tbody>
</table></div>
<p>The admin panel (<code>/admin</code>) uses the same Laravel session and security cookies. No Google Analytics, advertising pixel, embedded map or embedded video cookie was found. WhatsApp and Google Maps links take you to those sites, which may set their own cookies on their own domains.</p>

<h2>3. Legal basis and consent</h2>
<p>These two cookies are strictly necessary for the site and the forms to work. Because no non-essential cookies are used, the site currently has no separate cookie consent banner. If measurement or marketing cookies are added later, they should not be set without consent.</p>

<h2>4. Managing cookies in the browser</h2>
<p>You can delete or block cookies, or allow them only for certain sites, in your browser settings. If you disable the necessary cookies, form submission and session security may stop working.</p>
<ul>
<li>Chrome: Settings → Privacy and security → Third-party cookies / Site settings</li>
<li>Firefox: Settings → Privacy &amp; Security → Cookies and Site Data</li>
<li>Safari: Settings → Privacy → Cookies and website data</li>
<li>Edge: Settings → Cookies and site permissions</li>
</ul>
<p>You can write to <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a> about cookies or personal data.</p>
HTML;
    }

    protected static function kvkkRu(): string
    {
        return <<<'HTML'
<p><strong>Дата обновления: 29.12.2026</strong></p>
<p>Преимущественную силу имеет турецкий текст. Эта русская версия является переводом.</p>
<p>Уведомление подготовлено в соответствии со статьёй 10 Закона Турции № 6698 о защите персональных данных (KVKK) и Коммюнике о порядке исполнения обязанности по информированию.</p>

<h2>1. Оператор данных</h2>
<p>Оператор: <strong>Harot Kozmetik Ltd. Şti.</strong><br>
Адрес: Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya, Турция<br>
Эл. почта: <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a><br>
Телефон: (0242) 321 48 35<br>
Сайт: https://www.harotkozmetik.com.tr</p>
<p>Номер MERSIS, налоговый номер, адрес KEP и сведения VERBIS здесь не указаны, поскольку они не опубликованы на сайте.</p>

<h2>2. Какие данные обрабатываются</h2>
<p>Сайт получает только данные, которые видны в каналах ниже. В открытых формах нет поля загрузки файлов.</p>
<ul>
<li><strong>Форма запроса на контрактное производство</strong> (главная, страница производства и страница запроса): имя, компания, эл. почта, телефон, страна (необязательно), тип продукта, ориентировочное количество, выбор формулы (необязательно), сообщение (необязательно), язык формы, IP-адрес отправителя и факт отметки поля KVKK.</li>
<li><strong>Эл. почта, телефон и WhatsApp:</strong> сведения, которые вы сообщаете при обращении. Переписка WhatsApp на этом сайте не хранится; ссылка открывает WhatsApp.</li>
<li><strong>Cookie и сессия:</strong> только обязательные сессионные cookie и cookie безопасности. См. <a href="/ru/cerez-politikasi">политику cookie</a>.</li>
<li><strong>Журналы сервера и приложения:</strong> хостинг и приложение могут хранить технические записи (IP-адрес, дата и время, запрошенный адрес, сведения о браузере) для безопасности и устранения ошибок. Если письмо по форме не отправляется, в журнал ошибок записывается номер заявки.</li>
</ul>
<p>Специальные категории данных (здоровье, биометрия и т.п.) не запрашиваются. Если вы укажете такие сведения в сообщении, они обрабатываются только для ответа на запрос.</p>

<h2>3. Цели обработки</h2>
<ul>
<li>Приём, рассмотрение и ответ на запросы о контрактном производстве, образцах и цене</li>
<li>Ответы на вопросы по эл. почте, телефону или WhatsApp</li>
<li>Защита формы и предотвращение злоупотреблений</li>
<li>Работа сайта, показ языковой версии и безопасность сессии</li>
<li>Исполнение юридических обязанностей и защита прав при споре</li>
</ul>
<p>Сайт не формирует маркетинговый список и не ведёт рекламу или профилирование.</p>

<h2>4. Правовые основания</h2>
<p>Данные обрабатываются на основаниях статьи 5 Закона № 6698:</p>
<ul>
<li><strong>ст. 5/2-c:</strong> обработка необходима для заключения или исполнения договора и прямо связана с вашим запросом</li>
<li><strong>ст. 5/2-ç:</strong> исполнение юридической обязанности</li>
<li><strong>ст. 5/2-e:</strong> установление, осуществление или защита права</li>
<li><strong>ст. 5/2-f:</strong> законный интерес в ответе на запрос, защите формы и работе сайта при условии, что ваши основные права не нарушаются</li>
</ul>
<p>Отдельная обработка специальных категорий по статье 6 на сайте не ведётся. Флажок в форме фиксирует, что уведомление прочитано. Обязанность информировать отличается от явного согласия.</p>

<h2>5. Получатели и передача</h2>
<p>Данные могут передаваться в пределах цели:</p>
<ul>
<li>уполномоченным сотрудникам Harot Kozmetik Ltd. Şti.</li>
<li>на адрес эл. почты, который компания указала для уведомлений формы. Значение по умолчанию в приложении может быть ящиком компании группы; актуальный получатель задаётся в панели управления.</li>
<li>поставщикам хостинга, отправки почты и технической поддержки</li>
<li>уполномоченным государственным органам, если это требуется законом</li>
</ul>
<p>Сайт не подключает Google Fonts, встроенную карту Google или встроенный плеер YouTube. Шрифты отдаются с этого сайта. Видео производства — файл на этом сайте. Ссылка «Как добраться» открывает Google Карты, ссылка WhatsApp открывает WhatsApp в новой вкладке. Далее действуют условия соответствующего сервиса.</p>
<p><strong>Передача за рубеж (ст. 9):</strong> Сайт сам не отправляет данные посетителя в зарубежную рекламную или аналитическую службу. Статья 9 может применяться, если вы переходите в WhatsApp или Google Карты, если хостинг или почтовый сервис находится за рубежом либо если уведомление формы уходит зарубежному получателю. Актуальные сведения о поставщиках и получателях предоставляются по запросу.</p>

<h2>6. Способ сбора</h2>
<p>Данные собираются автоматически или частично автоматически через форму запроса, эл. почту, телефон, WhatsApp, cookie и журналы сервера.</p>

<h2>7. Срок хранения</h2>
<p>Данные хранятся столько, сколько нужно для цели обработки и в течение сроков исковой давности, затем удаляются, уничтожаются или обезличиваются. На сайте нет автоматического срока удаления заявок: записи могут храниться до удаления в панели или уничтожения компанией. Точные сроки должны быть закреплены во внутренней политике. Записи сессии утрачивают силу после окончания сессии.</p>

<h2>8. Права по статье 11</h2>
<p>Вы можете обратиться к оператору, чтобы:</p>
<ul>
<li>узнать, обрабатываются ли ваши данные</li>
<li>запросить сведения, если обработка велась</li>
<li>узнать цель обработки и соответствие использования этой цели</li>
<li>узнать третьих лиц в Турции или за рубежом, которым данные передавались</li>
<li>потребовать исправления неполных или неточных данных</li>
<li>потребовать удаления или уничтожения на условиях статьи 7</li>
<li>потребовать уведомления третьих лиц об исправлении, удалении или уничтожении</li>
<li>возразить против результата исключительно автоматизированного анализа, если он вам неблагоприятен</li>
<li>требовать возмещения ущерба при незаконной обработке</li>
</ul>

<h2>9. Порядок обращения</h2>
<p>Запросы можно направить в соответствии с Коммюнике о порядке обращения к оператору:</p>
<ul>
<li>письменно по адресу <strong>Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya, Турция</strong>, или</li>
<li>с вашего зарегистрированного адреса эл. почты на <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a></li>
</ul>
<p>В обращении следует указать имя, турецкий идентификационный номер (для иностранных граждан — гражданство, номер паспорта или удостоверения), адрес для уведомлений, эл. почту или телефон, если нужен ответ по этим каналам, предмет запроса и документы, подтверждающие личность.</p>
<p>Обращение рассматривается бесплатно в кратчайший срок и не позднее <strong>тридцати дней</strong>. Если операция требует дополнительных расходов, может взиматься плата по тарифу Совета. При отказе, недостаточном ответе или отсутствии ответа в срок вы можете подать жалобу в Совет по защите персональных данных в течение тридцати дней с даты получения ответа и в любом случае в течение шестидесяти дней с даты обращения.</p>
HTML;
    }

    protected static function cookiesRu(): string
    {
        return <<<'HTML'
<p><strong>Дата обновления: 29.12.2026</strong></p>
<p>Преимущественную силу имеет турецкий текст. Эта русская версия является переводом.</p>
<p>Политика описывает cookie, которые сайт https://www.harotkozmetik.com.tr действительно записывает в браузер. Оператор: <strong>Harot Kozmetik Ltd. Şti.</strong> Контакт: Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya, Турция · <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a>.</p>
<p>Общее уведомление о персональных данных: <a href="/ru/kvkk">уведомление KVKK</a>.</p>

<h2>1. Что такое cookie?</h2>
<p>Cookie — небольшой текстовый файл, который сохраняется в браузере при посещении сайта. На этом сайте cookie не используются для рекламы, измерения или профилирования.</p>

<h2>2. Какие cookie использует сайт</h2>
<p>Проверка открытых страниц рабочего сайта показала только следующие собственные cookie. Язык определяется путём в адресе; отдельного языкового cookie нет.</p>
<div class="table-wrap"><table>
<thead>
<tr><th>Cookie</th><th>Цель</th><th>Тип</th><th>Срок</th></tr>
</thead>
<tbody>
<tr><td><code>harot-kozmetik-session</code></td><td>Поддерживает сессию, защиту формы и сообщения после отправки. Помечен как HttpOnly и Secure.</td><td>Обязательный, собственный, сессия/безопасность</td><td>120 минут бездействия</td></tr>
<tr><td><code>XSRF-TOKEN</code></td><td>Защищает отправку формы от межсайтовой подделки запроса (CSRF). Помечен как Secure.</td><td>Обязательный, собственный, безопасность</td><td>120 минут бездействия</td></tr>
</tbody>
</table></div>
<p>Панель управления (<code>/admin</code>) использует те же cookie сессии и безопасности Laravel. Cookie Google Analytics, рекламного пикселя, встроенной карты или встроенного видео не обнаружены. Ссылки WhatsApp и Google Карт ведут на эти сайты, которые могут устанавливать свои cookie на своих доменах.</p>

<h2>3. Правовое основание и согласие</h2>
<p>Эти два cookie необходимы для работы сайта и форм. Поскольку необязательные cookie не используются, отдельного баннера согласия сейчас нет. Если позже будут добавлены cookie измерения или маркетинга, их нельзя устанавливать без согласия.</p>

<h2>4. Управление cookie в браузере</h2>
<p>В настройках браузера можно удалить или заблокировать cookie либо разрешить их только для отдельных сайтов. Если отключить обязательные cookie, отправка формы и защита сессии могут перестать работать.</p>
<ul>
<li>Chrome: Настройки → Конфиденциальность и безопасность → Сторонние файлы cookie / Настройки сайтов</li>
<li>Firefox: Настройки → Приватность и защита → Куки и данные сайтов</li>
<li>Safari: Настройки → Конфиденциальность → Файлы cookie и данные сайтов</li>
<li>Edge: Настройки → Файлы cookie и разрешения сайтов</li>
</ul>
<p>По вопросам cookie и персональных данных пишите на <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a>.</p>
HTML;
    }

    protected static function kvkkAr(): string
    {
        return <<<'HTML'
<p><strong>آخر تحديث: 29.12.2026</strong></p>
<p>النص التركي هو المعتمد. هذه النسخة العربية ترجمة للتيسير.</p>
<p>أُعد هذا الإشعار وفق المادة 10 من قانون حماية البيانات الشخصية التركي رقم 6698 (KVKK) وبلاغ أصول وإجراءات الوفاء بالتزام الإعلام.</p>

<h2>1. المسؤول عن البيانات</h2>
<p>المسؤول: <strong>Harot Kozmetik Ltd. Şti.</strong><br>
العنوان: Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya، تركيا<br>
البريد: <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a><br>
الهاتف: (0242) 321 48 35<br>
الموقع: https://www.harotkozmetik.com.tr</p>
<p>لا يُذكر هنا رقم MERSIS أو الرقم الضريبي أو عنوان KEP أو بيانات VERBIS لأنها غير منشورة على الموقع.</p>

<h2>2. البيانات التي تُعالَج</h2>
<p>يجمع الموقع فقط البيانات الظاهرة في القنوات أدناه. لا يوجد حقل لرفع الملفات في النماذج العامة.</p>
<ul>
<li><strong>نموذج طلب التصنيع التعاقدي</strong> (الصفحة الرئيسية وصفحة الإنتاج وصفحة الطلب): الاسم الكامل، الشركة، البريد، الهاتف، الدولة (اختياري)، نوع المنتج، الكمية التقديرية، تفضيل التركيبة (اختياري)، الرسالة (اختياري)، لغة النموذج، عنوان IP للمرسل، وحقيقة تعليم خانة KVKK.</li>
<li><strong>البريد والهاتف وواتساب:</strong> بيانات الهوية والتواصل والطلب التي تشاركونها عند المراسلة أو الاتصال. لا تُحفظ محادثات واتساب على هذا الموقع؛ الرابط ينقلكم إلى واتساب.</li>
<li><strong>ملفات تعريف الارتباط والجلسة:</strong> ملفات الجلسة والأمان الضرورية فقط. انظروا <a href="/ar/cerez-politikasi">سياسة ملفات تعريف الارتباط</a>.</li>
<li><strong>سجلات الخادم والتطبيق:</strong> قد يحتفظ الاستضافة والتطبيق بسجلات تقنية مثل عنوان IP والتاريخ والوقت والعنوان المطلوب ومعلومات المتصفح للأمان ومعالجة الأعطال. إذا تعذر إرسال بريد النموذج يُكتب رقم الطلب في سجل الخطأ.</li>
</ul>
<p>لا تُطلب بيانات ذات طبيعة خاصة (الصحة والقياسات الحيوية وما شابه). إذا كتبتم مثل هذه المعلومات في خانة الرسالة فتُعالَج فقط للرد على طلبكم.</p>

<h2>3. أغراض المعالجة</h2>
<ul>
<li>استلام طلبات التصنيع التعاقدي والعينات والأسعار وتقييمها والرد عليها</li>
<li>الرد على الأسئلة عبر البريد أو الهاتف أو واتساب</li>
<li>حماية أمان النموذج ومنع إساءة الاستخدام</li>
<li>تشغيل الموقع وعرض نسخة اللغة وتأمين الجلسة</li>
<li>الوفاء بالالتزامات القانونية وحماية الحقوق عند النزاع</li>
</ul>
<p>لا يُنشئ الموقع قائمة تسويقية ولا يجري إعلاناً أو تنميطاً.</p>

<h2>4. الأسس القانونية</h2>
<p>تُعالَج بياناتكم استناداً إلى الأسس التالية في المادة 5 من القانون رقم 6698:</p>
<ul>
<li><strong>المادة 5/2-c:</strong> أن تكون المعالجة ضرورية لإبرام العقد أو تنفيذه ومرتبطة مباشرة بطلب العرض أو المعلومات</li>
<li><strong>المادة 5/2-ç:</strong> الوفاء بالتزام قانوني</li>
<li><strong>المادة 5/2-e:</strong> إثبات حق أو استعماله أو حمايته</li>
<li><strong>المادة 5/2-f:</strong> المصلحة المشروعة في الرد على طلبكم وتأمين النموذج وتشغيل الموقع، بشرط عدم الإضرار بحقوقكم الأساسية</li>
</ul>
<p>لا يجري الموقع معالجة مستقلة للبيانات ذات الطبيعة الخاصة وفق المادة 6. خانة الموافقة في النموذج تسجّل قراءة الإشعار. التزام الإعلام منفصل عن الموافقة الصريحة.</p>

<h2>5. المتلقون والنقل</h2>
<p>يجوز نقل البيانات في حدود الغرض إلى:</p>
<ul>
<li>الموظفين المخوّلين في Harot Kozmetik Ltd. Şti. الذين يتابعون الطلب</li>
<li>عنوان البريد الذي تحدده المنشأة لإشعارات النموذج. قد يكون الافتراضي في التطبيق صندوق شركة ضمن المجموعة؛ ويُدار المتلقي الفعلي من إعدادات لوحة الإدارة.</li>
<li>مقدّمي الاستضافة وإرسال البريد والصيانة التقنية</li>
<li>الجهات العامة المختصة عندما يفرض القانون ذلك</li>
</ul>
<p>لا يحمّل الموقع خطوط Google ولا خريطة Google مضمّنة ولا مشغّل يوتيوب مضمّناً. تُقدَّم الخطوط من هذا الموقع. فيديو الإنتاج ملف مستضاف على هذا الموقع. رابط «الحصول على الاتجاهات» يفتح خرائط Google، ورابط واتساب يفتح واتساب في تبويب جديد. بعدها تسري شروط ذلك المزوّد.</p>
<p><strong>النقل إلى الخارج (المادة 9):</strong> لا يرسل الموقع بيانات الزائر من تلقاء نفسه إلى خدمة إعلان أو تحليلات في الخارج. قد تنطبق المادة 9 إذا انتقلتم إلى واتساب أو خرائط Google، أو إذا كان مزوّد الاستضافة أو البريد في الخارج، أو إذا أُرسل إشعار النموذج إلى متلقّ في الخارج. تُقدَّم بيانات المزوّد والمتلقي الحالية عند الطلب.</p>

<h2>6. طريقة الجمع</h2>
<p>تُجمع البيانات بوسائل آلية أو شبه آلية عبر نموذج الطلب والبريد والهاتف وواتساب وملفات تعريف الارتباط وسجلات الخادم.</p>

<h2>7. مدة الاحتفاظ</h2>
<p>تُحفظ البيانات للمدة اللازمة للغرض ولمدد التقادم القانونية، ثم تُحذف أو تُتلف أو تُجعل مجهولة الهوية. لا توجد في الموقع مدة حذف تلقائي لسجلات الطلبات؛ وقد تبقى إلى أن تُحذف من لوحة الإدارة أو تتلفها المنشأة. يجب تثبيت المدد الدقيقة في السياسة الداخلية للشركة. تنتهي صلاحية سجلات الجلسة بانتهاء الجلسة.</p>

<h2>8. حقوقكم وفق المادة 11</h2>
<p>يمكنكم مراجعة المسؤول من أجل:</p>
<ul>
<li>معرفة ما إذا كانت بياناتكم تُعالَج</li>
<li>طلب معلومات إذا عولجت</li>
<li>معرفة غرض المعالجة وما إذا كانت تُستخدم وفقه</li>
<li>معرفة الأطراف الثالثة في تركيا أو الخارج التي نُقلت إليها البيانات</li>
<li>طلب تصحيح البيانات الناقصة أو غير الصحيحة</li>
<li>طلب الحذف أو الإتلاف وفق شروط المادة 7</li>
<li>طلب إبلاغ الأطراف الثالثة بالتصحيح أو الحذف أو الإتلاف</li>
<li>الاعتراض على نتيجة تحليل آلي حصري تكون في غير صالحكم</li>
<li>طلب التعويض إذا لحقكم ضرر بسبب معالجة مخالفة للقانون</li>
</ul>

<h2>9. طريقة التقديم</h2>
<p>يمكن تقديم الطلبات وفق بلاغ أصول وإجراءات مراجعة المسؤول عن البيانات:</p>
<ul>
<li>كتابياً إلى <strong>Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya، تركيا</strong>، أو</li>
<li>من بريدكم المسجّل إلى <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a></li>
</ul>
<p>يجب أن يتضمن الطلب الاسم الكامل، ورقم الهوية التركية (أو الجنسية ورقم جواز السفر أو الهوية لغير المواطنين الأتراك)، وعنواناً للتبليغ، والبريد أو الهاتف إن رغبتم بالرد عبرهما، وموضوع الطلب، ومستندات تثبت الهوية.</p>
<p>يُبت في الطلب مجاناً في أقرب وقت وخلال <strong>ثلاثين يوماً</strong> على الأكثر. إذا تطلب الإجراء تكلفة إضافية جاز تحصيل الرسم وفق تعرفة المجلس. إذا رُفض الطلب أو كان الرد غير كافٍ أو لم يُرد في المدة، يمكنكم الشكوى إلى مجلس حماية البيانات الشخصية خلال ثلاثين يوماً من العلم بالرد وفي جميع الأحوال خلال ستين يوماً من تاريخ الطلب.</p>
HTML;
    }

    protected static function cookiesAr(): string
    {
        return <<<'HTML'
<p><strong>آخر تحديث: 29.12.2026</strong></p>
<p>النص التركي هو المعتمد. هذه النسخة العربية ترجمة للتيسير.</p>
<p>توضح هذه السياسة ملفات تعريف الارتباط التي يضعها موقع https://www.harotkozmetik.com.tr فعلياً في المتصفح. المسؤول: <strong>Harot Kozmetik Ltd. Şti.</strong> التواصل: Topçular, Aspendos Blv. No:157, 07300 Muratpaşa / Antalya، تركيا · <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a>.</p>
<p>للإشعار العام بشأن البيانات الشخصية انظروا <a href="/ar/kvkk">إشعار KVKK</a>.</p>

<h2>1. ما ملف تعريف الارتباط؟</h2>
<p>ملف تعريف الارتباط ملف نصي صغير يُحفظ في المتصفح عند زيارة الموقع. لا يستخدم هذا الموقع هذه الملفات للإعلان أو القياس أو التنميط.</p>

<h2>2. الملفات التي يستخدمها الموقع</h2>
<p>أظهر فحص الصفحات العامة للموقع الحي الملفات التالية فقط من الطرف الأول. تُحدَّد اللغة من مسار العنوان؛ ولا يوجد ملف لغة مستقل.</p>
<div class="table-wrap"><table>
<thead>
<tr><th>الملف</th><th>الغرض</th><th>النوع</th><th>المدة</th></tr>
</thead>
<tbody>
<tr><td><code>harot-kozmetik-session</code></td><td>يحافظ على الجلسة وأمان النموذج ورسائل ما بعد الإرسال. معلَّم HttpOnly وSecure.</td><td>ضروري، طرف أول، جلسة/أمان</td><td>120 دقيقة عند عدم النشاط</td></tr>
<tr><td><code>XSRF-TOKEN</code></td><td>يحمي إرسال النموذج من تزوير الطلب عبر المواقع (CSRF). معلَّم Secure.</td><td>ضروري، طرف أول، أمان</td><td>120 دقيقة عند عدم النشاط</td></tr>
</tbody>
</table></div>
<p>تستخدم لوحة الإدارة (<code>/admin</code>) ملفات جلسة وأمان Laravel نفسها. لم يُعثر على ملفات Google Analytics أو بكسل إعلاني أو خريطة مضمّنة أو فيديو مضمّن. روابط واتساب وخرائط Google تنقلكم إلى تلك المواقع، وقد تضع ملفاتها على نطاقاتها.</p>

<h2>3. الأساس القانوني والموافقة</h2>
<p>هذان الملفان ضروريان لعمل الموقع والنماذج. ولعدم استخدام ملفات غير ضرورية لا توجد حالياً لافتة موافقة مستقلة. إذا أُضيفت لاحقاً ملفات قياس أو تسويق فيجب ألا تُوضع دون موافقة.</p>

<h2>4. إدارة الملفات من المتصفح</h2>
<p>يمكنكم حذف الملفات أو حظرها أو السماح بها لمواقع محددة من إعدادات المتصفح. إذا عطّلتم الملفات الضرورية فقد يتوقف إرسال النموذج وأمان الجلسة.</p>
<ul>
<li>Chrome: الإعدادات ← الخصوصية والأمان ← ملفات تعريف الارتباط للجهات الخارجية / إعدادات الموقع</li>
<li>Firefox: الإعدادات ← الخصوصية والأمان ← ملفات تعريف الارتباط وبيانات المواقع</li>
<li>Safari: الإعدادات ← الخصوصية ← ملفات تعريف الارتباط وبيانات المواقع</li>
<li>Edge: الإعدادات ← ملفات تعريف الارتباط وأذونات المواقع</li>
</ul>
<p>للاستفسار عن الملفات أو البيانات الشخصية راسلوا <a href="mailto:info@harotkozmetik.com">info@harotkozmetik.com</a>.</p>
HTML;
    }
}
