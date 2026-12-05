-- ============================================================
-- ETAPA 1 · Funciones de negocio
-- ============================================================

-- ── Checkout atómico ───────────────────────────────────────────
-- Recalcula precios desde la BD, bloquea productos y descuenta stock.
-- Llamada únicamente por la Edge Function crear-pedido (service_role).
create or replace function public.crear_pedido(
  p_items jsonb,
  p_metodo_pago text,
  p_nombre_cliente text default null,
  p_usuario_id uuid default null
)
returns table (
  pedido_id bigint,
  token_confirmacion uuid,
  total numeric
)
language plpgsql
security definer
set search_path = public
as $$
declare
  v_item         jsonb;
  v_producto     public.productos%rowtype;
  v_cantidad     integer;
  v_talla        text;
  v_texto        text;
  v_subtotal     numeric(10,2);
  v_total        numeric(10,2) := 0;
  v_pedido       bigint;
  v_token        uuid;
begin
  if p_metodo_pago is null
     or p_metodo_pago not in ('Caja', 'Transferencia', 'Efectivo') then
    raise exception 'Método de pago inválido' using errcode = '22023';
  end if;

  if p_items is null
     or jsonb_typeof(p_items) <> 'array'
     or jsonb_array_length(p_items) = 0 then
    raise exception 'Carrito vacío o datos inválidos' using errcode = '22023';
  end if;

  insert into public.pedidos as pedido (
    usuario_id, nombre_cliente, estado, metodo_pago, total
  )
  values (
    p_usuario_id,
    nullif(trim(coalesce(p_nombre_cliente, '')), ''),
    'Recibido',
    p_metodo_pago,
    0
  )
  returning pedido.id, pedido.token_confirmacion into v_pedido, v_token;

  for v_item in
    select t.value
    from jsonb_array_elements(p_items) as t(value)
    order by (t.value->>'id')::bigint
  loop
    v_cantidad := least(
      99,
      greatest(1, coalesce((v_item->>'cantidad')::integer, 1))
    );

    select *
    into v_producto
    from public.productos
    where id = (v_item->>'id')::bigint
      and activo = true
    for update;

    if not found then
      raise exception 'Producto % no disponible', v_item->>'id'
        using errcode = '23503';
    end if;

    if v_producto.stock_actual < v_cantidad then
      raise exception 'Stock insuficiente para %', v_producto.nombre
        using errcode = '23514';
    end if;

    v_talla := nullif(trim(coalesce(v_item->>'talla', '')), '');
    if length(v_talla) > 10 then
      v_talla := left(v_talla, 10);
    end if;

    v_texto := null;
    if v_producto.requiere_texto then
      v_texto := upper(left(trim(coalesce(v_item->>'texto_personalizado', '')), 50));
      if length(v_texto) < 2 then
        raise exception 'El texto personalizado es obligatorio para %', v_producto.nombre
          using errcode = '23514';
      end if;
    end if;

    v_subtotal := v_producto.precio * v_cantidad;
    v_total := v_total + v_subtotal;

    insert into public.detalle_pedido (
      pedido_id, producto_id, cantidad, precio_unitario, talla, texto_personalizado
    )
    values (
      v_pedido,
      v_producto.id,
      v_cantidad,
      v_producto.precio,
      v_talla,
      v_texto
    );

    update public.productos
    set stock_actual = stock_actual - v_cantidad
    where id = v_producto.id;
  end loop;

  update public.pedidos
  set total = v_total
  where id = v_pedido;

  return query select v_pedido, v_token, v_total;
end;
$$;

revoke all on function public.crear_pedido(jsonb, text, text, uuid) from public;
grant execute on function public.crear_pedido(jsonb, text, text, uuid) to service_role;

-- ── Avance de estado del Kanban (solo admin, solo hacia delante) ─
create or replace function public.avanzar_estado(
  p_pedido_id bigint,
  p_estado text
)
returns boolean
language plpgsql
security definer
set search_path = public
as $$
declare
  v_actual text;
  v_orden  text[] := array['Recibido', 'En Proceso', 'Listo', 'Entregado'];
  v_i      integer;
  v_j      integer;
begin
  if public.get_my_role() <> 'admin' then
    raise exception 'No autorizado' using errcode = '42501';
  end if;

  if p_estado is null or p_estado <> all(v_orden) then
    raise exception 'Estado inválido' using errcode = '22023';
  end if;

  select estado into v_actual
  from public.pedidos
  where id = p_pedido_id
  for update;

  if not found then
    raise exception 'Pedido no encontrado' using errcode = 'P0002';
  end if;

  v_i := array_position(v_orden, v_actual);
  v_j := array_position(v_orden, p_estado);

  if v_j <> v_i + 1 then
    raise exception 'Transición no permitida: % -> %', v_actual, p_estado
      using errcode = '23514';
  end if;

  update public.pedidos
  set estado = p_estado
  where id = p_pedido_id;

  return true;
end;
$$;

revoke all on function public.avanzar_estado(bigint, text) from public;
grant execute on function public.avanzar_estado(bigint, text) to authenticated;
