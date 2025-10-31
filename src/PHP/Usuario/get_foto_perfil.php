<?php
/**
 * Script para obtener y mostrar la foto de perfil desde la base de datos
 * Uso: <img src="/PHP/Usuario/get_foto_perfil.php?id=123">
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../Conexion.php";
require_once "consultas-usuario.php";

// Obtener ID del usuario (desde parámetro GET o sesión)
$idUsuario = $_GET['id'] ?? $_SESSION['usuario'] ?? null;

if (!$idUsuario) {
    // Si no hay ID, mostrar imagen por defecto
    header('Content-Type: image/svg+xml');
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 150 150">
        <circle cx="75" cy="75" r="75" fill="#3690CC"/>
        <text x="75" y="90" font-size="60" fill="white" text-anchor="middle" font-family="Arial">?</text>
    </svg>';
    exit;
}

try {
    $usr = new Usuario($pdo);
    $usuario = $usr->buscarPorID($idUsuario);
    
    if ($usuario && !empty($usuario['Foto_perfil'])) {
        // Detectar el tipo MIME de la imagen
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->buffer($usuario['Foto_perfil']);
        
        // Enviar headers apropiados
        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . strlen($usuario['Foto_perfil']));
        header('Cache-Control: max-age=86400'); // Cache por 24 horas
        
        // Enviar la imagen
        echo $usuario['Foto_perfil'];
    } else {
        // Imagen por defecto con las iniciales del usuario
        $nombre = $usuario['NombreUsuario'] ?? 'Usuario';
        $iniciales = strtoupper(substr($nombre, 0, 1));
        
        // Colores aleatorios basados en el ID
        $colores = ['#3690CC', '#9333ea', '#e74c3c', '#2ecc71', '#f39c12', '#1abc9c'];
        $color = $colores[$idUsuario % count($colores)];
        
        header('Content-Type: image/svg+xml');
        echo '<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 150 150">
            <circle cx="75" cy="75" r="75" fill="' . $color . '"/>
            <text x="75" y="95" font-size="60" fill="white" text-anchor="middle" font-family="Arial" font-weight="bold">' . $iniciales . '</text>
        </svg>';
    }
} catch (Exception $e) {
    error_log("❌ Error al obtener foto de perfil: " . $e->getMessage());
    
    // Imagen de error
    header('Content-Type: image/svg+xml');
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 150 150">
        <circle cx="75" cy="75" r="75" fill="#e74c3c"/>
        <text x="75" y="90" font-size="60" fill="white" text-anchor="middle" font-family="Arial">!</text>
    </svg>';
}
