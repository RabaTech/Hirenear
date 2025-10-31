<?php
// Inicialización segura de sesión y banderas de control para renderizado selectivo
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Configuración: la página que incluye este archivo puede definir estas variables previamente
// $MODALS: array con las claves de los modales a renderizar. Si no se define, se muestran todos por compatibilidad.
// $INCLUDE_MODAL_STYLES: bool para incluir los <link> de estilos desde este archivo (por defecto true para compatibilidad).
// $IS_ADMIN: bool para forzar condición de admin si la app usa otra convención.
// $DEFER_HEAVY_SECTIONS: reservado para futuras cargas diferidas (no usado activamente).
$MODALS = isset($MODALS) && is_array($MODALS)
	? $MODALS
	: [
		'login','register','recover','settings','add-service','edit-service',
		'admin','schedule','notifications','register-service','add-category'
	];
$INCLUDE_MODAL_STYLES = isset($INCLUDE_MODAL_STYLES) ? (bool)$INCLUDE_MODAL_STYLES : true;
$DEFER_HEAVY_SECTIONS = isset($DEFER_HEAVY_SECTIONS) ? (bool)$DEFER_HEAVY_SECTIONS : false;

$isLoggedIn = isset($_SESSION['usuario']) && $_SESSION['usuario'] !== '';
// Soporta tanto $_SESSION['Rol'] como $_SESSION['tipo'] para detectar admin
$__isAdminSession = (
  ($isLoggedIn && isset($_SESSION['Rol']) && $_SESSION['Rol'] === 'admin') ||
  ($isLoggedIn && isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'admin')
);
$isAdmin = isset($IS_ADMIN) ? (bool)$IS_ADMIN : $__isAdminSession;

// Token CSRF simple (el backend puede ignorarlo si no lo soporta aún)
if (empty($_SESSION['csrf_token'])) {
	try { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); } catch (Throwable $e) { /* noop */ }
}

// Helper para decidir si renderizar un modal
$__shouldRender = function(string $key) use ($MODALS): bool {
  return in_array($key, $MODALS, true);
};

// Seguridad adicional: si NO es admin, elimina claves admin de la lista de modales
if (!$isAdmin) {
  $MODALS = array_values(array_filter($MODALS, function($k){
    return !in_array($k, ['admin','add-category'], true);
  }));
}

?>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>hirenear-modal</title>
  <link rel="shortcut icon" href="assets/img/logo.svg">

  <!-- LINKS FONTS -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
    rel="stylesheet">
  <!-- LINKS CSS -->
  <?php if ($INCLUDE_MODAL_STYLES): ?>
    <link rel="stylesheet" href="../assets/css/footer-nav-body.css">
    <link rel="stylesheet" href="../assets/css/contact.css">
    <link rel="stylesheet" href="/modals/modal-login-general.css">
  <?php endif; ?>

</head>

<?php if ($__shouldRender('login')): ?>
  <!-- =============== Modal: Iniciar sesión =============== -->
  <div class="modal-general" id="modal-iniciar" role="dialog" aria-hidden="true">
    <div class="modal-contenido modal-iniciar-sesion">
      <button class="cerrar-modal" aria-label="Cerrar">&times;</button>
      <h1>Iniciar sesión</h1>

      <!--<form method="post" action="/PHP/Usuario/Usuario.php">-->
      <form id="loginForm">
        <div id="loginError" ></div> <!--Styles a esto: es un texto que muestra error de login (usuario no encontrado y contraseña incorrecta)  -->
        <input type="hidden" name="UsuarioLogin" value="1">
        <?php if (!empty($_SESSION['csrf_token'])): ?>
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <?php endif; ?>
        <label for="login-usuario">Tu Correo</label>
        <input name="Correo" type="email" id="login-usuario" placeholder="Ingresa tu Correo" required>

        <label for="login-pass">Tu Contraseña</label>
        <input name="Contraseña" type="password" id="login-pass" placeholder="Ingresa tu contraseña" required>



        <div class="help-inicio-sesion">
          <button id="btn-contrasenia" type="button">¿Olvidaste tu contraseña?</button>
          <p>¿No tienes cuenta?
            <button id="btn-registrarse-en-inicio" type="button">Regístrate</button>
          </p>
        </div>

        <div class="btn-logins">
          <button name="UsuarioLogin" class="button-iniciar" type="submit" style="justify-content: center;">Iniciar sesión</button>
        </div>


      </form>

    </div>
  </div>
