<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once (__DIR__."/../Conexion.php");

// ================== Cifrado de mensajes (en reposo) ==================
// Usamos AES-256-GCM si está disponible. Almacenamos: "gcm:base64(iv):base64(tag):base64(ciphertext)"
// Compatibilidad: si el mensaje no tiene prefijo conocido, se asume texto plano (legacy)

if (!function_exists('chat_secret_key_raw')) {
    function chat_secret_key_raw() {
        // Obtiene secreto desde variable de entorno; si no existe, usa una cadena fija (recomendado cambiar en prod)
        $secret = getenv('CHAT_SECRET');
        if (!$secret) {
            $secret = 'dev-only-change-me-secret'; // Cambiar en producción y definir CHAT_SECRET en el entorno
        }
        // Derivar a 32 bytes
        return hash('sha256', $secret, true);
    }
}

if (!function_exists('chat_encrypt')) {
    function chat_encrypt($plaintext) {
        $key = chat_secret_key_raw();
        $methods = function_exists('openssl_get_cipher_methods') ? openssl_get_cipher_methods() : [];
        $useGcm = in_array('aes-256-gcm', $methods, true);

        if ($useGcm) {
            $iv = random_bytes(12); // GCM recomienda 12 bytes
            $tag = '';
            $ciphertext = openssl_encrypt($plaintext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
            if ($ciphertext === false) return false;
            return 'gcm:' . base64_encode($iv) . ':' . base64_encode($tag) . ':' . base64_encode($ciphertext);
        }

        // Fallback AES-256-CBC + HMAC-SHA256
        $iv = random_bytes(16);
        $ciphertext = openssl_encrypt($plaintext, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
        if ($ciphertext === false) return false;
        $hmac = hash_hmac('sha256', $iv . $ciphertext, $key, true);
        return 'cbc:' . base64_encode($iv) . ':' . base64_encode($ciphertext) . ':' . base64_encode($hmac);
    }
}

if (!function_exists('chat_decrypt')) {
    function chat_decrypt($stored) {
        if (!is_string($stored)) return '';
        $key = chat_secret_key_raw();
        if (strpos($stored, 'gcm:') === 0) {
            $parts = explode(':', $stored, 4);
            if (count($parts) !== 4) return '';
            [$p, $ivB64, $tagB64, $ctB64] = $parts;
            $iv = base64_decode($ivB64, true);
            $tag = base64_decode($tagB64, true);
            $ct = base64_decode($ctB64, true);
            if ($iv === false || $tag === false || $ct === false) return '';
            $pt = openssl_decrypt($ct, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
            return $pt === false ? '' : $pt;
        }
        if (strpos($stored, 'cbc:') === 0) {
            $parts = explode(':', $stored, 4);
            if (count($parts) !== 4) return '';
            [$p, $ivB64, $ctB64, $hmacB64] = $parts;
            $iv = base64_decode($ivB64, true);
            $ct = base64_decode($ctB64, true);
            $hmac = base64_decode($hmacB64, true);
            if ($iv === false || $ct === false || $hmac === false) return '';
            $calc = hash_hmac('sha256', $iv . $ct, $key, true);
            if (!hash_equals($calc, $hmac)) return '';
            $pt = openssl_decrypt($ct, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
            return $pt === false ? '' : $pt;
        }
        // Legacy texto plano
        return $stored;
    }
}

switch ($_POST['Select']) {
    case 'EnviarMensaje':
 
#region EnviarMensaje
        // Código para enviar mensaje
$IDemisor   = $_SESSION['usuario'] ?? null;
$IDreceptor = $_POST['IDreceptor'] ?? null;
$Mensaje    = trim($_POST['Mensaje'] ?? '');

if($IDemisor && $IDreceptor && !empty($Mensaje)){
    // Verificar duplicado reciente (2s): obtener últimos mensajes de ese emisor->receptor y comparar tras descifrar
    $stmt = $pdo->prepare("SELECT Mensaje FROM Mensajes
        WHERE IDemisor = ? AND IDreceptor = ?
          AND Fecha_envio >= DATE_SUB(NOW(), INTERVAL 2 SECOND)
        ORDER BY Fecha_envio DESC LIMIT 5");
    $stmt->execute([$IDemisor, $IDreceptor]);
    $duplicado = false;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $prev = chat_decrypt($row['Mensaje']);
        if (trim($prev) === $Mensaje) { $duplicado = true; break; }
    }

    if(!$duplicado) {
        // Cifrar y almacenar
        $cifrado = chat_encrypt($Mensaje);
        if ($cifrado === false) { echo "error"; break; }
        $stmt = $pdo->prepare("INSERT INTO Mensajes (IDemisor, IDreceptor, Mensaje, Fecha_envio) 
            VALUES (?, ?, ?, NOW())");
        $stmt->execute([$IDemisor, $IDreceptor, $cifrado]);
        
        // Obtener nombre del emisor para la notificación
        $stmtUsuario = $pdo->prepare("SELECT NombreUsuario FROM Usuario WHERE IDusuario = ?");
        $stmtUsuario->execute([$IDemisor]);
        $nombreEmisor = $stmtUsuario->fetchColumn();
        
        // Verificar si ya existe una notificación sin leer del mismo emisor al mismo receptor
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM Notificaciones 
            WHERE IDcliente = ? 
            AND IDvendedor = ? 
            AND Tipo = 'Mensaje' 
            AND Leido = 0");
        $stmtCheck->execute([$IDemisor, $IDreceptor]);
        $notificacionExiste = $stmtCheck->fetchColumn();
        
        // Solo crear notificación si no existe una sin leer del mismo emisor
        if($notificacionExiste == 0) {
            $stmtNotif = $pdo->prepare("INSERT INTO Notificaciones (IDcliente, IDvendedor, Tipo, Mensaje) 
                VALUES (?, ?, 'Mensaje', ?)");
            $stmtNotif->execute([$IDemisor, $IDreceptor, 'Tienes un nuevo mensaje de ' . $nombreEmisor]);
        }
        
        echo "ok";
    } else {
        echo "duplicate";
    }
} else {
    echo "error";
}
    #endregion
        break;


    case 'RecibirMensaje':

 #region RecibirMensaje
 $usuarioID = $_SESSION['usuario'] ?? null; // Change from IDusuario to usuario
 $chatID    = $_POST['chat_id'] ?? null;

if($usuarioID && $chatID){
    // Marcar como leídas las notificaciones de mensajes de este usuario
    $stmtNotif = $pdo->prepare("UPDATE Notificaciones 
        SET Leido = 1 
        WHERE IDvendedor = ? 
        AND IDcliente = ? 
        AND Tipo = 'Mensaje' 
        AND Leido = 0");
    $stmtNotif->execute([$usuarioID, $chatID]);
    
    $stmt = $pdo->prepare("SELECT * FROM Mensajes
        WHERE (IDemisor = ? AND IDreceptor = ?)
           OR (IDemisor = ? AND IDreceptor = ?)
        ORDER BY Fecha_envio ASC
    ");
    
    $stmt->execute([$usuarioID, $chatID, $chatID, $usuarioID]);
    $mensajes = $stmt->fetchAll();

    foreach($mensajes as $msg){
        $clase = ($msg['IDemisor'] == $usuarioID) ? 'der' : 'izq';
        $texto = chat_decrypt($msg['Mensaje']);
        echo "<div class='mensaje $clase'>" . htmlspecialchars($texto) . "</div>";
    }
}
 #endregion
        break;


    case 'RecibirNuevoChat':
 #region RecibirNuevoChat
 $miID = $_SESSION['usuario'] ?? null;
 if(!$miID){
     // No hay sesión, no listamos contactos
     exit;
 }

$stmt = $pdo->prepare("SELECT DISTINCT u.IDusuario, u.NombreUsuario
    FROM Mensajes AS m
    JOIN Usuario AS u 
      ON u.IDusuario = m.IDemisor 
      OR u.IDusuario = m.IDreceptor
    WHERE u.IDusuario != ? 
      AND (m.IDemisor = ? OR m.IDreceptor = ?)
");
$stmt->execute([$miID, $miID, $miID]);


while($row = $stmt->fetch()){
    $imgUrl = "/PHP/Usuario/get_foto_perfil.php?id={$row['IDusuario']}";
    echo "
    <div class='contacto' data-id='{$row['IDusuario']}' data-nombre='" . htmlspecialchars($row['NombreUsuario']) . "' data-img='{$imgUrl}'>
        <img src='{$imgUrl}' alt='" . htmlspecialchars($row['NombreUsuario']) . "'>
        <span>" . htmlspecialchars($row['NombreUsuario']) . "</span>
    </div>
    ";
}
 #endregion

        break;


    case 'RecibirUsuarios':
 #region RecibirUsuarios
 $IDreceptor = $_POST['IDreceptor'] ?? null;

// Obtener todos los usuarios excepto uno mismo
$yo = $_SESSION['usuario'] ?? null;
if(!$yo){
    header("Location: " . (MAIN_URL."chat/chat.php"));
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM Mensajes
        WHERE (IDemisor = ? AND IDreceptor = ?)
           OR (IDemisor = ? AND IDreceptor = ?)");
$stmt->execute([$IDreceptor,$yo ,$yo,$IDreceptor]);

if($stmt->rowCount() > 0){
    // Ya existe un chat, no mostrar al usuario
    header("Location: " .(MAIN_URL."chat/chat.php"));
}else{
$stmt = $pdo->prepare("SELECT IDusuario, NombreUsuario 
    FROM Usuario 
    WHERE IDusuario = ? and IDusuario != ?
    ORDER BY NombreUsuario");
$stmt->execute([$IDreceptor, $yo]);

if($row = $stmt->fetch(PDO::FETCH_ASSOC)){

    $imgUrl = "/PHP/Usuario/get_foto_perfil.php?id={$row['IDusuario']}";
    echo "
    <div class='contacto' data-id='{$row['IDusuario']}' data-nombre='" . htmlspecialchars($row['NombreUsuario']) . "' data-img='{$imgUrl}'>
        <img src='{$imgUrl}' alt='" . htmlspecialchars($row['NombreUsuario']) . "'>
        <span>" . htmlspecialchars($row['NombreUsuario']) . "</span>
    </div>
    ";


} 
} 
 #endregion

        break;
    
    case 'MarcarNotificacionesLeidas':
#region MarcarNotificacionesLeidas
        $usuarioID = $_SESSION['usuario'] ?? null;
        $IDcliente = $_POST['IDcliente'] ?? null;
        
        if($usuarioID && $IDcliente){
            // Marcar como leídas las notificaciones de mensajes de este usuario
            $stmt = $pdo->prepare("UPDATE Notificaciones 
                SET Leido = 1 
                WHERE IDvendedor = ? 
                AND IDcliente = ? 
                AND Tipo = 'Mensaje' 
                AND Leido = 0");
            $stmt->execute([$usuarioID, $IDcliente]);
            echo "ok";
        } else {
            echo "error";
        }
#endregion
        break;
    default:
        // Acción por defecto o error
        break;
}