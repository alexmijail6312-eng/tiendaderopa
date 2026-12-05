import { FunctionsHttpError } from '@supabase/supabase-js'
import { useEffect, useState, type FormEvent } from 'react'
import { Link, useNavigate, useSearchParams } from 'react-router-dom'
import { supabase } from './lib/supabase'
import { routes } from './router/routes'
import { productSize } from './lib/productSizes'

export type CartItem = { id:number; nombre:string; precio:number; cantidad:number; talla:string; texto_personalizado:string }
const key = 'tienda-emi-cart-v1'
export function readCart(): CartItem[] { try { const data: unknown=JSON.parse(localStorage.getItem(key) ?? '[]'); return Array.isArray(data) ? data.filter((x): x is CartItem => typeof x?.id === 'number' && typeof x?.nombre === 'string' && typeof x?.precio === 'number' && Number.isInteger(x?.cantidad) && x.cantidad > 0 && x.cantidad <= 99 && typeof x?.talla === 'string' && typeof x?.texto_personalizado === 'string') : [] } catch { return [] } }
function saveCart(items: CartItem[]) { localStorage.setItem(key,JSON.stringify(items)); window.dispatchEvent(new Event('cart-change')) }
export function addCart(item:CartItem) { const items=readCart(); const found=items.find(x=>x.id===item.id && x.talla===item.talla && x.texto_personalizado===item.texto_personalizado); if(found) found.cantidad=Math.min(99,found.cantidad+1); else items.push(item); saveCart(items) }
export function Cart() { const [items,setItems]=useState(readCart); const [busy,setBusy]=useState(false); const [error,setError]=useState(''); const navigate=useNavigate(); function change(next:CartItem[]) { setItems(next); saveCart(next) }
 async function submit(event: FormEvent<HTMLFormElement>) {
   event.preventDefault()
   if (!items.length || busy) return
   const form = new FormData(event.currentTarget)
   setBusy(true)
   setError('')
   try {
     const [products, categories] = await Promise.all([
       supabase.from('productos').select('id,talla,subcategoria,categoria_id').eq('activo', true).in('id', items.map(item => item.id)),
       supabase.from('categorias').select('id').eq('nombre', 'Uniformes Completos'),
     ])
     if (products.error || categories.error) {
       throw new Error('No se pudieron comprobar las tallas. Intenta nuevamente.')
     }
     const uniformCategories = new Set(categories.data.map(category => category.id))
     const productsById = new Map(products.data.map(product => [product.id, product]))
     const carrito = items.map(({ id, nombre, cantidad, talla, texto_personalizado }) => {
       const product = productsById.get(id)
       if (!product) throw new Error(`${nombre} ya no está disponible. Quítalo del carrito para continuar.`)
       const { fixed, options } = productSize(product, uniformCategories.has(product.categoria_id))
       const selected = talla.trim().toUpperCase()
       if (options.length && !options.includes(selected)) {
         throw new Error(`Quita ${nombre} del carrito y vuelve a agregarlo desde el catálogo con una talla válida.`)
       }
       return { id, cantidad, talla: fixed || (options.length ? selected : ''), texto_personalizado }
     })
     const { data: result, error: err } = await supabase.functions.invoke('crear-pedido', {
       body: { carrito, nombre_cliente: String(form.get('nombre') ?? '').trim(), metodo_pago: form.get('pago') },
     })
    if (err instanceof FunctionsHttpError) {
     const response = await err.context.json().catch(() => null)
     throw new Error(typeof response?.mensaje === 'string' ? response.mensaje : 'No se pudo procesar el pedido.')
   }
   if (err || !result?.exito || !result.pedido_id || !result.token) throw new Error('No se pudo procesar el pedido.'); saveCart([]); navigate(`${routes.confirmacion}?id=${encodeURIComponent(result.pedido_id)}&token=${encodeURIComponent(result.token)}`,{replace:true}) } catch(e) {setError(e instanceof Error ? e.message : 'No se pudo procesar el pedido.')} finally {setBusy(false)} }
 return <main className="container py-5"><h1 className="section-title">Carrito</h1><div className="section-divider"/>{!items.length ? <p>Tu carrito está vacío. <Link to={routes.catalogo}>Ver catálogo</Link></p> : <><div className="table-responsive"><table className="table"><thead><tr><th>Producto</th><th>Cantidad</th><th>Subtotal estimado</th><th/></tr></thead><tbody>{items.map((item,i)=><tr key={`${item.id}-${i}`}><td>{item.nombre}{item.talla && <div>Talla: {item.talla}</div>}{item.texto_personalizado && <div>Texto: {item.texto_personalizado}</div>}</td><td><input aria-label={`Cantidad de ${item.nombre}`} className="form-control" type="number" min="1" max="99" value={item.cantidad} onChange={e=>{const n=Number(e.target.value); if(Number.isInteger(n)&&n>=1&&n<=99) change(items.map((x,j)=>i===j?{...x,cantidad:n}:x))}}/></td><td>Bs. {(item.precio*item.cantidad).toFixed(2)}</td><td><button className="btn btn-emi-outline" onClick={()=>change(items.filter((_,j)=>i!==j))}>Quitar</button></td></tr>)}</tbody></table></div><p className="fw-bold">Total estimado: Bs. {items.reduce((a,x)=>a+x.precio*x.cantidad,0).toFixed(2)}</p><p>El precio y la disponibilidad se confirman al realizar el pedido.</p><form onSubmit={submit}><label className="form-label" htmlFor="cart-name">Nombre</label><input className="form-control mb-3" id="cart-name" name="nombre" maxLength={100}/><label className="form-label" htmlFor="cart-payment">Método de pago</label><select id="cart-payment" name="pago" className="form-select mb-3"><option>Caja</option><option>Transferencia</option><option>Efectivo</option></select>{error && <p className="alert alert-danger" role="alert">{error}</p>}<button disabled={busy} className="btn btn-emi-azul">{busy?'Procesando…':'Confirmar pedido'}</button></form></>}</main>
}
type Order={id:number; estado:string; total:number; metodo_pago:string; nombre_cliente:string|null; detalle_pedido:{id:number; cantidad:number; precio_unitario:number; talla:string|null; texto_personalizado:string|null; productos:{nombre:string}|null}[]}
export function Confirmation() {
  const [params] = useSearchParams()
  const id = params.get('id')
  const token = params.get('token')
  const [order, setOrder] = useState<Order | null>(null)
  const [status, setStatus] = useState<'loading' | 'ready' | 'error'>('loading')

  useEffect(() => {
    let active = true
    setOrder(null)
    if (!id || !token) {
      setStatus('error')
      return
    }

    const query = new URLSearchParams({ id, token })
    setStatus('loading')
    async function load() {
      try {
        const { data, error } = await supabase.functions.invoke(`confirmar-pedido?${query}`, { method: 'GET' })
        if (!active) return
        if (error || !data?.exito || !data.pedido) {
          setStatus('error')
          return
        }
        setOrder(data.pedido as Order)
        setStatus('ready')
      } catch {
        if (active) setStatus('error')
      }
    }
    void load()
    return () => { active = false }
  }, [id, token])

  return <main className="container py-5">
    <h1 className="section-title">Confirmación de pedido</h1>
    <div className="section-divider" />
    {status === 'loading' && <p role="status">Consultando pedido…</p>}
    {status === 'error' && <p role="alert">No se pudo consultar el pedido. Revisa el enlace e inténtalo de nuevo.</p>}
    {order && <>
      <p>Pedido #{order.id} · {order.estado}</p>
      <p>Pago: {order.metodo_pago}</p>
      <ul>{order.detalle_pedido.map(line => <li key={line.id}>
        {line.productos?.nombre ?? 'Producto'} × {line.cantidad}
        {line.talla && ` · Talla ${line.talla}`}
        {line.texto_personalizado && ` · ${line.texto_personalizado}`}
        {' — Bs. '}{(line.precio_unitario * line.cantidad).toFixed(2)}
      </li>)}</ul>
      <p className="fw-bold mt-3">Total: Bs. {Number(order.total).toFixed(2)}</p>
      <p>Guarda esta dirección para consultar tu pedido.</p>
    </>}
  </main>
}
