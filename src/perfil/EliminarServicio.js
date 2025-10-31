document.querySelectorAll('.btn-eliminar').forEach(boton => {
  boton.addEventListener('click', () => {
    const id = boton.dataset.id;
console.log("Iniciando carga del servicio...");

    const formData = new FormData();
    formData.append('ServiciosEliminarAdmin', 1);
    formData.append('id', id);
    fetch('../PHP/Servicios/Servicios.php', {
      method: 'POST',
      body: formData
    })

      .then(res => res.text())
      .then(() => {
        // eliminar la fila del DOM
        document.querySelectorAll(`[data-id='${id}']`).forEach(el => el.remove());
      });

  });
});



document.querySelectorAll('.btn-editar').forEach(boton => {
  boton.addEventListener('click', () => {
    const id = boton.dataset.id;
    fetch(`../PHP/Servicios/ObtenerServicio.php?id=${id}`)
    .then(res => res.json())
    .then(data => {
      document.getElementById('editar-nombre').value = data.Nombre_Servicio || '';
      document.getElementById('editar-descripcion').value = data.Descripcion || '';
      document.getElementById('editar-precio').value = data.Precio || '';
      document.getElementById('editar-id-servicio').value = id || '';
      // Aquí puedes mostrar el modal si lo ocultas con JS
      document.getElementById('modal-editar-servicio').style.display = 'block';
    });
  });
});


//Categorias
document.querySelectorAll('.delcat').forEach(boton => {
  boton.addEventListener('click', () => {
    const id = boton.dataset.idcat;

    const formData = new FormData();
    formData.append('CategoriaEliminar', 1);
    formData.append('id', id);
    fetch('../PHP/Categoria/Categoria.php', {
      method: 'POST',
      body: formData
    })

      .then(res => res.text())
      .then(() => {
        // eliminar la fila del DOM
        document.querySelectorAll(`[data-idcat='${id}']`).forEach(el => el.remove());
      });

  });
});

document.querySelectorAll('.crearCat').forEach(boton => {
  boton.addEventListener('click', () => {
    const Nombre = inputBusqueda.value.trim();

    const formData = new FormData();
    formData.append('CategoriaCrear', 1);
    formData.append('Nombre', Nombre);
    fetch('../PHP/Categoria/Categoria.php', {
      method: 'POST',
      body: formData
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          // Crear el div con datos reales
          const nuevoDiv = document.createElement('div');
          nuevoDiv.className = 'categoria-item';
          nuevoDiv.dataset.idcat = data.id;
          nuevoDiv.dataset.nombre = data.nombre;

          // Crear contenido interno
          const p = document.createElement('p');
          p.textContent = data.nombre;
          nuevoDiv.appendChild(p);

          const btn = document.createElement('button');
          btn.dataset.idcat = data.id;
          btn.className = 'btn-peligro';
          btn.textContent = 'X';
          nuevoDiv.appendChild(btn);

          // Agregar al contenedor
          document.querySelector('.lista-categorias').appendChild(nuevoDiv);

          // Agregar el evento de eliminación
          btn.addEventListener('click', () => {
            const id = btn.dataset.idcat;
            const formData = new FormData();
            formData.append('CategoriaEliminar', 1);
            formData.append('id', id);
            fetch('../PHP/Categoria/Categoria.php', {
              method: 'POST',
              body: formData
            })
              .then(res => res.text())
              .then(() => {
                document.querySelectorAll(`[data-idcat='${id}']`).forEach(el => el.remove());
              });
          });
        } else {
          console.error(data.message || "No se pudo crear la categoría");
        }
      });

  });
});

