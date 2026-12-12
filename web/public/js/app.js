document.addEventListener('DOMContentLoaded', () => {
  // Menú en el móvil
  const boton = document.querySelector('.menu-boton');
  const menu = document.getElementById('menu');
  if (boton && menu) {
    boton.addEventListener('click', () => {
      const abierto = menu.classList.toggle('abierto');
      boton.setAttribute('aria-expanded', String(abierto));
    });
  }
  // Confirmación antes de borrar
  document.querySelectorAll('form[data-confirmar]').forEach((f) => {
    f.addEventListener('submit', (ev) => { if (!window.confirm(f.dataset.confirmar)) ev.preventDefault(); });
  });
  // Filtros automáticos
  document.querySelectorAll('form.filtros select').forEach((s) => {
    s.addEventListener('change', () => s.form.submit());
  });
  // Gráfico del cuadro de mando
  const lienzo = document.getElementById('grafico');
  if (lienzo && window.Chart) {
    const d = JSON.parse(lienzo.dataset.valores);
    new Chart(lienzo, {
      type: 'bar',
      data: { labels: ['Baja', 'Media', 'Alta', 'Crítica'],
              datasets: [{ label: 'Sin resolver', data: [d.baja, d.media, d.alta, d.critica],
                           backgroundColor: ['#5a7d1a', '#b8860b', '#e67e22', '#c0392b'] }] },
      options: { responsive: true, plugins: { legend: { display: false } },
                 scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
    });
  }
});
