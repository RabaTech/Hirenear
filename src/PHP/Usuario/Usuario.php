<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



require_once "consultas-usuario.php";
require_once __DIR__ . "/../Conexion.php";
$Usr = new usuario($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['UsuarioRegistrar'])) {


        $Nombre = $_POST['Nombre'];
        $Correo = $_POST['Correo'];
        $Contraseña = $_POST['Contraseña'];
        $Contraseña2 = $_POST['Contraseña2'];
        $Tel = $_POST['Tel'];
        $Ciudad = $_POST['Ciudad'];
        $Rol = $_POST['Rol'];
        $Cedula = $_POST['Cedula'];
        


        // Validaciones básicas
        if ($Contraseña !== $Contraseña2) {
            // Las contraseñas no coinciden, redirigir o mostrar error
            header("Location: /index.php?error=contrasena");
            exit();
        }
        // Longitud de contraseña 8-16
        if (mb_strlen($Contraseña) < 8 || mb_strlen($Contraseña) > 16) {
            header("Location: /index.php?error=passlen");
            exit();
        }
        // Teléfono exactamente 9 dígitos
        if (!preg_match('/^\d{9}$/', $Tel ?? '')) {
            header("Location: /index.php?error=tel");
            exit();
        }
        // Cédula: requerida y exactamente 8 dígitos si rol es vendedor
        if ($Rol === 'vendedor') {
            if (!preg_match('/^\d{8}$/', $Cedula ?? '')) {
                header("Location: /index.php?error=cedula");
                exit();
            }
        } else {
            // Si no es vendedor, limpiar cédula para no guardar basura
            $Cedula = null;
        }
        // Validar que los campos no estén vacíos (puedes agregar validaciones aquí)
        $claveHash = password_hash($Contraseña, PASSWORD_DEFAULT);

        // Verificar si el correo ya existe
        $stmt = $pdo->prepare("SELECT Correo FROM Usuario WHERE Correo = ?");
        $stmt->execute([$Correo]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Si el correo ya existe, redirigir o mostrar error
            // Use a web path (not filesystem __DIR__)
            header("Location: /index.php?error=correo");
            exit();
        } else {
            // Insertar el nuevo usuario
            $stmt = $pdo->prepare("INSERT INTO Usuario (NombreUsuario, Correo, Contraseña,Telefono, CI, Tipo_usuario,Departamento) VALUES (?, ?, ?, ?,?,?,?)");
            $result = $stmt->execute([$Nombre, $Correo, $claveHash, $Tel, $Cedula, $Rol, $Ciudad]);

            if ($result) {

                // Registro exitoso: redirigir a la página principal
                header("Location: /index.php");
                exit();
            } else {
                echo "Error: No se pudo registrar el usuario.";
            }
        }
    }
    if (isset($_POST['UsuarioLogin'])) {

        require_once "consultas-usuario.php";
        $Correo = $_POST['Correo'] ?? '';
        $Contraseña = $_POST['Contraseña'] ?? '';


        $usuarioObj = new Usuario($pdo);
        $row = $usuarioObj->buscarPorCorreo($Correo);

        if ($row && password_verify($Contraseña, $row['Contraseña'])) {
            // iniciar sesión
            $_SESSION['usuario'] = $row['IDusuario'];
            $_SESSION['nombre'] = $row['NombreUsuario'];
            $_SESSION['tipo'] = $row['Tipo_usuario'];

            // Solo responde JSON, no redirige
            echo json_encode(['success' => true]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $row ? 'Contraseña incorrecta.' : 'Usuario no encontrado.'
            ]);
        }
        exit(); // Termina aquí para no seguir ejecutando el resto del script
    }

    if (isset($_POST['UsuarioLogout'])) {
        $_SESSION = [];
        session_destroy();  // Elimina todos los datos de sesión
        // Redirigir al usuario a la página de inicio
        header("Location: " . '/index.php');
        exit();
    }

    if (isset($_POST['UsuarioEliminar'])) {
        $IDusuario = $_SESSION['usuario'];
        $stmt = $pdo->prepare("DELETE FROM Usuario WHERE IDusuario = ?");
        $stmt->execute([$IDusuario]);

        // Cerrar sesión y redirigir
        session_destroy();
        header("Location: /index.php");
        exit;
    }

    if (isset($_POST['UsuarioEliminarAdmin'])) {
        $IDusuario = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM Usuario WHERE IDusuario = ?");
        $stmt->execute([$IDusuario]);

        exit;
    }


    if (isset($_POST['UsuarioCambiarContraseña'])) {
        header('Content-Type: application/json');

        $row = $Usr->buscarPorID($_SESSION['usuario']);

        $pws = $_POST['contraActual'] ?? '';
        $Npws = $_POST['contraNueva'] ?? '';

        if ($pws && $Npws) {

            if (password_verify($pws, $row['Contraseña'])) {
                $hashNueva = password_hash($Npws, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE Usuario SET Contraseña = ? WHERE IDusuario = ?");
                $stmt->execute([$hashNueva, $_SESSION['usuario']]);

                if ($stmt->rowCount() > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Contraseña actualizada con éxito.'
                    ]);
                } else {

                    echo json_encode([
                        'success' => false,
                        'message' => "No se pudo actualizar la contraseña."
                    ]);
                }
            } else {

                echo json_encode([
                    'success' => false,
                    'message' => "La contraseña actual es incorrecta."
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => "Por favor completa ambos campos."
            ]);
        }
        exit;
    }

    if (isset($_POST['UsuarioActuDatos1'])) {

        $usuario_id = $_SESSION['usuario'];
        $Nombre = $_POST['Nombre'];
        $Descripcion = $_POST['Descripcion'];

        try {
            $pdo->beginTransaction();

            // Actualizar datos del usuario
            $stmt = $pdo->prepare("UPDATE Usuario SET NombreUsuario=?, Descripcion=? WHERE IDusuario = ?");
            $stmt->execute([$Nombre, $Descripcion, $usuario_id]);

            // Procesar la foto de perfil si se subió una
            if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
                $fotoTmpPath = $_FILES['foto_perfil']['tmp_name'];
                $fotoSize = $_FILES['foto_perfil']['size'];
                $fotoType = $_FILES['foto_perfil']['type'];
                
                // Validar que sea una imagen
                $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                if (in_array($fotoType, $tiposPermitidos)) {
                    // Validar tamaño (máximo 5MB)
                    if ($fotoSize <= 5242880) {
                        // Leer el archivo como binario
                        $fotoData = file_get_contents($fotoTmpPath);
                        
                        // Actualizar la foto en la BD como BLOB
                        $stmt = $pdo->prepare("UPDATE Usuario SET Foto_perfil = ? WHERE IDusuario = ?");
                        $stmt->execute([$fotoData, $usuario_id]);
                        
                        error_log("Foto de perfil actualizada - Usuario: $usuario_id, Tamaño: " . number_format($fotoSize/1024, 2) . " KB");
                    } else {
                        throw new Exception("La imagen es demasiado grande. Máximo 5MB.");
                    }
                } else {
                    throw new Exception("Formato de imagen no válido. Usa JPG, PNG, GIF o WebP.");
                }
            }

            $pdo->commit();

            header("Location: /perfil/perfil.php");
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log(" Error al actualizar datos del usuario: " . $e->getMessage());
            header("Location: /perfil/perfil.php?error=" . urlencode($e->getMessage()));
            exit();
        }
    }


    if (isset($_POST['UsuarioEditar'])) {

        $idusr = $_POST['id'] ?? null;
        $NombreUsr = $_POST['Nombre'] ?? null;
        $CorreoUsr = $_POST['Correo'] ?? null;
        $TelUsr = $_POST['Telefono'] ?? null;
        $CedlaUsr = isset($_POST['CI']) ? trim($_POST['CI']) : null;

        // Normalizar cédula: si viene vacío o con el texto "no hay", guardamos NULL
        if ($CedlaUsr === '' || strtolower($CedlaUsr) === 'no hay') {
            $CedlaUsr = null;
        }

        if ($idusr && $NombreUsr && $CorreoUsr && $TelUsr) {
            $stmt = $pdo->prepare("UPDATE Usuario SET NombreUsuario = ?, Correo = ?, Telefono = ?, CI = ? WHERE IDusuario = ?");
            $stmt->execute([$NombreUsr, $CorreoUsr, $TelUsr, $CedlaUsr, $idusr]);

            echo json_encode(['success' => true]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error.'
            ]);
        }
        exit();
    }

    if (isset($_POST['UsuarioCambiarRol'])) {
        header('Content-Type: application/json; charset=utf-8');

        $usuarioId = $_SESSION['usuario'] ?? null;
        $rol = $_POST['rol'] ?? '';
        $cedula = $_POST['Cedula'] ?? null;

        if (!$usuarioId) {
            echo json_encode(['success' => false, 'error' => 'Sesión inválida']);
            exit;
        }

        // Validar rol permitido
        $rol = $rol === 'vendedor' ? 'vendedor' : 'cliente';

        // Si rol es vendedor, exigir cédula de 8 dígitos
        if ($rol === 'vendedor') {
            if (!preg_match('/^\d{8}$/', $cedula ?? '')) {
                echo json_encode(['success' => false, 'error' => 'Cédula inválida. Debe tener 8 dígitos.']);
                exit;
            }
        } else {
            $cedula = null;
        }

        try {
            $stmt = $pdo->prepare("UPDATE Usuario SET Tipo_usuario = ?, CI = ? WHERE IDusuario = ?");
            $stmt->execute([$rol, $cedula, $usuarioId]);

            // Actualizar la sesión
            $_SESSION['tipo'] = $rol;

            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            error_log('Error al cambiar rol: ' . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'No se pudo actualizar el rol']);
        }
        exit;
    }
}


