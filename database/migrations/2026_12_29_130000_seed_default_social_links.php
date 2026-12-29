<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $defaults = [
            'instagram' => 'https://www.instagram.com/haremskozmetik/',
            'facebook' => 'https://www.facebook.com/harotkozmetik',
        ];

        $row = DB::table('settings')->where('key', 'social')->first();
        $current = $row ? (json_decode((string) $row->value, true) ?: []) : [];

        foreach ($defaults as $network => $url) {
            if (! filled($current[$network] ?? null)) {
                $current[$network] = $url;
            }
        }

        $payload = [
            'value' => json_encode($current, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        if ($row) {
            DB::table('settings')->where('key', 'social')->update($payload);
        } else {
            DB::table('settings')->insert($payload + [
                'key' => 'social',
                'created_at' => now(),
            ]);
        }

        Cache::forget('site-settings');
    }

    public function down(): void
    {
        // Varsayılan sosyal bağlantılar geri alınmaz.
    }
};
