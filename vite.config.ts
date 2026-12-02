import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
  // Mantiene la misma ruta base que usaban los módulos PHP (/tienda-emi).
  // Si despliegas en la raíz, cambia este valor por '/'.
  base: '/tienda-emi/',
  plugins: [react()],
  server: {
    port: 5173,
  },
})
