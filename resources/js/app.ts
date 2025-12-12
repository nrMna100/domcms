import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { createPinia } from 'pinia'
createInertiaApp({
    title: (title) => `${title}`,
    progress: {
        delay: 250,
        color: '#052d2a',
        includeCSS: true,
        showSpinner: false,
    },
    resolve: (name) => {
        // @ts-ignore
        const pages = import.meta.glob('./pages/**/*.vue', { eager: true });
        return pages[`./pages/${name}.vue`];
    },
    setup({ el, App, props, plugin }) {
        el.removeAttribute('data-page');
        const app = createApp({ render: () => h(App, props) });
        const pinia = createPinia()

        app.use(plugin);
        app.use(pinia);
        app.mount(el);
    },
}).then(() => {});
