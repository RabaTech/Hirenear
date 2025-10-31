<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . "/../../Direcciones.php";
    require_once __DIR__ . "/../Conexion.php";
    require_once __DIR__ . "/consultas-Servicios.php";
    require_once __DIR__ . "/../Usuario/consultas-usuario.php";


    if (isset($_POST['ServiciosCrear'])) {

        $Nombre = $_POST['NombreServicio'];
        $Descripcion = $_POST['Descripcion'];
        $Precio = $_POST['Precio'];
        $IDcategoria = $_POST['Categoria'];

        try {
            $pdo->beginTransaction();

            // Insertar el servicio
            $stmt = $pdo->prepare("INSERT INTO Servicio (Fecha_servicio, Descripcion, Precio, Nombre_Servicio, IDcategoria, IDusuario, Ubicacion) VALUES (NOW(), ?, ?, ?, ?, ?, ?)");
            $result = $stmt->execute([$Descripcion, $Precio, $Nombre, $IDcategoria, $_SESSION['usuario'], "No especificada"]);

            if ($result) {
                // Obtener el ID del servicio recién creado
                $idServicio = $pdo->lastInsertId();
                error_log("📝 [SERVICIO] Servicio creado con ID: $idServicio");

                // Procesar las imágenes si se subieron
                if (isset($_FILES['Imagen']) && !empty($_FILES['Imagen']['name'][0])) {
                    $totalImagenes = count($_FILES['Imagen']['name']);
                    error_log("📸 [SERVICIO] Procesando $totalImagenes imagen(es)");

                    for ($i = 0; $i < $totalImagenes; $i++) {
                        // Verificar que no haya error en la subida
                        if ($_FILES['Imagen']['error'][$i] === UPLOAD_ERR_OK) {
                            $tmpPath = $_FILES['Imagen']['tmp_name'][$i];
                            $fileSize = $_FILES['Imagen']['size'][$i];
                            $fileType = $_FILES['Imagen']['type'][$i];

                            // Validar tipo de archivo
                            $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                            if (in_array($fileType, $tiposPermitidos)) {
                                // IMPORTANTE: Validar tamaño según el tipo de BLOB en la BD
                                // BLOB estándar: máximo ~65KB (65535 bytes)
                                // MEDIUMBLOB: máximo ~16MB (16777215 bytes)
                                // Ajusta este límite según tu tabla:
                                $maxSize = 60000; // 60KB para BLOB estándar (con margen de seguridad)
                                // Si ya actualizaste a MEDIUMBLOB, usa: $maxSize = 5242880; // 5MB

                                if ($fileSize <= $maxSize) {
                                    // Leer la imagen como binario
                                    $imagenData = file_get_contents($tmpPath);

                                    // Insertar en la tabla Imagenes_servicio
                                    $stmtImg = $pdo->prepare("INSERT INTO Imagenes_servicio (IDservicio, Ruta_imagen) VALUES (?, ?)");
                                    $stmtImg->execute([$idServicio, $imagenData]);

                                    error_log("✅ [SERVICIO] Imagen " . ($i + 1) . " guardada - Tamaño: " . number_format($fileSize / 1024, 2) . " KB");
                                } else {
                                    error_log("⚠️ [SERVICIO] Imagen " . ($i + 1) . " excede " . number_format($maxSize / 1024, 0) . "KB (tamaño: " . number_format($fileSize / 1024, 2) . "KB), omitida. SOLUCIÓN: Ejecuta SQL para cambiar BLOB a MEDIUMBLOB");
                                }
                            } else {
                                error_log("⚠️ [SERVICIO] Imagen " . ($i + 1) . " tiene formato inválido: $fileType");
                            }
                        } else {
                            error_log("❌ [SERVICIO] Error al subir imagen " . ($i + 1) . ": " . $_FILES['Imagen']['error'][$i]);
                        }
                    }
                }

                $pdo->commit();
                header("Location: " . '/perfil/perfil.php');
                exit();
            } else {
                throw new Exception("No se pudo crear el servicio");
            }
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("❌ [SERVICIO] Error al crear servicio: " . $e->getMessage());
            echo "Error: No se pudo crear el servicio. " . $e->getMessage();
        }
        exit();
    }


    if (isset($_POST['ServiciosEliminarAdmin'])) {
        $id = $_POST['id'] ?? null;

        if ($id) {
            $stmt = $pdo->prepare("DELETE FROM Servicio WHERE IDservicio = ?");
            $stmt->execute([$id]);
        } else {
        }
    }

    if (isset($_POST['ServiciosEditar'])) {

        $id = intval($_POST['id']);
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = floatval($_POST['precio']);

        try {
            $pdo->beginTransaction();

            // Actualizar los datos del servicio
            $stmt = $pdo->prepare("UPDATE Servicio SET Nombre_Servicio = ?, Descripcion = ?, Precio = ? WHERE IDservicio = ? AND IDusuario = ?");
            $stmt->execute([$nombre, $descripcion, $precio, $id, $_SESSION['usuario']]);

            error_log("📝 [EDITAR] Servicio actualizado - ID: $id");

            // Procesar nuevas imágenes si se subieron
            if (isset($_FILES['Imagen']) && !empty($_FILES['Imagen']['name'][0])) {
                $totalImagenes = count($_FILES['Imagen']['name']);
                error_log("📸 [EDITAR] Agregando $totalImagenes imagen(es) nuevas");

                for ($i = 0; $i < $totalImagenes; $i++) {
                    if ($_FILES['Imagen']['error'][$i] === UPLOAD_ERR_OK) {
                        $tmpPath = $_FILES['Imagen']['tmp_name'][$i];
                        $fileSize = $_FILES['Imagen']['size'][$i];
                        $fileType = $_FILES['Imagen']['type'][$i];

                        $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                        if (in_array($fileType, $tiposPermitidos)) {
                            $maxSize = 60000; // 60KB para BLOB estándar

                            if ($fileSize <= $maxSize) {
                                $imagenData = file_get_contents($tmpPath);

                                // Insertar nueva imagen
                                $stmtImg = $pdo->prepare("INSERT INTO Imagenes_servicio (IDservicio, Ruta_imagen) VALUES (?, ?)");
                                $stmtImg->execute([$id, $imagenData]);

                                error_log("✅ [EDITAR] Imagen " . ($i + 1) . " agregada - Tamaño: " . number_format($fileSize / 1024, 2) . " KB");
                            } else {
                                error_log("⚠️ [EDITAR] Imagen " . ($i + 1) . " excede " . number_format($maxSize / 1024, 0) . "KB (tamaño: " . number_format($fileSize / 1024, 2) . "KB)");
                            }
                        }
                    }
                }
            }

            $pdo->commit();
            header("Location: " . '/perfil/perfil.php');
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("❌ [EDITAR] Error al actualizar servicio: " . $e->getMessage());
            echo "Error: No se pudo actualizar el servicio. " . $e->getMessage();
        }
        exit();
    }

    if (isset($_POST['ServiciosEditarAdmin'])) {


        $id = intval($_POST['id']);
        $nombre = $_POST['Nombre'];
        $descripcion = $_POST['Descripcion'];
        $precio = intval($_POST['Precio']);
        $categoria = intval($_POST['Categoria']);
        $IDusr = intval($_POST['IDusr']);

        $stmt = $pdo->prepare("UPDATE Servicio SET Nombre_Servicio = ?, Descripcion = ?, Precio = ?, IDcategoria = ? WHERE IDservicio = ? AND IDusuario = ?");
        $stmt->execute([$nombre, $descripcion, $precio, $categoria, $id, $IDusr]);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true]);
        exit();
    }

    if (isset($_POST['ServiciosComprar'])) {

        $idservicio = $_POST['IDservicio'] ?? null;
        $idusuario = $_SESSION['usuario'] ?? null;
        $fechaSel = $_POST['Fecha'] ?? null; // formato YYYY-MM-DD
        $horaSel = $_POST['Hora'] ?? null;   // formato HH:MM

        $srv = new Servicios($pdo);
        $usr = new Usuario($pdo);
        $Usuario = $usr->buscarPorID($idusuario);
        $Rsrv = $srv->buscarPorID($idservicio);

        if ($idservicio && $idusuario) {
            try {
                // Combinar fecha y hora si ambos están presentes
                $fechaHoraCompleta = null;
                if (!empty($fechaSel) && !empty($horaSel)) {
                    $fechaHoraCompleta = $fechaSel . ' ' . $horaSel . ':00'; // formato YYYY-MM-DD HH:MM:SS
                } elseif (!empty($fechaSel)) {
                    $fechaHoraCompleta = $fechaSel . ' 00:00:00';
                }

                // Insertar en historial con fecha y hora
                if ($fechaHoraCompleta) {
                    $stmt = $pdo->prepare("INSERT INTO HistorialCompra (IDusuario, IDservicio, FechaInicio) VALUES (?, ?, ?)");
                    $stmt->execute([$idusuario, $idservicio, $fechaHoraCompleta]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO HistorialCompra (IDusuario, IDservicio) VALUES (?, ?)");
                    $stmt->execute([$idusuario, $idservicio]);
                }

                // Crear notificación para el vendedor
                $mensajeNotificacion = '¡' . $Usuario['NombreUsuario'] . ' ha contratado tu servicio!';
                if ($fechaHoraCompleta) {
                    $fechaFormateada = date('d/m/Y H:i', strtotime($fechaHoraCompleta));
                    $mensajeNotificacion .= ' Para el: ' . $fechaFormateada;
                }

                $stmt = $pdo->prepare("INSERT INTO Notificaciones (IDcliente, IDvendedor, Tipo, Mensaje) VALUES (?, ?, 'Compra', ?)");
                $stmt->execute([$idusuario, $Rsrv['IDusuario'], $mensajeNotificacion]);

                header("Location: " . '/pages/proveedores.php');
                exit();
            } catch (Exception $e) {
                error_log("Error en ServiciosComprar: " . $e->getMessage());
                echo "Error al procesar la compra: " . $e->getMessage();
            }
        } else {
            echo "ID de servicio o usuario no válido";
        }
        exit();
    }

    if (isset($_POST['ServiciosNotificacionesLeidas'])) {
        $idusuario = $_SESSION['usuario'] ?? null;
        $id = $_POST['id'] ?? null;
        if ($idusuario) {
            $stmt = $pdo->prepare("UPDATE Notificaciones SET Leido = 1 WHERE IDvendedor = ? AND Leido = 0 and ID = ?");
            $stmt->execute([$idusuario, $id]);

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => true]);
            exit();
        } else {
            echo "ID de usuario no válido";
        }
    }

    // ====================== MARCAR SERVICIO COMO COMPLETADO (VENDEDOR) ======================
    if (isset($_POST['ServicioCompletar'])) {
        error_log("🔵 [COMPLETAR] Request recibido");
        error_log("🔵 [COMPLETAR] POST data: " . print_r($_POST, true));

        $idHistorial = intval($_POST['idHistorial']);
        $idusuario = $_SESSION['usuario'] ?? null;

        error_log("🔵 [COMPLETAR] IDhistorial: $idHistorial | Usuario sesión: $idusuario");

        if ($idHistorial && $idusuario) {
            try {
                error_log("🔵 [COMPLETAR] Verificando permisos...");

                // Verificar que el usuario sea el vendedor del servicio
                $stmt = $pdo->prepare("
                    SELECT hc.IDhistorial 
                    FROM HistorialCompra hc
                    INNER JOIN Servicio s ON hc.IDservicio = s.IDservicio
                    WHERE hc.IDhistorial = ? AND s.IDusuario = ?
                ");
                $stmt->execute([$idHistorial, $idusuario]);

                if ($stmt->fetch()) {
                    error_log("🔵 [COMPLETAR] Permisos OK. Actualizando BD...");

                    // Marcar como terminado
                    $stmt = $pdo->prepare("UPDATE HistorialCompra SET Terminado = 1 WHERE IDhistorial = ?");
                    $stmt->execute([$idHistorial]);

                    error_log("✅ [COMPLETAR] Servicio marcado como completado - IDhistorial: $idHistorial");
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(['success' => true]);
                } else {
                    error_log("❌ [COMPLETAR] Usuario no autorizado - IDhistorial: $idHistorial");
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(['success' => false, 'error' => 'No autorizado']);
                }
            } catch (Exception $e) {
                error_log("❌ [COMPLETAR] Error: " . $e->getMessage());
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
        } else {
            error_log("❌ [COMPLETAR] Datos inválidos - IDhistorial: $idHistorial | Usuario: $idusuario");
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
        }
        exit();
    }

    // ====================== CONFIRMAR TRABAJO COMPLETADO (CLIENTE) ======================
    if (isset($_POST['ServicioConfirmar'])) {

        $idHistorial = intval($_POST['idHistorial']);
        $confirmado = intval($_POST['confirmado']); // 1 = Sí, 0 = No
        $idusuario = $_SESSION['usuario'] ?? null;
        $contenido = trim($_POST['contenido'] ?? '');
        $calificacion = isset($_POST['calificacion']) ? intval($_POST['calificacion']) : null;
        $doRedirect = isset($_POST['redirect']) && $_POST['redirect'] == '1';

        if ($idHistorial && $idusuario !== null) {
            try {
                // Verificar que el usuario sea el cliente y obtener servicio y vendedor
                $stmt = $pdo->prepare("SELECT hc.IDhistorial, hc.IDservicio, s.IDusuario AS IDvendedor
                                       FROM HistorialCompra hc
                                       INNER JOIN Servicio s ON hc.IDservicio = s.IDservicio
                                       WHERE hc.IDhistorial = ? AND hc.IDusuario = ?");
                $stmt->execute([$idHistorial, $idusuario]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($row) {
                    if ($confirmado === 1) {
                        // Validar reseña básica
                        if ($calificacion === null || $calificacion < 1 || $calificacion > 5 || $contenido === '' || mb_strlen($contenido) > 255) {
                            if ($doRedirect) {
                                header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/')); exit();
                            }
                            header('Content-Type: application/json; charset=utf-8');
                            echo json_encode(['success' => false, 'error' => 'Validación de reseña fallida']);
                            exit();
                        }

                        $pdo->beginTransaction();
                        // Confirmar servicio
                        $stUpd = $pdo->prepare("UPDATE HistorialCompra SET Confirmacion = 1 WHERE IDhistorial = ?");
                        $stUpd->execute([$idHistorial]);

                        // Insertar comentario y asociar al servicio
                        $stC = $pdo->prepare('INSERT INTO Comentario (Fecha_comentario, Contenido, IDemisor, IDreceptor, Titulo, Calificacion) VALUES (CURDATE(), ?, ?, ?, ?, ?)');
                        $stC->execute([$contenido, $idusuario, intval($row['IDvendedor']), 'Confirmación', $calificacion]);
                        $idComentario = intval($pdo->lastInsertId());

                        $stCS = $pdo->prepare('INSERT INTO ComentarioServicio (IDcomentario, IDservicio) VALUES (?, ?)');
                        $stCS->execute([$idComentario, intval($row['IDservicio'])]);

                        $pdo->commit();
                        if ($doRedirect) {
                            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/')); exit();
                        }
                        header('Content-Type: application/json; charset=utf-8');
                        echo json_encode(['success' => true]);
                    } else {
                        // Cliente rechaza: volver Terminado a 0
                        $stmt = $pdo->prepare("UPDATE HistorialCompra SET Terminado = 0 WHERE IDhistorial = ?");
                        $stmt->execute([$idHistorial]);
                        if ($doRedirect) {
                            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/')); exit();
                        }
                        header('Content-Type: application/json; charset=utf-8');
                        echo json_encode(['success' => true]);
                    }
                } else {
                    if ($doRedirect) {
                        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/')); exit();
                    }
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(['success' => false, 'error' => 'No autorizado']);
                }
            } catch (Exception $e) {
                if ($pdo->inTransaction()) { $pdo->rollBack(); }
                if ($doRedirect) {
                    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/')); exit();
                }
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
        } else {
            if ($doRedirect) {
                header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/')); exit();
            }
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
        }
        exit();
    }
}
// ====================== Servicios en perifl ======================
if ($ServiciosMostrar === true) {
    require_once __DIR__ . '/../Conexion.php';
    require_once __DIR__ . "/consultas-Servicios.php";

    $srv = new Servicios($pdo);
    $id = $_POST['id'] ?? $_SESSION['usuario'];
    $stmt = $pdo->prepare("SELECT IDservicio, Nombre_Servicio, Ubicacion, Precio, Descripcion FROM Servicio WHERE IDusuario = ?");
    $stmt->execute([$id]);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Obtener la primera imagen del servicio
        $primeraImagen = $srv->obtenerPrimeraImagenServicio($row['IDservicio']);
        $imgSrc = $primeraImagen ? "/PHP/Servicios/get_imagen_servicio.php?id=" . $primeraImagen['IDimagen'] : "/PHP/Servicios/get_imagen_servicio.php?servicio=" . $row['IDservicio'];
?>
        <div class="servicio-card" data-id="<?= $row['IDservicio'] ?>">
            <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($row['Nombre_Servicio']) ?>">
            <div class="servicio-info">
                <h3><?= htmlspecialchars($row['Nombre_Servicio']) ?></h3>
                <p><?= htmlspecialchars($row['Descripcion']) ?></p>
                <p class="precio">Precio: <span>$<?= $row['Precio'] ?></span></p>
            </div>
            <div class="servicio-botones">
                <a class="btn-ver" href="/servicios/servicios-general.php?id=<?= $row['IDservicio'] ?>">Ver Servicio</a>
                <button class="btn-editar" data-id="<?= $row['IDservicio'] ?>" data-modal="modal-editar-servicio">Editar</button>
                <button class="btn-eliminar" data-id="<?= $row['IDservicio'] ?>" type="button">Eliminar</button>
            </div>
        </div>
    <?php

    }
}
// ====================== Servicios en perifl publico ======================

if ($ServiciosMostrar === "Publico") {
    require_once __DIR__ . '/../Conexion.php';
    require_once __DIR__ . "/consultas-Servicios.php";

    $srv = new Servicios($pdo);
    $id = $_POST['id'] ?? $_SESSION['usuario'];
    $stmt = $pdo->prepare("SELECT IDservicio, Nombre_Servicio, Ubicacion, Precio, Descripcion FROM Servicio WHERE IDusuario = ?");
    $stmt->execute([$id]);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Obtener la primera imagen del servicio
        $primeraImagen = $srv->obtenerPrimeraImagenServicio($row['IDservicio']);
        $imgSrc = $primeraImagen ? "/PHP/Servicios/get_imagen_servicio.php?id=" . $primeraImagen['IDimagen'] : "/PHP/Servicios/get_imagen_servicio.php?servicio=" . $row['IDservicio'];
    ?>
        <div class="servicio-card" data-id="<?= $row['IDservicio'] ?>">
            <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($row['Nombre_Servicio']) ?>">
            <div class="servicio-info">
                <h3><?= htmlspecialchars($row['Nombre_Servicio']) ?></h3>
                <p><?= htmlspecialchars($row['Descripcion']) ?></p>
                <p class="precio">Precio: <span>$<?= htmlspecialchars($row['Precio']) ?></span></p>
            </div>
            <div class="servicio-botones">
                <a class="btn-ver" href="/servicios/servicios-general.php?id=<?= $row['IDservicio'] ?>">Ver Servicio</a>
            </div>
        </div>
    <?php

    }
}
// ====================== Servicios en proveedores ======================
if ($ServiciosMostrar === "Proveedores") {
    require_once __DIR__ . '/../Conexion.php';
    require_once __DIR__ . "/consultas-Servicios.php";
    require_once __DIR__ . "/../Usuario/consultas-usuario.php";

    $srv = new Servicios($pdo);
    $usr = new Usuario($pdo);
    $Rsrv = $srv->Buscar();

    while ($servicio = $Rsrv->fetch(PDO::FETCH_ASSOC)) {
        $Rcat = $srv->buscarCategoria($servicio['IDcategoria']);
        $Rusr = $usr->buscarPorID($servicio['IDusuario']);

        // Obtener la primera imagen del servicio
        $primeraImagen = $srv->obtenerPrimeraImagenServicio($servicio['IDservicio']);
        $imgSrc = $primeraImagen ? "/PHP/Servicios/get_imagen_servicio.php?id=" . $primeraImagen['IDimagen'] : "/PHP/Servicios/get_imagen_servicio.php?servicio=" . $servicio['IDservicio'];
    ?>
        <form action="/PHP/Servicios/Servicios.php" method="post">
            <div class="card"
                data-nombre="<?= htmlspecialchars($servicio['Nombre_Servicio']) ?>"
                data-descripcion="<?= htmlspecialchars($servicio['Descripcion']) ?>"
                data-persona="<?= htmlspecialchars($Rusr['NombreUsuario']) ?>"
                data-categoria-nombre="<?= htmlspecialchars($Rcat['Nombre_Categoria']) ?>"
                data-servicio="<?= htmlspecialchars($Rcat['IDcategoria']) ?>"
                data-ubicacion="Montevideo"
                data-precio="<?= htmlspecialchars($servicio['Precio']) ?>"
                data-etiquetas="eléctrico">
                <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($servicio['Nombre_Servicio']) ?>">
                <h4><?= htmlspecialchars($servicio['Nombre_Servicio']) ?></h4>
                <div class="persona"><?= htmlspecialchars($Rusr['NombreUsuario']) ?></div>
                <div class="ubicacion">Montevideo</div>
                <div class="precio">$<?= htmlspecialchars($servicio['Precio']) ?></div>


                <input type="hidden" name="IDservicio" value="<?= htmlspecialchars($servicio['IDservicio']) ?>">
                <a href="/servicios/servicios-general.php?id=<?= $servicio['IDservicio'] ?>" class="btn-ver-perfil">Ver Servicio</a>

            </div>
        </form>
    <?php
    }
}
// ====================== Servicios en panel admin ======================
if ($ServiciosMostrar === "PanelAdmin") {
    require_once __DIR__ . '/../Conexion.php';
    require_once __DIR__ . "/consultas-Servicios.php";
    require_once __DIR__ . "/../Usuario/consultas-usuario.php";
    require_once __DIR__ . "/consultas-Servicios.php";
    $srv = new Servicios($pdo);
    $usr = new Usuario($pdo);
    $Rsrv = $srv->Buscar();

    while ($servicio = $Rsrv->fetch(PDO::FETCH_ASSOC)) {
        $Rcat = $srv->buscarCategoria($servicio['IDcategoria']);
        $Rusr = $usr->buscarPorID($servicio['IDusuario']);
        $categorias = $srv->Categorias();
    ?>

        <div
            class="buscador-admin divServicio"
            data-idserv="<?= $servicio['IDservicio'] ?>"
            data-nombreserv="<?= $servicio['Nombre_Servicio'] ?>">
            <div Class="ajustes-contenido" class="servicio-item">
                <p><strong>Servicio:</strong> <input type="text" name="NombreServ" value="<?= htmlspecialchars($servicio['Nombre_Servicio']) ?>"></p>
                <p><strong>Descripcion:</strong> <textarea name="descripcion" id="editar-descripcion"><?= htmlspecialchars($servicio['Descripcion']) ?></textarea></p>
                <p><strong>Precio:</strong> <input type="text" name="PrecioServ" value="<?= htmlspecialchars($servicio['Precio']) ?>"></p>
                <p><strong>Categoria:</strong> <select name="Categoria" required>
                        <?php
                        // Obtener todas las categorías
                        foreach ($categorias as $cat) {
                            $selected = ($cat['IDcategoria'] == $Rcat['IDcategoria']) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($cat['IDcategoria']) . '" ' . $selected . '>' . htmlspecialchars($cat['Nombre_Categoria']) . '</option>';
                        }
                        ?>
                    </select></p>
                <input type="hidden" name="IDusuario" value="<?= htmlspecialchars($servicio['IDusuario']) ?>">
                <p><strong>Vendedor:</strong> <?= htmlspecialchars($Rusr['NombreUsuario']) ?></p>
                <button data-idserv="<?= $servicio['IDservicio'] ?>" class="btn-accion updServicio">Editar</button>
                <button data-idserv="<?= $servicio['IDservicio'] ?>" class="btn-peligro delServicio">x</button>
            </div>
        </div>
    <?php
    }
}

if ($ServiciosMostrar === "MostrarNoticificaciones") {
    require_once __DIR__ . '/../Conexion.php';
    require_once __DIR__ . "/consultas-Servicios.php";

    $srv = new Servicios($pdo);

    $Rsrv = $srv->Notificacion($_SESSION['usuario']);

    while ($Notificacion = $Rsrv->fetch(PDO::FETCH_ASSOC)) {
        if ($Notificacion['Leido']) {
            continue; // Saltar notificaciones ya leídas
        }

        // Determinar el tipo de notificación
        $esMensaje = ($Notificacion['Tipo'] === 'Mensaje');
    ?>
        <div data-idnoti="<?= $Notificacion['ID'] ?>" class="notificacion <?= $esMensaje ? 'notificacion-mensaje' : '' ?>">
            <p><?= htmlspecialchars($Notificacion['Mensaje']) ?></p>
            <?php if ($esMensaje): ?>
                <!-- Notificación de mensaje: ir al chat -->
                <form action="/chat/chat.php" method="get" style="display:inline;">
                    <input type="hidden" name="contacto" value="<?= htmlspecialchars($Notificacion['IDcliente']) ?>">
                    <button data-idnoti="<?= $Notificacion['ID'] ?>" class="btn-comunicar notificacion-mensaje-btn" type="submit">Ver mensaje</button>
                </form>
            <?php else: ?>
                <!-- Notificación de compra: contactar al cliente -->
                <form action="/chat/chat.php" method="get" style="display:inline;">
                    <input type="hidden" name="contacto" value="<?= htmlspecialchars($Notificacion['IDcliente']) ?>">
                    <button data-idnoti="<?= $Notificacion['ID'] ?>" class="btn-comunicar notificacion" type="submit">Contactar</button>
                </form>
            <?php endif; ?>
        </div>

    <?php
    }
}

// ====================== Servicios Contratados por el Cliente ======================
if ($ServiciosMostrar === "ContratadosCliente") {
    require_once __DIR__ . '/../Conexion.php';
    require_once __DIR__ . "/consultas-Servicios.php";
    require_once __DIR__ . "/../Usuario/consultas-usuario.php";

    $srv = new Servicios($pdo);
    $usr = new Usuario($pdo);
    $idusuario = $_SESSION['usuario'];

    // Obtener servicios contratados por el cliente
    $stmt = $pdo->prepare("
        SELECT 
            hc.IDhistorial,
            hc.FechaInicio,
            hc.Terminado,
            hc.Confirmacion,
            s.IDservicio,
            s.Nombre_Servicio,
            s.Descripcion,
            s.Precio,
            s.IDusuario as IDvendedor
        FROM HistorialCompra hc
        INNER JOIN Servicio s ON hc.IDservicio = s.IDservicio
        WHERE hc.IDusuario = ?
        ORDER BY hc.FechaInicio DESC
    ");
    $stmt->execute([$idusuario]);

    $hayServicios = false;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Ocultar servicios confirmados (Confirmacion = 1)
        if ($row['Confirmacion'] == 1) {
            continue;
        }

        $hayServicios = true;
        $vendedor = $usr->buscarPorID($row['IDvendedor']);
        $fechaFormateada = !empty($row['FechaInicio']) ? date('d/m/Y H:i', strtotime($row['FechaInicio'])) : 'Fecha no especificada';

        // Obtener la primera imagen del servicio
        $primeraImagen = $srv->obtenerPrimeraImagenServicio($row['IDservicio']);
        $imgSrc = $primeraImagen ? "/PHP/Servicios/get_imagen_servicio.php?id=" . $primeraImagen['IDimagen'] : "/PHP/Servicios/get_imagen_servicio.php?servicio=" . $row['IDservicio'];

        // Determinar estado
        $estadoClass = $row['Terminado'] == 1 ? 'requiere-confirmacion' : '';
        $estadoTexto = $row['Terminado'] == 1 ? '✅ Trabajo completado - Requiere tu confirmación' : '🔧 En proceso';
    ?>
        <div class="servicio-card servicio-contratado <?= $estadoClass ?>" data-id="<?= $row['IDservicio'] ?>" data-historial="<?= $row['IDhistorial'] ?>">
            <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($row['Nombre_Servicio']) ?>">
            <div class="servicio-info">
                <h3><?= htmlspecialchars($row['Nombre_Servicio']) ?></h3>
                <p><?= htmlspecialchars($row['Descripcion']) ?></p>
                <p class="vendedor">Vendedor: <strong><?= htmlspecialchars($vendedor['NombreUsuario'] ?? 'Desconocido') ?></strong></p>
                <p class="fecha-contratacion">Fecha: <span><?= $fechaFormateada ?></span></p>
                <p class="precio">Precio: <span>$<?= $row['Precio'] ?></span></p>
                <p class="estado-servicio"><strong><?= $estadoTexto ?></strong></p>
            </div>
            <div class="servicio-botones">
                <a href="/servicios/servicios-general.php?id=<?= $row['IDservicio'] ?>" class="btn-ver btn-contactar">Ver</a>
                <a href="/chat/chat.php?contacto=<?= $row['IDvendedor'] ?>" class="btn-contactar">Contactar</a>

            </div>
            <?php if ($row['Terminado'] == 1): ?>
                <div class="confirmacion-botones" style="margin-top:10px; display:flex; flex-direction:column; gap:10px;">
                    <form action="/PHP/Servicios/Servicios.php" method="post" class="form-resena" style="display:flex; flex-direction:column; gap:8px; background:#f9f9f9; padding:10px; border-radius:8px;">
                        <input type="hidden" name="ServicioConfirmar" value="1">
                        <input type="hidden" name="idHistorial" value="<?= $row['IDhistorial'] ?>">
                        <input type="hidden" name="confirmado" value="1">
                        <input type="hidden" name="redirect" value="1">
                        <label for="calificacion-<?= $row['IDhistorial'] ?>" style="font-weight:600;">Calificación</label>
                        <select id="calificacion-<?= $row['IDhistorial'] ?>" name="calificacion" required style="padding:8px; border-radius:6px;">
                            <option value="">Selecciona…</option>
                            <option value="5">★★★★★ (5)</option>
                            <option value="4">★★★★☆ (4)</option>
                            <option value="3">★★★☆☆ (3)</option>
                            <option value="2">★★☆☆☆ (2)</option>
                            <option value="1">★☆☆☆☆ (1)</option>
                        </select>
                        <label for="contenido-<?= $row['IDhistorial'] ?>" style="font-weight:600;">Comentario</label>
                        <textarea id="contenido-<?= $row['IDhistorial'] ?>" name="contenido" rows="3" maxlength="255" placeholder="Escribe tu comentario (máx. 255 caracteres)" required style="padding:8px; border-radius:6px;"></textarea>
                        <button type="submit" class="btn-confirmar-si">✓ Confirmar y enviar reseña</button>
                    </form>
                    <form action="/PHP/Servicios/Servicios.php" method="post" style="align-self:flex-start;">
                        <input type="hidden" name="ServicioConfirmar" value="1">
                        <input type="hidden" name="idHistorial" value="<?= $row['IDhistorial'] ?>">
                        <input type="hidden" name="confirmado" value="0">
                        <input type="hidden" name="redirect" value="1">
                        <button type="submit" class="btn-confirmar-no">✗ No, hay problemas</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    <?php
    }

    if (!$hayServicios) {
        echo '<div class="mensaje-vacio"><p>📭 Aún no has contratado ningún servicio</p></div>';
    }
}

// ====================== Servicios Pendientes del Vendedor ======================
if ($ServiciosMostrar === "PendientesVendedor") {
    require_once __DIR__ . '/../Conexion.php';
    require_once __DIR__ . "/consultas-Servicios.php";
    require_once __DIR__ . "/../Usuario/consultas-usuario.php";

    $srv = new Servicios($pdo);
    $usr = new Usuario($pdo);
    $idusuario = $_SESSION['usuario'];

    // Obtener servicios contratados a este vendedor
    $stmt = $pdo->prepare("
        SELECT 
            hc.IDhistorial,
            hc.FechaInicio,
            hc.IDusuario as IDcliente,
            hc.Terminado,
            hc.Confirmacion,
            s.IDservicio,
            s.Nombre_Servicio,
            s.Descripcion,
            s.Precio
        FROM HistorialCompra hc
        INNER JOIN Servicio s ON hc.IDservicio = s.IDservicio
        WHERE s.IDusuario = ?
        ORDER BY hc.FechaInicio DESC
    ");
    $stmt->execute([$idusuario]);

    $hayPendientes = false;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Ocultar servicios confirmados (Confirmacion = 1)
        if ($row['Confirmacion'] == 1) {
            continue;
        }

        $hayPendientes = true;
        $cliente = $usr->buscarPorID($row['IDcliente']);
        $fechaFormateada = !empty($row['FechaInicio']) ? date('d/m/Y H:i', strtotime($row['FechaInicio'])) : 'Fecha no especificada';

        // Obtener la primera imagen del servicio
        $primeraImagen = $srv->obtenerPrimeraImagenServicio($row['IDservicio']);
        $imgSrc = $primeraImagen ? "/PHP/Servicios/get_imagen_servicio.php?id=" . $primeraImagen['IDimagen'] : "/PHP/Servicios/get_imagen_servicio.php?servicio=" . $row['IDservicio'];

        // Determinar estado del servicio
        $estadoClass = $row['Terminado'] == 1 ? 'esperando-confirmacion' : '';
        $estadoTexto = $row['Terminado'] == 1 ? 'Esperando confirmación del cliente' : 'En proceso';
    ?>
        <div class="servicio-card servicio-pendiente <?= $estadoClass ?>" data-id="<?= $row['IDservicio'] ?>" data-historial="<?= $row['IDhistorial'] ?>">
            <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($row['Nombre_Servicio']) ?>">
            <div class="servicio-info">
                <h3><?= htmlspecialchars($row['Nombre_Servicio']) ?></h3>
                <p><?= htmlspecialchars($row['Descripcion']) ?></p>
                <p class="cliente">Cliente: <strong><?= htmlspecialchars($cliente['NombreUsuario'] ?? 'Desconocido') ?></strong></p>
                <p class="fecha-contratacion">Fecha agendada:<br><span><?= $fechaFormateada ?></span></p>
                <p class="precio">Precio: <span>$<?= $row['Precio'] ?></span></p>
                <p class="estado-servicio"><strong><?= $estadoTexto ?></strong></p>
            </div>
            <div class="servicio-botones">
                <a href="/chat/chat.php?contacto=<?= $row['IDcliente'] ?>" class="btn-contactar btn-editar">Contactar Cliente</a>
                <?php if ($row['Terminado'] == 0): ?>
                    <button class="btn-completar" data-historial="<?= $row['IDhistorial'] ?>">
                        ✓ Completar
                    </button>
                <?php endif; ?>
            </div>
        </div>
<?php
    }

    if (!$hayPendientes) {
        echo '<div class="mensaje-vacio"><p>📭 No tienes servicios pendientes</p></div>';
    }
}

