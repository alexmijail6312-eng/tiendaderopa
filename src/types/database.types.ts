/**
 * Tipos base del esquema Supabase.
 * Serán sobrescritos por:
 *   npm run db:types
 * una vez que las migraciones estén aplicadas.
 */

export type Json =
  | string
  | number
  | boolean
  | null
  | { [key: string]: Json | undefined }
  | Json[]

export interface Database {
  public: {
    Tables: {
      profiles: {
        Row: {
          id: string
          usuario: string
          nombre_completo: string
          rol: 'admin' | 'cadete'
          intentos_fallidos: number
          bloqueado_hasta: string | null
          creado_en: string
        }
        Insert: {
          id: string
          usuario: string
          nombre_completo: string
          rol?: 'admin' | 'cadete'
          intentos_fallidos?: number
          bloqueado_hasta?: string | null
          creado_en?: string
        }
        Update: {
          usuario?: string
          nombre_completo?: string
          rol?: 'admin' | 'cadete'
          intentos_fallidos?: number
          bloqueado_hasta?: string | null
        }
        Relationships: []
      }
      categorias: {
        Row: { id: number; nombre: string }
        Insert: { id?: number; nombre: string }
        Update: { id?: number; nombre?: string }
        Relationships: []
      }
      productos: {
        Row: {
          id: number
          nombre: string
          categoria_id: number
          subcategoria: string | null
          talla: string | null
          precio: number
          stock_actual: number
          stock_minimo: number
          imagen_path: string | null
          descripcion: string | null
          requiere_texto: boolean
          activo: boolean
          creado_en: string
          actualizado_en: string | null
        }
        Insert: {
          id?: number
          nombre: string
          categoria_id: number
          subcategoria?: string | null
          talla?: string | null
          precio: number
          stock_actual?: number
          stock_minimo?: number
          imagen_path?: string | null
          descripcion?: string | null
          requiere_texto?: boolean
          activo?: boolean
        }
        Update: {
          nombre?: string
          categoria_id?: number
          subcategoria?: string | null
          talla?: string | null
          precio?: number
          stock_actual?: number
          stock_minimo?: number
          imagen_path?: string | null
          descripcion?: string | null
          requiere_texto?: boolean
          activo?: boolean
        }
        Relationships: []
      }
      pedidos: {
        Row: {
          id: number
          usuario_id: string | null
          nombre_cliente: string | null
          estado: 'Recibido' | 'En Proceso' | 'Listo' | 'Entregado'
          metodo_pago: 'Caja' | 'Transferencia' | 'Efectivo'
          total: number
          token_confirmacion: string
          creado_en: string
        }
        Insert: {
          id?: number
          usuario_id?: string | null
          nombre_cliente?: string | null
          estado?: 'Recibido' | 'En Proceso' | 'Listo' | 'Entregado'
          metodo_pago: 'Caja' | 'Transferencia' | 'Efectivo'
          total?: number
          token_confirmacion?: string
          creado_en?: string
        }
        Update: {
          estado?: 'Recibido' | 'En Proceso' | 'Listo' | 'Entregado'
          nombre_cliente?: string | null
          total?: number
        }
        Relationships: []
      }
      detalle_pedido: {
        Row: {
          id: number
          pedido_id: number
          producto_id: number
          cantidad: number
          precio_unitario: number
          talla: string | null
          texto_personalizado: string | null
        }
        Insert: {
          id?: number
          pedido_id: number
          producto_id: number
          cantidad: number
          precio_unitario: number
          talla?: string | null
          texto_personalizado?: string | null
        }
        Update: {
          cantidad?: number
          precio_unitario?: number
          talla?: string | null
          texto_personalizado?: string | null
        }
        Relationships: []
      }
      pedidos_especiales: {
        Row: {
          id: number
          tipo: 'deportivo' | 'traje_medida' | 'multicam'
          usuario_id: string | null
          nombre_cliente: string
          ci: string
          datos: Json
          estado: string
          creado_en: string
        }
        Insert: {
          id?: number
          tipo: 'deportivo' | 'traje_medida' | 'multicam'
          usuario_id?: string | null
          nombre_cliente: string
          ci: string
          datos?: Json
          estado?: string
          creado_en?: string
        }
        Update: {
          estado?: string
          datos?: Json
        }
        Relationships: []
      }
    }
    Views: { [_ in never]: never }
    Functions: {
      reporte_tienda: { Args: Record<PropertyKey, never>; Returns: Json }
      get_my_role: {
        Args: Record<PropertyKey, never>
        Returns: string
      }
      crear_pedido: {
        Args: {
          p_items: Json
          p_metodo_pago: string
          p_nombre_cliente?: string | null
          p_usuario_id?: string | null
        }
        Returns: Array<{
          pedido_id: number
          token_confirmacion: string
          total: number
        }>
      }
      avanzar_estado: {
        Args: { p_pedido_id: number; p_estado: string }
        Returns: boolean
      }
    }
    Enums: { [_ in never]: never }
    CompositeTypes: { [_ in never]: never }
  }
}
