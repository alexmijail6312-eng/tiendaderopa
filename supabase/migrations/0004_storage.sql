-- ============================================================
-- ETAPA 1 · Supabase Storage
-- Reemplaza las rutas locales shared/img/... por buckets públicos
-- con escritura restringida a administradores.
-- ============================================================

insert into storage.buckets (id, name, public)
values
  ('productos', 'productos', true),
  ('hero', 'hero', true),
  ('logos', 'logos', true)
on conflict (id) do nothing;

-- ── productos ──────────────────────────────────────────────────
drop policy if exists storage_productos_public_read on storage.objects;
create policy storage_productos_public_read
  on storage.objects for select to anon, authenticated
  using (bucket_id = 'productos');

drop policy if exists storage_productos_admin_write on storage.objects;
create policy storage_productos_admin_write
  on storage.objects for all to authenticated
  using (bucket_id = 'productos' and public.get_my_role() = 'admin')
  with check (bucket_id = 'productos' and public.get_my_role() = 'admin');

-- ── hero ───────────────────────────────────────────────────────
drop policy if exists storage_hero_public_read on storage.objects;
create policy storage_hero_public_read
  on storage.objects for select to anon, authenticated
  using (bucket_id = 'hero');

drop policy if exists storage_hero_admin_write on storage.objects;
create policy storage_hero_admin_write
  on storage.objects for all to authenticated
  using (bucket_id = 'hero' and public.get_my_role() = 'admin')
  with check (bucket_id = 'hero' and public.get_my_role() = 'admin');

-- ── logos ──────────────────────────────────────────────────────
drop policy if exists storage_logos_public_read on storage.objects;
create policy storage_logos_public_read
  on storage.objects for select to anon, authenticated
  using (bucket_id = 'logos');

drop policy if exists storage_logos_admin_write on storage.objects;
create policy storage_logos_admin_write
  on storage.objects for all to authenticated
  using (bucket_id = 'logos' and public.get_my_role() = 'admin')
  with check (bucket_id = 'logos' and public.get_my_role() = 'admin');
