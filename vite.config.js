import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
  plugins: [tailwindcss()],
  base: '',
  build: {
    outDir: 'assets',
    emptyOutDir: false,
    rollupOptions: {
      input: { tailwind: 'assets/css/app.css' },
      output: {
        assetFileNames: 'css/[name][extname]'
      }
    }
  }
})
