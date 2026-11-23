/* ── Módulo 5: Kanban JS ── */

const API_ESTADO = '/tienda-emi/modulo-05-pedidos-reportes/api/actualizar_estado.php';
const ORDEN_ESTADOS = ['Recibido', 'En Proceso', 'Listo', 'Entregado'];

/* ── Avanzar estado (botón) ── */
async function avanzarEstado(id, nuevoEstado, btnEl) {
  btnEl.disabled = true;
  btnEl.innerHTML = '<i class="bi bi-hourglass me-1"></i>Moviendo...';

  try {
    const res  = await fetch(API_ESTADO, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id, estado: nuevoEstado })
    });
    const data = await res.json();
    if (data.exito) {
      mostrarToast(data.mensaje, 'success');
      setTimeout(() => location.reload(), 800);
    } else {
      mostrarToast(data.mensaje || 'Error', 'error');
      btnEl.disabled = false;
      btnEl.innerHTML = `<i class="bi bi-arrow-right me-1"></i>Mover a ${nuevoEstado}`;
    }
  } catch {
    mostrarToast('Error de conexión', 'error');
    btnEl.disabled = false;
  }
}

/* ── Drag & Drop ── */
let draggingCard = null;

document.addEventListener('dragstart', e => {
  const card = e.target.closest('.pedido-card');
  if (!card) return;
  draggingCard = card;
  card.classList.add('dragging');
  e.dataTransfer.effectAllowed = 'move';
});

document.addEventListener('dragend', e => {
  e.target.closest('.pedido-card')?.classList.remove('dragging');
  document.querySelectorAll('.kanban-cards').forEach(c => c.classList.remove('drag-over'));
  draggingCard = null;
});

document.querySelectorAll('.kanban-cards').forEach(zone => {
  zone.addEventListener('dragover', e => {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
    document.querySelectorAll('.kanban-cards').forEach(c => c.classList.remove('drag-over'));
    zone.classList.add('drag-over');
  });

  zone.addEventListener('drop', async e => {
    e.preventDefault();
    zone.classList.remove('drag-over');
    if (!draggingCard) return;

    const pedidoId   = parseInt(draggingCard.dataset.id);
    const estadoOrigen = draggingCard.dataset.estado;
    const estadoDestino= zone.closest('.kanban-col')?.dataset.estado;

    if (!estadoDestino || estadoDestino === estadoOrigen) return;

    /* Solo avanzar (no retroceder) */
    const idxOrigen  = ORDEN_ESTADOS.indexOf(estadoOrigen);
    const idxDestino = ORDEN_ESTADOS.indexOf(estadoDestino);
    if (idxDestino <= idxOrigen) {
      mostrarToast('Solo puedes avanzar el estado del pedido', 'error');
      return;
    }

    try {
      const res  = await fetch(API_ESTADO, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: pedidoId, estado: estadoDestino })
      });
      const data = await res.json();
      if (data.exito) {
        mostrarToast(data.mensaje, 'success');
        setTimeout(() => location.reload(), 600);
      } else {
        mostrarToast(data.mensaje || 'Error', 'error');
      }
    } catch {
      mostrarToast('Error de conexión', 'error');
    }
  });
});
