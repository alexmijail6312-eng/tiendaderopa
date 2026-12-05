import { createClient } from 'https://esm.sh/@supabase/supabase-js@2'
import { corsHeaders, json } from '../_shared/http.ts'

interface CartItemInput {
  id: number
  cantidad: number
  talla: string | null
  texto_personalizado: string | null
}

Deno.serve(async (req: Request): Promise<Response> => {
  if (req.method === 'OPTIONS') {
    return new Response('ok', { headers: corsHeaders })
  }

  if (req.method !== 'POST') {
    return json({ exito: false, mensaje: 'Método no permitido' }, 405)
  }

  try {
    const supabase = createClient(
      Deno.env.get('SUPABASE_URL')!,
      Deno.env.get('SUPABASE_SERVICE_ROLE_KEY')!,
    )

    // Si viene un JWT, asociamos el pedido al usuario autenticado.
    // Si no viene, el checkout es anónimo (como en el sistema PHP).
    let usuarioId: string | null = null
    const authHeader = req.headers.get('Authorization')
    if (authHeader?.startsWith('Bearer ')) {
      const token = authHeader.slice(7)
      const { data } = await supabase.auth.getUser(token)
      usuarioId = data.user?.id ?? null
    }

    const body = await req.json().catch(() => null)
    const carrito = body?.carrito
    if (!Array.isArray(carrito) || carrito.length < 1 || carrito.length > 50) {
      return json({ exito: false, mensaje: 'El carrito debe tener entre 1 y 50 líneas.' }, 400)
    }

    const items: CartItemInput[] = []
    for (const item of carrito) {
      const { id, cantidad, talla, texto_personalizado } = item ?? {}
      if (!Number.isSafeInteger(id) || id < 1 ||
          !Number.isInteger(cantidad) || cantidad < 1 || cantidad > 99 ||
          (talla != null && (typeof talla !== 'string' || talla.length > 10)) ||
          (texto_personalizado != null && (typeof texto_personalizado !== 'string' || texto_personalizado.length > 50))) {
        return json({ exito: false, mensaje: 'Revisa los productos, tallas y cantidades del carrito.' }, 400)
      }
      items.push({ id, cantidad, talla: talla ?? null, texto_personalizado: texto_personalizado ?? null })
    }

    const nombre = body?.nombre_cliente
    if (nombre != null && (typeof nombre !== 'string' || nombre.trim().length > 100)) {
      return json({ exito: false, mensaje: 'El nombre puede tener hasta 100 caracteres.' }, 400)
    }

    const { data, error } = await supabase.rpc('crear_pedido', {
      p_items: items,
      p_metodo_pago: body?.metodo_pago ?? 'Caja',
      p_nombre_cliente: nombre?.trim() || null,
      p_usuario_id: usuarioId,
    })

    if (error) {
      return json({ exito: false, mensaje: error.message }, 400)
    }

    const pedido = data?.[0]
    if (!pedido) {
      return json({ exito: false, mensaje: 'No se pudo crear el pedido' }, 500)
    }

    return json({
      exito: true,
      pedido_id: pedido.pedido_id,
      token: pedido.token_confirmacion,
      total: pedido.total,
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
