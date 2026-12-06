<?php

namespace Database\Factories\Concerns;

use App\Enums\Locale;
use Faker\Generator;

trait FakeTranslations
{


    /**
     * Build a translatable value with locale-specific fake text for every game locale.
     *
     * @param callable(Generator): string $fake
     * @return array<string, string>
     */
    protected function fakeTranslations(callable $fake): array
    {
        $translations = [];

        foreach (Locale::cases() as $locale) {
            $translations[$locale->value] = $fake(fake(match ($locale) {
                Locale::En => 'en_US',
                Locale::Ro => 'ro_RO',
                Locale::Ru => 'ru_RU',
            })) ;
        }

        return $translations;
    }
}
