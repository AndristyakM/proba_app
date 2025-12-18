import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, DefineComponent, h, watch } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import { Toaster, toast } from 'sonner';
import AppLayout from './Layouts/AppLayout.vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        const app = createApp({ 
            render: () => h(AppLayout, {}, { default: () => h(App, props) })
        })
            .use(plugin)
            .use(ZiggyVue);

        const appInstance = app.mount(el);

        watch(
            () => props.initialPage.props.flash as any,
            (flash) => {
                if (flash?.success) {
                    toast.success(flash.success);
                }
                if (flash?.error) {
                    toast.error(flash.error);
                }
            },
            { immediate: true, deep: true }
        );
    },
    progress: {
        color: '#4B5563',
    },
});
