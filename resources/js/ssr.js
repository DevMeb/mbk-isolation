// Rendu côté serveur (SSR) : le HTML de chaque page est produit par Node avant d'être envoyé,
// pour les robots qui n'exécutent pas le JavaScript (Bing, réseaux sociaux, IA). Le navigateur
// reprend ensuite ce HTML (hydratation, voir app.js). Si ce service ne répond pas, Laravel
// renvoie la page sans HTML pré-rendu et le navigateur la construit seul, comme avant.
// En production : service `ssr` de docker-compose.prod.yml (`node bootstrap/ssr/ssr.js`).
// Pas de polices ici : les feuilles de style ne concernent que le navigateur (app.js).
import { createSSRApp, h } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { createInertiaApp } from '@inertiajs/vue3';
import createServer from '@inertiajs/vue3/server';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

createServer((page) =>
    createInertiaApp({
        page,
        render: renderToString,
        resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
        setup({ App, props, plugin }) {
            return createSSRApp({ render: () => h(App, props) }).use(plugin);
        },
    }),
);
