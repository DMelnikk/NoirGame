import {createInertiaApp} from "@inertiajs/vue3";
import GameLayout from "@/layouts/GameLayout.vue";

createInertiaApp({
   title: (title) => (title ? `${title} - NoirGame` : 'Noir'),
    layout: () => GameLayout,
});
