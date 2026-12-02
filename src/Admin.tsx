import { lazy, Suspense, useEffect, useState, type FormEvent } from 'react'
import { Link, Navigate, useNavigate } from 'react-router-dom'
import { supabase } from './lib/supabase'
import { routes } from './router/routes'
import type { Database } from './types/database.types'

type Product = Database['public']['Tables']['productos']['Row']
type Category = Database['public']['Tables']['categorias']['Row']
type Order = Pick<Database['public']['Tables']['pedidos']['Row'], 'id' | 'nombre_cliente' | 'estado' | 'metodo_pago' | 'total' | 'creado_en'>
type OrderLine = Database['public']['Tables']['detalle_pedido']['Row']
type Special = Database['public']['Tables']['pedidos_especiales']['Row']
type Section = 'panel' | 'inventario' | 'pedidos' | 'reportes'
const Reports = lazy(() => import('./Reports'))
const states = ['Recibido', 'En Proceso', 'Listo', 'Entregado'] as const

export function Login() {
 const [message,setMessage]=useState(''); const [busy,setBusy]=useState(false); const navigate=useNavigate()
 async function submit(e:FormEvent<HTMLFormElement>) { e.preventDefault(); const form=new FormData(e.currentTarget); setBusy(true); setMessage(''); try { const {data,error}=await supabase.functions.invoke('login',{body:{email:String(form.get('login')??'').trim(),password:String(form.get('password')??'')}}); if(error||!data?.exito||!data.session) throw new Error('No fue posible iniciar sesión. Comprueba tus datos.'); const {error:sessionError}=await supabase.auth.setSession({access_token:data.session.access_token,refresh_token:data.session.refresh_token}); if(sessionError) throw sessionError; navigate(routes.panel,{replace:true}) } catch {setMessage('No fue posible iniciar sesión. Comprueba tus datos o intenta más tarde.')} finally {setBusy(false)} }
 return <main className="container py-5 form-container"><h1 className="section-title">Administración</h1><div className="section-divider"/><form onSubmit={submit}><label className="form-label" htmlFor="login">Correo o usuario</label><input className="form-control mb-3" id="login" name="login" required autoComplete="username"/><label className="form-label" htmlFor="password">Contraseña</label><input className="form-control mb-3" type="password" id="password" name="password" required autoComplete="current-password"/>{message&&<p role="alert" className="alert alert-danger">{message}</p>}<button disabled={busy} className="btn btn-emi-azul">{busy?'Ingresando…':'Ingresar'}</button></form></main>
}
export function Admin({section}:{section:Section}) {
 const [access,setAccess]=useState<'loading'|'admin'|'login'|'denied'|'error'>('loading'); const [products,setProducts]=useState<Product[]>([]); const [categories,setCategories]=useState<Category[]>([]); const [orders,setOrders]=useState<Order[]>([]); const [specials,setSpecials]=useState<Special[]>([]); const [loading,setLoading]=useState(false); const [message,setMessage]=useState(''); const [editing,setEditing]=useState<Product|null>(null); const [formKey,setFormKey]=useState(0)
 const [search, setSearch] = useState('')
 const [category, setCategory] = useState('')
 const [lowStock, setLowStock] = useState(false)
 const [orderState, setOrderState] = useState('')
 const [opened, setOpened] = useState<number | null>(null)
 const [lines, setLines] = useState<OrderLine[] | null>(null)
 const [linesFailed, setLinesFailed] = useState(false)
 useEffect(() => {
   if (opened === null) return
   const request = new AbortController()
   void supabase.from('detalle_pedido').select('*').eq('pedido_id', opened)
     .order('id').abortSignal(request.signal).then(({data, error}) => {
       if (request.signal.aborted) return
       setLinesFailed(Boolean(error))
       setLines(data ?? [])
     })
   return () => request.abort()
 }, [opened])
 function openOrder(id: number) {
   setLines(null)
   setLinesFailed(false)
   setOpened(opened === id ? null : id)
 }
 async function load(){setLoading(true);setMessage('');const [p,c,o,s]=await Promise.all([supabase.from('productos').select('*').order('nombre'),supabase.from('categorias').select('*').order('nombre'),supabase.from('pedidos').select('id,nombre_cliente,estado,metodo_pago,total,creado_en').order('creado_en',{ascending:false}),supabase.from('pedidos_especiales').select('*').order('creado_en',{ascending:false})]);if(p.error||c.error||o.error||s.error){setMessage('No se pudieron cargar los datos administrativos.');setLoading(false);return}setProducts(p.data??[]);setCategories(c.data??[]);setOrders(o.data??[]);setSpecials(s.data??[]);setLoading(false)}
 useEffect(()=>{let alive=true; async function check(){const {data:{session},error}=await supabase.auth.getSession(); if(!alive)return;if(error){setAccess('error');return}if(!session){setAccess('login');return} const result=await supabase.rpc('get_my_role');if(!alive)return;if(result.error){setAccess('error');return}setAccess(result.data==='admin'?'admin':'denied')}void check();return()=>{alive=false}},[])
 useEffect(()=>{if(access==='admin')void load()},[access])
 async function saveProduct(e:FormEvent<HTMLFormElement>){e.preventDefault();const f=new FormData(e.currentTarget);const payload={nombre:String(f.get('nombre')??'').trim(),categoria_id:Number(f.get('categoria')),subcategoria:String(f.get('subcategoria')??'').trim()||null,talla:String(f.get('talla')??'').trim()||null,precio:Number(f.get('precio')),stock_actual:Number(f.get('stock')),stock_minimo:Number(f.get('minimo')),imagen_path:String(f.get('imagen')??'').trim()||null,descripcion:String(f.get('descripcion')??'').trim()||null,requiere_texto:f.has('requiere_texto'),activo:f.has('activo')};if(!payload.nombre||!payload.categoria_id||payload.precio<=0||!Number.isInteger(payload.stock_actual)||!Number.isInteger(payload.stock_minimo)||payload.stock_actual<0||payload.stock_minimo<0){setMessage('Revisa los datos del producto.');return}setLoading(true);let result
   if (editing) {
     const update = supabase.from('productos').update(payload).eq('id', editing.id)
     const guarded = editing.actualizado_en === null
       ? update.is('actualizado_en', null)
       : update.eq('actualizado_en', editing.actualizado_en)
     result = await guarded.select('id').maybeSingle()
   } else {
     result = await supabase.from('productos').insert(payload).select('id').single()
   }
   if(result.error || !result.data){setMessage('No se pudo guardar el producto. Si cambió el stock, vuelve a cargarlo antes de editar.');setLoading(false);return}setEditing(null);setFormKey(x=>x+1);await load()}
 async function advance(order:Order){const next=states[states.indexOf(order.estado)+1];if(!next)return;setLoading(true);const {error}=await supabase.rpc('avanzar_estado',{p_pedido_id:order.id,p_estado:next});if(error){setMessage('No se pudo avanzar el pedido.');setLoading(false);return}await load()}
 async function advanceSpecial(order:Special){const index=states.findIndex(x=>x===order.estado);const next=states[index+1];if(!next)return;setLoading(true);const {data,error}=await supabase.from('pedidos_especiales').update({estado:next}).eq('id',order.id).eq('estado',order.estado).select('id');if(error||!data?.length){setMessage('No se pudo actualizar la solicitud; puede haber cambiado.');setLoading(false);return}await load()}
 if(access==='loading')return <main className="container py-5">Verificando acceso…</main>;if(access==='login')return <Navigate to={routes.login} replace/>;if(access==='denied')return <main className="container py-5"><h1>Acceso denegado</h1><p>Esta sección requiere una cuenta administradora.</p></main>;if(access==='error')return <main className="container py-5"><p role="alert">No se pudo verificar el acceso. Intenta más tarde.</p></main>
 const matchingProducts = products.filter(product =>
   (!category || String(product.categoria_id) === category) &&
   (!lowStock || product.stock_actual <= product.stock_minimo) &&
   product.nombre.toLocaleLowerCase('es').includes(search.trim().toLocaleLowerCase('es')))
 const today=new Date().toLocaleDateString('en-CA',{timeZone:'America/La_Paz'});const todayOrders=orders.filter(o=>new Date(o.creado_en).toLocaleDateString('en-CA',{timeZone:'America/La_Paz'})===today);
 return <main className="container py-5"><div className="d-flex flex-wrap justify-content-between align-items-center gap-3"><h1 className="section-title">{section==='panel'?'Panel de administración':section==='inventario'?'Inventario':section==='pedidos'?'Pedidos':'Reportes'}</h1><button className="btn btn-emi-outline" onClick={async()=>{await supabase.auth.signOut();setAccess('login')}}>Cerrar sesión</button></div><div className="section-divider"/><nav className="d-flex flex-wrap gap-3 mb-4" aria-label="Administración"><Link to={routes.panel}>Panel</Link><Link to={routes.inventario}>Inventario</Link><Link to={routes.pedidos}>Pedidos</Link><Link to={routes.reportes}>Reportes</Link></nav>{loading&&<p role="status">Cargando…</p>}{message&&<p role="alert" className="alert alert-danger">{message}</p>}
 {section==='panel'&&<div className="row g-3">{[['Ventas del día',`Bs. ${todayOrders.reduce((n,o)=>n+Number(o.total),0).toFixed(2)}`],['Pedidos pendientes',orders.filter(o=>o.estado==='Recibido'||o.estado==='En Proceso').length],['Pedidos hoy',todayOrders.length],['Alertas de stock',products.filter(p=>p.stock_actual<=p.stock_minimo).length]].map(([label,value])=><div className="col-sm-6 col-lg-3" key={label}><div className="feature p-3"><h2 className="h6">{label}</h2><strong>{value}</strong></div></div>)}</div>}
 {section==='inventario'&&<><h2 className="h5">{editing?'Editar producto':'Nuevo producto'}</h2><form key={formKey} onSubmit={saveProduct} className="row g-3 mb-5"><div className="col-md-6"><label className="form-label" htmlFor="product-name">Nombre</label><input id="product-name" name="nombre" className="form-control" defaultValue={editing?.nombre} required maxLength={120}/></div><div className="col-md-6"><label className="form-label" htmlFor="category-admin">Categoría</label><select id="category-admin" name="categoria" className="form-select" defaultValue={editing?.categoria_id??''} required><option value="">Seleccionar</option>{categories.map(c=><option value={c.id} key={c.id}>{c.nombre}</option>)}</select></div>{([['subcategoria','Subcategoría',editing?.subcategoria],['talla','Talla',editing?.talla],['imagen','Ruta de imagen',editing?.imagen_path],['descripcion','Descripción',editing?.descripcion]] as [string,string,string|null|undefined][]).map(([name,label,value])=><div className="col-md-6" key={name}><label className="form-label" htmlFor={`product-${name}`}>{label}</label><input className="form-control" id={`product-${name}`} name={name} defaultValue={value??''}/></div>)}{([['precio','Precio',editing?.precio??''],['stock','Stock actual',editing?.stock_actual??0],['minimo','Stock mínimo',editing?.stock_minimo??5]] as [string,string,string|number][]).map(([name,label,value])=><div className="col-md-4" key={name}><label className="form-label" htmlFor={`product-${name}`}>{label}</label><input className="form-control" id={`product-${name}`} name={name} type="number" min={name==='precio'?'0.01':'0'} step={name==='precio'?'0.01':'1'} defaultValue={value} required/></div>)}<div className="col-12"><label className="me-3"><input type="checkbox" name="activo" defaultChecked={editing?.activo??true}/> Activo</label><label><input type="checkbox" name="requiere_texto" defaultChecked={editing?.requiere_texto??false}/> Requiere texto</label></div><div className="col-12"><button disabled={loading} className="btn btn-emi-azul">Guardar</button>{editing&&<button type="button" className="btn btn-emi-outline ms-2" onClick={()=>{setEditing(null);setFormKey(x=>x+1)}}>Cancelar</button>}</div></form>
 <div className="row g-3 mb-3 align-items-end">
   <label className="col-md-5">Buscar producto<input className="form-control" value={search} onChange={event => setSearch(event.target.value)} /></label>
   <label className="col-md-4">Categoría<select className="form-select" value={category} onChange={event => setCategory(event.target.value)}><option value="">Todas</option>{categories.map(item => <option key={item.id} value={item.id}>{item.nombre}</option>)}</select></label>
   <label className="col-md-3"><input type="checkbox" checked={lowStock} onChange={event => setLowStock(event.target.checked)} /> Solo stock bajo</label>
 </div>
 {!loading && matchingProducts.length === 0 && <p>No hay productos con estos filtros.</p>}
 <div className="table-responsive"><table className="table table-emi"><thead><tr><th>Producto</th><th>Precio</th><th>Stock</th><th>Estado</th><th/></tr></thead><tbody>{matchingProducts.map(p=><tr key={p.id}><td>{p.nombre}</td><td>Bs. {Number(p.precio).toFixed(2)}</td><td>{p.stock_actual} / mínimo {p.stock_minimo}</td><td>{p.activo?'Activo':'Inactivo'}</td><td><button className="btn btn-emi-outline" onClick={()=>{setEditing(p);setFormKey(x=>x+1);window.scrollTo(0,0)}}>Editar</button></td></tr>)}</tbody></table></div></>}
  {section === 'pedidos' && <>
 <label className="d-block mb-3 catalog-filter">Estado del pedido<select className="form-select" value={orderState} onChange={event => setOrderState(event.target.value)}><option value="">Todos</option>{states.map(state => <option key={state}>{state}</option>)}</select></label>
 <div className="table-responsive">
   <table className="table table-emi">
     <thead><tr><th>Número</th><th>Cliente</th><th>Estado</th><th>Total</th><th>Acciones</th></tr></thead>
     <tbody>{orders.filter(order => !orderState || order.estado === orderState).map(order => <tr key={order.id}>
       <td>{order.id}</td><td>{order.nombre_cliente || 'Invitado'}</td><td>{order.estado}</td>
       <td>Bs. {Number(order.total).toFixed(2)}</td>
       <td className="d-flex flex-wrap gap-2">
         <button aria-expanded={opened === order.id} className="btn btn-emi-outline" onClick={() => openOrder(order.id)}>Detalle</button>
         {order.estado !== 'Entregado' && <button disabled={loading} className="btn btn-emi-outline" onClick={() => void advance(order)}>Avanzar estado</button>}
       </td>
     </tr>)}</tbody>
   </table>
 </div>
 {!loading && !orders.some(order => !orderState || order.estado === orderState) && <p>No hay pedidos con este estado.</p>}
 {opened !== null && <section className="feature p-3 mb-4">
   <h2 className="h5">Detalle del pedido #{opened}</h2>
   <p>Pago: {orders.find(order => order.id === opened)?.metodo_pago}</p>
   {linesFailed ? <p role="alert">No se pudo cargar el detalle.</p> : lines === null
     ? <p role="status">Cargando detalle…</p>
     : <ul>{lines.map(line => <li key={line.id}>{line.cantidad} × {products.find(product => product.id === line.producto_id)?.nombre ?? `Producto #${line.producto_id}`}
       {line.talla && ` · Talla ${line.talla}`}{line.texto_personalizado && ` · ${line.texto_personalizado}`} · Bs. {(line.cantidad * Number(line.precio_unitario)).toFixed(2)}</li>)}</ul>}
 </section>}
 <h2 className="h5 mt-5">Solicitudes especiales</h2>{specials.map(s=><article className="feature p-3 mb-3" key={s.id}><h3 className="h6">{s.tipo} · {s.nombre_cliente}</h3><p>CI: {s.ci} · {s.estado}</p><dl>{Object.entries(s.datos && typeof s.datos==='object' && !Array.isArray(s.datos)?s.datos:{}).map(([k,v])=><div key={k}><dt>{k.replaceAll('_',' ')}</dt><dd>{String(v??'')}</dd></div>)}</dl>{s.estado!=='Entregado'&&<button disabled={loading} className="btn btn-emi-outline" onClick={()=>void advanceSpecial(s)}>Avanzar estado</button>}</article>)}</>}
 {section === 'reportes' && <Suspense fallback={<p role="status">Cargando reportes…</p>}><Reports /></Suspense>}
 </main>
}
