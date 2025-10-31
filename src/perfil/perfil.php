<?php
 if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
    if (!isset($_SESSION['usuario'])) {
    header("Location: /index.php");
    exit();
}

      $consulta="Mostrar";
       include '../PHP/Usuario/Usuario.php';

  // Calcular promedio de calificaciones del usuario (vendedor)
  require_once __DIR__ . '/../PHP/Servicios/consultas-Servicios.php';
  $serviciosStats = new Servicios($pdo);
  $statsCalif = $serviciosStats->obtenerPromedioCalificacionDeUsuario($_SESSION['usuario']);
  $avgRating = isset($statsCalif['promedio']) ? (float)$statsCalif['promedio'] : null;
  $countRating = isset($statsCalif['cantidad']) ? (int)$statsCalif['cantidad'] : 0;
  $starsFull = $avgRating !== null ? (int)floor($avgRating) : 0;
  $starsString = $avgRating !== null ? str_repeat('★', $starsFull) . str_repeat('☆', 5 - $starsFull) : '';
  $avgFormatted = $avgRating !== null ? number_format($avgRating, 1) : null;

?>

<!DOCTYPE html>
<html lang="en">

<head>
       <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>hirenear-perfil</title>
    <link rel="shortcut icon" href="../assets/img/logo.svg">

    <!-- LINKS FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">
    <!-- LINKS CSS -->
    <link rel="stylesheet" href="perfil.css">
    <link rel="stylesheet" href="../assets/css/footer-nav-body.css">
    <link rel="stylesheet" href="/modals/modal-login-general.css">

</head>

<body>

<?php include '../Direcciones.php'; include UTIL_URL.'header.php'; ?>

    
    <hr class="hr-general">


<main>

  <aside class="aside">
    <div class="hero-perfil">
      <img src="/PHP/Usuario/get_foto_perfil.php?id=<?= $_SESSION['usuario'] ?? '' ?>" alt="Foto de perfil de <?= htmlspecialchars($DU['NombreUsuario']) ?>">
      <h1><?= htmlspecialchars($DU['NombreUsuario']) ?></h1>
      <p><strong></strong></p>

<p><?= !empty($DU['Descripcion']) ? htmlspecialchars($DU['Descripcion']) : '' ?></p>

      <?php if (!empty($_SESSION['tipo']) && $_SESSION['tipo'] != "cliente"): ?>
        <div class="puntuacion-estrellas">
          <?php if ($avgRating !== null && $countRating > 0): ?>
            <span class="estrellas"><?= htmlspecialchars($starsString) ?></span>
            <span class="promedio"><?= htmlspecialchars($avgFormatted) ?> / 5.0 (<?= htmlspecialchars((string)$countRating) ?>)</span>
          <?php else: ?>
            <span class="promedio">Sin reseñas</span>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <section class="opt-perfil">
      <button data-modal="modal-ajustes" >Ajustes</button>
      <?php if (!empty($_SESSION['usuario']) && $_SESSION['tipo'] != "cliente" && $_SESSION['tipo'] != "admin" ): ?>
      <button data-modal="modal-agregar-servicio">Agregar servicio</button>
      <button data-modal="modal-ajustar-horarios">Ajustar Disponibilidad</button>
      <?php elseif (!empty($_SESSION['usuario']) && $_SESSION['tipo'] == "admin" ): ?>

      <button data-modal="modal-panel-admin">Panel de Administrador</button>
      <?php endif; ?>
    </section>
  </aside>

<?php if (!empty($_SESSION['usuario']) && $_SESSION['tipo'] != "cliente"): ?>
  <section class="content">

    <h2>📋 Servicios Pendientes</h2>
    <div class="servicios-wrapper">
      <div class="servicios servicios-pendientes">
        <?php 
        $ServiciosMostrar = "PendientesVendedor"; 
        include "../PHP/Servicios/Servicios.php"; 
        ?>
      </div>
    </div>

    <h2>✨ Mis Servicios</h2>

    <div class="servicios-wrapper">
      <div class="servicios">
          <?php $ServiciosMostrar=true; include "../PHP/Servicios/Servicios.php"; ?>
      </div>
    </div>


  <?php endif; ?>
  <!-- Vista para clientes -->
  <section class="content">
    <h2>🛒 Mis Servicios Contratados</h2>
    <div class="servicios-wrapper">
      <div class="servicios servicios-contratados">
        <?php 
        $ServiciosMostrar = "ContratadosCliente"; 
        include "../PHP/Servicios/Servicios.php"; 
        ?>
      </div>
    </div>
  </section>

  </section>
</main>





    <hr class="hr-general">


    <?php include UTIL_URL.'footer.php'?>
<?php include MODA_URL?>
<script src="../assets/js/calendario.js"></script>
<script src="camentario-valoracion.js"></script>
<script src="../assets/js/modal.js"></script>
<?php $ts = time(); ?>
<script src="EliminarServicio.js?v=<?= $ts ?>"></script>
<script src="../assets/js/prueba.js"></script>
<script src="../assets/js/filtros.js"></script>
</body>

</html>


