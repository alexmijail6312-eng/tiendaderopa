-- Calcula los indicadores sin depender del límite de filas de PostgREST.
create or replace function public.reporte_tienda()
returns jsonb
language plpgsql stable security definer
set search_path = ''
as $$
declare
  v_today date := (now() at time zone 'America/La_Paz')::date;
begin
  if public.get_my_role() <> 'admin' then
    raise exception 'No autorizado' using errcode = '42501';
  end if;
  return jsonb_build_object(
    'indicadores', (
      select jsonb_build_object(
        'total', coalesce(sum(total), 0),
        'pedidos', count(*),
        'promedio', coalesce(round(avg(total), 2), 0),
        'entregados', count(*) filter (where estado = 'Entregado')
      ) from public.pedidos
    ),
    'por_dia', (
      select coalesce(jsonb_agg(to_jsonb(d) order by d.fecha), '[]'::jsonb)
      from (
        select v_today - g.dia as fecha, coalesce(sum(p.total), 0) as valor
        from generate_series(0, 6) g(dia)
        left join public.pedidos p
          on p.creado_en >= (v_today - g.dia)::timestamp at time zone 'America/La_Paz'
         and p.creado_en < (v_today - g.dia + 1)::timestamp at time zone 'America/La_Paz'
        group by g.dia
      ) d
    ),
    'por_categoria', (
      select coalesce(jsonb_agg(to_jsonb(c) order by c.nombre), '[]'::jsonb)
      from (
        select c.nombre, sum(d.precio_unitario * d.cantidad) as valor
        from public.detalle_pedido d
        join public.pedidos o on o.id = d.pedido_id and o.estado <> 'Recibido'
        join public.productos p on p.id = d.producto_id
        join public.categorias c on c.id = p.categoria_id
        group by c.id, c.nombre
      ) c
    ),
    'por_producto', (
      select coalesce(jsonb_agg(to_jsonb(p) order by p.valor desc, p.nombre), '[]'::jsonb)
      from (
        select p.nombre, sum(d.cantidad) as valor
        from public.detalle_pedido d
        join public.productos p on p.id = d.producto_id
        group by p.id, p.nombre
        order by valor desc, p.nombre, p.id
        limit 8
      ) p
    ),
    'por_pago', (
      select coalesce(jsonb_agg(to_jsonb(p) order by p.nombre), '[]'::jsonb)
      from (
        select metodo_pago as nombre, count(*) as valor
        from public.pedidos
        group by metodo_pago
      ) p
    )
  );
end;
$$;

revoke all on function public.reporte_tienda() from public, anon;
grant execute on function public.reporte_tienda() to authenticated;
