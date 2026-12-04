import type { Database } from '../types/database.types'

type Product = Database['public']['Tables']['productos']['Row']
type SizeDetails = Pick<Product, 'talla' | 'subcategoria'>

export const clothingSizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL']
const shoeSizes = Array.from({ length: 11 }, (_, index) => String(35 + index))
const clothingGroups = new Set([
  'uniformes de asistencia', 'prendas de asistencia', 'uniformes especiales', 'uniformes deportivos',
])

export function productSize(product: SizeDetails, isUniform: boolean) {
  const fixed = product.talla?.trim() ?? ''
  const group = product.subcategoria?.trim().toLowerCase() ?? ''
  const options = fixed ? [] : group === 'calzado' ? shoeSizes
    : isUniform || clothingGroups.has(group) ? clothingSizes : []
  return { fixed, options }
}
