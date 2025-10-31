// ====================== VARIABLES Y REFERENCIAS ======================
const modales = document.querySelectorAll('.modal-general');
const botonesAbrir = document.querySelectorAll('[data-modal]');
const botonesCerrar = document.querySelectorAll('.cerrar-modal');

// ====================== FUNCIONES GENERALES ==========================
function abrirModal(id) {
    cerrarTodosLosModales();
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('visible');
}

function cerrarModal(modal) {
    if (!modal) return;
    modal.classList.remove('visible');
}

function cerrarTodosLosModales() {
    modales.forEach(modal => cerrarModal(modal));
}

// ====================== EVENTOS GLOBALES DE MODALES ==================
botonesAbrir.forEach(btn => {
    btn.addEventListener('click', () => {
        const idModal = btn.getAttribute('data-modal');
        
        console.log('🔓 [MODAL] Abriendo modal:', idModal);
        
        // Si se abre el modal de registrar servicio, capturar datos del servicio
        if (idModal === 'modal-registrar-servicio') {
            const nombreServicio = btn.getAttribute('data-servicio-nombre') || 
                                  document.getElementById('nombre-servicio')?.textContent || 
                                  'Servicio sin nombre';
            const servicioId = btn.getAttribute('data-servicio-id') || '';
            
            console.log('🛒 [MODAL] Datos del servicio capturados:', {
                nombre: nombreServicio,
                id: servicioId,
                fuente: btn.getAttribute('data-servicio-nombre') ? 'data-attribute' : 'DOM'
            });
            
            // Actualizar el modal con la información del servicio
            const nombreDisplay = document.getElementById('nombre-servicio-contratar');
            const servicioIdInput = document.getElementById('input-servicio-id');
            
            if (nombreDisplay) {
                nombreDisplay.textContent = nombreServicio;
                console.log('✅ [MODAL] Display del servicio actualizado');
            } else {
                console.error('❌ [MODAL] No se encontró elemento nombre-servicio-contratar');
            }
            
            if (servicioIdInput) {
                servicioIdInput.value = servicioId;
                console.log('✅ [MODAL] ID del servicio guardado en input:', servicioId);
            } else {
                console.error('❌ [MODAL] No se encontró elemento input-servicio-id');
            }
        }
        
        abrirModal(idModal);
    });
});

botonesCerrar.forEach(btn => {
    btn.addEventListener('click', () => {
        const modal = btn.closest('.modal-general');
        cerrarModal(modal);
    });
});

modales.forEach(modal => {
    modal.addEventListener('click', e => {
        if (e.target === modal) cerrarModal(modal);
    });
});

window.addEventListener('keydown', e => {
    if (e.key === 'Escape') cerrarTodosLosModales();
});

// ====================== NAVEGACIÓN ENTRE MODALES ====================
const btnContrasenia = document.getElementById('btn-contrasenia');
if (btnContrasenia) btnContrasenia.addEventListener('click', () => abrirModal('modal-recuperar-contrasenia'));

const btnRegistrarseEnInicio = document.getElementById('btn-registrarse-en-inicio');
if (btnRegistrarseEnInicio) btnRegistrarseEnInicio.addEventListener('click', () => abrirModal('modal-registrarse'));

const btnVolverIniciar = document.getElementById('btn-volver-iniciar');
if (btnVolverIniciar) btnVolverIniciar.addEventListener('click', () => abrirModal('modal-iniciar'));

// ====================== EDITAR SERVICIO - CARGAR DATOS ====================
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('btn-editar')) {
        const servicioCard = e.target.closest('.servicio-card');
        if (!servicioCard) return;
        
        const servicioId = servicioCard.getAttribute('data-id');
        const nombre = servicioCard.querySelector('h3')?.textContent || '';
        const descripcion = servicioCard.querySelector('.servicio-info p:first-of-type')?.textContent || '';
        const precioText = servicioCard.querySelector('.precio span')?.textContent || '0';
        const precio = precioText.replace('$', '').trim();
        
        console.log('✏️ [EDITAR] Datos capturados:', { servicioId, nombre, descripcion, precio });
        
        // Rellenar el formulario de edición
        document.getElementById('editar-id-servicio').value = servicioId;
        document.getElementById('editar-nombre').value = nombre;
        document.getElementById('editar-descripcion').value = descripcion;
        document.getElementById('editar-precio').value = precio;
        
        console.log('✅ [EDITAR] Formulario rellenado correctamente');
    }
});