<?php endif; ?>

<?php if ($__shouldRender('register')): ?>
  <!-- =============== Modal: Registro =============== -->
  <div class="modal-general" id="modal-registrarse">
    <div class="modal-contenido modal-registrarse">
      <button class="cerrar-modal">&times;</button>
      <h1>Registrarse</h1>

      <form method="post" action="/PHP/Usuario/Usuario.php" id="form-registrarse">
        <?php if (!empty($_SESSION['csrf_token'])): ?>
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <?php endif; ?>
        <label>Nombre de usuario</label>
        <input name="Nombre" type="text" required>

        <label>Correo electrónico</label>
        <input name="Correo" type="email" required>

        <label>Teléfono</label>
        <input name="Tel" id="registro-tel" type="text" inputmode="numeric" pattern="\d{9}" minlength="9" maxlength="9" title="Debe contener exactamente 9 dígitos" required>

        <label>Departamento</label>
        <select name="Ciudad" required>
          <option disabled selected>Selecciona tu departamento...</option>
          <option value="Artigas">Artigas</option>
          <option value="Canelones">Canelones</option>
          <option value="Cerro Largo">Cerro Largo</option>
          <option value="Colonia">Colonia</option>
          <option value="Durazno">Durazno</option>
          <option value="Flores">Flores</option>
          <option value="Florida">Florida</option>
          <option value="Lavalleja">Lavalleja</option>
          <option value="Maldonado">Maldonado</option>
          <option value="Montevideo">Montevideo</option>
          <option value="Paysandu">Paysandú</option>
          <option value="Rio Negro">Río Negro</option>
          <option value="Rivera">Rivera</option>
          <option value="Rocha">Rocha</option>
          <option value="Salto">Salto</option>
          <option value="San Jose">San José</option>
          <option value="Soriano">Soriano</option>
          <option value="Tacuarembo">Tacuarembó</option>
          <option value="Treinta y Tres">Treinta y Tres</option>
        </select>

  <label>Contraseña</label>
  <input name="Contraseña" type="password" minlength="8" maxlength="16" title="Entre 8 y 16 caracteres" required>

  <label>Confirmar contraseña</label>
  <input name="Contraseña2" type="password" minlength="8" maxlength="16" title="Entre 8 y 16 caracteres" required>

        <label for="rol-select">¿Cómo deseas usar Hirenear?</label>
        <select name="Rol" id="rol-select">
          <option value="cliente">Cliente</option>
          <option value="vendedor">Vendedor</option>
        </select>
        <div class="cedula-vendedor" id="cedula-vendedor" style="display:none;">
          <p>Para ser vendedor necesitamos que digites tu cédula, para mas seguridad.</p>
          <input name="Cedula" id="registro-cedula" type="text" inputmode="numeric" pattern="\d{8}" minlength="8" maxlength="8" placeholder="Número de cédula (8 dígitos)" title="Debe contener exactamente 8 dígitos">
        </div>

        <button name="UsuarioRegistrar" type="submit" class="btn-accion">Crear cuenta</button>
      </form>
    </div>
  </div>
<?php endif; ?>

  

