<?php

require_once __DIR__ . '/../Conexion.php';
require_once __DIR__ . '/consultas-Servicios.php';

try {
    $srv = new Servicios($pdo);
    $categorias = $srv->Categorias();
    // Ordenar por nombre (por si el método no garantiza orden)
    usort($categorias, function($a, $b) {
        return strcmp($a['Nombre_Categoria'], $b['Nombre_Categoria']);
    });

    if ($modo === "insert") {
        foreach ($categorias as $row) {
            $id = htmlspecialchars($row['IDcategoria']);
            $nombre = htmlspecialchars($row['Nombre_Categoria']);
            echo "<option value=\"$id\">$nombre</option>";
        }
    } elseif ($modo === "update") {
        foreach ($categorias as $row) {
            $id = htmlspecialchars($row['IDcategoria']);
            $nombre = htmlspecialchars($row['Nombre_Categoria']);
            echo "<label class='categoria'><input type='checkbox' value='{$id}'>$nombre</label>";
        }
    } elseif ($modo === "filtro") {
        // reservado para futuros usos
    }
} catch (PDOException $e) {
    error_log("Error en CategoriasInsert: " . $e->getMessage());
    echo "<option value=''>Error al cargar categorías</option>";
}

?>