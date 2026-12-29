<?php

use App\Support\LegalPages;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (LegalPages::records() as $page) {
            $payload = [
                'title' => json_encode($page['title'], JSON_UNESCAPED_UNICODE),
                'excerpt' => json_encode($page['excerpt'], JSON_UNESCAPED_UNICODE),
                'body' => json_encode($page['body'], JSON_UNESCAPED_UNICODE),
                'seo_title' => json_encode($page['seo_title'], JSON_UNESCAPED_UNICODE),
                'seo_description' => json_encode($page['seo_description'], JSON_UNESCAPED_UNICODE),
                'is_active' => true,
                'sort' => $page['sort'],
                'updated_at' => now(),
            ];

            $existing = DB::table('pages')->where('slug', $page['slug'])->first();
            if ($existing) {
                DB::table('pages')->where('slug', $page['slug'])->update($payload);
            } else {
                DB::table('pages')->insert($payload + [
                    'slug' => $page['slug'],
                    'created_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // İçerik güncellemesi geri alınmaz; önceki taslak metinler hukuki olarak kullanılmamalıdır.
    }
};
