# AGENTS.md — Tienda EMI

## Alcance y estado

- Migración por etapas: el usuario autorizó avanzar en todas las etapas. La SPA cubre las etapas 2–7. El Supabase vinculado tiene las migraciones 0000–0008 y las tres Edge Functions desplegadas. El acceso administrativo real depende de la primera cuenta con rol admin.
- `src/` es la app React + TypeScript. `supabase/` es la fuente de verdad de esquema, RLS, Storage y Edge Functions.
- Los PHP (`dashboard/`, `modulo-*`, `shared/`, `database/`) son legacy congelado: **no borrarlos ni modificarlos** sin autorización explícita. `database/tienda_emi.sql` es solo referencia MySQL.
- No hay tests, lint ni formatter configurados. La única verificación automática es `npm run typecheck` y `npm run build`.

## Comandos y entorno

- Ejecutar npm desde **WSL real o una unidad local**. La ruta UNC `\\wsl.localhost\Ubuntu\home\matias\tiendaderopa` hace que `cmd.exe` rechace el cwd; los scripts fallan y dejan archivos vacíos `tsc` y `tienda-emi-react@0.1.0` en la raíz.
- Verificación desde Windows sin copiar el repo:
  `node node_modules/typescript/bin/tsc --noEmit -p tsconfig.json`.
- Supabase local: `npx supabase start` → `npm run db:reset` → `npm run db:types`. `db:reset` aplica las migraciones locales y carga `supabase/seed.sql` (46 productos demo).
- **Nunca ejecutar `db reset` contra producción**, ni borrar tablas/registros, ni desactivar RLS.
- Edge Functions: `npm run functions:serve` o `npx supabase functions deploy <nombre>`. `supabase/config.toml` las declara con `verify_jwt = false`.

## Configuración y secretos

- `src/config/env.ts` exige `VITE_SUPABASE_URL` y `VITE_SUPABASE_ANON_KEY`; `src/lib/supabase.ts` es el único cliente Supabase del frontend.
- `.env.local` existe y está gitignoreado. `.env.example` contiene solo valores de ejemplo. No guardar valores reales en archivos versionados.
- `SUPABASE_SERVICE_ROLE_KEY` solo se usa en Edge Functions (Deno). Nunca con prefijo `VITE_`. `supabase/functions/_shared/` se importa; no se despliega como función.
- `src/types/database.types.ts` es un stub manual; `npm run db:types` lo sobrescribe desde la DB local. No editarlo a mano si hay DB local disponible.

## Arquitectura y convenciones

- Vite usa `base: '/tienda-emi/'` y el router usa `basename={import.meta.env.BASE_URL}`. Las rutas de `src/router/routes.ts` reflejan los módulos PHP.
- Bootstrap 5.3.3, Bootstrap Icons 1.11.3 y Chart.js 4.4.2 se conservan deliberadamente; no sustituirlos sin aprobación.
- Orden de migraciones: `0000_reconcile_legacy` → `0001_schema` → `0002_rls` → `0003_functions` → `0004_storage` → `0005_special_order_insert` → `0006_secure_login` → `0007_runtime_grants` → `0008_reportes`. `public.get_my_role()` se define en `0002`; las políticas dependen de él.
- Checkout: la Edge Function `crear-pedido` llama a la RPC `crear_pedido` con service_role; precios y stock se recalculan en BD. La confirmación pública exige `id + token_confirmacion` (`confirmar-pedido`).
- `login` acepta email o alias `usuario`; el bloqueo por intentos vive en `profiles`.

## Gotchas verificados

- Verificación remota del 2026-11-25: el catálogo lee 4 categorías y 46 productos. Se comprobaron los tres buckets y las respuestas de las tres Edge Functions. El esquema anterior se reconcilió con la migración 0000 sin cargar el seed.
- Si aparecen archivos vacíos `tsc` o `tienda-emi-react@0.1.0` en la raíz, son artefactos de los scripts npm fallidos bajo UNC; no son código fuente.
