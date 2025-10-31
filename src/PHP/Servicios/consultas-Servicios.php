<?php
require_once __DIR__.'/../Conexion.php';
if (session_status() === PHP_SESSION_NONE) {
    
    session_start();
}



class Servicios {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    public function buscarPorIDusr() {
        $stmt = $this->pdo->prepare("SELECT IDservicio, Nombre_Servicio, Ubicacion, Precio, Descripcion FROM Servicio where IDusuario = ?");
        $stmt->execute([$_SESSION['usuario']]);
        return $stmt->fetch(PDO::FETCH_ASSOC); // devuelve fila o false
    }

    public function Buscar() {
        $stmt = $this->pdo->query("SELECT IDservicio, Nombre_Servicio, Ubicacion, Precio, Descripcion, IDcategoria, IDusuario FROM Servicio");
        return $stmt; // devuelve fila o false
    }

    public function buscarFiltro($categoria = null, $ubicacion = null, $min = 0, $max = 999999) {
        $sql = "SELECT * FROM servicio WHERE 1=1";
        $params = [];
        
        if ($categoria && $categoria !== "todos") {
            $sql .= " AND IDcategoria = ?";
            $params[] = $categoria;
        }
        if ($ubicacion && $ubicacion !== "todos") {
            $sql .= " AND Ubicacion = :ubi";
            $params[":ubi"] = $ubicacion;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }



    public function buscarPorID($ID) {
        $stmt = $this->pdo->prepare("SELECT IDservicio, Nombre_Servicio, Ubicacion, Precio, Descripcion, IDcategoria, IDusuario FROM Servicio where IDservicio = ?");
        $stmt->execute([$ID]);
        return $stmt->fetch(PDO::FETCH_ASSOC); // devuelve fila o false
    }    public function BuscarCategoria($IDcategoria) {
        $stmt = $this->pdo->prepare("SELECT IDcategoria, Nombre_Categoria, Fecha_Categoria FROM Categoria where IDcategoria = ?");
        $stmt->execute([$IDcategoria]);
        return $stmt->fetch(PDO::FETCH_ASSOC); // devuelve fila o false
    }

    public function Categorias() {
    $stmt = $this->pdo->prepare("SELECT IDcategoria, Nombre_Categoria, Fecha_Categoria FROM Categoria");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC); // devuelve todas las filas
}


