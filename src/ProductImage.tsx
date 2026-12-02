import { useState } from 'react'
import { supabase } from './lib/supabase'
import camisaHombre from '../shared/img/productos/uniformes/camisam.jpg'
import camisaDama from '../shared/img/productos/uniformes/camisama.jpg'
import falda from '../shared/img/productos/uniformes/Falda.jpg'
import apache from './assets/catalogo/apache-tropa.jpg'
import asistenciaHombre from './assets/catalogo/asistencia-estudiante-hombre.jpg'
import asistenciaDama from './assets/catalogo/asistencia-estudiante-dama.jpg'
import banda from './assets/catalogo/banda-emi.jpg'
import bota from './assets/catalogo/bota-combate.png'
import camisetaDeportiva from './assets/catalogo/camiseta-deportiva.jpg'
import cinturon from './assets/catalogo/cinturon.jpg'
import corbata from './assets/catalogo/corbata-azul.jpg'
import guantes from './assets/catalogo/guantes-blancos.jpg'
import mediasBlancas from './assets/catalogo/medias-blancas.jpg'
import mediasNegras from './assets/catalogo/medias-negras.jpg'
import pantalon from './assets/catalogo/pantalon-azul.jpg'
import pantalonCorto from './assets/catalogo/pantalon-corto.jpg'
import parche from './assets/catalogo/parche-emi.png'
import saco from './assets/catalogo/saco-emi.jpg'

const photos: Record<string, string> = {
  'uniformes/camisam.jpg': camisaHombre,
  'uniformes/camisama.jpg': camisaDama,
  'uniformes/camisa-blanca-h.jpg': camisaHombre,
  'uniformes/camisa-blanca-d.jpg': camisaDama,
  'uniformes/falda.jpg': falda,
}

const rad20 = 'https://www.emi.edu.bo/images/normativa/administrativos/rad_20_reglamento_uniforme_ropa_trabajo_2012.pdf'
type Reference = { images: string[]; source: string; caption: string }
const emi = (image: string, page: number, caption = 'Foto referencial · EMI'): Reference =>
  ({ images: [image], source: `${rad20}#page=${page}`, caption })

const catalogImages = import.meta.glob<string>('./assets/catalogo/*', { eager: true, import: 'default', query: '?url' })
const image = (file: string) => catalogImages[`./assets/catalogo/${file}`]

const provider = (file: string, source: string, caption = 'Foto referencial · proveedor'): Reference =>
  ({ images: [image(file)], source, caption })

const bloodPatchSource = 'https://www.mercadolibre.com.uy/grupo-sanguineo-bordado-uniforme-militar-ejercito-a-b-o--/up/MLUU2436999195'