// ======================  REGISTRO / GESTIÓN DE CÉDULA =================
document.addEventListener('DOMContentLoaded', () => {
    // Tomamos **todos** los selects y divs de cedula
    const rolSelects = document.querySelectorAll('#rol-select'); 
    const cedulaDivs = document.querySelectorAll('#cedula-vendedor');

    rolSelects.forEach((rolSelect, i) => {
        const cedulaDiv = cedulaDivs[i];
        if (!cedulaDiv) return;

        function toggleCedulaInput() {
            cedulaDiv.style.display = rolSelect.value === 'vendedor' ? 'block' : 'none';
        }

        rolSelect.addEventListener('change', toggleCedulaInput);
        toggleCedulaInput();
    });
});

// ======================  MODAL DE AJUSTES ==============
const ajustesMenuBotones = document.querySelectorAll('.ajustes-menu button');
const ajustesPaneles = document.querySelectorAll('.ajustes-contenido .panel');

ajustesMenuBotones.forEach(btn => {
    btn.addEventListener('click', () => {
        const panelId = btn.getAttribute('data-panel');
        ajustesMenuBotones.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        ajustesPaneles.forEach(panel => panel.classList.remove('active'));
        const panelActivo = document.getElementById(panelId);
        if (panelActivo) panelActivo.classList.add('active');
    });
});

const panelPerfil = document.getElementById('perfil');
const botonPerfil = document.querySelector('.ajustes-menu button[data-panel="perfil"]');
if (panelPerfil && botonPerfil) {
    panelPerfil.classList.add('active');
    botonPerfil.classList.add('active');
}

// ====================== MODAL DE ADMIN =================
const adminMenuBotones = document.querySelectorAll('.admin-menu button');
const adminPaneles = document.querySelectorAll('.admin-contenido .panel-admin');

adminMenuBotones.forEach(btn => {
    btn.addEventListener('click', () => {
        const panelId = btn.getAttribute('data-panel');
        adminMenuBotones.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        adminPaneles.forEach(panel => panel.classList.remove('active'));
        const panelActivo = document.getElementById(panelId);
        if (panelActivo) panelActivo.classList.add('active');
    });
});

const panelUsuarios = document.getElementById('usuarios');
const botonUsuarios = document.querySelector('.admin-menu button[data-panel="usuarios"]');
if (panelUsuarios && botonUsuarios) {
    panelUsuarios.classList.add('active');
    botonUsuarios.classList.add('active');
}

// ====================== NUEVOS MODALES ===========================

// Modal Ajustar Horarios
const formHorarios = document.getElementById('form-horarios');
if (formHorarios) {
    formHorarios.addEventListener('submit', e => {
        e.preventDefault();
        alert('Horarios guardados correctamente');
        cerrarModal(document.getElementById('modal-ajustar-horarios'));
    });
}



