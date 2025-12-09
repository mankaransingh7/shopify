import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
    base: 'https://jacinto-nonobstetrical-elementarily.ngrok-free.dev', // 🔥 REQUIRED FOR HTTPS BUILD

    plugins: [
        laravel({
            input: ['resources/js/app.js'],
            refresh: true,
        }),
        vue(),
    ],

    resolve: {
        alias: {
            vue: 'vue/dist/vue.esm-bundler.js',
        }
    },

    server: {
        host: true,
        port: 5173,
        hmr: {
            host: 'localhost', // keep localhost for dev
        },
    },
})
