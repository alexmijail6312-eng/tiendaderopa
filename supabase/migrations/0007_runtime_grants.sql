-- Los permisos de las tablas existentes se mantienen explícitos para las Edge Functions.
grant select, update on public.productos to service_role;
grant select on public.categorias to service_role;
grant select, insert, update on public.pedidos to service_role;
grant select, insert on public.detalle_pedido to service_role;
grant select, update on public.profiles to service_role;

revoke execute on function public.crear_pedido(jsonb, text, text, uuid)
  from public, anon, authenticated;
grant execute on function public.crear_pedido(jsonb, text, text, uuid) to service_role;
revoke execute on function public.avanzar_estado(bigint, text) from public, anon;
grant execute on function public.avanzar_estado(bigint, text) to authenticated;
revoke update on public.pedidos from authenticated;

-- Impide que el catálogo público anterior muestre productos desactivados.
-- El checkout anterior conserva su RPC y formato de respuesta.
drop policy if exists productos_lectura_catalogo on public.productos;

do $$
declare
  v_table text;
  v_sequence text;
begin
  foreach v_table in array array['categorias','productos','pedidos','detalle_pedido','pedidos_especiales']
  loop
    v_sequence := pg_get_serial_sequence('public.' || v_table, 'id');
    if v_sequence is not null then
      execute format('grant usage on sequence %s to service_role', v_sequence);
    end if;
  end loop;
  foreach v_table in array array['categorias','productos','pedidos_especiales']
  loop
    v_sequence := pg_get_serial_sequence('public.' || v_table, 'id');
    if v_sequence is not null then
      execute format('grant usage on sequence %s to authenticated', v_sequence);
      if v_table = 'pedidos_especiales' then
        execute format('grant usage on sequence %s to anon', v_sequence);
      end if;
    end if;
  end loop;
end $$;
