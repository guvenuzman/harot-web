<?php

use App\Http\Controllers\FormController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

// Her yayındaki dil için aynı rotalar: tr kökte, diğerleri /en, /ar, /ru önekiyle.
foreach (config('site.enabled_locales') as $loc) {
    Route::middleware(SetLocale::class.':'.$loc)
        ->prefix($loc === config('site.default_locale') ? '' : $loc)
        ->name($loc.'.')
        ->group(function () use ($loc) {
            Route::get('/', [SiteController::class, 'home'])->name('home');
            Route::get(lslug('production', $loc), [SiteController::class, 'production'])->name('production');
            Route::get(lslug('groups', $loc), [SiteController::class, 'groups'])->name('groups');
            Route::get(lslug('groups', $loc).'/{group:slug}', [SiteController::class, 'group'])->name('group');
            Route::get(lslug('quality', $loc), [SiteController::class, 'quality'])->name('quality');
            Route::get(lslug('about', $loc), [SiteController::class, 'about'])->name('about');
            Route::get(lslug('contact', $loc), [SiteController::class, 'contact'])->name('contact');
            Route::get(lslug('quote', $loc), [SiteController::class, 'quote'])->name('quote');
            Route::post(lslug('quote', $loc), [FormController::class, 'quote'])
                ->middleware('throttle:5,10')->name('quote.store');
            // Panelden eklenen serbest sayfalar (KVKK, çerez politikası vb.) en sonda.
            Route::get('{slug}', [SiteController::class, 'page'])
                ->where('slug', '(?!(?:en|ar|ru|admin|livewire|filament|up|uploads|css|js|fonts|img)$)[a-z0-9-]+')
                ->name('page');
        });
}

Route::get('sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