const references: Record<string, Reference> = {
  'uniformes/4a-saco-hombre.jpg': emi(saco, 58),
  'uniformes/4a-saco-dama.jpg': emi(asistenciaDama, 46),
  'uniformes/pantalon.jpg': emi(pantalon, 59),
  'uniformes/traje-lunes.jpg': emi(asistenciaHombre, 46),
  'uniformes/deportivo-completo.jpg': {
    ...emi(camisetaDeportiva, 71),
    images: [camisetaDeportiva, pantalonCorto],
  },
  'insignias/jineta-1.png': emi(image('grado-1.png'), 45, 'Grado en el reglamento · EMI'),
  'insignias/jineta-2.png': emi(image('grado-2.png'), 45, 'Grado en el reglamento · EMI'),
  'insignias/jineta-3.png': emi(image('grado-3.png'), 45, 'Grado en el reglamento · EMI'),
  'insignias/jineta-4.png': emi(image('grado-4.png'), 45, 'Grado en el reglamento · EMI'),
  'insignias/jineta-5.png': emi(image('grado-5.png'), 45, 'Grado en el reglamento · EMI'),
  'insignias/apache.png': emi(apache, 44),
  'insignias/marbete.png': emi(image('marbete-tela.jpg'), 44, 'Variante verde de tela · EMI'),
  'insignias/parche-sangre-apos.png': provider('sangre-apos.jpg', bloodPatchSource),
  'insignias/parche-sangre-aneg.png': provider('sangre-aneg.jpg', bloodPatchSource),
  'insignias/parche-sangre-bpos.png': provider('sangre-bpos.jpg', bloodPatchSource),
  'insignias/parche-sangre-bneg.png': provider('sangre-bneg.jpg', bloodPatchSource),
  'insignias/parche-sangre-abpos.png': provider('sangre-abpos.jpg', bloodPatchSource),
  'insignias/parche-sangre-abneg.png': provider('sangre-abneg.jpg', bloodPatchSource),
  'insignias/parche-sangre-opos.png': provider('sangre-opos.jpg', bloodPatchSource),
  'insignias/parche-sangre-oneg.png': provider('sangre-oneg.jpg', bloodPatchSource),
  'insignias/parche-emi-grande.png': emi(parche, 43),
  'insignias/parche-emi-pequeno.png': emi(image('escudo-en-saco.jpg'), 58, 'Escudo en el uniforme · EMI'),
  'insignias/insignia-pecho.png': emi(image('distintivo-metalico-emi.jpg'), 45, 'Detalle del marbete metálico · EMI'),
  'insignias/cordon.png': provider('cordon.jpg', 'https://www.ebay.com/itm/177275247213'),
  'insignias/escarapela.png': emi(image('escarapela.jpg'), 46, 'Variante tricolor · EMI'),
  'accesorios/botas-combate-h.jpg': emi(bota, 64),
  'accesorios/botas-combate-d.jpg': emi(image('botas-dama-emi.jpg'), 48),
  'accesorios/cinturon.jpg': emi(cinturon, 65),
  'accesorios/quepi.jpg': emi(image('gorra-azul-emi.jpg'), 70, 'Gorra deportiva · EMI'),
  'accesorios/medias-negras.jpg': emi(mediasNegras, 65),
  'accesorios/medias-blancas.jpg': emi(mediasBlancas, 72),
  'accesorios/ligas-botas.jpg': provider('ligas.jpg', 'https://www.rothco.com/product/rothco-blousing-garter-straps'),
  'accesorios/pisacorbatas.jpg': provider('pisacorbatas.jpg', 'https://www.islagalerias.com.br/prendedor-de-gravata-prata/p', 'Modelo liso · proveedor'),
  'accesorios/corbata-azul.jpg': emi(corbata, 61),
  'accesorios/guantes-blancos.jpg': emi(guantes, 69),
  'accesorios/banda-pecho.jpg': emi(banda, 73),
  'accesorios/cinto-gala.jpg': provider('cinto.jpg', 'https://www.vanguardmil.com/products/army-55-inches-black-elastic-with-brass-buckle-and-tip-belt'),
  'insumos/betun-negro.jpg': provider('betun.jpg', 'https://fribar.bo/productos/pasta-para-calzado-betun-90ml', 'Presentación de 90 ml · proveedor'),
  'insumos/lustrina.jpg': provider('lustrina.jpg', 'https://www.vseinstrumenti.ru/product/schetka-dlya-naneseniya-krema-collonil-auftragsburste-kruglaya-temnyj-iz-lakirovannogo-dereva-s-schetinoj-iz-naturalnogo-konskogo-volosa-7081-700-7005404/'),
  'insumos/kit-costura.jpg': provider('costura.jpg', 'https://diezauberscheren.de/productos/naehset-fuer-reisen-prym-7302.html'),
  'insumos/hilo-azul.jpg': provider('hilo.jpg', 'https://mimablue.com/producto/hilo-de-coser-reciclado-100m-azul-marino-310-gutermann/'),
  'insumos/impermeabilizante.jpg': provider('impermeabilizante.jpg', 'https://tiendasquico.com/producto/spray-impermeabilizante-nanopro-camper/'),
  'insumos/parche-adhesivo.jpg': provider('parche-tela.jpg', 'https://www.simac-services.com/pieces-thermocollantes-renforts/4624-rub-on-patch-stretch-marine-prym-4049909210024.html', 'Muestra de tela adhesiva · proveedor'),
}

function ReferencePhoto({ reference }: { reference: Reference }) {
  const { images, source, caption } = reference
  return <figure className="catalog-reference">
    <div className="catalog-reference-photos">
      {images.map(src => <img key={src} src={src} alt="" loading="lazy" decoding="async" />)}
    </div>
    <figcaption>
      <a href={source} target="_blank" rel="noreferrer">{caption}</a>
    </figcaption>
  </figure>
}

export default function ProductImage({ path }: { path: string | null }) {
  const [storageStatus, setStorageStatus] = useState<'pending' | 'ready' | 'missing'>('pending')
  const [localFailed, setLocalFailed] = useState(false)
  const objectPath = path?.replace(/^productos\//i, '')
  const key = objectPath?.toLowerCase() ?? ''
  const photo = photos[key]
  const reference = references[key]
  const remote = objectPath && storageStatus !== 'missing'
    ? supabase.storage.from('productos').getPublicUrl(objectPath).data.publicUrl
    : null

  return <div className="catalog-product-image">
    {storageStatus !== 'ready' && (
      photo && !localFailed
        ? <img className="card-img-top" src={photo} alt="" loading="lazy" decoding="async"
            onError={() => setLocalFailed(true)} />
        : reference
          ? <ReferencePhoto reference={reference} />
          : <div className="product-placeholder" aria-label="Imagen no disponible">
              <i className="bi bi-image" aria-hidden="true" />
            </div>
    )}
    {remote && <img className={storageStatus === 'ready' ? 'card-img-top' : 'card-img-top catalog-storage-preview'}
      src={remote} alt="" loading="lazy" decoding="async"
      onLoad={() => setStorageStatus('ready')} onError={() => setStorageStatus('missing')} />}
  </div>
}
