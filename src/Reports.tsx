import { useEffect, useRef, useState } from 'react'
import { BarController, BarElement, CategoryScale, Chart, LinearScale, Tooltip } from 'chart.js'
import { supabase } from './lib/supabase'

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip)

type Point = { nombre: string; valor: number }
type Report = {
  indicadores: { total: number; pedidos: number; promedio: number; entregados: number }
  por_dia: { fecha: string; valor: number }[]
  por_categoria: Point[]
  por_producto: Point[]
  por_pago: Point[]
}
const money = (value: number) => `Bs. ${Number(value).toFixed(2)}`

function Series({ title, points, currency }: { title: string; points: Point[]; currency?: boolean }) {
  const canvas = useRef<HTMLCanvasElement>(null)
  useEffect(() => {
    if (!canvas.current || points.length === 0) return
    const chart = new Chart(canvas.current, {
      type: 'bar',
      data: {
        labels: points.map(point => point.nombre),
        datasets: [{
          data: points.map(point => point.valor),
          backgroundColor: '#002d62',
        }],
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true, ticks: currency ? { callback: value => money(Number(value)) } : { precision: 0 } } },
      },
    })
    return () => chart.destroy()
  }, [points, currency])

  return (
    <section className="col-lg-6">
      <div className="feature p-3 h-100">
        <h2 className="h6">{title}</h2>
        {points.length === 0 ? <p>Sin datos disponibles.</p> : <>
          <canvas ref={canvas} aria-hidden="true" />
          <details className="mt-2">
            <summary>Ver tabla de datos</summary>
            <table className="table table-sm mb-0">
              <tbody>{points.map((point, index) => <tr key={index}>
                <th scope="row">{point.nombre}</th>
                <td className="text-end">{currency ? money(point.valor) : point.valor}</td>
              </tr>)}</tbody>
            </table>
          </details>
        </>}
      </div>
    </section>
  )
}

export default function Reports() {
  const [report, setReport] = useState<Report | null>(null)
  const [failed, setFailed] = useState(false)

  useEffect(() => {
    const request = new AbortController()
    void supabase.rpc('reporte_tienda').abortSignal(request.signal).then(({ data, error }) => {
      if (request.signal.aborted) return
      if (error || !data) setFailed(true)
      else setReport(data as Report)
    })
    return () => request.abort()
  }, [])

  if (failed) return <p className="alert alert-danger" role="alert">No se pudieron cargar los reportes.</p>
  if (!report) return <p role="status">Cargando reportes…</p>
  const { total, pedidos, promedio, entregados } = report.indicadores

  return <>
    <div className="row g-3 mb-4">
      {[
        ['Importe total de pedidos', money(total)],
        ['Pedidos', pedidos],
        ['Importe promedio', money(promedio)],
        ['Entregados', entregados],
      ].map(([label, value]) => <div className="col-sm-6 col-xl-3" key={label}>
        <div className="feature p-3"><h2 className="h6">{label}</h2><strong>{value}</strong></div>
      </div>)}
    </div>
    <div className="row g-3">
      <Series title="Pedidos de los últimos siete días" points={report.por_dia.map(day => ({ nombre: day.fecha.slice(5).split('-').reverse().join('/'), valor: day.valor }))} currency />
      <Series title="Importe por categoría · pedidos procesados" points={report.por_categoria} currency />
      <Series title="Productos más pedidos · unidades" points={report.por_producto} />
      <Series title="Pedidos por método de pago" points={report.por_pago} />
    </div>
  </>
}
