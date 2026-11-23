/* ── Módulo 1: Tienda · JS ── */

/* Cambio de tabs */
document.querySelectorAll('[data-tab]').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.tab-content-panel').forEach(p => p.classList.add('d-none'));
    document.querySelectorAll('[data-tab]').forEach(b => b.classList.remove('active'));

    btn.classList.add('active');
    document.getElementById('tab-' + btn.dataset.tab)?.classList.remove('d-none');

    history.replaceState(null, '', '?tab=' + btn.dataset.tab);
  });
});

/* Selector de talla por botones (uniformes) */
document.querySelectorAll('.talla-group').forEach(group => {
  group.querySelectorAll('.size-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      group.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      group.dataset.tallaSeleccionada = btn.dataset.talla;
    });
  });
});

/* Agregar al carrito */
document.addEventListener('click', e => {
  const btn = e.target.closest('.btn-agregar');
  if (!btn) return;

  const id       = parseInt(btn.dataset.id);
  const nombre   = btn.dataset.nombre;
  const precio   = parseFloat(btn.dataset.precio);
  const imagen   = btn.dataset.imagen;
  const catId    = parseInt(btn.dataset.categoria);

  /* Talla requerida (uniformes) */
  let talla = null;
  if (btn.dataset.requiereTalla) {
    const group = document.querySelector(`.talla-group[data-producto="${id}"]`);
    talla = group?.dataset.tallaSeleccionada || null;
    if (!talla) {
      mostrarToast('Selecciona una talla primero', 'error');
      group?.querySelectorAll('.size-btn')[0]?.focus();
      return;
    }
  }

  /* Talla por select (calzado) */
  if (btn.dataset.tallaSelect) {
    const sel = document.getElementById(btn.dataset.tallaSelect);
    talla = sel?.value || null;
    if (!talla) {
      mostrarToast('Selecciona una talla primero', 'error');
      return;
    }
  }

  /* Texto personalizado (marbete) */
  let textoPersonalizado = null;
  if (btn.dataset.requiereTexto === '1') {
    const input = document.getElementById(btn.dataset.textoId);
    textoPersonalizado = input?.value.trim().toUpperCase() || '';
    if (textoPersonalizado.length < 2) {
      mostrarToast('Ingresa tu apellido (mínimo 2 caracteres)', 'error');
      input?.focus();
      return;
    }
  }

  addToCarrito({ id, nombre, precio, talla, imagen, categoria_id: catId, texto_personalizado: textoPersonalizado });

  /* Animación del botón */
  const orig = btn.innerHTML;
  btn.innerHTML = '<i class="bi bi-check2 me-1"></i>AGREGADO';
  btn.disabled = true;
  setTimeout(() => { btn.innerHTML = orig; btn.disabled = false; }, 1500);
});
