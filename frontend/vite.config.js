import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

export default defineConfig({
    plugins: [vue()],
    build: {
        outDir: path.resolve(__dirname, '../assets/vue-app'),
        emptyOutDir: true,
        rollupOptions: {
            input: path.resolve(__dirname, 'src/main.js'),
            output: {
                format: 'iife',
                name: 'CallbackFormApp',
                entryFileNames: 'callback-form.js',
                assetFileNames: 'callback-form.[ext]'
            }
        }
    }
});