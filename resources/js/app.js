import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import ru from './ru.json';
import {Menu} from "@/Scripts/Menu.js";
import ToastService from 'primevue/toastservice';
import Tooltip from 'primevue/tooltip';
import KeyFilter from "primevue/keyfilter";
import InertiaTitle from 'inertia-title/vue3';
import ConfirmationService from 'primevue/confirmationservice';
import { CkeditorPlugin } from '@ckeditor/ckeditor5-vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .use(PrimeVue, {
                theme: 'none',
                locale: ru.ru,
            })
            .use(ToastService)
            .use(ConfirmationService)
            .use(InertiaTitle)
            .use(CkeditorPlugin)
            .directive('tooltip', Tooltip)
            .directive('keyfilter', KeyFilter)
            .mount(el);
    },
    progress: {
        color: '#DE3452',
    },
});