if ($consulta === true) {
    require_once __DIR__ . '/../Conexion.php';

    $usuario = new Usuario($pdo);
    $usuarios = $usuario->Usuarios();

    foreach ($usuarios as $usuarios) {
?>
        <div class="buscador-admin usuario-item "
            data-idusr="<?= $usuarios['IDusuario'] ?>"
            data-nombre="<?= htmlspecialchars($usuarios['NombreUsuario']) ?>">
            <article class="usuario">
                <img src="/PHP/Usuario/get_foto_perfil.php?id=<?= $usuarios['IDusuario'] ?>" alt="<?= htmlspecialchars($usuarios['NombreUsuario']) ?>">
                <p><strong>Nombre:</strong> <input type="text" name="NombreUsr" value="<?= htmlspecialchars($usuarios['NombreUsuario']) ?>"> </p>
                <p><strong>Rol:</strong> <?= htmlspecialchars($usuarios['Tipo_usuario']) ?></p>
                <p><strong>Cédula:</strong> <input maxlength="8" type="text" name="CedlaUsr" value="<?= htmlspecialchars(($usuarios['CI'] ?? '') !== '' ? $usuarios['CI'] : 'no hay') ?>"></p>
                <p><strong>Correo:</strong> <input type="text" name="CorreoUsr" value="<?= htmlspecialchars($usuarios['Correo']) ?>"></p>
                <p><strong>Telefono:</strong> <input maxlength="9" type="text" name="TelUsr" value="<?= htmlspecialchars($usuarios['Telefono']) ?>"></p>
                <p><strong>Depata.:</strong> <?= htmlspecialchars($usuarios['Departamento']) ?></p>
                <button data-idusr="<?= $usuarios['IDusuario'] ?>" class="btn-accion updusr">Guardar</button>
                <button data-idusr="<?= $usuarios['IDusuario'] ?>" class="btn-peligro delusr">X</button>
            </article>
        </div>
<?php

    }
}

if ($consulta === "Mostrar") {
    $DU = $Usr->buscarPorID($_SESSION['usuario']);
}
