# Tienda Institucional EMI — Migración React + Supabase

## Estado actual

La aplicación React cubre el catálogo, los pedidos especiales, el carrito y la confirmación, el acceso administrativo, el inventario, la gestión de pedidos y los reportes. El proyecto Supabase vinculado tiene las migraciones 0000–0008 y las tres Edge Functions desplegadas. El catálogo remoto conserva las 4 categorías y los 46 productos existentes.

La primera cuenta administradora está configurada en Supabase Auth. La compilación de la interfaz está disponible en `dist/`. El alojamiento de la SPA debe servir `index.html` como respaldo al abrir rutas dentro de `/tienda-emi/`.

## Estructura nueva

```text
src/                    # App React (componentes, features, hooks, servicios)
supabase/migrations/    # Esquema, RLS, funciones y Storage
supabase/functions/     # crear-pedido, confirmar-pedido, login
supabase/seed.sql       # 46 productos, categorías y pedidos demo
.env.example            # Plantilla de variables de entorno
```

## Puesta en marcha

> Recomendación: ejecutar los comandos desde el sistema WSL real (`cd ~/tiendaderopa`)
> o desde una unidad local. Los scripts `npm` con directorio UNC fallan en `cmd.exe`.

```bash
cp .env.example .env.local   # en Windows: copy .env.example .env.local
npm install
npm run typecheck
npm run dev
```

Edita `.env.local` con los valores reales:

```env
VITE_SUPABASE_URL=https://TU_PROYECTO.supabase.co
VITE_SUPABASE_ANON_KEY=TU_ANON_KEY
```

`VITE_*` es público por diseño; la seguridad depende de RLS. La
`SUPABASE_SERVICE_ROLE_KEY` solo se usa en Edge Functions.

## Supabase local

```bash
npx supabase start
npm run db:reset
npm run db:types
```

Para configurar un administrador, crea la cuenta en **Authentication → Users** de la instancia correspondiente e identifica su correo en la consulta siguiente. El trigger genera el perfil con rol `cadete` al crear la cuenta.

```sql
update public.profiles as perfil
set rol = 'admin'
from auth.users as cuenta
where perfil.id = cuenta.id
  and lower(cuenta.email) = lower('correo-de-la-cuenta@example.com');
```

## Edge Functions

`supabase/config.toml` ya las declara con `verify_jwt = false` para permitir
checkout y confirmación de invitados. Despliegue:

```bash
npx supabase functions deploy crear-pedido
npx supabase functions deploy confirmar-pedido
npx supabase functions deploy login
```

## Verificación

- Ejecuta `npm run typecheck` y `npm run build` desde WSL.
- La migración se ensayó con una copia del esquema y catálogo anteriores en PostgreSQL aislado. Se verificaron la creación de pedidos, el descuento de stock, el token, los permisos por rol y los reportes. Las transacciones de prueba se revirtieron.
- El catálogo y el carrito se comprobaron en el navegador con la compilación conectada a Supabase. En remoto se comprobó la respuesta de las tres funciones sin generar pedidos de prueba.
- El seed contiene datos de demostración y se reserva para la instancia local. Las fotos disponibles en el legado tienen respaldo en la interfaz y las demás requieren cargar sus archivos al bucket de productos.
