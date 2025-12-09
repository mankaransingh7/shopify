import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import vuetify from 'vite-plugin-vuetify';

export default defineConfig({
    plugins: [
        vue(),              // MUST come first
        vuetify({ autoImport: true }), // Vuetify plugin AFTER Vue
        laravel({
            input: ['resources/js/app.js'],
            refresh: true,
        }),
    ],

    resolve: {
        alias: {
            vue: 'vue/dist/vue.esm-bundler.js',
        },
    },

    server: {
        hmr: {
            host: 'localhost',
        },
    },
});
