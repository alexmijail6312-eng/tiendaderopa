import { useEffect, useState, useSyncExternalStore, type FormEvent } from 'react'
import { BrowserRouter, Link, NavLink, Route, Routes, useLocation } from 'react-router-dom'
import { supabase } from './lib/supabase'
import { routes } from './router/routes'
import { clothingSizes, productSize } from './lib/productSizes'
import type { Database } from './types/database.types'
import './styles/public.css'
import { Cart, Confirmation, addCart, readCart } from './Cart'
import { Admin, Login } from './Admin'
import ProductImage from './ProductImage'
import heroPhoto from '../shared/img/hero/accesorios-grados.jpg'
import sportsPhoto from './assets/catalogo/camiseta-deportiva.jpg'
import suitPhoto from './assets/catalogo/saco-emi.jpg'
import patchPhoto from './assets/catalogo/apache-tropa.jpg'

type Product = Database['public']['Tables']['productos']['Row']
type Category = Database['public']['Tables']['categorias']['Row']
type Kind = 'deportivo' | 'traje_medida' | 'multicam'
const special = [
  { path: routes.deportivo, title: 'Uniforme deportivo', kind: 'deportivo', photo: sportsPhoto },
  { path: routes.trajeMedida, title: 'Traje a medida', kind: 'traje_medida', photo: suitPhoto },
  { path: routes.multicam, title: 'Multicam', kind: 'multicam', photo: patchPhoto },
] as const

function subscribeCart(notify: () => void) {
  window.addEventListener('cart-change', notify)
  window.addEventListener('storage', notify)
  return () => {
    window.removeEventListener('cart-change', notify)
    window.removeEventListener('storage', notify)
  }
}

function cartQuantity() {
  return readCart().reduce((quantity, item) => quantity + item.cantidad, 0)
}

function Layout({ children }: { children: React.ReactNode }) {
  const quantity = useSyncExternalStore(subscribeCart, cartQuantity)
  return <>
    <header className="public-header">
      <div className="container store-nav">
        <Link to={routes.home} className="brand" aria-label="Tienda EMI, inicio">
          <strong>EMI</strong><span>Tienda<br/>institucional</span>
        </Link>
        <nav className="store-sections" aria-label="Navegación principal">
          <NavLink to={routes.home} end>Inicio</NavLink>
          <NavLink to={routes.catalogo}>Catálogo</NavLink>
          <Link to="/#pedidos-especiales">Pedidos especiales</Link>
        </nav>
        <nav className="store-actions" aria-label="Carrito y administración">
          <NavLink to={routes.login} aria-label="Administración" title="Administración"><i className="bi bi-person" aria-hidden="true"/></NavLink>
          <NavLink to={routes.carrito} className="cart-link" aria-label={`Carrito, ${quantity} ${quantity === 1 ? 'unidad' : 'unidades'}`}>
            <i className="bi bi-bag" aria-hidden="true"/> Carrito
            {quantity > 0 && <span className="cart-quantity" key={quantity} aria-hidden="true">{quantity}</span>}
          </NavLink>
        </nav>
      </div>
    </header>
    {children}
    <footer className="public-footer"><div className="container">
      <strong>Tienda EMI</strong><span>Escuela Militar de Ingeniería · Bolivia</span>
    </div></footer>
  </>
}

function Banner({ title, subtitle }: { title: string; subtitle: string }) {
  return <div className="public-banner"><div className="container">
    <h1>{title}</h1><p>{subtitle}</p>
  </div></div>
}

