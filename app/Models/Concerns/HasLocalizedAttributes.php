<?php

namespace App\Models\Concerns;

trait HasLocalizedAttributes
{
    public function localized(string $attribute, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        if ($locale !== config('app.fallback_locale', 'en')) {
            $localizedAttribute = $attribute.'_'.$locale;

            if (array_key_exists($localizedAttribute, $this->attributes)) {
                $value = $this->getAttribute($localizedAttribute);

                if (is_string($value)) {
                    $value = trim($value);
                }

                if (! blank($value)) {
                    return $value;
                }
            }
        }

        return $this->getAttribute($attribute);
    }
}