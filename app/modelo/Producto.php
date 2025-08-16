<?php
class Producto {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function obtenerTodos() {
        $stmt = $this->db->query("SELECT * FROM productos ORDER BY nombre ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTodosConMarcas() {
        $sql = "SELECT p.*, m.nombre as marca_nombre 
                FROM productos p 
                LEFT JOIN marcas m ON p.id_marca = m.id 
                ORDER BY p.nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerTotalProductos() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM productos");
        return $stmt->fetchColumn();
    }

    public function crear($nombre, $descripcion, $precio, $stock, $codigo_barra, $id_marca) {
        // Verificar si ya existe un producto con ese código de barra
        if (!empty($codigo_barra)) {
            $stmt = $this->db->prepare("SELECT id FROM productos WHERE codigo_barra = ?");
            $stmt->execute([$codigo_barra]);
            if ($stmt->fetch()) {
                return false; // Ya existe un producto con ese código
            }
        }
        
        $stmt = $this->db->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, codigo_barra, id_marca) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$nombre, $descripcion, $precio, $stock, $codigo_barra, $id_marca]);
    }

    public function actualizar($id, $nombre, $descripcion, $precio, $stock, $codigo_barra, $id_marca) {
        // Verificar si ya existe otro producto con ese código de barra
        if (!empty($codigo_barra)) {
            $stmt = $this->db->prepare("SELECT id FROM productos WHERE codigo_barra = ? AND id != ?");
            $stmt->execute([$codigo_barra, $id]);
            if ($stmt->fetch()) {
                return false; // Ya existe otro producto con ese código
            }
        }
        
        $stmt = $this->db->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ?, codigo_barra = ?, id_marca = ? WHERE id = ?");
        return $stmt->execute([$nombre, $descripcion, $precio, $stock, $codigo_barra, $id_marca, $id]);
    }

    public function eliminar($id) {
        // Verificar si el producto está en ventas
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM detalles_ventas WHERE id_producto = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            return false; // No se puede eliminar porque está en ventas
        }
        
        $stmt = $this->db->prepare("DELETE FROM productos WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function buscarPorNombre($nombre) {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE nombre LIKE ? ORDER BY nombre");
        $stmt->execute(['%' . $nombre . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorCodigoBarra($codigo_barra) {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE codigo_barra = ?");
        $stmt->execute([$codigo_barra]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function obtenerProductosBajoStock($limite = 10) {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE stock <= ? ORDER BY stock ASC");
        $stmt->execute([$limite]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actualizarStock($id, $cantidad) {
        $stmt = $this->db->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
        return $stmt->execute([$cantidad, $id]);
    }
}