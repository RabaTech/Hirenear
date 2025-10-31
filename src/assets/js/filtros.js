// app.js

document.addEventListener('DOMContentLoaded', function() {
  console.log('🚀 Script filtros.js cargado');
  
  const inputBusqueda = document.getElementById('q');
  const precioInput = document.getElementById('precio');
  const precioVal = document.getElementById('precioVal');
  const btnLimpiar = document.getElementById('btnLimpiar');
  const contadorResultados = document.getElementById('contador');
  const etiquetas = document.querySelectorAll('.etiqueta');
  const categorias = document.querySelectorAll('.categoria input');
  const ordenSelect = document.getElementById('orden');
  // Importante: cada .card está dentro de un <form>; trabajamos con el FORM (wrapper)
  const contenedorResultados = document.getElementById('resultados');
  const items = () => Array.from(contenedorResultados ? contenedorResultados.querySelectorAll('form') : []);
  const getCard = (wrapper) => wrapper.querySelector('.card');

  console.log('📋 Elementos encontrados:');
  console.log('  - inputBusqueda:', inputBusqueda);
  console.log('  - resultados:', items().length);
  console.log('  - etiquetas:', etiquetas.length);
  console.log('  - categorias:', categorias.length);

function aplicarFiltros() {
  let filtrados = items();

  const texto = (inputBusqueda?.value || '').toLowerCase();
  const precioMax = parseInt(precioInput?.value || '0', 10);

  // Filtrar por texto
  if (texto) {
    filtrados = filtrados.filter(wrapper => {
      const card = getCard(wrapper);
      if (!card) return false;
      const nombre = (card.dataset.nombre || '').toLowerCase();
      const servicio = (card.dataset.servicio || '').toLowerCase();
      const persona = (card.dataset.persona || '').toLowerCase();
      const descripcion = (card.dataset.descripcion || '').toLowerCase();
      const categoriaNombre = (card.dataset.categoriaNombre || card.dataset['categoria-nombre'] || '').toLowerCase();
      return (
        nombre.includes(texto) ||
        servicio.includes(texto) ||
        persona.includes(texto) ||
        descripcion.includes(texto) ||
        categoriaNombre.includes(texto)
      );
    });
  }

  // Filtrar por categorías
  const categoriasChecked = Array.from(categorias).filter(c => c.checked).map(c => c.value);
  if (categoriasChecked.length) {
    filtrados = filtrados.filter(wrapper => {
      const card = getCard(wrapper);
      if (!card) return false;
      return categoriasChecked.includes(card.dataset.servicio);
    });
  }

  // Filtrar por etiquetas
  const etiquetasActivas = Array.from(etiquetas).filter(e => e.classList.contains('activo')).map(e => e.dataset.etiqueta);
  if (etiquetasActivas.length) {
    filtrados = filtrados.filter(wrapper => {
      const card = getCard(wrapper);
      if (!card) return false;
      const cardEtiquetas = (card.dataset.etiquetas || '').split(',').filter(Boolean);
      return cardEtiquetas.some(t => etiquetasActivas.includes(t));
    });
  }

  // Filtrar por precio
  filtrados = filtrados.filter(wrapper => {
    const card = getCard(wrapper);
    if (!card) return false;
    const p = parseInt(card.dataset.precio || '0', 10);
    return p <= precioMax;
  });

  // Ocultar todos y mostrar solo filtrados
  items().forEach(wrapper => (wrapper.style.display = 'none'));
  filtrados.forEach(wrapper => (wrapper.style.display = 'block'));

  // Actualizar contador
  contadorResultados.textContent = `${filtrados.length} resultados`;
}

// Manejo de clic en etiquetas
etiquetas.forEach(e => {
  e.addEventListener('click', () => {
    e.classList.toggle('activo');
    aplicarFiltros();
  });
});

// Inputs y selects
if (inputBusqueda) {
  console.log('✅ Agregando listener al input de búsqueda');
  inputBusqueda.addEventListener('input', () => {
    console.log('🔍 Input detectado:', inputBusqueda.value);
    aplicarFiltros();
  });
} else {
  console.error('❌ No se encontró el input #q');
}

if (precioInput) {
  precioInput.addEventListener('input', () => {
    precioVal.textContent = precioInput.value + '$';
    aplicarFiltros();
  });
}
categorias.forEach(c => c.addEventListener('change', aplicarFiltros));
ordenSelect.addEventListener('change', () => {
  const visibles = items().filter(wrapper => wrapper.style.display !== 'none');

  let ordenadas = visibles.slice();
  if (ordenSelect.value === 'nombre') {
    ordenadas.sort((wa, wb) => {
      const a = (getCard(wa)?.dataset.nombre || '').toLowerCase();
      const b = (getCard(wb)?.dataset.nombre || '').toLowerCase();
      return a.localeCompare(b);
    });
  } else if (ordenSelect.value === 'precio_asc') {
    // Mayor precio primero
    ordenadas.sort((wa, wb) => {
      const a = parseInt(getCard(wa)?.dataset.precio || '0', 10);
      const b = parseInt(getCard(wb)?.dataset.precio || '0', 10);
      return b - a;
    });
  } else if (ordenSelect.value === 'precio_desc') {
    // Menor precio primero
    ordenadas.sort((wa, wb) => {
      const a = parseInt(getCard(wa)?.dataset.precio || '0', 10);
      const b = parseInt(getCard(wb)?.dataset.precio || '0', 10);
      return a - b;
    });
  }

  // Reordenar en DOM moviendo el FORM completo
  if (contenedorResultados) {
    ordenadas.forEach(wrapper => contenedorResultados.appendChild(wrapper));
  }
});

// Botón limpiar
if (btnLimpiar) {
  btnLimpiar.addEventListener('click', () => {
    inputBusqueda.value = '';
    precioInput.value = 10000;
    precioVal.textContent = '10000$';
    etiquetas.forEach(e => e.classList.remove('activo'));
    categorias.forEach(c => c.checked = false);
    aplicarFiltros();
  });
}

// Inicializar
console.log('🎬 Inicializando filtros...');
aplicarFiltros();

}); // Fin DOMContentLoaded