<?php if ($__shouldRender('recover')): ?>
  <!-- =============== Modal: Recuperar contraseña =============== -->
  <div class="modal-general" id="modal-recuperar-contrasenia" role="dialog" aria-hidden="true">
    <div class="modal-contenido modal-recuperar">
      <button class="cerrar-modal" aria-label="Cerrar">&times;</button>
      <h1>¿Olvidaste tu contraseña?</h1>


      <form id="form-recuperar">
        <label for="recuperar-email">Ingresa tu email</label>
        <input type="email" id="recuperar-email" placeholder="Ingresa tu correo" required>
        <button class="button-iniciar" type="submit">recibir codigo</button>
        <label for="recuperar-codigo">Código recibido</label>
        <input type="text" id="recuperar-codigo" placeholder="Ej: 1234" required>

        <label for="nueva-pass">Nueva contraseña</label>
        <input type="password" id="nueva-pass" placeholder="Nueva contraseña" minlength="9" maxlength="15" required>

        <label for="nueva-pass-confirm">Confirmar contraseña</label>
        <input type="password" id="nueva-pass-confirm" placeholder="Confirma tu contraseña" minlength="9" maxlength="15" required>

        <div class="btn-logins">
          <button class="button-iniciar" type="submit">Guardar</button>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php if ($__shouldRender('settings')): ?>
  <!-- =============== Modal: Ajustes =============== -->
  <div class="modal-general" id="modal-ajustes">
    <div class="modal-contenido modal-ajustes">
      <button class="cerrar-modal">&times;</button>
      <div class="ajustes-container">
        <div class="ajustes-menu">
          <button data-panel="perfil" class="active">Información personal</button>
 

          <button data-panel="privacidad">Privacidad y seguridad</button>
          <button data-panel="gestion">Gestión de cuenta</button>
          <br><br><br><br><br><br><br><br><br><br><br><br><br>
          <form method="post" action="/PHP/Usuario/Usuario.php">
            <?php if (!empty($_SESSION['csrf_token'])): ?>
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <?php endif; ?>
            <button name="UsuarioLogout" class="btn-peligro-cerrar">Cerrar Sesión</button>
          </form>

        </div>

        <div class="ajustes-contenido">
          <!-- PERFIL -->
          <div class="panel active" id="perfil">
            <h2>Información personal</h2>
            <form action="/PHP/Usuario/Usuario.php" method="post" enctype="multipart/form-data">
              <?php if (!empty($_SESSION['csrf_token'])): ?>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
              <?php endif; ?>
              <div class="foto-perfil-container">
                <img 
                  id="preview-foto-perfil" 
                  src="/PHP/Usuario/get_foto_perfil.php?id=<?= $_SESSION['usuario'] ?? '' ?>" 
                  alt="Foto de perfil"
                  class="foto-perfil-preview"
                >
                <div class="input-file-container">
                  <label for="foto-perfil" class="btn-file">📷 Cambiar foto</label>
                  <input name="foto_perfil" type="file" id="foto-perfil" accept="image/*" hidden>
                  <p class="foto-info">Formatos: JPG, PNG, GIF, WebP (máx. 5MB)</p>
                </div>
              </div>
              <label>Nombre</label>
              <input name="Nombre" type="text" id="editar-nombreU" placeholder="Tu nombre" value="<?= isset($DU['NombreUsuario']) ? htmlspecialchars($DU['NombreUsuario']) : '' ?>">
              <label>Descripción</label>
              <textarea name="Descripcion" id="editar-descripcionU" placeholder="Cuéntanos sobre ti"><?= isset($DU['Descripcion']) && $DU['Descripcion'] !== '' ? htmlspecialchars($DU['Descripcion']) : '' ?></textarea>
              <button name="UsuarioActuDatos1" type="submit" class="btn-guardar">Guardar cambios</button>
            </form>
          </div>



          
          <!-- PRIVACIDAD -->
          <div class="panel" id="privacidad">
            <form id="CambiarContraseña" method="post">
              <div id="CambioGood" style="color:Green;"></div>
              <div id="CambioError" style="color:red;"></div>
              <input type="hidden" name="UsuarioCambiarContraseña" value="1">
              <?php if (!empty($_SESSION['csrf_token'])): ?>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
              <?php endif; ?>

              <h2>Privacidad y seguridad</h2>
              <h3>Cambiar contraseña</h3>
              <label>contraseña actual</label>
              <input class="PRUEBA" name="contraActual" type="password" placeholder="Tu contraseña">

              <label>contraseña nueva</label>
              <input class="PRUEBA" name="contraNueva" type="password" placeholder="Tu nueva contraseña">

              <button name="UsuarioCambiarContraseña" type="submit" class="btn-accion">Guardar</button>

            </form>


            <div class="help-inicio-sesion">
              <button id="btn-contrasenia" data-modal="modal-recuperar-contrasenia">¿Olvidaste tu contraseña?</button>
            </div>

          </div>

          <!-- GESTIÓN -->
          <div class="panel" id="gestion">
            <h2>Gestión de cuenta</h2>
            <form method="post" action="/PHP/Usuario/Usuario.php" id="form-cambiar-rol">
              <?php if (!empty($_SESSION['csrf_token'])): ?>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
              <?php endif; ?>
              <input type="hidden" name="UsuarioCambiarRol" value="1">
              <label for="rol-select-gestion">Cambiar rol</label>
              <select name="rol" id="rol-select-gestion" required>
                <?php $rolActual = $_SESSION['tipo'] ?? 'cliente'; ?>
                <option value="cliente" <?= ($rolActual === 'cliente') ? 'selected' : '' ?>>Cliente</option>
                <option value="vendedor" <?= ($rolActual === 'vendedor') ? 'selected' : '' ?>>Vendedor</option>
              </select>
              <div class="cedula-vendedor" id="cedula-vendedor-gestion" style="display:none; margin-top:8px;">
                <p>Para ser vendedor necesitamos que digites tu cédula (8 dígitos).</p>
                <input name="Cedula" id="registro-cedula-gestion" type="text" inputmode="numeric" pattern="\d{8}" minlength="8" maxlength="8" placeholder="Número de cédula (8 dígitos)" title="Debe contener exactamente 8 dígitos">
              </div>
              <button type="submit" class="btn-guardar" style="margin-top:10px;">Guardar cambio de rol</button>
            </form>
            <form method="post" action="/PHP/Usuario/Usuario.php">
              <?php if (!empty($_SESSION['csrf_token'])): ?>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
              <?php endif; ?>
              <button name="UsuarioEliminar" class="btn-peligro eliminar-cuenta">Eliminar cuenta permanentemente</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php if ($__shouldRender('add-service')): ?>
  <!-- =============== Modal: Agregar servicio =============== -->
  <div class="modal-general" id="modal-agregar-servicio">
    <div class="modal-contenido">
      <button class="cerrar-modal">&times;</button>
      <h1>Agregar Servicio</h1>
      <form action="../PHP/Servicios/Servicios.php" method="post" enctype="multipart/form-data">
        <?php if (!empty($_SESSION['csrf_token'])): ?>
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <?php endif; ?>
        <label>Nombre del servicio</label>
        <input type="text" name="NombreServicio" id="input-nombre-servicio" placeholder="Ej: Diseño de Logo" required>

        <label>Descripción</label>
        <textarea name="Descripcion" id="input-descripcion-servicio" placeholder="Describe el servicio..." required></textarea>

        <label>Precio (pesos uruguayos)</label>
        <input type="number" id="input-precio-servicio" name="Precio" placeholder="Ej: 50" required>

        <label for="select-categoria">Categoria</label>
        <select name="Categoria" id="select-Categoria" required>
          <option value="" disabled selected>Selecciona una categoria</option>
          <?php $modo = "insert";
          include("../PHP/Servicios/CategoriasInsert.php"); ?>
        </select>

        <label>Imagen</label>
        <input type="file" name="Imagen[]" id="input-archivos-servicio" accept="image/*" multiple>
        <div class="previews" id="previews-agregar"></div>

        <button name="ServiciosCrear" type="submit" class="btn-accion">Agregar</button>

      </form>
    </div>
  </div>
