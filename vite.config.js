import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import fs from 'fs';
import dotenv from 'dotenv';

// Загружаем переменные окружения
dotenv.config();

// Получаем переменные окружения
const isHttps = process.env.VITE_HTTPS === 'true';
const sslKey = process.env.VITE_SSL_KEY;
const sslCert = process.env.VITE_SSL_CERT;

console.log('VITE_HTTPS:', process.env.VITE_HTTPS);
console.log('VITE_SSL_KEY:', process.env.VITE_SSL_KEY);
console.log('VITE_SSL_CERT:', process.env.VITE_SSL_CERT);

if (isHttps && (!sslKey || !sslCert)) {
    throw new Error('SSL key and certificate must be defined in the environment variables.');
}

export default defineConfig({
    server: {
        ...(isHttps && {
            https: {
                key: fs.readFileSync(sslKey),
                cert: fs.readFileSync(sslCert),
            },
        }),
        host: '146.103.98.2',
        port: 3001,
        // РАЗРЕШАЕМ ВСЕ ВНЕШНИЕ ХОСТЫ ДЛЯ ТУННЕЛЕЙ
        allowedHosts: [
            // Все поддомены serveo.net
            '.serveo.net',
            // Все поддомены localhost.run
            '.localhost.run',
            // Все поддомены ngrok
            '.ngrok.io',
            '.ngrok-free.app',
            // Все поддомены localtunnel
            '.loca.lt',
            '.localtunnel.me',
            // Локальные хосты
            'localhost',
            '127.0.0.1',
            '192.168.0.50',
            // Любой хост (альтернативный вариант)
            // true
        ],
        // Дополнительные настройки для туннелей
        cors: true,
        strictPort: true,
    },
    plugins: [
        laravel({
            input: 'resources/js/app.js',
            refresh: [
                {
                    paths: ['resources/views/**', 'resources/js/**', 'resources/css/**'],
                },
            ],
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    // Дополнительные настройки сборки
    build: {
        rollupOptions: {
            external: [],
        },
    },
});