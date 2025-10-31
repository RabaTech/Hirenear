<?php
 if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__.'/../PHP/Conexion.php';
require_once __DIR__.'/../PHP/Usuario/consultas-usuario.php';
require_once __DIR__.'/../PHP/Servicios/consultas-Servicios.php';

$id = $_GET['id'] ?? null;
$DUpublico = null;

if ($id) {
  $Usr = new Usuario($pdo);
  $DUpublico = $Usr->buscarPorID($id);
}

if (!$DUpublico) {
    echo "Usuario no encontrado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
       <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perfil de <?= htmlspecialchars($DUpublico['NombreUsuario']) ?></title>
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
      <img src="/PHP/Usuario/get_foto_perfil.php?id=<?= $DUpublico['IDusuario'] ?>" alt="Foto de perfil de <?= htmlspecialchars($DUpublico['NombreUsuario']) ?>">
      <h1><?= htmlspecialchars($DUpublico['NombreUsuario']) ?></h1>
      <p><strong></strong></p>
      <h1>Sobre mí:</h1>
      <p><?= !empty($DUpublico['Descripcion']) ? htmlspecialchars($DUpublico['Descripcion']) : 'Este usuario aún no agregó una descripción.' ?></p>
      <?php
        // Calificaciones del vendedor público
        $srv = new Servicios($pdo);
        $statsCalif = $srv->obtenerPromedioCalificacionDeUsuario($DUpublico['IDusuario']);
        $avg = isset($statsCalif['promedio']) ? (float)$statsCalif['promedio'] : null;
        $cnt = isset($statsCalif['cantidad']) ? (int)$statsCalif['cantidad'] : 0;
        $stars = $avg !== null ? str_repeat('★', (int)floor($avg)) . str_repeat('☆', 5 - (int)floor($avg)) : '';
      ?>
      <div class="puntuacion-estrellas">
        <?php if ($avg !== null && $cnt > 0): ?>
          <span class="estrellas"><?= htmlspecialchars($stars) ?></span>
          <span class="promedio"><?= htmlspecialchars(number_format($avg, 1)) ?> / 5.0 (<?= htmlspecialchars((string)$cnt) ?>)</span>
        <?php else: ?>
          <span class="promedio">Sin reseñas</span>
        <?php endif; ?>
      </div>
    </div>

  </aside>


  <section class="content">


  

    <h2>✨ Mis Servicios</h2>

    <div class="servicios-wrapper">
      <div class="servicios">

        <!--<div class="servicio-card">
          <img src="https://picsum.photos/250/160?random=2" alt="Desarrollo Web">
          <div class="servicio-info">
            <h3>Desarrollo Web</h3>
            <p>Sitio web a medida y optimizado.</p>
            <p class="precio">Precio: <span>$250</span></p>
          </div>
          <div class="servicio-botones">
            <button>Ver</button>
            <button>Editar</button>
            <button>Eliminar</button>
              -->
            
          <?php $ServiciosMostrar="Publico"; $_POST['id'] = $DUpublico['IDusuario']; include "../PHP/Servicios/Servicios.php"; ?>
    
        
      </div>
    </div>

  



    


  </section>
</main>





    <hr class="hr-general">
   
 <?php include UTIL_URL.'footer.php'?>

<?php include MODA_URL?>
<script src="../assets/js/calendario.js"></script>
<script src="camentario-valoracion.js"></script>
<script src="../assets/js/modal.js"></script>
<script src="EliminarServicio.js"></script>


</body>

</html>