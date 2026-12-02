/** Rutas públicas y administrativas de la SPA. */
export const routes = {
  home: '/',
  catalogo: '/tienda',
  deportivo: '/deportivo',
  trajeMedida: '/traje-a-medida',
  multicam: '/multicam',
  carrito: '/carrito',
  confirmacion: '/pedido/confirmacion',
  login: '/admin/login',
  panel: '/admin',
  inventario: '/admin/inventario',
  pedidos: '/admin/pedidos',
  reportes: '/admin/reportes',
} as const

export type AppRoute = (typeof routes)[keyof typeof routes]
