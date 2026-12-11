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
        foreach (['/', '/fason-uretim', '/urun-gruplari', '/urun-gruplari/cilt-bakim', '/kalite-ve-belgeler', '/kurumsal', '/iletisim', '/teklif-al', '/cerez-politikasi',
            '/en', '/en/contract-manufacturing', '/en/product-groups', '/en/product-groups/sabunlar', '/en/quality-and-certificates', '/en/about-us', '/en/contact', '/en/get-a-quote'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/en')->assertSee('lang="en"', false)->assertSee('hreflang="tr"', false);
        $this->get('/sitemap.xml')->assertOk()->assertSee('/en/product-groups/cilt-bakim');
    }

    public function test_inactive_and_unknown_pages_are_404(): void
    {
        $this->get('/kvkk')->assertNotFound();          // taslak, yayında değil
        $this->get('/kurumsal-olmayan')->assertNotFound();
        $this->get('/ar')->assertNotFound();             // AR henüz yayında değil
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
