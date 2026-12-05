import { createClient } from 'https://esm.sh/@supabase/supabase-js@2'
import { corsHeaders, json } from '../_shared/http.ts'

Deno.serve(async (req: Request): Promise<Response> => {
  if (req.method === 'OPTIONS') {
    return new Response('ok', { headers: corsHeaders })
  }

  if (req.method !== 'GET') {
    return json({ exito: false, mensaje: 'Método no permitido' }, 405)
  }

  try {
    const url = new URL(req.url)
    const id = Number(url.searchParams.get('id'))
    const token = url.searchParams.get('token') ?? ''

    const esUuid = /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(
      token,
    )

    if (!Number.isInteger(id) || id <= 0 || !esUuid) {
      return json({ exito: false, mensaje: 'Parámetros inválidos' }, 400)
    }

    const supabase = createClient(
      Deno.env.get('SUPABASE_URL')!,
      Deno.env.get('SUPABASE_SERVICE_ROLE_KEY')!,
    )

    const { data, error } = await supabase
      .from('pedidos')
      .select(
        'id, estado, metodo_pago, total, creado_en, nombre_cliente, ' +
          'detalle_pedido(id, cantidad, precio_unitario, talla, texto_personalizado, ' +
          'productos(nombre, imagen_path))',
      )
      .eq('id', id)
      .eq('token_confirmacion', token)
      .maybeSingle()

    if (error) {
      return json({ exito: false, mensaje: error.message }, 500)
    }

    if (!data) {
      return json({ exito: false, mensaje: 'Pedido no encontrado' }, 404)
    }

    return json({ exito: true, pedido: data })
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
