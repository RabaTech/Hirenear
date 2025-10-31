<?php
 if (session_status() === PHP_SESSION_NONE) {
    session_start();
}?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>hirenear-bienvenido</title>
    <link rel="shortcut icon" href="assets/img/logo.svg">

    <!-- LINKS FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">
    <!-- LINKS CSS -->
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/footer-nav-body.css">
        <link rel="stylesheet" href="/modals/modal-login-general.css">
  <?php include_once 'Direcciones.php';
  require_once __DIR__ . '/PHP/Conexion.php';
  require_once __DIR__ . '/PHP/Servicios/consultas-Servicios.php';

  // Cargar categorías
  $srvHome = new Servicios($pdo);
  $categorias = [];
  try { $categorias = $srvHome->Categorias(); } catch (Exception $e) { $categorias = []; }

  // Top vendedores por calificación
  $topVendedores = [];
  try { $topVendedores = $srvHome->topVendedores(4); } catch (Exception $e) { $topVendedores = []; }
  ?>
</head>

<body>
        <?php include_once UTIL_URL.'header.php'; ?>


    <hr class="hr-general">
    <div class="hero-content">
        <section class="hero-section">
            <h1>Encuentra servicios en minutos</h1>
            <p>Conéctate con profesionales capacitados para todas tus necesidades,<br>
                desde reparaciones del hogar hasta cuidado personal.</p>
                <form action="/pages/proveedores.php" method="get" style="display:flex; gap:8px;">
      <div class="hero-search">
        
          <input type="search" name="q" placeholder="Busca servicios o proveedores" />
          <button type="submit"><img src="assets/img/lupa-de-busqueda.png" alt=""></button>
        
      </div>
</form>
        </section>
    </div>
<main>
  <div class="opciones-servicios">
    <?php if (!empty($categorias)):
      $topCats = array_slice($categorias, 0, 7);
      foreach ($topCats as $cat): ?>
      <div class="opciones">
        <a href="/pages/proveedores.php?categoria=<?= htmlspecialchars($cat['IDcategoria']) ?>">
          <?= htmlspecialchars($cat['Nombre_Categoria']) ?>
        </a>
      </div>
    <?php endforeach; endif; ?>
  </div>

<h1 class="mas-valorados-title">Los Más Valorados⭐</h1>

<section class="mas-valorados">
  <?php if (!empty($topVendedores)): foreach ($topVendedores as $v): ?>
    <div class="tarjeta">
      <img src="/PHP/Usuario/get_foto_perfil.php?id=<?= htmlspecialchars($v['IDusuario']) ?>" alt="<?= htmlspecialchars($v['NombreUsuario']) ?>">
      <p><strong><?= htmlspecialchars($v['NombreUsuario']) ?></strong></p>
      <p id="oficio"><?= htmlspecialchars($v['CategoriaRef'] ?? 'Proveedor') ?></p>
      <?php $avg = isset($v['promedio']) ? number_format((float)$v['promedio'], 1) : '0.0'; ?>
      <p id="valoracion">☆<?= $avg ?></p>
      <a href="/perfil/perfil-publico.php?id=<?= htmlspecialchars($v['IDusuario']) ?>">Ver perfil</a>
    </div>
  <?php endforeach; else: ?>
    <p>No hay valoraciones aún.</p>
  <?php endif; ?>
</section>




<section class="hero-categorias">
  <h1>Explora Categorías</h1>
  <div class="explora-categorias">
    <?php if (!empty($categorias)): foreach ($categorias as $cat): ?>
      <a href="/pages/proveedores.php?categoria=<?= htmlspecialchars($cat['IDcategoria']) ?>"><?= htmlspecialchars($cat['Nombre_Categoria']) ?></a>
    <?php endforeach; endif; ?>
  </div>
</section>


   <section class="about-hirenear-section">
    <h2>Sobre Nosotros</h2>
  <p><strong>Hirenear</strong> es una plataforma innovadora diseñada para conectar a profesionales con personas que buscan servicios de calidad de manera rápida y segura.</p>

  <p>Nuestro objetivo es brindar un espacio confiable donde los vendedores puedan mostrar sus habilidades, servicios y proyectos, mientras que los clientes encuentran soluciones a sus necesidades de manera eficiente.</p>

  <p>En <strong>Hirenear</strong> nos enfocamos en la transparencia y la organización: diferenciamos claramente entre clientes y proveedores, fomentando la comunicación directa y profesional entre ambas partes.</p>

  <p>Con nuestra plataforma, buscamos transformar la manera en que se ofrecen y se encuentran servicios, facilitando la interacción, aumentando la visibilidad de los profesionales y ofreciendo una experiencia segura y efectiva para todos los usuarios.</p>
</section>


</main>
    <hr class="hr-general">

    <?php include UTIL_URL.'footer.php'?>

<script src="assets/js/modal.js"></script>
         
</body>

</html>