<?php

namespace App\Enums;

enum Locale: string
{
    case En = 'en';
    case Ro = 'ro';
    case Ru = 'ru';

    public function label(): string
    {
        return match ($this) {
            self::En => 'English',
            self::Ro => 'Română',
            self::Ru => 'Русский',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return list<array{value: string, label: string}
     */
    public static function options(): array
    {
        return array_map(
            fn (self $locale): array => ['value' => $locale->value, 'label' => $locale->label()],
            self::cases(),
        );
    }
}
