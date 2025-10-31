<?php
/**
 * Script para obtener y mostrar imágenes de servicios desde la base de datos
 * Uso: <img src="/PHP/Servicios/get_imagen_servicio.php?id=123">
 *      donde id es el IDimagen de la tabla Imagenes_servicio
 * 
 * O para obtener la primera imagen de un servicio:
 * <img src="/PHP/Servicios/get_imagen_servicio.php?servicio=456">
 *      donde servicio es el IDservicio
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../Conexion.php";
require_once __DIR__ . "/consultas-Servicios.php";

// Obtener ID de la imagen o del servicio
$idImagen = $_GET['id'] ?? null;
$idServicio = $_GET['servicio'] ?? null;

if (!$idImagen && !$idServicio) {
    // Si no hay parámetros, mostrar imagen placeholder
    header('Content-Type: image/svg+xml');
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="250" height="160" viewBox="0 0 250 160">
        <rect width="250" height="160" fill="#2e3e50"/>
        <text x="125" y="85" font-size="20" fill="#a5b1c2" text-anchor="middle" font-family="Arial">Sin imagen</text>
    </svg>';
    exit;
}

try {
    $srv = new Servicios($pdo);
    if ($idImagen) {
        $resultado = $srv->obtenerRutaImagenPorId($idImagen);
    } else {
        $resultado = $srv->obtenerRutaPrimeraImagenDeServicio($idServicio);
    }
    
    if ($resultado && !empty($resultado['Ruta_imagen'])) {
        // Detectar el tipo MIME de la imagen
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->buffer($resultado['Ruta_imagen']);
        
        // Enviar headers apropiados
        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . strlen($resultado['Ruta_imagen']));
        header('Cache-Control: max-age=86400'); // Cache por 24 horas
        
        // Enviar la imagen
        echo $resultado['Ruta_imagen'];
    } else {
        // Imagen placeholder cuando no existe
        header('Content-Type: image/svg+xml');
        $numero = $idServicio ?? $idImagen ?? rand(1, 100);
        echo '<svg xmlns="http://www.w3.org/2000/svg" width="250" height="160" viewBox="0 0 250 160">
            <defs>
                <linearGradient id="grad' . $numero . '" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#3690CC;stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#9333ea;stop-opacity:1" />
                </linearGradient>
            </defs>
            <rect width="250" height="160" fill="url(#grad' . $numero . ')"/>
            <circle cx="125" cy="65" r="20" fill="white" opacity="0.3"/>
            <path d="M 85 100 L 125 70 L 165 100 L 165 130 L 85 130 Z" fill="white" opacity="0.3"/>
        </svg>';
    }
} catch (Exception $e) {
    error_log("❌ Error al obtener imagen de servicio: " . $e->getMessage());
    
    // Imagen de error
    header('Content-Type: image/svg+xml');
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="250" height="160" viewBox="0 0 250 160">
        <rect width="250" height="160" fill="#e74c3c"/>
        <text x="125" y="85" font-size="40" fill="white" text-anchor="middle" font-family="Arial">!</text>
        <text x="125" y="110" font-size="14" fill="white" text-anchor="middle" font-family="Arial">Error al cargar</text>
    </svg>';
}