    public function actualizarServicio($id, $nombre, $descripcion, $categoria, $ubicacion, $precio) {
        $stmt = $this->pdo->prepare("UPDATE servicio SET Nombre_Servicio = ?, Descripcion = ?, IDcategoria = ?, Ubicacion = ?, Precio = ? WHERE IDservicio = ? AND IDusuario = ?");
        return $stmt->execute([$nombre, $descripcion, $categoria, $ubicacion, $precio, $id,$_SESSION['usuario']]);
    }
   
public function CatRepetida( $Nombre, $id) {
    $stmt = $this->pdo->prepare("SELECT IDcategoria FROM Categoria WHERE LOWER(Nombre_Categoria) = LOWER(?) AND IDcategoria != ?");
    $stmt->execute([$Nombre, $id]);
    return $stmt;

}

public function Notificacion($IDusuario) {
    $stmt = $this->pdo->prepare("SELECT ID,IDcliente,IDvendedor,Tipo,Mensaje,Leido,Fecha FROM Notificaciones WHERE IDvendedor = ?");
    $stmt->execute([$IDusuario]);
    return $stmt;
}

public function obtenerImagenesServicio($IDservicio) {
    $stmt = $this->pdo->prepare("SELECT IDimagen, Ruta_imagen FROM Imagenes_servicio WHERE IDservicio = ?");
    $stmt->execute([$IDservicio]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function obtenerPrimeraImagenServicio($IDservicio) {
    $stmt = $this->pdo->prepare("SELECT IDimagen FROM Imagenes_servicio WHERE IDservicio = ? LIMIT 1");
    $stmt->execute([$IDservicio]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    // Comentarios del servicio (nombre del emisor, contenido, calificación, fecha)
    public function obtenerComentariosServicio($IDservicio) {
        $sql = "SELECT c.IDcomentario, c.Contenido, c.Calificacion, c.Fecha_comentario, u.NombreUsuario
                FROM Comentario c
                INNER JOIN ComentarioServicio cs ON cs.IDcomentario = c.IDcomentario
                INNER JOIN Usuario u ON u.IDusuario = c.IDemisor
                WHERE cs.IDservicio = ?
                ORDER BY c.IDcomentario DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$IDservicio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Promedio y cantidad de calificaciones de todos los servicios de un usuario (vendedor)
    public function obtenerPromedioCalificacionDeUsuario($IDusuario) {
        $sql = "SELECT AVG(c.Calificacion) AS promedio, COUNT(c.IDcomentario) AS cantidad
                FROM Comentario c
                INNER JOIN ComentarioServicio cs ON cs.IDcomentario = c.IDcomentario
                INNER JOIN Servicio s ON s.IDservicio = cs.IDservicio
                WHERE s.IDusuario = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$IDusuario]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: ['promedio' => null, 'cantidad' => 0];
    }

    // Promedio y cantidad de calificaciones de un servicio específico
    public function obtenerPromedioCalificacionDeServicio($IDservicio) {
        $sql = "SELECT AVG(c.Calificacion) AS promedio, COUNT(c.IDcomentario) AS cantidad
                FROM Comentario c
                INNER JOIN ComentarioServicio cs ON cs.IDcomentario = c.IDcomentario
                WHERE cs.IDservicio = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$IDservicio]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: ['promedio' => null, 'cantidad' => 0];
    }

    // Top vendedores por calificación promedio y cantidad de comentarios
    public function topVendedores($limit = 4) {
        $limit = (int)$limit;
        if ($limit <= 0) { $limit = 4; }
        $sqlTop = "
            SELECT u.IDusuario, u.NombreUsuario,
                   AVG(c.Calificacion) AS promedio,
                   COUNT(c.IDcomentario) AS cantidad,
                   uc.Nombre_Categoria AS CategoriaRef
            FROM Usuario u
            JOIN Servicio s ON s.IDusuario = u.IDusuario
            JOIN ComentarioServicio cs ON cs.IDservicio = s.IDservicio
            JOIN Comentario c ON c.IDcomentario = cs.IDcomentario
            LEFT JOIN (
                SELECT s2.IDusuario, cat.Nombre_Categoria
                FROM Servicio s2
                JOIN Categoria cat ON cat.IDcategoria = s2.IDcategoria
                JOIN (
                    SELECT IDusuario, MIN(IDservicio) AS minServ
                    FROM Servicio
                    GROUP BY IDusuario
                ) ms ON ms.IDusuario = s2.IDusuario AND ms.minServ = s2.IDservicio
            ) uc ON uc.IDusuario = u.IDusuario
            GROUP BY u.IDusuario, u.NombreUsuario, uc.Nombre_Categoria
            HAVING COUNT(c.IDcomentario) > 0
            ORDER BY promedio DESC, cantidad DESC
            LIMIT $limit";
        $stmtTop = $this->pdo->query($sqlTop);
        return $stmtTop->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener blob/base64 de imagen por ID de imagen
    public function obtenerRutaImagenPorId($idImagen) {
        $stmt = $this->pdo->prepare("SELECT Ruta_imagen FROM Imagenes_servicio WHERE IDimagen = ?");
        $stmt->execute([$idImagen]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener blob/base64 de la primera imagen de un servicio
    public function obtenerRutaPrimeraImagenDeServicio($idServicio) {
        $stmt = $this->pdo->prepare("SELECT Ruta_imagen FROM Imagenes_servicio WHERE IDservicio = ? LIMIT 1");
        $stmt->execute([$idServicio]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}

?>