document.querySelectorAll('.updcat').forEach(boton => {
  boton.addEventListener('click', () => {


    const id = boton.dataset.idcat;
    // Buscar el input dentro del mismo div de la categoría
    const categoriaDiv = boton.closest('.categoria-item');
    const inputNewName = categoriaDiv.querySelector('input[name="NombreCat"]');
    const Nombre = inputNewName.value.trim();
    
    const formData = new FormData();
    formData.append('CategoriaEditar', 1);
    formData.append('id', id);
    formData.append('Nombre', Nombre);
    
    fetch('../PHP/Categoria/Categoria.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
          // actualizar el nombre en el DOM solo para este div
          categoriaDiv.dataset.nombre = Nombre;
          inputNewName.value = Nombre;
          // Si tienes un <p> para mostrar el nombre, actualízalo también
          const p = categoriaDiv.querySelector('p');
          if (p) p.textContent = Nombre;
        } else {
          console.error(data.message || "No se pudo editar la categoría");
        }
      });
    });
  });
  
  const inputBusqueda = document.getElementById('q-categorias-admin');
  const resultados = document.querySelectorAll('.lista-categorias .categoria-item');
  const contadorResultados = document.getElementById('contador-resultados');
  
  
  function aplicarFiltrosCategoria() {
    let filtrados = Array.from(resultados);
  
    const texto = inputBusqueda.value.toLowerCase();
  
    if (texto) {
      filtrados = filtrados.filter(card => {
        const nombre = card.dataset.nombre.toLowerCase();
        const incluye = nombre.includes(texto);
        return incluye;
      });
    }
  
  
    resultados.forEach(card => card.style.display = 'none');
    filtrados.forEach(card => card.style.display = 'flex');
  }
  
  
  if (inputBusqueda) {
    inputBusqueda.addEventListener('input', () => {
      aplicarFiltrosCategoria();
    });
  }
  
  //USUARIOS
  document.querySelectorAll('.updusr').forEach(boton => {
    boton.addEventListener('click', () => {


    const id = boton.dataset.idusr;
    const usuarioDiv = boton.closest('.usuario');
    const inputNewName = usuarioDiv.querySelector('input[name="NombreUsr"]');
    const inputNewCorreo = usuarioDiv.querySelector('input[name="CorreoUsr"]');
    const inputNewTel = usuarioDiv.querySelector('input[name="TelUsr"]');
    const inputNewCI = usuarioDiv.querySelector('input[name="CedlaUsr"]');

    const Nombre = inputNewName.value.trim();
    const Correo = inputNewCorreo.value.trim();
    const Telefono = inputNewTel.value.trim();
    const CI = inputNewCI.value.trim();




    const formData = new FormData();
    formData.append('UsuarioEditar', 1);
    formData.append('id', id);
    formData.append('Nombre', Nombre);
    formData.append('Correo', Correo);
    formData.append('Telefono', Telefono);
    formData.append('CI', CI);

    fetch('../PHP/Usuario/Usuario.php', {
      method: 'POST',
      body: formData
    })

      .then(res => res.json())
      .then(data => {

        if (data.success) {
          // Actualizar los inputs
          inputNewName.value = Nombre;
          inputNewCorreo.value = Correo;
          inputNewTel.value = Telefono;
          inputNewCI.value = CI;
          // Actualizar los <p> que no tienen input
          usuarioDiv.querySelectorAll('p').forEach(p => {
            if (p.querySelector('input')) return;
            if (p.textContent.includes('Nombre:')) p.innerHTML = `<strong>Nombre:</strong> ${Nombre}`;
            if (p.textContent.includes('Correo:')) p.innerHTML = `<strong>Correo:</strong> ${Correo}`;
            if (p.textContent.includes('Telefono:')) p.innerHTML = `<strong>Telefono:</strong> ${Telefono}`;
            if (p.textContent.includes('Cédula:')) p.innerHTML = `<strong>Cédula:</strong> ${CI}`;
          });
        } else {
          console.error(data.message || "No se pudo editar el usuario");
        }
      });
  });
});

document.querySelectorAll('.delusr').forEach(boton => {
  boton.addEventListener('click', () => {
    const id = boton.dataset.idusr;

    const formData = new FormData();
    formData.append('UsuarioEliminarAdmin', 1);
    formData.append('id', id);
    fetch('../PHP/Usuario/Usuario.php', {
      method: 'POST',
      body: formData
    })

      .then(res => res.text())
      .then(() => {
        // eliminar la fila del DOM
        document.querySelectorAll(`[data-idusr='${id}']`).forEach(el => el.remove());
      });

  });
});