<?php endif; ?>

<?php if ($__shouldRender('edit-service')): ?>
  <!-- =============== Modal: Editar servicio =============== -->
  <div class="modal-general" id="modal-editar-servicio">
    <div class="modal-contenido">
      <button class="cerrar-modal">&times;</button>
      <h1>Editar Servicio</h1>
      <form action="../PHP/Servicios/Servicios.php" method="post" id="form-editar-servicio" enctype="multipart/form-data">
        <?php if (!empty($_SESSION['csrf_token'])): ?>
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <?php endif; ?>
        <label>Nombre del servicio</label>
        <input name="nombre" type="text" id="editar-nombre" required>

        <label>Descripción</label>
        <textarea name="descripcion" id="editar-descripcion" required></textarea>

        <label>Precio</label>
        <input name="precio" type="number" id="editar-precio" step="0.01" required>

        <label>Actualizar imágenes (opcional)</label>
        <p class="foto-info">Puedes agregar nuevas imágenes. Máximo 60KB por imagen.</p>
        <input name="Imagen[]" type="file" id="input-editar-imagen" accept="image/*" multiple>
        <div class="previews" id="previews-editar"></div>

        <input type="hidden" id="editar-id-servicio" name="id">
        <button name="ServiciosEditar" type="submit" class="btn-accion">Guardar cambios</button>
      </form>
    </div>
  </div>
