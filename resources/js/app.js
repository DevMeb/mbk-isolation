// Polices auto-hébergées (Fontsource, servies par Vite) : aucune requête vers Google
import '@fontsource/barlow/400.css';
import '@fontsource/barlow/500.css';
import '@fontsource/barlow/600.css';
import '@fontsource/barlow-semi-condensed/700-italic.css';
import '@fontsource/barlow-semi-condensed/800-italic.css';
import { createSSRApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

createInertiaApp({
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        // createSSRApp : reprend le HTML rendu par le serveur (ssr.js) au lieu de le reconstruire ;
        // sans HTML pré-rendu (service SSR absent), monte la page normalement.
        createSSRApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
});