const inputBusquedaUsr = document.getElementById('BuscarUsrAdmin');
const resultadosUsr = document.querySelectorAll('.lista-usuarios .usuario-item');


function aplicarFiltrosUsuario() {
  let filtrados = Array.from(resultadosUsr);

  const texto = inputBusquedaUsr.value.toLowerCase();

  if (texto) {
    filtrados = filtrados.filter(card => {
      const nombre = card.dataset.nombre.toLowerCase();
      const incluye = nombre.includes(texto);
      return incluye;
    });
  }


  resultadosUsr.forEach(card => card.style.display = 'none');
  filtrados.forEach(card => card.style.display = 'flex');
}


if (inputBusquedaUsr) {
  inputBusquedaUsr.addEventListener('input', () => {
    aplicarFiltrosUsuario();
  });
}


//SERVICIOS

document.querySelectorAll('.delServicio').forEach(boton => {
  boton.addEventListener('click', () => {
    const id = boton.dataset.idserv;

    const formData = new FormData();
    formData.append('ServiciosEliminarAdmin', 1);
    formData.append('id', id);
    fetch('../PHP/Servicios/Servicios.php', {
      method: 'POST',
      body: formData
    })

      .then(res => res.text())
      .then(() => {
        // eliminar la fila del DOM
        document.querySelectorAll(`[data-idserv='${id}']`).forEach(el => el.remove());
      });

  });
});



document.querySelectorAll('.updServicio').forEach(boton => {
  boton.addEventListener('click', () => {


    const id = boton.dataset.idserv;
    // Buscar el input dentro del mismo div de la categoría
    const servDiv = boton.closest('.divServicio');
    const inputNewName = servDiv.querySelector('input[name="NombreServ"]');
    const inputNewdesc = servDiv.querySelector('textarea[name="descripcion"]');
    const inputNewprecio = servDiv.querySelector('input[name="PrecioServ"]');
    const inputNewcat = servDiv.querySelector('select[name="Categoria"]');
    const inputIDusr = servDiv.querySelector('input[name="IDusuario"]');
    const Nombre = inputNewName.value.trim();
    const IDusr = inputIDusr.value.trim();
    const descripcion = inputNewdesc.value.trim();
    const precio = inputNewprecio.value.trim();
    const categoria = inputNewcat.value.trim();
    
    console.group("📦 Datos capturados del servicio");
console.log("Nombre:", Nombre);
console.log("Descripción:", descripcion);
console.log("Precio:", precio);
console.log("Categoría:", categoria);
console.log("ID Usuario:", IDusr);
console.groupEnd();

    const formData = new FormData();
    formData.append('ServiciosEditarAdmin', 1);
    formData.append('id', id);
    formData.append('IDusr', IDusr);
    formData.append('Nombre', Nombre);
    formData.append('Descripcion', descripcion);
    formData.append('Precio', precio);
    formData.append('Categoria', categoria);

    
    fetch('../PHP/Servicios/Servicios.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
        } else {
          console.error(data.message || "No se pudo editar la categoría");
        }
      });
    });
  });
  
  const inptSrv = document.getElementById('BuscarServiciosAdmin');
  const resultadosSrv = document.querySelectorAll('.lista-servicios .divServicio');
  
  
  function aplicarFiltrosServicio() {
    let filtrados = Array.from(resultadosSrv);
  
    const texto = inptSrv.value.toLowerCase();
  
    if (texto) {
      filtrados = filtrados.filter(card => {
        const nombre = card.dataset.nombreserv.toLowerCase();
        const incluye = nombre.includes(texto);
        return incluye;
      });
    }
  
  
    resultadosSrv.forEach(card => card.style.display = 'none');
    filtrados.forEach(card => card.style.display = 'flex');
  }
  
  
  if (inptSrv) {
    inptSrv.addEventListener('input', () => {
      aplicarFiltrosServicio();
    });
  }


  // --------------notificaciones chat ----------------

  document.querySelectorAll('.notificacion').forEach(boton => {
  boton.addEventListener('click', () => {
    const id = boton.dataset.idnoti;

    const formData = new FormData();
    formData.append('ServiciosNotificacionesLeidas', 1);
    formData.append('id', id);
    fetch('../PHP/Servicios/Servicios.php', {
      method: 'POST',
      body: formData
    })

      .then(res => res.text())
      .then(() => {
        // eliminar la fila del DOM
        document.querySelectorAll(`[data-idnoti='${id}']`).forEach(el => el.remove());
      });

  });
});

