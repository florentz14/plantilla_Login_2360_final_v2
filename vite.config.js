import { defineConfig } from 'vite';
import { resolve } from 'node:path';

export default defineConfig({
  // No copiar toda la carpeta public/
  publicDir: false,

  build: {
    outDir: 'public',
    emptyOutDir: false,
    manifest: true,
    rollupOptions: {
      input: {
        axios: resolve(__dirname, 'src/assets/js/axios-init.js'),
        dateFns: resolve(__dirname, 'src/assets/js/date-fns-init.js'),
        i18n: resolve(__dirname, 'src/assets/js/i18n.js'),
        sweetalert: resolve(__dirname, 'src/assets/js/sweetalert2-init.js'),
        aos: resolve(__dirname, 'src/assets/js/aos-init.js'),
        alpine: resolve(__dirname, 'src/assets/js/alpine-init.js'),
        firenzeiSelect: resolve(__dirname, 'src/assets/js/firenzei-select-init.js'),
        searchBox: resolve(__dirname, 'src/assets/js/search-box-init.js'),
      },
      output: {
        entryFileNames: 'assets/js/[name].js',
        chunkFileNames: 'assets/js/[name].[hash].js',
        format: 'es',
        assetFileNames: (assetInfo) => {
          const info = assetInfo.name.split('.');
          const ext = info[info.length - 1];
          if (/\b(?:png|jpe?g|svg|gif|webp|avif|ico)\b/i.test(assetInfo.name)) {
            return `assets/img/[name][extname]`;
          }
          if (/\b(?:woff|woff2|eot|ttf|otf)\b/i.test(assetInfo.name)) {
            return `assets/fonts/[name][extname]`;
          }
          if (ext === 'css') {
            return 'assets/css/[name][extname]';
          }
          return 'assets/[name][extname]';
        },
      },
    },
  },
  css: {
    devSourcemap: true,
  },
  server: {
    watch: {
      usePolling: true,
    },
  },
});
