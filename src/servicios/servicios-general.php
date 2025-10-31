<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__.'/../PHP/Servicios/consultas-Servicios.php';
require_once __DIR__.'/../PHP/Usuario/consultas-usuario.php';

$idServicio = $_GET['id'] ?? null;


if ($idServicio) {
    $servicioObj = new Servicios($pdo);
    $servicio = $servicioObj->buscarPorID($idServicio);
    
    if ($servicio) {
        $usuarioObj = new Usuario($pdo);
        $vendedor = $usuarioObj->buscarPorID($servicio['IDusuario']);
        // Estadísticas de calificaciones
        $statsUsuario = $servicioObj->obtenerPromedioCalificacionDeUsuario($servicio['IDusuario']);
        $avgUsuario = isset($statsUsuario['promedio']) ? (float)$statsUsuario['promedio'] : null;
        $cntUsuario = isset($statsUsuario['cantidad']) ? (int)$statsUsuario['cantidad'] : 0;
        $starsUsuario = $avgUsuario !== null ? str_repeat('★', (int)floor($avgUsuario)) . str_repeat('☆', 5 - (int)floor($avgUsuario)) : '';

        $statsServicio = $servicioObj->obtenerPromedioCalificacionDeServicio($idServicio);
        $avgServicio = isset($statsServicio['promedio']) ? (float)$statsServicio['promedio'] : null;
        $cntServicio = isset($statsServicio['cantidad']) ? (int)$statsServicio['cantidad'] : 0;
        $starsServicio = $avgServicio !== null ? str_repeat('★', (int)floor($avgServicio)) . str_repeat('☆', 5 - (int)floor($avgServicio)) : '';
    // Obtener categoría del servicio para mostrar el "oficio"
    if (!empty($servicio['IDcategoria'])) {
      $categoria = $servicioObj->BuscarCategoria($servicio['IDcategoria']);
    }
    // Determinar si el usuario en sesión es el dueño del servicio
    $usuarioSesionId = $_SESSION['usuario'] ?? null;
    $esDueno = ($usuarioSesionId !== null) && ((string)$usuarioSesionId === (string)$servicio['IDusuario']);
    }
}

if (!$servicio) {
    echo "Servicio no encontrado.";
    exit;
}

