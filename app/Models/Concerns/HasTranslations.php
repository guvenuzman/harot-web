<?php

namespace App\Models\Concerns;

/**
 * JSON sütunlarda {"tr": "...", "en": "...", "ar": "...", "ru": "..."} şeklinde çok dilli içerik.
 * $translatable dizisindeki alanlar array olarak cast edilir.
 * Okurken: geçerli dil, yoksa (AR/RU için) İngilizce, yoksa varsayılan dil (TR).
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        foreach ($this->translatable ?? [] as $field) {
            $this->mergeCasts([$field => 'array']);
        }
    }

    public function t(string $field, ?string $locale = null): ?string
    {
        $values = $this->getAttribute($field) ?? [];

        return localized_value($values, $locale);
    }
}