// Modal Registrar Servicio (para clientes) (es para el calendario )
const formRegistrarServicio = document.getElementById('form-registrar-servicio');
if (formRegistrarServicio) {
    console.log('✅ [FORM] Formulario de registro encontrado');
    
    formRegistrarServicio.addEventListener('submit', e => {
        e.preventDefault();
        console.log('📤 [FORM] Formulario enviado, procesando datos...');
        
        // Obtener los datos del formulario
        const fecha = document.getElementById('input-fecha-servicio').value;
        const horaInput = formRegistrarServicio.querySelector('input[name="hora"]');
        const hora = horaInput ? horaInput.value : '';
        const servicioId = document.getElementById('input-servicio-id').value;
        
        console.log('📋 [FORM] Datos del formulario:', {
            fecha: fecha || '❌ NO SELECCIONADA',
            hora: hora || '❌ NO SELECCIONADA',
            servicioId: servicioId || '❌ NO CAPTURADO',
            formatoFecha: 'YYYY-MM-DD',
            formatoHora: 'HH:MM'
        });
        
        // Validar que se haya seleccionado una fecha
        if (!fecha) {
            console.error('❌ [FORM] Error de validación: Fecha no seleccionada');
            alert('Por favor selecciona una fecha del calendario');
            return;
        }
        
        // Validar que se haya seleccionado una hora
        if (!hora) {
            console.error('❌ [FORM] Error de validación: Hora no seleccionada');
            alert('Por favor selecciona una hora');
            return;
        }
        
        // Validar que haya un servicio seleccionado
        if (!servicioId) {
            console.error('❌ [FORM] Error de validación: ID de servicio no encontrado');
            alert('Error: No se ha seleccionado un servicio');
            return;
        }
        
        console.log('✅ [FORM] Todas las validaciones pasadas');
        
        // Crear FormData para enviar
        const formData = new FormData();
        formData.append('ServiciosComprar', '1');
        formData.append('IDservicio', servicioId);
        formData.append('Fecha', fecha);
        formData.append('Hora', hora);
        
        console.log('📦 [FORM] FormData preparado:');
        console.log('   ├─ ServiciosComprar: 1');
        console.log('   ├─ IDservicio:', servicioId);
        console.log('   ├─ Fecha:', fecha);
        console.log('   └─ Hora:', hora);
        
        console.log('🚀 [FORM] Enviando solicitud a ../PHP/Servicios/Servicios.php...');
        
        // Enviar datos al servidor
        fetch('../PHP/Servicios/Servicios.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('📨 [FORM] Respuesta recibida:', {
                status: response.status,
                statusText: response.statusText,
                redirected: response.redirected,
                url: response.url
            });
            
            if (response.redirected) {
                console.log('↪️ [FORM] Redirigiendo a:', response.url);
                window.location.href = response.url;
            } else {
                return response.text();
            }
        })
        .then(data => {
            if (data) {
                console.log('📄 [FORM] Respuesta del servidor:', data);
                alert('Servicio contratado correctamente');
                cerrarModal(document.getElementById('modal-registrar-servicio'));
                console.log('↪️ [FORM] Redirigiendo a /pages/proveedores.php');
                window.location.href = '/pages/proveedores.php';
            }
        })
        .catch(error => {
            console.error('💥 [FORM] Error en la solicitud:', error);
            console.error('   Stack:', error.stack);
            alert('Hubo un error al procesar tu solicitud');
        });
    });
} else {
    console.warn('⚠️ [FORM] No se encontró el formulario form-registrar-servicio');
}

// ====================== MANEJO DE NOTIFICACIONES DE MENSAJES ====================
// Marcar notificaciones como leídas cuando se hace click en "Ver mensaje"
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('notificacion-mensaje-btn') || 
        e.target.classList.contains('btn-comunicar')) {
        const notifId = e.target.getAttribute('data-idnoti');
        
        if (notifId) {
            // Marcar como leída en el servidor
            const formData = new FormData();
            formData.append('ServiciosNotificacionesLeidas', '1');
            formData.append('id', notifId);
            
            fetch('../PHP/Servicios/Servicios.php', {
                method: 'POST',
                body: formData
            }).catch(err => console.error('Error al marcar notificación:', err));
            
            // Remover visualmente la notificación
            const notifElement = e.target.closest('.notificacion');
            if (notifElement) {
                notifElement.style.opacity = '0';
                setTimeout(() => {
                    notifElement.remove();
                }, 300);
            }
            
            // Cerrar el modal de notificaciones
            cerrarModal(document.getElementById('modal-notificaciones'));
        }
    }
});

// ====================== VISTA PREVIA DE FOTO DE PERFIL ====================
const inputFotoPerfil = document.getElementById('foto-perfil');
const previewFotoPerfil = document.getElementById('preview-foto-perfil');

