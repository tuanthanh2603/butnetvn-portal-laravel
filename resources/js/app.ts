import { createInertiaApp } from '@inertiajs/vue3';
import type { Component, DefineComponent } from 'vue';
import AdminLayout from './layouts/AdminLayout.vue';
import DefaultLayout from './layouts/DefaultLayout.vue';
import UserLayout from './layouts/UserLayout.vue';

const pages = import.meta.glob('./pages/**/*.vue');

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    resolve: async (name) => {
        const loadPage = pages[`./pages/${name}.vue`];

        if (!loadPage) {
            throw new Error(`Không tìm thấy trang Inertia: ${name}`);
        }

        const page = (await loadPage()) as {
            default: DefineComponent & { layout?: Component };
        };

        if (!page.default.layout) {
            page.default.layout = name.startsWith('Admin/')
                ? AdminLayout
                : name.startsWith('User/')
                  ? UserLayout
                  : DefaultLayout;
        }

        return page;
    },
    title: (title) => (title ? `${title} - ${appName}` : appName),
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#4B5563',
    },
});