// ====================== COMPLETAR SERVICIO (VENDEDOR) ======================
// Uso de delegación para que funcione con múltiples botones y sin depender de DOMContentLoaded
document.addEventListener('click', (e) => {
  const btn = e.target.closest('.btn-completar');
  if (!btn) return;

  const idHistorial = btn.dataset.historial;
  if (!idHistorial) {
    console.error('❌ [COMPLETAR] Falta data-historial en el botón');
    return;
  }

  if (confirm('¿Marcar este servicio como completado?')) {
    console.log('🟢 [COMPLETAR] Marcando servicio - IDhistorial:', idHistorial);

    const formData = new FormData();
    formData.append('ServicioCompletar', 1);
    formData.append('idHistorial', idHistorial);

    fetch('../PHP/Servicios/Servicios.php', {
      method: 'POST',
      body: formData
    })
      .then(res => {
        const ct = res.headers.get('content-type') || '';
        if (!ct.includes('application/json')) {
          // Intentar igualmente parsear; si falla, lanzar error más claro
          return res.text().then(t => { throw new Error('Respuesta no JSON: ' + t); });
        }
        return res.json();
      })
      .then(data => {
        if (data && data.success) {
          console.log('✅ [COMPLETAR] Servicio marcado exitosamente');
          location.reload();
        } else {
          const err = (data && data.error) ? data.error : 'No se pudo completar la operación';
          console.error('❌ [COMPLETAR] Error:', err);
        }
      })
      .catch(err => {
        console.error('❌ [COMPLETAR] Error de conexión o parseo:', err);
      });
  }
});

// ====================== CONFIRMAR TRABAJO (CLIENTE) ======================
document.addEventListener('click', (e) => {
  // Botón "Sí, está bien"
  if (e.target.classList.contains('btn-confirmar-si')) {
    const idHistorial = e.target.dataset.historial;
    
    if (confirm('¿Confirmas que el trabajo fue realizado correctamente?')) {
      console.log('✅ [CONFIRMAR] Cliente confirma - IDhistorial:', idHistorial);
      
      const formData = new FormData();
      formData.append('ServicioConfirmar', 1);
      formData.append('idHistorial', idHistorial);
      formData.append('confirmado', 1); // 1 = Sí
      
      fetch('../PHP/Servicios/Servicios.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          console.log('✅ [CONFIRMAR] Confirmación exitosa');
          // Eliminar del DOM
          document.querySelector(`[data-historial="${idHistorial}"]`).remove();
        } else {
          console.error('❌ [CONFIRMAR] Error:', data.error);
        }
      })
      .catch(err => {
        console.error('❌ [CONFIRMAR] Error de conexión:', err);
      });
    }
  }
  
  // Botón "No, hay problemas"
  if (e.target.classList.contains('btn-confirmar-no')) {
    const idHistorial = e.target.dataset.historial;
    
    if (confirm('¿Hay problemas con el trabajo? Se marcará como no completado y el vendedor será notificado.')) {
      console.log('⚠️ [CONFIRMAR] Cliente rechaza - IDhistorial:', idHistorial);
      
      const formData = new FormData();
      formData.append('ServicioConfirmar', 1);
      formData.append('idHistorial', idHistorial);
      formData.append('confirmado', 0); // 0 = No
      
      fetch('../PHP/Servicios/Servicios.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          console.log('✅ [CONFIRMAR] Rechazo procesado');
          location.reload(); // Recargar para mostrar el estado actualizado
        } else {
          console.error('❌ [CONFIRMAR] Error:', data.error);
        }
      })
      .catch(err => {
        console.error('❌ [CONFIRMAR] Error de conexión:', err);
      });
    }
  }
}, true);

