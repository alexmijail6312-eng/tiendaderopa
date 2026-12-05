-- Limita la inserción pública a los campos de una solicitud y a su propietario.
drop policy if exists pedidos_especiales_insert on public.pedidos_especiales;
create policy pedidos_especiales_insert on public.pedidos_especiales
  for insert to anon, authenticated
  with check ((usuario_id is null or usuario_id = auth.uid()) and estado = 'Recibido');
revoke insert on public.pedidos_especiales from anon, authenticated;
grant insert (tipo, usuario_id, nombre_cliente, ci, datos) on public.pedidos_especiales to anon, authenticated;
