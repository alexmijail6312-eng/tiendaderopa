import { createClient } from 'https://esm.sh/@supabase/supabase-js@2'
import { corsHeaders, json } from '../_shared/http.ts'

const MAX_INTENTOS = 5
const MINUTOS_BLOQUEO = 15

interface PerfilLogin {
  id: string
  usuario: string
  nombre_completo: string
  rol: 'admin' | 'cadete'
  intentos_fallidos: number
  bloqueado_hasta: string | null
}

Deno.serve(async (req: Request): Promise<Response> => {
  if (req.method === 'OPTIONS') {
    return new Response('ok', { headers: corsHeaders })
  }

  if (req.method !== 'POST') {
    return json({ exito: false, mensaje: 'Método no permitido' }, 405)
  }

  try {
    const body = await req.json()
    const login = String(body?.email ?? '').trim()
    const password = String(body?.password ?? '')

    if (!login || !password) {
      return json(
        { exito: false, mensaje: 'Email y contraseña son obligatorios' },
        400,
      )
    }

    const supabase = createClient(
      Deno.env.get('SUPABASE_URL')!,
      Deno.env.get('SUPABASE_SERVICE_ROLE_KEY')!,
    )

    let userId: string | null = null
    let emailReal: string | null = null
    let perfil: PerfilLogin | null = null

    const selectPerfil =
      'id, usuario, nombre_completo, rol, intentos_fallidos, bloqueado_hasta'

    if (login.includes('@')) {
      emailReal = login.toLowerCase()
      const { data: foundId } = await supabase.rpc('find_user_id_by_email', { p_email: emailReal })
      userId = foundId ?? null
    } else {
      // Compatibilidad opcional: login por alias "usuario" del perfil.
      const { data: perfilData } = await supabase
        .from('profiles')
        .select(selectPerfil)
        .ilike('usuario', login)
        .maybeSingle()

      perfil = (perfilData as PerfilLogin | null) ?? null
      userId = perfil?.id ?? null
    }

    if (userId && !perfil) {
      const { data: perfilData } = await supabase
        .from('profiles')
        .select(selectPerfil)
        .eq('id', userId)
        .maybeSingle()
      perfil = (perfilData as PerfilLogin | null) ?? null
    }

    if (userId && !emailReal) {
      const { data: userData } = await supabase.auth.admin.getUserById(userId)
      emailReal = userData?.user?.email ?? null
    }

    // Mensaje genérico para no revelar si el usuario existe.
    if (!userId || !perfil || !emailReal) {
      return json(
        { exito: false, mensaje: 'Usuario o contraseña incorrectos.' },
        401,
      )
    }

    if (
      perfil.bloqueado_hasta &&
      new Date(perfil.bloqueado_hasta).getTime() > Date.now()
    ) {
      return json(
        { exito: false, mensaje: 'Cuenta bloqueada. Intenta nuevamente más tarde.' },
        429,
      )
    }

    // Un cliente separado evita reemplazar la sesión privilegiada usada para el bloqueo.
    const authClient = createClient(
      Deno.env.get('SUPABASE_URL')!,
      Deno.env.get('SUPABASE_ANON_KEY')!,
      { auth: { persistSession: false, autoRefreshToken: false } },
    )
    const { data: signIn, error } = await authClient.auth.signInWithPassword({
      email: emailReal,
      password,
    })

    if (error) {
      const intentos = (perfil.intentos_fallidos ?? 0) + 1
      const bloqueado =
        intentos >= MAX_INTENTOS
          ? new Date(Date.now() + MINUTOS_BLOQUEO * 60_000).toISOString()
          : null

      await supabase
        .from('profiles')
        .update({
          intentos_fallidos: intentos,
          bloqueado_hasta: bloqueado,
        })
        .eq('id', userId)

      const restantes = Math.max(0, MAX_INTENTOS - intentos)
      const mensaje = bloqueado
        ? `Cuenta bloqueada ${MINUTOS_BLOQUEO} minutos por exceso de intentos.`
        : restantes <= 2
          ? `Usuario o contraseña incorrectos. Te quedan ${restantes} intentos.`
          : 'Usuario o contraseña incorrectos.'

      return json({ exito: false, mensaje }, bloqueado ? 429 : 401)
    }

    await supabase
      .from('profiles')
      .update({ intentos_fallidos: 0, bloqueado_hasta: null })
      .eq('id', userId)

    return json({
      exito: true,
      session: signIn.session,
      usuario: {
        id: userId,
        usuario: perfil.usuario,
        nombre: perfil.nombre_completo,
        rol: perfil.rol,
      },
    })
  } catch (error) {
    return json(
      {
        exito: false,
        mensaje: error instanceof Error ? error.message : 'Error interno',
      },
      500,
    )
  }
})