if (inputFotoPerfil && previewFotoPerfil) {
    inputFotoPerfil.addEventListener('change', function(e) {
        const archivo = e.target.files[0];
        
        if (archivo) {
            // Validar que sea una imagen
            if (!archivo.type.startsWith('image/')) {
                alert('Por favor selecciona un archivo de imagen válido');
                inputFotoPerfil.value = '';
                return;
            }
            
            // Validar tamaño (máximo 5MB)
            const maxSize = 5 * 1024 * 1024; // 5MB en bytes
            if (archivo.size > maxSize) {
                alert('La imagen es demasiado grande. El tamaño máximo es 5MB');
                inputFotoPerfil.value = '';
                return;
            }
            
            // Crear vista previa
            const reader = new FileReader();
            reader.onload = function(event) {
                previewFotoPerfil.src = event.target.result;
                console.log('📸 [FOTO] Vista previa cargada:', {
                    nombre: archivo.name,
                    tamaño: (archivo.size / 1024).toFixed(2) + ' KB',
                    tipo: archivo.type
                });
            };
            reader.readAsDataURL(archivo);
        }
    });
} else {
    console.warn('⚠️ [FOTO] No se encontraron elementos de foto de perfil');
}

// ====================== PREVIEW IMÁGENES EDITAR SERVICIO ======================
const inputEditarImagen = document.getElementById('input-editar-imagen');
const previewsEditar = document.getElementById('previews-editar');

if (inputEditarImagen && previewsEditar) {
    inputEditarImagen.addEventListener('change', function() {
        // Limpiar previews anteriores
        previewsEditar.innerHTML = '';
        
        const archivos = this.files;
        console.log('🖼️ [EDITAR] Archivos seleccionados:', archivos.length);
        
        if (archivos.length === 0) {
            console.log('ℹ️ [EDITAR] No se seleccionaron imágenes');
            return;
        }
        
        // Mostrar preview de cada imagen
        Array.from(archivos).forEach((archivo, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgContainer = document.createElement('div');
                imgContainer.className = 'preview-item';
                imgContainer.style.cssText = 'display: inline-block; margin: 5px; position: relative;';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width: 100px; height: 100px; object-fit: cover; border: 2px solid #ddd; border-radius: 5px;';
                
                const info = document.createElement('p');
                info.textContent = (archivo.size / 1024).toFixed(2) + ' KB';
                info.style.cssText = 'font-size: 10px; margin: 2px 0; text-align: center;';
                
                imgContainer.appendChild(img);
                imgContainer.appendChild(info);
                previewsEditar.appendChild(imgContainer);
                
                console.log(`✅ [EDITAR] Preview ${index + 1}:`, {
                    nombre: archivo.name,
                    tamaño: (archivo.size / 1024).toFixed(2) + ' KB',
                    tipo: archivo.type
                });
            };
            reader.readAsDataURL(archivo);
        });
    });
} else {
    console.warn('⚠️ [EDITAR] No se encontraron elementos para preview de imágenes');
}

// ====================== DEBUG FORMULARIO EDITAR ======================
const formEditarServicio = document.getElementById('form-editar-servicio');
if (formEditarServicio) {
    formEditarServicio.addEventListener('submit', function(e) {
        const formData = new FormData(this);
        
        console.log('📤 [EDITAR] Enviando formulario de edición:');
        console.log('  - ID Servicio:', formData.get('id'));
        console.log('  - Nombre:', formData.get('nombre'));
        console.log('  - Descripción:', formData.get('descripcion'));
        console.log('  - Precio:', formData.get('precio'));
        console.log('  - ServiciosEditar:', formData.get('ServiciosEditar'));
        
        // Verificar imágenes
        const imagenes = formData.getAll('Imagen[]');
        console.log('  - Total de imágenes:', imagenes.length);
        
        if (imagenes.length > 0) {
            imagenes.forEach((img, i) => {
                if (img && img.size > 0) {
                    console.log(`  📸 Imagen ${i + 1}:`, {
                        nombre: img.name,
                        tamaño: (img.size / 1024).toFixed(2) + ' KB',
                        tipo: img.type
                    });
                }
            });
        } else {
            console.log('  ℹ️ No se agregaron nuevas imágenes');
        }
    });
} else {
    console.warn('⚠️ [EDITAR] No se encontró el formulario de editar servicio');
}
