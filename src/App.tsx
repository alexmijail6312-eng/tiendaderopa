import { useEffect, useState, type FormEvent } from 'react'
import { BrowserRouter, Link, Route, Routes } from 'react-router-dom'
import { supabase } from './lib/supabase'
import { routes } from './router/routes'
import type { Database } from './types/database.types'
import './styles/public.css'
import { Cart, Confirmation, addCart } from './Cart'
import { Admin, Login } from './Admin'
import ProductImage from './ProductImage'

type Product = Database['public']['Tables']['productos']['Row']
type Category = Database['public']['Tables']['categorias']['Row']
type Kind = 'deportivo' | 'traje_medida' | 'multicam'
const special = [ { path: routes.deportivo, title: 'Uniforme deportivo', kind: 'deportivo' }, { path: routes.trajeMedida, title: 'Traje a medida', kind: 'traje_medida' }, { path: routes.multicam, title: 'Multicam', kind: 'multicam' } ] as const
function Layout({ children }: { children: React.ReactNode }) {
  return <><header className="public-header"><div className="container py-3 d-flex flex-wrap align-items-center justify-content-between gap-3"><Link to={routes.home} className="brand">TIENDA <span>EMI</span></Link><nav aria-label="Navegación principal" className="d-flex flex-wrap gap-3"><Link to={routes.catalogo}>Catálogo</Link><Link to={routes.carrito}>Carrito</Link><Link to={routes.login}>Administración</Link>{special.map(x => <Link key={x.path} to={x.path}>{x.title}</Link>)}</nav></div></header>{children}<footer className="public-footer"><div className="container">Tienda Institucional EMI</div></footer></>
}
function Banner({ title, subtitle }: { title: string; subtitle: string }) { return <div className="public-banner"><div className="container"><p className="mb-1 text-emi-oro fw-bold">TIENDA INSTITUCIONAL EMI</p><h1>{title}</h1><p className="mb-0">{subtitle}</p></div></div> }
function Home() { return <><Banner title="Bienvenido a la Tienda EMI" subtitle="Uniformes, distintivos y artículos institucionales." /><main className="container py-5"><h2 className="section-title">Nuestros productos</h2><div className="section-divider"/><div className="row g-4"><div className="col-md-6"><div className="feature p-4 h-100"><h3>Catálogo institucional</h3><p>Conoce nuestros uniformes, insignias, accesorios e insumos.</p><Link className="btn btn-emi-azul" to={routes.catalogo}>Ver catálogo</Link></div></div>{special.map(x => <div className="col-md-6" key={x.path}><div className="feature p-4 h-100"><h3>{x.title}</h3><p>Completa el formulario para solicitar tu pedido.</p><Link className="btn btn-emi-outline" to={x.path}>Solicitar</Link></div></div>)}</div></main></> }
function Catalog() {
 const [products,setProducts] = useState<Product[]>([]); const [categories,setCategories] = useState<Category[]>([]); const [status,setStatus] = useState('loading'); const [filter,setFilter] = useState('')
 const [attempt, setAttempt] = useState(0)
 const [loadError, setLoadError] = useState('')
 useEffect(() => {
   const request = new AbortController()
   setStatus('loading')
   async function load() {
     const [products, categories] = await Promise.all([
       supabase.from('productos').select('*').eq('activo', true).order('nombre').abortSignal(request.signal),
       supabase.from('categorias').select('*').order('id').abortSignal(request.signal),
     ])
     if (request.signal.aborted) return
     const failed = [products, categories].find(result => result.error)
     if (failed) {
       let message = 'No se pudo cargar el catálogo. Intenta nuevamente más tarde.'
       if (failed.status === 0) message = 'No se pudo conectar con Supabase. Revisa tu conexión y la URL del proyecto.'
       if (failed.status === 401 || failed.status === 403) message = 'Supabase rechazó el acceso al catálogo. Revisa la clave pública y los permisos de lectura del proyecto.'
       setLoadError(message)
       setStatus('error')
       return
     }
     setProducts(products.data ?? [])
     setCategories(categories.data ?? [])
     setStatus('ready')
   }
   void load()
   return () => request.abort()
 }, [attempt])
 return <><Banner title="Catálogo institucional" subtitle="Uniformes, distintivos y accesorios de la Escuela Militar de Ingeniería de Bolivia."/><main className="container py-5"><label htmlFor="category" className="form-label fw-bold">Categoría</label><select id="category" className="form-select catalog-filter mb-4" value={filter} onChange={e=>setFilter(e.target.value)}><option value="">Todas las categorías</option>{categories.map(c=><option key={c.id} value={c.id}>{c.nombre}</option>)}</select>{status==='loading' && <p role="status">Cargando productos…</p>}{status==='error' && <div role="alert"><p>{loadError}</p><button type="button" className="btn btn-emi-outline" onClick={() => setAttempt(n => n + 1)}>Reintentar</button></div>}{status==='ready' && products.length===0 && <p>No hay productos disponibles.</p>}{status==='ready' && categories.filter(c=>!filter || String(c.id)===filter).map(c=>{const items=products.filter(p=>p.categoria_id===c.id); return <section key={c.id} className="mb-5"><h2 className="section-title">{c.nombre}</h2><div className="section-divider"/>{items.length===0 ? <p>No hay productos en esta categoría.</p> : <div className="row g-4">{items.map(p=><div key={p.id} className="col-sm-6 col-lg-3"><article className="card product-card h-100"><ProductImage key={p.imagen_path} path={p.imagen_path}/><div className="card-body"><h3 className="h6 fw-bold">{p.nombre}</h3>{p.descripcion && <p className="small text-muted">{p.descripcion}</p>}<p className="product-price mb-1">Bs. {Number(p.precio).toFixed(2)}</p><span className="small">{p.stock_actual > 0 ? 'Disponible' : 'Agotado'}</span><AddProduct product={p}/></div></article></div>)}</div>}</section>})}</main></>
}
function AddProduct({product}:{product:Product}) { const [talla,setTalla]=useState(''); const [texto,setTexto]=useState(''); const [message,setMessage]=useState(''); return <div className="mt-3">{product.talla && <p>Talla: {product.talla}</p>}{!product.talla && <><label className="form-label" htmlFor={`talla-${product.id}`}>Talla (opcional)</label><input id={`talla-${product.id}`} className="form-control mb-2" maxLength={10} value={talla} onChange={e=>setTalla(e.target.value)}/></>}{product.requiere_texto && <><label className="form-label" htmlFor={`texto-${product.id}`}>Texto personalizado</label><input id={`texto-${product.id}`} className="form-control mb-2" maxLength={50} value={texto} onChange={e=>setTexto(e.target.value)}/></>}<button className="btn btn-emi-azul" disabled={product.stock_actual<=0} onClick={()=>{if(product.requiere_texto && texto.trim().length<2){setMessage('Ingresa el texto personalizado.');return} addCart({id:product.id,nombre:product.nombre,precio:Number(product.precio),cantidad:1,talla:product.talla ?? talla.trim(),texto_personalizado:texto.trim()}); setMessage('Agregado al carrito.')}}>Agregar</button><p role="status">{message}</p></div> }
const sizes=['XS','S','M','L','XL','XXL']
type Field = { name:string; label:string; options?:string[]; required?:boolean; type?:string; maxLength?:number }
const common:Field[]=[{name:'nombre',label:'Nombre completo',required:true,maxLength:120},{name:'ci',label:'N° CI',required:true,maxLength:30}]
const fields:Record<Kind,Field[]> = {
 deportivo:[{name:'anio',label:'Año',options:['1°','2°','3°','4°','5°']},{name:'talla_camiseta',label:'Talla camiseta',options:sizes,required:true},{name:'talla_pantalon',label:'Talla pantalón corto',options:sizes,required:true},{name:'color',label:'Color preferido',options:['Azul Institucional','Blanco','Negro']},{name:'nombre_bordado',label:'Nombre a bordar',maxLength:20},{name:'numero_id',label:'Número de identificación'}],
 traje_medida:[{name:'telefono',label:'Teléfono',type:'tel'},{name:'grado',label:'Grado / cargo'},{name:'tipo_traje',label:'Tipo de traje',options:['Asistencia Hombre','Asistencia Dama','Gala Completo','Traje de Salida','Lunes Completo'],required:true},{name:'urgencia',label:'Urgencia',options:['Normal','Urgente']},...['Pecho','Cintura','Cadera','Hombro','Largo saco','Manga','Tiro','Largo pantalón'].map(x=>({name:x.toLowerCase().replace(' ','_'),label:`${x} (cm)`,type:'number'})),{name:'tela',label:'Tela preferida',options:['Gabardina estándar','Gabardina premium','Lana fría']},{name:'metodo_pago',label:'Método de pago preferido',options:['Pago en Caja','Transferencia','Efectivo al Recoger']}],
 multicam:[{name:'grado',label:'Grado / año'},{name:'talla_saco',label:'Talla saco',options:sizes,required:true},{name:'talla_pantalon',label:'Talla pantalón',options:sizes},{name:'color_base',label:'Color base',options:['Multicam','Verde Olivo','Negro Táctico']}],
}
function SpecialForm({kind,title}:{kind:Kind; title:string}) {
 const [status,setStatus]=useState<'idle'|'sending'|'success'|'error'>('idle')
 async function submit(e:FormEvent<HTMLFormElement>) { e.preventDefault(); const form=e.currentTarget; const values=Object.fromEntries(new FormData(form).entries()); const nombre=String(values.nombre ?? '').trim(); const ci=String(values.ci ?? '').trim(); if (!nombre || !ci) return; delete values.nombre; delete values.ci; setStatus('sending'); const { data: { user }, error: authError }=await supabase.auth.getUser(); if (authError && authError.name !== 'AuthSessionMissingError') {setStatus('error');return} const {error}=await supabase.from('pedidos_especiales').insert({tipo:kind,nombre_cliente:nombre,ci,usuario_id:user?.id ?? null,datos:values as Record<string,string>}); if(error){setStatus('error');return} form.reset(); setStatus('success') }
 return <><Banner title={title} subtitle="Solicitud de pedido especial"/><main className="container py-5 form-container"><h2 className="section-title">Formulario de pedido</h2><div className="section-divider"/><p>Completa tus datos y los detalles de tu solicitud.</p>{kind==='traje_medida' && <p className="alert alert-warning">Si no conoces tus medidas, puedes dejarlas en blanco para tomarlas en tienda.</p>}{status==='success' && <p className="alert alert-success" role="status">Tu solicitud se registró correctamente.</p>}{status==='error' && <p className="alert alert-danger" role="alert">No se pudo registrar la solicitud. Intenta nuevamente más tarde.</p>}<form onSubmit={submit}><div className="row g-3">{[...common,...fields[kind]].map(f=><div className="col-md-6" key={f.name}><label className="form-label" htmlFor={f.name}>{f.label}{f.required && ' *'}</label>{f.options ? <select className="form-select" id={f.name} name={f.name} required={f.required}><option value="">Seleccionar</option>{f.options.map(o=><option key={o}>{o}</option>)}</select> : <input className="form-control" id={f.name} name={f.name} type={f.type ?? 'text'} required={f.required} maxLength={f.maxLength ?? 120} min={f.type==='number' ? '0' : undefined} step={f.type==='number' ? '0.1' : undefined}/>}</div>)}<div className="col-12"><label htmlFor="observaciones" className="form-label">Observaciones</label><textarea id="observaciones" name="observaciones" className="form-control" rows={3} maxLength={1000}/></div><div className="col-12"><button className="btn btn-emi-azul" disabled={status==='sending'}>{status==='sending' ? 'Enviando…' : 'Enviar solicitud'}</button></div></div></form></main></>
}
export default function App() { return <BrowserRouter basename={import.meta.env.BASE_URL} future={{ v7_startTransition: true, v7_relativeSplatPath: true }}><Layout><Routes><Route path={routes.home} element={<Home/>}/><Route path={routes.catalogo} element={<Catalog/>}/><Route path={routes.carrito} element={<Cart/>}/><Route path={routes.confirmacion} element={<Confirmation/>}/><Route path={routes.login} element={<Login/>}/><Route path={routes.panel} element={<Admin section="panel"/>}/><Route path={routes.inventario} element={<Admin section="inventario"/>}/><Route path={routes.pedidos} element={<Admin section="pedidos"/>}/><Route path={routes.reportes} element={<Admin section="reportes"/>}/>{special.map(x=><Route key={x.path} path={x.path} element={<SpecialForm key={x.kind} kind={x.kind} title={x.title}/>}/>)}<Route path="*" element={<main className="container py-5"><h1>Página no encontrada</h1><Link to={routes.home}>Volver al inicio</Link></main>}/></Routes></Layout></BrowserRouter> }
