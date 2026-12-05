import {usePage} from "@inertiajs/vue3";

export function useTranslations() {
    const page = usePage();

    function t(key: string, replacements: Record<string, string | number> = {}): string {
        let translation = page.props.translations[key] ?? key;

        for (const [name, value] of Object.entries(replacements)) {
            translation = translation.replaceAll(`:${name}`, String(value));
        }

        return translation;
    }

    return { t };
}