<?php endif; ?>


<?php if ($__shouldRender('admin') && $isAdmin): ?>
  <!-- =============== Modal: Panel Admin =============== -->
  <div class="modal-general" id="modal-panel-admin" role="dialog" aria-hidden="true">
    <div class="modal-contenido modal-admin">
      <button class="cerrar-modal" aria-label="Cerrar">&times;</button>
      <h1>Panel de Administrador</h1>

      <div class="admin-container">
        <div class="admin-menu">
          <button data-panel="usuarios" class="active">👥 Administrar Usuarios</button>
          <button data-panel="servicios">🛠️ Administrar Servicios</button>
          <button data-panel="categorias">🏷️ Administrar Categorías</button>
        </div>

        <div class="admin-contenido">
          <!-- USUARIOS -->
          <div class="panel-admin active" id="usuarios">
            <h3>Usuarios Registrados</h3>

            <div class="buscador-admin">
              <input id="BuscarUsrAdmin" type="text" placeholder="Buscar usuario...">
            </div>
            <div class="lista-usuarios">

              <?php $consulta = true;
              include '../PHP/Usuario/Usuario.php'; ?>
            </div>
          </div>

          <!-- SERVICIOS -->
          <div class="panel-admin" id="servicios">
            <h3>Gestión de Servicios</h3>
            <div class="buscador-admin">
              <input id="BuscarServiciosAdmin" type="text" placeholder="Buscar servicio...">
            </div>



            <div  class="lista-servicios">

              <?php $ServiciosMostrar = "PanelAdmin";
              include '../PHP/Servicios/Servicios.php'; ?>
            </div>
          </div>

          <!-- CATEGORÍAS -->
          <div class="panel-admin" id="categorias">
            <h3>Gestión de Categorías</h3>

            <div class="buscador-admin">
              <input id="q-categorias-admin" type="text" placeholder="Buscar categoría...">
              <button class="btn-accion crearCat"> Crear Categoría</button>
            </div>



            <div class="lista-categorias">

              <?php $ServiciosMostrar = "Categorias";
              include '../PHP/Categoria/Categoria.php'; ?>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php if ($__shouldRender('schedule')): ?>
  <!-- ================== Modal: Ajustar horarios ================== -->
  <div class="modal-general" id="modal-ajustar-horarios">
    <div class="modal-contenido">
      <button class="cerrar-modal">&times;</button>
      <h1>Ajusta tus horarios</h1>
      <p>Configura los horarios para que tus clientes puedan agendarse.</p>

      <form id="form-horarios">
        <div class="dia-horario">
          <label>Lunes:</label>
          <input type="time" name="lunes-desde"> a <input type="time" name="lunes-hasta">
        </div>
        <div class="dia-horario">
          <label>Martes:</label>
          <input type="time" name="martes-desde"> a <input type="time" name="martes-hasta">
        </div>
        <div class="dia-horario">
          <label>Miércoles:</label>
          <input type="time" name="miercoles-desde"> a <input type="time" name="miercoles-hasta">
        </div>
        <div class="dia-horario">
          <label>Jueves:</label>
          <input type="time" name="jueves-desde"> a <input type="time" name="jueves-hasta">
        </div>
        <div class="dia-horario">
          <label>Viernes:</label>
          <input type="time" name="viernes-desde"> a <input type="time" name="viernes-hasta">
        </div>
        <div class="dia-horario">
          <label>Sábado:</label>
          <input type="time" name="sabado-desde"> a <input type="time" name="sabado-hasta">
        </div>
        <div class="dia-horario">
          <label>Domingo:</label>
          <input type="time" name="domingo-desde"> a <input type="time" name="domingo-hasta">
        </div>

        <button type="submit" class="btn-accion">Guardar horarios</button>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php if ($__shouldRender('notifications') && $isLoggedIn): ?>
  <!-- ================== Modal: Notificaciones ================== -->
  <div class="modal-general" id="modal-notificaciones">
    <div class="modal-contenido">
      <button class="cerrar-modal">&times;</button>
      <h1>Notificaciones</h1>

      <div class="lista-notificaciones">

        <?php $ServiciosMostrar = "MostrarNoticificaciones"; 
        include __DIR__ . '/../PHP/Servicios/Servicios.php'; ?>

      </div>
    </div>
  </div>
