<?php
class Marca {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function obtenerTodos() {
        $stmt = $this->db->query("SELECT id, nombre FROM marcas ORDER BY nombre ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTodasConProductos() {
        $sql = "SELECT m.id, m.nombre, COUNT(p.id) as productos_count 
                FROM marcas m 
                LEFT JOIN productos p ON m.id = p.id_marca 
                GROUP BY m.id, m.nombre 
                ORDER BY m.nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT id, nombre FROM marcas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($nombre) {
        // Verificar si ya existe una marca con ese nombre
        $stmt = $this->db->prepare("SELECT id FROM marcas WHERE nombre = ?");
        $stmt->execute([$nombre]);
        if ($stmt->fetch()) {
            return false; // Ya existe una marca con ese nombre
        }
        
        $stmt = $this->db->prepare("INSERT INTO marcas (nombre) VALUES (?)");
        return $stmt->execute([$nombre]);
    }

    public function actualizar($id, $nombre) {
        // Verificar si ya existe otra marca con ese nombre
        $stmt = $this->db->prepare("SELECT id FROM marcas WHERE nombre = ? AND id != ?");
        $stmt->execute([$nombre, $id]);
        if ($stmt->fetch()) {
            return false; // Ya existe otra marca con ese nombre
        }
        
        $stmt = $this->db->prepare("UPDATE marcas SET nombre = ? WHERE id = ?");
        return $stmt->execute([$nombre, $id]);
    }

    public function eliminar($id) {
        // Verificar si tiene productos asociados
        $productos_count = $this->contarProductos($id);
        if ($productos_count > 0) {
            return false; // No se puede eliminar porque tiene productos
        }
        
        $stmt = $this->db->prepare("DELETE FROM marcas WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function contarProductos($id_marca) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM productos WHERE id_marca = ?");
        $stmt->execute([$id_marca]);
        return $stmt->fetchColumn();
    }

    public function buscarPorNombre($nombre) {
        $stmt = $this->db->prepare("SELECT id, nombre FROM marcas WHERE nombre LIKE ? ORDER BY nombre");
        $stmt->execute(['%' . $nombre . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
