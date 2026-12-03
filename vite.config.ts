import { defineConfig, loadEnv } from 'vite'
import react from '@vitejs/plugin-react'

function isProjectUrl(value: string): boolean {
  try {
    const url = new URL(value)
    return (url.protocol === 'https:' || url.protocol === 'http:')
      && url.hostname !== 'example.supabase.co'
      && !url.username && !url.password
  } catch {
    return false
  }
}

function isPublicKey(value: string): boolean {
  if (value.startsWith('sb_publishable_') && value.length > 'sb_publishable_'.length) {
    return true
  }

  const parts = value.split('.')
  if (parts.length !== 3 || !parts.every(Boolean)) return false

  try {
    const payload = parts[1].replace(/-/g, '+').replace(/_/g, '/')
    return JSON.parse(atob(payload)).role === 'anon'
  } catch {
    return false
  }
}

export default defineConfig(({ command, mode, isPreview }) => {
  const config = loadEnv(mode, '.', 'VITE_')
  const url = config.VITE_SUPABASE_URL?.trim() ?? ''
  const key = config.VITE_SUPABASE_ANON_KEY?.trim() ?? ''
  const issues: string[] = []

  if (!isPreview) {
    if (!isProjectUrl(url)) {
      issues.push('VITE_SUPABASE_URL debe ser la URL del proyecto Supabase.')
    }
    if (!isPublicKey(key)) {
      issues.push('VITE_SUPABASE_ANON_KEY debe ser la clave pública publishable o la clave anon.')
    }
    if (command === 'build' && issues.length > 0) {
      throw new Error([
        'Falta configurar Supabase para Tienda EMI.',
        ...issues,
        'Copia .env.example a .env.local y pide al responsable del proyecto los dos valores públicos.',
        'Consulta «Puesta en marcha» en README.md.',
      ].join('\n'))
    }
  }

  return {
    base: '/tienda-emi/',
    build: {
      rollupOptions: { output: { manualChunks: { supabase: ['@supabase/supabase-js'] } } },
    },
    envPrefix: [],
    define: {
      'import.meta.env.VITE_SUPABASE_URL': JSON.stringify(issues.length ? '' : url),
      'import.meta.env.VITE_SUPABASE_ANON_KEY': JSON.stringify(issues.length ? '' : key),
    },
    plugins: [react(), issues.length > 0 && {
      name: 'tienda-configuracion-local',
      apply: 'serve',
      transformIndexHtml: {
        order: 'pre',
        handler: () => `<!doctype html>
          <html lang="es"><head><meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1">
          <title>Configurar Tienda EMI</title></head>
          <body><main><h1>Configura la conexión de Tienda EMI</h1>
          <ul>${issues.map(issue => `<li>${issue}</li>`).join('')}</ul>
          <p>Guarda el archivo de configuración pública de tu equipo como <code>.env.local</code>
          junto a <code>package.json</code>. Si partes de <code>.env.example</code>,
          reemplaza ambos ejemplos por los valores públicos del mismo proyecto.</p>
          <p>Reinicia <code>npm run dev</code> y recarga esta página.</p>
          </main></body></html>`,
      },
    }],
    server: { host: '127.0.0.1', port: 5173 },
  }
})