// ====================== MODAL LOGIN SCRIPTS MIGRATED ======================
// Recover password: validate length (9–15) and confirmation match
(function(){
  const form = document.getElementById('form-recuperar');
  if (!form) return;
  const p1 = document.getElementById('nueva-pass');
  const p2 = document.getElementById('nueva-pass-confirm');
  form.addEventListener('submit', (e) => {
    if (p1) p1.setCustomValidity('');
    if (p2) p2.setCustomValidity('');
    const v1 = (p1?.value || '').trim();
    const v2 = (p2?.value || '').trim();
    if (v1.length < 9 || v1.length > 15) {
      e.preventDefault();
      if (p1) {
        p1.setCustomValidity('La contraseña debe tener entre 9 y 15 caracteres.');
        p1.reportValidity();
      }
      return;
    }
    if (v1 !== v2) {
      e.preventDefault();
      if (p2) {
        p2.setCustomValidity('Las contraseñas no coinciden.');
        p2.reportValidity();
      }
      return;
    }
  });
})();

// Register modal: toggle cédula for vendedor and sanitize phone input (9 digits)
(function(){
  const rolSelect = document.getElementById('rol-select');
  const cedulaWrap = document.getElementById('cedula-vendedor');
  const cedulaInput = document.getElementById('registro-cedula');
  function toggleCedula(){
    const esVendedor = rolSelect && rolSelect.value === 'vendedor';
    if (cedulaWrap) cedulaWrap.style.display = esVendedor ? '' : 'none';
    if (cedulaInput) {
      cedulaInput.required = !!esVendedor;
      if (!esVendedor) cedulaInput.value = '';
    }
  }
  if (rolSelect) {
    rolSelect.addEventListener('change', toggleCedula);
    toggleCedula();
  }
  const telInput = document.getElementById('registro-tel');
  if (telInput) {
    telInput.addEventListener('input', () => {
      telInput.value = telInput.value.replace(/[^\d]/g, '').slice(0, 9);
    });
  }
})();

// Settings > Gestión: change role, require cédula for vendedor, submit via fetch
(function(){
  const rolSelectG = document.getElementById('rol-select-gestion');
  const cedulaWrapG = document.getElementById('cedula-vendedor-gestion');
  const cedulaInputG = document.getElementById('registro-cedula-gestion');
  function toggleCedulaGestion(){
    const esVend = rolSelectG && rolSelectG.value === 'vendedor';
    if (cedulaWrapG) cedulaWrapG.style.display = esVend ? '' : 'none';
    if (cedulaInputG) {
      cedulaInputG.required = !!esVend;
      if (!esVend) cedulaInputG.value = '';
    }
  }
  if (rolSelectG) {
    rolSelectG.addEventListener('change', toggleCedulaGestion);
    toggleCedulaGestion();
  }
  if (cedulaInputG) {
    cedulaInputG.addEventListener('input', () => {
      cedulaInputG.value = cedulaInputG.value.replace(/[^\d]/g, '').slice(0, 8);
    });
  }
  const formRol = document.getElementById('form-cambiar-rol');
  if (formRol) {
    formRol.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (rolSelectG && rolSelectG.value === 'vendedor') {
        const v = (cedulaInputG?.value || '').trim();
        if (!/^\d{8}$/.test(v)) {
          if (cedulaInputG) {
            cedulaInputG.setCustomValidity('Ingresa una cédula válida de 8 dígitos para cambiar a vendedor.');
            cedulaInputG.reportValidity();
          }
          return;
        } else if (cedulaInputG) {
          cedulaInputG.setCustomValidity('');
        }
      }
      try {
        const fd = new FormData(formRol);
        const res = await fetch('/PHP/Usuario/Usuario.php', { method: 'POST', body: fd });
        const ct = res.headers.get('content-type') || '';
        const data = ct.includes('application/json') ? await res.json() : { success:false, error:'Respuesta inesperada' };
        if (data.success) {
          location.reload();
        } else {
          console.error(data.error || 'No se pudo actualizar el rol');
        }
      } catch (err) {
        console.error('Error de conexión al actualizar el rol.');
      }
    });
  }
})();
