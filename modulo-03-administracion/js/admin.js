/* ── Módulo 3: Admin JS (login toggle + panel utils) ── */

/* Toggle password ya está inline en login.php */

/* Auto-refresh del dashboard cada 60s */
if (document.querySelector('.panel-page') && window.location.pathname.includes('panel.php')) {
  setTimeout(() => {
    location.reload();
  }, 60000);
}