// Normalizar campos del servicio con fallbacks por si cambian mayúsculas/minúsculas
$nombreServicio = $servicio['Nombre_Servicio'];
$precioServicio = $servicio['Precio'];
$descripcionServicio = $servicio['Descripcion'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($nombreServicio) ?> - hirenear</title>
  <link rel="shortcut icon" href="../assets/img/logo.svg">

  <!-- LINKS FONTS -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
    rel="stylesheet">
  <!-- LINKS CSS -->
  <link rel="stylesheet" href="servicios.css">
  <link rel="stylesheet" href="../assets/css/footer-nav-body.css">
    <link rel="stylesheet" href="../modals/modal-login-general.css">

</head>

<body>
<?php include '../Direcciones.php'; include UTIL_URL.'header.php'; ?>


 
  <hr class="hr-general">


  <a href="javascript:history.back()" class="a-volver">Volver</a>
<div class="content-services">

  
  <aside class="perfil-aside">
    <?php
      $fotoPerfil = !empty($vendedor['Foto_perfil'] ?? '')
        ? $vendedor['Foto_perfil']
        : 'https://i.pravatar.cc/90?img=1';
      $nombreVendedor = $vendedor['NombreUsuario'] ?? 'Vendedor';
      $oficio = $categoria['Nombre_Categoria'] ?? '';
      $descVendedor = $vendedor['Descripcion'] ?? '';
    ?>
    <img src="/PHP/Usuario/get_foto_perfil.php?id=<?= $vendedor['IDusuario'] ?>" alt="Foto de perfil" class="perfil-foto">
    <div class="perfil-nombre"><span><?= htmlspecialchars($nombreVendedor) ?></span></div>
    <?php if (!empty($oficio)): ?>
      <div class="perfil-oficio"><span><?= htmlspecialchars($oficio) ?></span></div>
    <?php endif; ?>
    <div class="perfil-valoracion" id="estrellas-perfil">
      <?php if ($avgUsuario !== null && $cntUsuario > 0): ?>
        <span class="rating-stars"><?= htmlspecialchars($starsUsuario) ?></span>
        <span class="promedio"><?= htmlspecialchars(number_format($avgUsuario, 1)) ?> / 5.0 (<?= htmlspecialchars((string)$cntUsuario) ?>)</span>
      <?php else: ?>
        <span class="promedio">Sin reseñas</span>
      <?php endif; ?>
    </div>
    <h1 class="nombre-aside">Sobre mí:</h1>
    <p class="perfil-descripcion">
      <?= !empty($descVendedor) ? htmlspecialchars($descVendedor) : 'Este usuario aún no agregó una descripción.' ?>
    </p>
    <a class="a-perfil" href="../perfil/perfil-publico.php?id=<?= urlencode($vendedor['IDusuario'] ?? '') ?>">Ver perfil</a>
  </aside>


  <main class="servicio-main">

  <div class="agenda-cta">
<?php if (isset($_SESSION['usuario'])): ?>
      <?php if (empty($esDueno) || !$esDueno): ?>
        <button class="btn-accion" 
                data-modal="modal-registrar-servicio"
                data-servicio-nombre="<?= htmlspecialchars($nombreServicio) ?>"
                data-servicio-id="<?= htmlspecialchars($idServicio) ?>">
          Contratar servicio
        </button>
      <?php else: ?>
        <div class="alerta-propia">
          Este es tu propio servicio. No puedes contratarlo.
        </div>
      <?php endif; ?>

	<?php else: ?>
<div class="alerta-propia">
          Debes registrarte para contratar este servicio. No puedes contratarlo.
        </div>
<?php endif; ?>
    </div>

    <div class="servicio-header">
      <div class="servicio-titulo">
        <h1 id="nombre-servicio"><?= htmlspecialchars($nombreServicio) ?></h1>
        <div class="servicio-valoracion">
          <?php if ($avgServicio !== null && $cntServicio > 0): ?>
            <span class="rating-stars"><?= htmlspecialchars($starsServicio) ?></span>
            <span class="promedio"><?= htmlspecialchars(number_format($avgServicio, 1)) ?> / 5.0 (<?= htmlspecialchars((string)$cntServicio) ?>)</span>
          <?php else: ?>
            <span class="promedio">Sin reseñas de este servicio</span>
          <?php endif; ?>
        </div>
      </div>
      <div class="servicio-precio">
        <?php
          // Convertir precio a número de forma segura (admite coma o punto)
          $precioNum = is_numeric($precioServicio) ? (float)$precioServicio : 0;
        ?>
        <span id="precio">$<?= number_format($precioNum, 0, ',', '.') ?></span>
      </div>
    </div>

    <div class="galeria">
      <?php
        // Cargar imágenes reales del servicio
        $imagenes = $servicioObj->obtenerImagenesServicio($idServicio);
        if (!empty($imagenes)):
          foreach ($imagenes as $img):
      ?>
            <img src="/PHP/Servicios/get_imagen_servicio.php?id=<?= htmlspecialchars($img['IDimagen']) ?>" alt="Imagen del servicio">
      <?php
          endforeach;
        else:
      ?>
          <img src="/PHP/Servicios/get_imagen_servicio.php?servicio=<?= htmlspecialchars($idServicio) ?>" alt="Imagen del servicio">
      <?php endif; ?>
    </div>

     <h2 class="titulo-descripcion" >Descripción:</h2>
    <p class="servicio-descripcion" id="descripcion-servicio">
      <?= !empty($descripcionServicio)
        ? nl2br(htmlspecialchars($descripcionServicio))
        : 'Sin descripción disponible.' ?>
    </p>

    <?php
      // Obtener comentarios usando la capa de consultas
      $comentarios = [];
      try {
        $comentarios = $servicioObj->obtenerComentariosServicio($idServicio) ?? [];
      } catch (Exception $e) {}
      $msgOk = isset($_GET['ok']);
      $msgErr = $_GET['err'] ?? '';
    ?>

    <section class="resenias">
      <h2>Comentarios y Reseñas</h2>
      <div class="comentarios">
        <?php if (empty($comentarios)): ?>
          <div class="comentarios-empty">Aún no hay comentarios.</div>
        <?php else: ?>
          <?php foreach ($comentarios as $c): ?>
            <div class="comentario">
              <div class="comentario-body">
                <h1>
                  <span><?= htmlspecialchars($c['NombreUsuario']) ?></span>
                  <span class="rating-stars">
                    <?php $stars = max(1, min(5, (int)$c['Calificacion'])); echo str_repeat('★', $stars) . str_repeat('☆', 5 - $stars); ?>
                  </span>
                </h1>
                <p>
                  <?= nl2br(htmlspecialchars($c['Contenido'])) ?>
                </p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>


    
  </main>

</div>



 <hr class="hr-general">
 <?php include UTIL_URL.'footer.php'?> 

     <!-- MODAL IMAGEN -->
  <div class="modal modal-general" id="modal">
    <img id="modal-img" src="" alt="Imagen ampliada">
  </div>
  
  <?php /* Ya se incluyen los modales en el header; evitamos duplicados */ ?>
  
  <script src="../assets/js/calendario.js"></script>
  <script src="../assets/js/modal.js"></script>
  <script src="servicios.js"></script>
</body>

</html>