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

`main` contiene la aplicación PHP. Para instalar la versión React, clona la rama `transformado-a-react`:

```bash
git clone --branch transformado-a-react https://github.com/alexmijail6312-eng/tiendaderopa.git
cd tiendaderopa
```

Si ya clonaste el repositorio, cambia de rama con `git switch transformado-a-react`. Usa Node.js 22 o superior. Puedes comprobar la versión con `node -v`. En Windows, ejecuta npm desde una unidad local o dentro de la terminal de WSL si el proyecto está en Linux.

Copia `.env.example` a `.env.local` en la raíz del proyecto (`cp .env.example .env.local` en Bash o `Copy-Item .env.example .env.local` en PowerShell). Para conectarte al catálogo compartido, solicita al responsable de Tienda EMI estos dos valores **del mismo proyecto**:

| Variable | Valor |
| --- | --- |
| `VITE_SUPABASE_URL` | La URL del proyecto Supabase. |
| `VITE_SUPABASE_ANON_KEY` | La clave pública `sb_publishable_…` o la clave `anon` del mismo proyecto. |

`.env.local` está ignorado por Git y se configura en cada equipo. La plantilla trae valores de ejemplo. Las dos variables del frontend son públicas por diseño. La clave `service_role`, una clave `sb_secret_…` y las contraseñas deben mantenerse fuera del frontend.

```bash
npm ci
npm run dev
```

Mantén abierta la terminal de Vite y abre la dirección que aparece junto a `Local` (por defecto [la tienda local](http://127.0.0.1:5173/tienda-emi/)). Cada compañero debe iniciar el servidor en su propio equipo. Si recibiste el archivo `.env.para-amigos`, guárdalo como `.env.local` junto a `package.json`, con ese nombre exacto. Reinicia Vite después de cambiarlo. El navegador mostrará los pasos de configuración si falta algún valor o si todavía se usan los ejemplos. Para usar el catálogo compartido basta con configurar las dos variables. Los comandos de Supabase local son solo para levantar una base independiente.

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
