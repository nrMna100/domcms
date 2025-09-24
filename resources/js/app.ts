import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { createYmapsOptions, initYmaps, YandexMap } from "vue-yandex-maps";

createInertiaApp({
    title: (title) => `${title}`,
    progress: {
        delay: 250,
        color: "#052d2a",
        includeCSS: true,
        showSpinner: false,
    },
    // @ts-ignore
    resolve: (name) => {
        const pages = import.meta.glob("./pages/**/*.vue", { eager: true });
        return pages[`./pages/${name}.vue`];
    },
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });

        app.use(plugin);
        /*
        const options = createYmapsOptions({
            apikey: '37901a0e-08f3-4332-a27b-52d0f06ef034',
            lang: 'ru_RU',
            version: 'v3'
        })
        initYmaps(options)
        app.component('YandexMap', YandexMap)
        */
        app.mount(el);
    },
}).then(() => {});