function Home() {
  const { hash, key } = useLocation()
  useEffect(() => {
    if (hash === '#pedidos-especiales') document.getElementById('pedidos-especiales')?.scrollIntoView()
  }, [hash, key])

  return <main className="store-home">
    <section className="store-hero" aria-labelledby="home-title">
      <div className="hero-photo"><img src={heroPhoto} alt="Bandera boliviana bordada en la manga de un uniforme" /></div>
      <div className="container hero-inner">
        <div className="hero-copy">
          <p className="hero-school">Escuela Militar de Ingeniería</p>
          <h1 id="home-title">Tienda <em>institucional</em></h1>
          <p className="hero-description">Uniformes, distintivos y accesorios de la EMI de Bolivia.</p>
          <Link className="btn btn-emi-oro hero-cta" to={routes.catalogo}>Ver catálogo <i className="bi bi-arrow-right" aria-hidden="true"/></Link>
        </div>
      </div>
    </section>
    <section className="container special-section" id="pedidos-especiales" aria-labelledby="special-title">
      <h2 id="special-title">Pedidos especiales</h2>
      <div className="special-grid">{special.map(item =>
        <Link key={item.kind} className={`special-card special-${item.kind}`} to={item.path}>
          <div className="special-image"><img src={item.photo} alt=""/></div>
          <div className="special-caption"><h3>{item.title}</h3><span>Solicitar <i className="bi bi-arrow-up-right" aria-hidden="true"/></span></div>
        </Link>
      )}</div>
    </section>
  </main>
}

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
 const visibleCount = filter ? products.filter(product => String(product.categoria_id) === filter).length : products.length
 return <><Banner title="Catálogo institucional" subtitle="Uniformes, distintivos y accesorios de la Escuela Militar de Ingeniería de Bolivia."/>
 <main className="container py-5 catalog-page">
   <div className="catalog-toolbar">
     <div className="catalog-picker">
       <label htmlFor="category" className="form-label"><i className="bi bi-sliders" aria-hidden="true"/> Categoría</label>
       <select id="category" className="form-select" value={filter} onChange={e=>setFilter(e.target.value)}>
         <option value="">Todas las categorías</option>
         {categories.map(c=><option key={c.id} value={c.id}>{c.nombre}</option>)}
       </select>
     </div>
     {status === 'ready' && <span className="catalog-count" role="status">{visibleCount} {visibleCount === 1 ? 'producto' : 'productos'}</span>}
   </div>
 {status==='loading' && <p role="status">Cargando productos…</p>}{status==='error' && <div role="alert"><p>{loadError}</p><button type="button" className="btn btn-emi-outline" onClick={() => setAttempt(n => n + 1)}>Reintentar</button></div>}{status==='ready' && products.length===0 && <p>No hay productos disponibles.</p>}{status==='ready' && categories.filter(c=>!filter || String(c.id)===filter).map(c=>{const items=products.filter(p=>p.categoria_id===c.id); return <section key={c.id} className="mb-5"><h2 className="section-title">{c.nombre}</h2><div className="section-divider"/>{items.length===0 ? <p>No hay productos en esta categoría.</p> : <div className="row g-4">{items.map(p=><div key={p.id} className="col-sm-6 col-lg-3"><article className="card product-card h-100"><ProductImage key={p.imagen_path} path={p.imagen_path}/><div className="card-body"><h3 className="h6 fw-bold">{p.nombre}</h3>{p.descripcion && <p className="small text-muted">{p.descripcion}</p>}<p className="product-price mb-1">Bs. {Number(p.precio).toFixed(2)}</p><span className={p.stock_actual > 0 ? "stock-label in-stock" : "stock-label"}>{p.stock_actual > 0 ? 'Disponible' : 'Agotado'}</span><AddProduct product={p} isUniform={c.nombre === "Uniformes Completos"}/></div></article></div>)}</div>}</section>})}</main></>
}
function AddProduct({ product, isUniform }: { product: Product; isUniform: boolean }) {
  const [size, setSize] = useState('')
  const [text, setText] = useState('')
  const [message, setMessage] = useState('')
  const { fixed, options } = productSize(product, isUniform)

  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (product.stock_actual <= 0) return
    if (options.length && !options.includes(size)) {
      setMessage('Selecciona una talla.')
      return
    }
    if (product.requiere_texto && text.trim().length < 2) {
      setMessage('Ingresa al menos dos caracteres para personalizar el producto.')
      return
    }
    addCart({
      id: product.id,
      nombre: product.nombre,
      precio: Number(product.precio),
      cantidad: 1,
      talla: fixed || size,
      texto_personalizado: text.trim(),
    })
    setMessage('Agregado al carrito.')
  }

  return <form className="mt-3" onSubmit={submit}>
    {fixed && <p className="mb-2">Talla: {fixed}</p>}
    {options.length > 0 && <>
      <label className="form-label" htmlFor={`talla-${product.id}`}>Talla</label>
      <select id={`talla-${product.id}`} className="form-select mb-2" required value={size}
        onChange={event => { setSize(event.target.value); setMessage('') }}>
        <option value="">Selecciona una talla</option>
        {options.map(option => <option key={option}>{option}</option>)}
      </select>
    </>}
    {product.requiere_texto && <>
      <label className="form-label" htmlFor={`texto-${product.id}`}>Texto personalizado</label>
      <input id={`texto-${product.id}`} className="form-control mb-2" maxLength={50} required value={text}
        onChange={event => { setText(event.target.value); setMessage('') }}/>
    </>}
    <button className="btn btn-emi-azul" disabled={product.stock_actual <= 0}>Agregar</button>
    <p role="status">{message}</p>
  </form>
}

const sizes = clothingSizes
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
