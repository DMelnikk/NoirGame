import '@inertiajs/core';

export type Locale = 'en' | 'ro' | 'ru';

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            appName: string;
            locale: Locale;
            locales: { value: Locale; label: string }[];
            translations: Record<string, string>;
        };
    }
}
