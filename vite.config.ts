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

export default defineConfig(({ mode, isPreview }) => {
  if (!isPreview) {
    const config = loadEnv(mode, '.', 'VITE_')
    const issues: string[] = []

    if (!isProjectUrl(config.VITE_SUPABASE_URL?.trim() ?? '')) {
      issues.push('VITE_SUPABASE_URL debe ser la URL del proyecto Supabase.')
    }
    if (!isPublicKey(config.VITE_SUPABASE_ANON_KEY?.trim() ?? '')) {
      issues.push('VITE_SUPABASE_ANON_KEY debe ser la clave pública publishable o la clave anon.')
    }
    if (issues.length > 0) {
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
    plugins: [react()],
    server: { port: 5173 },
  }
})
