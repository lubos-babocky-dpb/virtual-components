import { defineConfig } from 'vite';

export default defineConfig({
    build: {
        lib: {
            entry: 'resources/js/index.js',
            formats: ['es'],
            fileName: 'bundle'
        },
        rollupOptions: {
            external: ['alpinejs']
        }
    },
    server: {
        cors: true
    }
});