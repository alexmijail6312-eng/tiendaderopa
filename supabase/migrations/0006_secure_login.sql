-- La búsqueda por correo solo se permite a las funciones con service_role.
create or replace function public.find_user_id_by_email(p_email text)
returns uuid language sql stable security definer set search_path = ''
as $$ select id from auth.users where lower(email) = lower(trim(p_email)) limit 1 $$;
revoke all on function public.find_user_id_by_email(text) from public, anon, authenticated;
grant execute on function public.find_user_id_by_email(text) to service_role;

-- Los usuarios no deben modificar su rol ni el bloqueo de acceso.
revoke update on public.profiles from authenticated;
grant update (usuario, nombre_completo) on public.profiles to authenticated;
