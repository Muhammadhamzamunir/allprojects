import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// https://vitejs.dev/config/
export default defineConfig({
    plugins: [vue()],
    // base: './',
    // root: 'vue',
    // build: {
    //     outDir: '../../public/build',
    //     emptyOutDir: true,
    //     manifest: true,
    //     rollupOptions: {
    //         output: {
    //             entryFileNames: `assets/main.js`,
    //             chunkFileNames: 'assets/[name]-[hash].js',
    //             assetFileNames: 'assets/[name].[ext]'
    //         },
    //         input: 'src/main.js'
    //     }
    // }
});
