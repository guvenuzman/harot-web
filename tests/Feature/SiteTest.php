<?php

namespace Tests\Feature;

use App\Filament\Pages\SiteSettings;
use App\Mail\SubmissionAutoReply;
use App\Mail\SubmissionReceived;
use App\Models\Setting;
use App\Models\Submission;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_public_pages_render_in_both_languages(): void
    {
        foreach (['/', '/fason-uretim', '/urun-gruplari', '/urun-gruplari/cilt-bakim', '/kalite-ve-belgeler', '/kurumsal', '/iletisim', '/teklif-al', '/kvkk', '/cerez-politikasi',
            '/en', '/en/contract-manufacturing', '/en/product-groups', '/en/product-groups/sabunlar', '/en/quality-and-certificates', '/en/about-us', '/en/contact', '/en/get-a-quote', '/en/kvkk', '/en/cerez-politikasi',
            '/ru', '/ru/contract-manufacturing', '/ru/product-groups', '/ru/product-groups/cilt-bakim', '/ru/quality-and-certificates', '/ru/about-us', '/ru/contact', '/ru/get-a-quote', '/ru/kvkk', '/ru/cerez-politikasi',
            '/ar', '/ar/contract-manufacturing', '/ar/product-groups', '/ar/product-groups/sabunlar', '/ar/quality-and-certificates', '/ar/about-us', '/ar/contact', '/ar/get-a-quote', '/ar/kvkk', '/ar/cerez-politikasi'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/en')->assertSee('lang="en"', false)->assertSee('hreflang="tr"', false)->assertSee('hreflang="ru"', false)->assertSee('hreflang="ar"', false);
        $this->get('/ru')->assertSee('lang="ru"', false)->assertSee('dir="ltr"', false)->assertSee('Контрактное производство');
        $this->get('/ar')->assertSee('lang="ar"', false)->assertSee('dir="rtl"', false)->assertSee('التصنيع التعاقدي');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/en/product-groups/cilt-bakim')->assertSee('/ru/product-groups/cilt-bakim')->assertSee('/ar/product-groups/cilt-bakim');
    }

    public function test_social_links_appear_in_all_locales(): void
    {
        $instagram = 'https://www.instagram.com/haremskozmetik/';
        $facebook = 'https://www.facebook.com/harotkozmetik';

        foreach (['/' => 'Instagram', '/en' => 'Instagram', '/ru' => 'Instagram', '/ar' => 'إنستغرام'] as $url => $instagramLabel) {
            $this->get($url)
                ->assertOk()
                ->assertSee($instagram, false)
                ->assertSee($facebook, false)
                ->assertSee('aria-label="'.$instagramLabel.'"', false)
                ->assertSee('rel="noopener"', false)
                ->assertSee('"sameAs":["'.$instagram.'","'.$facebook.'"]', false);
        }

        $this->get('/ar')->assertSee('dir="rtl"', false)->assertSee('aria-label="فيسبوك"', false);
    }

    public function test_admin_content_falls_back_to_english_for_ru_and_ar(): void
    {
        $this->get('/ru/product-groups/cilt-bakim')->assertSee('Skin Care')->assertDontSee('Cilt Bakım');
        $this->get('/ar/product-groups/cilt-bakim')->assertSee('Skin Care')->assertDontSee('Cilt Bakım');
    }

    public function test_inactive_and_unknown_pages_are_404(): void
    {
        $this->get('/kurumsal-olmayan')->assertNotFound();
        $this->get('/de')->assertNotFound();
    }

    public function test_legal_pages_and_form_links(): void
    {
        $this->get('/kvkk')
            ->assertOk()
            ->assertSee('Harot Kozmetik Ltd. Şti.')
            ->assertSee('Topçular, Aspendos Blv. No:157')
            ->assertSee('07300 Muratpaşa / Antalya')
            ->assertSee('info@harotkozmetik.com')
            ->assertSee('Son güncelleme: 29.12.2026')
            ->assertSee('6698')
            ->assertDontSee('[Taslak');

        $this->get('/cerez-politikasi')
            ->assertOk()
            ->assertSee('harot-kozmetik-session')
            ->assertSee('XSRF-TOKEN')
            ->assertSee('Son güncelleme: 29.12.2026');

        $this->get('/en/kvkk')->assertSee('The Turkish text of this notice is authoritative.');
        $this->get('/ar/cerez-politikasi')->assertSee('harot-kozmetik-session');

        $this->get('/teklif-al')->assertSee('/kvkk', false)->assertSee('/cerez-politikasi', false);
        $this->get('/iletisim')->assertSee('/kvkk', false)->assertSee('/cerez-politikasi', false);
        $this->get('/')->assertSee('/kvkk', false)->assertSee('/cerez-politikasi', false);
    }

    public function test_quote_form_saves_and_mails(): void
    {
        Mail::fake();
        $this->from('/teklif-al')->post('/teklif-al', [
            'name' => 'Ayşe Yılmaz', 'company' => 'Deneme Ltd', 'email' => 'ayse@example.com', 'phone' => '05550000000',
            'product_type' => 'cilt-bakim', 'quantity' => '1000-5000', 'kvkk' => '1',
        ])->assertRedirect();

        $s = Submission::sole();
        $this->assertSame('quote', $s->type);
        $this->assertSame('cilt-bakim', $s->data['product_type']);
        Mail::assertSent(SubmissionReceived::class, fn ($m) => $m->hasTo('info@haremskozmetik.com'));
        Mail::assertSent(SubmissionAutoReply::class, fn ($m) => $m->hasTo('ayse@example.com'));
    }

    public function test_quote_form_requires_consent_and_blocks_bots(): void
    {
        $this->from('/teklif-al')->post('/teklif-al', ['name' => 'x'])->assertSessionHasErrors(['company', 'email', 'kvkk']);
        $this->from('/teklif-al')->post('/teklif-al', ['website' => 'spam', 'name' => 'bot'])->assertRedirect();
        $this->assertSame(0, Submission::count());
    }

    public function test_admin_settings_save(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/admin')->assertOk();
        $this->get('/admin/site-settings')->assertOk();
        $this->get('/admin/submissions')->assertOk();
        $this->get('/admin/certificates')->assertOk();

        Livewire::test(SiteSettings::class)
            ->set('data.contact.phone', '(0242) 000 00 00')
            ->set('data.home.title.tr', 'Yeni başlık')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('(0242) 000 00 00', Setting::get('contact.phone'));
        $this->get('/')->assertSee('Yeni başlık');
        $this->get('/en')->assertDontSee('Yeni başlık');
    }

    public function test_harems_only_sections_are_hidden_on_harot(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/admin/sales-channels')->assertForbidden();
    }
}
