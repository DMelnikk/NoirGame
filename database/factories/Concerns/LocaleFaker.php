<?php

namespace Database\Factories\Concerns;

use App\Enums\Locale;
use Faker\Factory;
use Faker\Generator;

/**
 * Keeps one Faker generator per locale for the whole process.
 *
 * realText() builds a word index of the locale's base text (about 20 MB for the
 * three game locales) and caches it on the generator. fake() makes a new
 * generator in every test's container, and the old ones are only freed by the
 * cycle collector, which rarely runs, so the indexes piled up until a test run
 * hit the memory limit. Sharing the generators builds each index once.
 *
 * This is a class and not a static property of FakeTranslations because each
 * class that uses a trait gets its own copy of the trait's static properties.
 *
 * @internal
 */
final class LocaleFaker
{
    /** @var array<string, Generator> */
    private static array $generators = [];

    public static function for(Locale $locale): Generator
    {
        return self::$generators[$locale->value] ??= Factory::create(match ($locale) {
            Locale::En => 'en_US',
            Locale::Ro => 'ro_RO',
            Locale::Ru => 'ru_RU',
        });
    }
}
