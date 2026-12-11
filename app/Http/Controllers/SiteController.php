<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\ClientReference;
use App\Models\Country;
use App\Models\Fair;
use App\Models\Faq;
use App\Models\Page;
use App\Models\ProductGroup;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

class SiteController extends Controller
{
    /** Sabit sayfaların düzenlenebilir metinleri bu kısa adlarla Sayfalar bölümünde durur. */
    public const FIXED_PAGES = ['kurumsal', 'fason-uretim', 'uretim-tesisi'];

    public function home()
    {
        return view('site.home', [
            'groups' => ProductGroup::visible()->get(),
            'certificates' => Certificate::visible()->get(),
            'faqs' => Faq::visible()->limit(5)->get(),
            'countries' => Country::visible()->get(),
            'fair' => Fair::visible()->first(),
        ]);
    }

    public function production()
    {
        return view('site.production', [
            'page' => Page::bySlug('fason-uretim'),
            'groups' => ProductGroup::visible()->get(),
            'faqs' => Faq::visible()->get(),
        ]);
    }

    public function groups()
    {
        return view('site.groups', ['groups' => ProductGroup::visible()->get()]);
    }

    public function group(ProductGroup $group)
    {
        abort_unless($group->is_active, 404);

        return view('site.group', [
            'group' => $group,
            'others' => ProductGroup::visible()->whereKeyNot($group->getKey())->get(),
        ]);
    }

    public function quality()
    {
        return view('site.quality', ['certificates' => Certificate::visible()->get()]);
    }

    public function about()
    {
        return view('site.about', [
            'page' => Page::bySlug('kurumsal'),
            'facility' => Page::bySlug('uretim-tesisi'),
            'countries' => Country::visible()->get(),
            'fairs' => Fair::visible()->get(),
            'references' => ClientReference::visible()->get(),
        ]);
    }

    public function contact()
    {
        return view('site.contact');
    }

    public function quote()
    {
        return view('site.quote', ['groups' => ProductGroup::visible()->get()]);
    }

    public function page(string $slug)
    {
        abort_if(in_array($slug, self::FIXED_PAGES, true), 404);
        $page = Page::bySlug($slug) ?? abort(404);

        return view('site.page', ['page' => $page]);
    }

    public function sitemap(): Response
    {
        $urls = [];
        $static = ['home', 'production', 'groups', 'quality', 'about', 'contact', 'quote'];
        foreach (config('site.enabled_locales') as $loc) {
            foreach ($static as $name) {
                $urls[] = route("$loc.$name");
            }
            foreach (ProductGroup::visible()->get() as $g) {
                $urls[] = route("$loc.group", $g);
            }
            foreach (Page::where('is_active', true)->whereNotIn('slug', self::FIXED_PAGES)->get() as $p) {
                $urls[] = route("$loc.page", $p->slug);
            }
        }

        return response()->view('site.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
