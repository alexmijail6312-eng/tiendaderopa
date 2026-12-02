-- ============================================================
-- ETAPA 1 · Row Level Security y permisos
-- El anon key es público; RLS es la barrera de seguridad real.
-- ============================================================

-- Helpers de rol (security definer evita recursión de policies)
create or replace function public.get_my_role()
returns text
language sql
stable
security definer
set search_path = public
as $$
  select coalesce(
    (select rol from public.profiles where id = auth.uid()),
    'anon'
  );
$$;

revoke all on function public.get_my_role() from public;
grant execute on function public.get_my_role() to anon, authenticated, service_role;

alter table public.profiles enable row level security;
alter table public.categorias enable row level security;
alter table public.productos enable row level security;
alter table public.pedidos enable row level security;
alter table public.detalle_pedido enable row level security;
alter table public.pedidos_especiales enable row level security;

-- ── profiles ───────────────────────────────────────────────────
drop policy if exists profiles_select_own on public.profiles;
create policy profiles_select_own
  on public.profiles for select to authenticated
  using (id = auth.uid());

drop policy if exists profiles_update_own on public.profiles;
create policy profiles_update_own
  on public.profiles for update to authenticated
  using (id = auth.uid())
  with check (id = auth.uid() and rol = public.get_my_role());

drop policy if exists profiles_admin_all on public.profiles;
create policy profiles_admin_all
  on public.profiles for all to authenticated
  using (public.get_my_role() = 'admin')
  with check (public.get_my_role() = 'admin');

-- ── categorías ─────────────────────────────────────────────────
drop policy if exists categorias_public_read on public.categorias;
create policy categorias_public_read
  on public.categorias for select to anon, authenticated
  using (true);

drop policy if exists categorias_admin_all on public.categorias;
create policy categorias_admin_all
  on public.categorias for all to authenticated
  using (public.get_my_role() = 'admin')
  with check (public.get_my_role() = 'admin');

-- ── productos ──────────────────────────────────────────────────
drop policy if exists productos_public_read on public.productos;
create policy productos_public_read
  on public.productos for select to anon, authenticated
  using (activo);

drop policy if exists productos_admin_all on public.productos;
create policy productos_admin_all
  on public.productos for all to authenticated
  using (public.get_my_role() = 'admin')
  with check (public.get_my_role() = 'admin');

-- ── pedidos ────────────────────────────────────────────────────
-- No hay política de INSERT: la creación pasa por la Edge Function
-- crear-pedido, que verifica precios y stock con service_role.
drop policy if exists pedidos_select_own on public.pedidos;
create policy pedidos_select_own
  on public.pedidos for select to authenticated
  using (usuario_id = auth.uid());

drop policy if exists pedidos_admin_all on public.pedidos;
create policy pedidos_admin_all
  on public.pedidos for all to authenticated
  using (public.get_my_role() = 'admin')
  with check (public.get_my_role() = 'admin');

-- ── detalle_pedido ─────────────────────────────────────────────
drop policy if exists detalle_select_own on public.detalle_pedido;
create policy detalle_select_own
  on public.detalle_pedido for select to authenticated
  using (
    exists (
      select 1 from public.pedidos p
      where p.id = pedido_id and p.usuario_id = auth.uid()
    )
  );

drop policy if exists detalle_admin_all on public.detalle_pedido;
create policy detalle_admin_all
  on public.detalle_pedido for all to authenticated
  using (public.get_my_role() = 'admin')
  with check (public.get_my_role() = 'admin');

-- ── pedidos_especiales ─────────────────────────────────────────
drop policy if exists pedidos_especiales_insert on public.pedidos_especiales;
create policy pedidos_especiales_insert
  on public.pedidos_especiales for insert to anon, authenticated
  with check (true);

drop policy if exists pedidos_especiales_select_own on public.pedidos_especiales;
create policy pedidos_especiales_select_own
  on public.pedidos_especiales for select to authenticated
  using (usuario_id = auth.uid());

drop policy if exists pedidos_especiales_admin_all on public.pedidos_especiales;
create policy pedidos_especiales_admin_all
  on public.pedidos_especiales for all to authenticated
  using (public.get_my_role() = 'admin')
  with check (public.get_my_role() = 'admin');

-- ── Grants mínimos ─────────────────────────────────────────────
grant usage on schema public to anon, authenticated;

grant select on public.categorias, public.productos to anon, authenticated;
grant insert on public.pedidos_especiales to anon;

grant select, update on public.profiles to authenticated;
grant select, insert, update, delete on public.categorias, public.productos to authenticated;
grant select, update on public.pedidos to authenticated;
grant select on public.detalle_pedido to authenticated;
grant select, insert, update, delete on public.pedidos_especiales to authenticated;
