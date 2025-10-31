<?php


if (isset($_SESSION['usuario'])): ?>
<?php
    $consulta="Mostrar";
       include __DIR__.'/../Usuario/Usuario.php';
    ?>
    <nav>
        <div class="logo"><a href="../index.php"><img src="../assets/img/logo.svg" alt=""></a>
            <h1>Hirenear</h1>
        </div>

        <ul>
            <li><a href="/index.php">Inicio</a></li>
            <li><a href="/pages/proveedores.php">Proveedores</a></li>
            <hr>
            <li><a href="/pages/about.php">Sobre Nosotros</a></li>



        </ul>

        <!-- cuando inicias cambia esta seccion de nav icons-->
        <div class="nav-icons">
                        <a class="filro" data-modal="modal-notificaciones"> <img src="../assets/img/notificacion.png" alt="notificaciones"> </a>
 <!--
            <div class="notification-content">
                <a class="filro" id="bell-btn">
                    <img src="../assets/img/notificacion.png" alt="notificaciones">
                </a>

                <div class="notifications" id="notifications">
                 <h4 class="noti-title">Notificaciones</h4>
                </div>
            </div>
            -->
            <a class="filro" href="/chat/chat.php"> <img src="../assets/img/chat.png" alt="chat"></a>
            <a href="/perfil/perfil.php"> <img src="/PHP/Usuario/get_foto_perfil.php?id=<?= $_SESSION['usuario']  ?? 'https://i.pravatar.cc/90?img=1' ?>" alt="Foto de perfil"></a>
                
        </div>
            <script src="/assets/js/ty7u.js"></script>

        <?php include MODA_URL?>
    </nav>

<?php else: ?>

      <nav>
        
        <link rel="stylesheet" href="/modals/modal-login-general.css">

        <div class="logo"><a href="/index.php"><img src="/assets/img/logo.svg" alt=""></a>
            <a href="/index.php"><h1>Hirenear</h1></a>
        </div>

        <ul>
          
          
            <li><a href="/index.php">Inicio</a></li>
            <li><a href="/pages/proveedores.php">Proveedores</a></li>
            <hr>
            <li><a href="/pages/about.php">Sobre Nosotros</a></li>
        </ul>

        <div class="btn-nav">
            <button data-modal="modal-iniciar" id="btn-iniciar">Iniciar sesion</button>
            <button data-modal="modal-registrarse" id="btn-registrarse">Registrarse</button>
        </div>
        
        <?php include MODA_URL?>
      </nav>

<?php endif; ?>