<?php endif; ?>

<?php if ($__shouldRender('register-service')): ?>
  <!-- ================== Modal: Registrar servicio (para clientes) ================== -->
  <div class="modal-general" id="modal-registrar-servicio">
    <div class="modal-contenido">
      <button class="cerrar-modal">&times;</button>
      <h1>Registrar Servicio</h1>
      
      <div class="calendario">
        <div class="calendario-header">
          <button type="button" class="nav-month" data-nav="prev">‹</button>
          <span class="month-display">Octubre 2025</span>
          <button type="button" class="nav-month" data-nav="next">›</button>
        </div>
        <div class="dias-semana">
          <span>Lun</span>
          <span>Mar</span>
          <span>Mié</span>
          <span>Jue</span>
          <span>Vie</span>
          <span>Sáb</span>
          <span>Dom</span>
        </div>
        <div class="dias-mes">
          <!-- Los días se generan con JS -->
        </div>
      </div>

      <p>Fecha seleccionada: <span id="fecha-seleccionada">Selecciona una fecha</span></p>

      <form id="form-registrar-servicio">
        <input type="hidden" name="fecha" id="input-fecha-servicio">
        <input type="hidden" name="servicio_id" id="input-servicio-id">
        
        <label>Servicio a contratar</label>
        <div class="servicio-info">
          <strong id="nombre-servicio-contratar">Cargando...</strong>
        </div>

        <label>Hora deseada</label>
        <input type="time" name="hora" required>

        <button type="submit" class="btn-accion">Pagar</button>
      </form>
    </div>
  </div>
<?php endif; ?>
  <!-- =============== Modal: Agregar Categoria =============== -->
<?php if ($__shouldRender('add-category') && $isAdmin): ?>
  <div class="modal-general" id="modal-agregar-Categoria">
    <div class="modal-contenido">
      <button class="cerrar-modal">&times;</button>
      <h1>Agregar Categoria</h1>
      <form action="../PHP/Categoria/Categoria.php" method="post" enctype="multipart/form-data">
        <?php if (!empty($_SESSION['csrf_token'])): ?>
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <?php endif; ?>
        <label>Nombre de Categoria</label>
        <input type="text" name="NombreServicio" id="input-nombre-servicio" placeholder="Ej: Diseño de Logo" required>
        <button name="ServiciosCrear" type="submit" class="btn-accion">Agregar</button>

      </form>
    </div>
  </div>
<?php endif; ?>
