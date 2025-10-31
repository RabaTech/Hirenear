document.addEventListener("DOMContentLoaded", () => {
  const monthDisplay = document.querySelector(".month-display");
  const diasMes = document.querySelector(".dias-mes");
  const prev = document.querySelector("[data-nav='prev']");
  const next = document.querySelector("[data-nav='next']");

  const meses = [
    "Enero","Febrero","Marzo","Abril","Mayo","Junio",
    "Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"
  ];

  let fecha = new Date();
  let fechaSeleccionada = null;

  const renderCalendario = () => {
    diasMes.innerHTML = "";
    const mes = fecha.getMonth();
    const año = fecha.getFullYear();
    const primerDia = new Date(año, mes, 1);
    const ultimoDia = new Date(año, mes + 1, 0);
    const primerSemana = primerDia.getDay() || 7;

    monthDisplay.textContent = `${meses[mes]} ${año}`;

 
    for (let i = 1; i < primerSemana; i++)
      diasMes.innerHTML += `<span class="vacio"></span>`;

    
    for (let d = 1; d <= ultimoDia.getDate(); d++) {
      const hoy = new Date();
      let clase = "dia";
      
      if (d === hoy.getDate() && mes === hoy.getMonth() && año === hoy.getFullYear()) {
        clase += " actual";
      }
      
      // Marcar día seleccionado
      if (fechaSeleccionada && 
          d === fechaSeleccionada.getDate() && 
          mes === fechaSeleccionada.getMonth() && 
          año === fechaSeleccionada.getFullYear()) {
        clase += " seleccionado";
      }
      
      // ID único: dia-YYYY-MM-DD
      const diaStr = String(d).padStart(2, '0');
      const mesStr = String(mes + 1).padStart(2, '0');
      const idDia = `dia-${año}-${mesStr}-${diaStr}`;
      
      diasMes.innerHTML += `<span id="${idDia}" class="${clase}" data-dia="${d}" data-mes="${mes}" data-año="${año}">${d}</span>`;
    }
    
    // Agregar event listeners a los días clickeables
    document.querySelectorAll(".dias-mes span[data-dia]").forEach(diaEl => {
      diaEl.addEventListener("click", () => {
        const dia = parseInt(diaEl.dataset.dia);
        const mes = parseInt(diaEl.dataset.mes);
        const año = parseInt(diaEl.dataset.año);
        
        fechaSeleccionada = new Date(año, mes, dia);
        
        console.log(`Día seleccionado: ${diaEl.id}`, {
          dia: dia,
          mes: mes + 1,
          año: año,
          fecha: fechaSeleccionada
        });
        
        // Actualizar display de fecha seleccionada
        const fechaDisplay = document.getElementById("fecha-seleccionada");
        if (fechaDisplay) {
          const diaStr = String(dia).padStart(2, '0');
          const mesStr = String(mes + 1).padStart(2, '0');
          fechaDisplay.textContent = `${diaStr}/${mesStr}/${año}`;
        }
        
        // Actualizar input hidden con formato YYYY-MM-DD
        const inputFecha = document.getElementById("input-fecha-servicio");
        if (inputFecha) {
          const diaStr = String(dia).padStart(2, '0');
          const mesStr = String(mes + 1).padStart(2, '0');
          inputFecha.value = `${año}-${mesStr}-${diaStr}`;
          console.log(`Fecha guardada en input: ${inputFecha.value}`);
        }
        
        renderCalendario();
      });
    });
  };

  if (prev && next) {
    prev.onclick = () => { fecha.setMonth(fecha.getMonth() - 1); renderCalendario(); };
    next.onclick = () => { fecha.setMonth(fecha.getMonth() + 1); renderCalendario(); };
    renderCalendario();
  }
});
