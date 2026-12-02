-- Adapta el catálogo PostgreSQL anterior a la SPA sin reiniciar sus datos.
-- En una instalación nueva, 0001 crea las tablas y este bloque no interviene.
do $$
declare
  v_legacy_checkout text;
begin
  if exists (
    select 1 from information_schema.columns
    where table_schema = 'public' and table_name = 'productos'
      and column_name = 'requiere_texto' and data_type = 'smallint'
  ) then
    alter table public.productos
      add column imagen_path text,
      add column activo boolean not null default true,
      add column creado_en timestamptz not null default now(),
      add column actualizado_en timestamptz;
    update public.productos set imagen_path = imagen
      where imagen is not null;
    update public.productos
      set stock_actual = coalesce(stock_actual, 0),
          stock_minimo = coalesce(stock_minimo, 5)
      where stock_actual is null or stock_minimo is null;
    alter table public.productos
      drop constraint productos_requiere_texto_check,
      alter column requiere_texto drop default,
      alter column requiere_texto type boolean using (coalesce(requiere_texto, 0) = 1),
      alter column requiere_texto set default false,
      alter column requiere_texto set not null,
      alter column stock_actual set not null,
      alter column stock_minimo set not null,
      add constraint productos_stock_actual_nonnegative check (stock_actual >= 0),
      add constraint productos_stock_minimo_nonnegative check (stock_minimo >= 0),
      add constraint productos_precio_positive check (precio > 0);
    alter table public.categorias add constraint categorias_nombre_unique unique (nombre);
    alter table public.detalle_pedido
      add constraint detalle_cantidad_positive check (cantidad > 0),
      add constraint detalle_precio_nonnegative check (precio_unitario >= 0);

    if to_regprocedure('public.registrar_pedido(jsonb,text,text)') is not null then
      v_legacy_checkout := pg_get_functiondef('public.registrar_pedido(jsonb,text,text)'::regprocedure);
      execute replace(
        replace(v_legacy_checkout, 'v_producto.requiere_texto=1', 'v_producto.requiere_texto'),
        'where id=v_id for update', 'where id=v_id and activo for update'
      );
    end if;
  end if;

  if exists (
    select 1 from information_schema.columns
    where table_schema = 'public' and table_name = 'pedidos'
      and column_name = 'usuario_id' and data_type = 'integer'
  ) then
    alter table public.pedidos rename column usuario_id to usuario_legacy_id;
    alter table public.pedidos
      add column usuario_id uuid references auth.users(id) on delete set null,
      add column token_confirmacion uuid not null default gen_random_uuid(),
      add column creado_en timestamptz;
    update public.pedidos
      set creado_en = coalesce(fecha, now()), estado = coalesce(estado, 'Recibido');
    alter table public.pedidos
      alter column creado_en set default now(),
      alter column creado_en set not null,
      alter column estado set not null,
      alter column total set default 0;
  end if;
end $$;
