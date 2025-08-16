<?php

class Cliente {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function obtenerTodos() {
        $stmt = $this->db->query("SELECT * FROM clientes ORDER BY apellido ASC, nombre ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM clientes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function obtenerTotalClientes() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM clientes");
        return $stmt->fetchColumn();
    }
    
    public function crear($rut, $nombre, $apellido, $email, $telefono, $direccion = '') {
        // Verificar si ya existe un cliente con ese RUT
        $stmt = $this->db->prepare("SELECT id FROM clientes WHERE rut = ?");
        $stmt->execute([$rut]);
        if ($stmt->fetch()) {
            return false; // Ya existe un cliente con ese RUT
        }
        
        $stmt = $this->db->prepare("INSERT INTO clientes (rut, nombre, apellido, email, telefono, direccion) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$rut, $nombre, $apellido, $email, $telefono, $direccion]);
    }
    
    public function actualizar($id, $rut, $nombre, $apellido, $email, $telefono, $direccion = '') {
        // Verificar si ya existe otro cliente con ese RUT
        $stmt = $this->db->prepare("SELECT id FROM clientes WHERE rut = ? AND id != ?");
        $stmt->execute([$rut, $id]);
        if ($stmt->fetch()) {
            return false; // Ya existe otro cliente con ese RUT
        }
        
        $stmt = $this->db->prepare("UPDATE clientes SET rut = ?, nombre = ?, apellido = ?, email = ?, telefono = ?, direccion = ? WHERE id = ?");
        return $stmt->execute([$rut, $nombre, $apellido, $email, $telefono, $direccion, $id]);
    }
    
    public function eliminar($id) {
        // Verificar si el cliente está en ventas
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM ventas WHERE id_cliente = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            return false; // No se puede eliminar porque está en ventas
        }
        
        $stmt = $this->db->prepare("DELETE FROM clientes WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function obtenerPorRut($rut) {
        $stmt = $this->db->prepare("SELECT * FROM clientes WHERE rut = ?");
        $stmt->execute([$rut]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPorNombre($nombre) {
        $stmt = $this->db->prepare("SELECT * FROM clientes WHERE nombre LIKE ? OR apellido LIKE ? ORDER BY apellido ASC, nombre ASC");
        $stmt->execute(['%' . $nombre . '%', '%' . $nombre . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function obtenerClientesActivos() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM clientes WHERE activo = 1 OR activo IS NULL");
        return $stmt->fetchColumn();
    }
}