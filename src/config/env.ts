type ClientEnvKey = 'VITE_SUPABASE_URL' | 'VITE_SUPABASE_ANON_KEY'

function required(key: ClientEnvKey): string {
  const value = import.meta.env[key]?.trim()
  if (!value) {
    throw new Error(
      `Falta ${key}. Copia .env.example a .env.local y completa los valores.`,
    )
  }
  return value
}

export const env = {
  supabaseUrl: required('VITE_SUPABASE_URL'),
  supabaseAnonKey: required('VITE_SUPABASE_ANON_KEY'),
  basePath: import.meta.env.BASE_URL || '/',
} as const
