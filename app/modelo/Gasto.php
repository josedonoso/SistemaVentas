<?php

class Gasto
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function crear($datos)
    {
        $stmt = $this->db->prepare("INSERT INTO gastos (descripcion, monto, fecha, categoria, metodo_pago) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $datos['descripcion'],
            $datos['monto'],
            $datos['fecha'] ?? date('Y-m-d H:i:s'),
            $datos['categoria'] ?? null,
            $datos['metodo_pago'] ?? 'efectivo'
        ]);
    }

    public function obtenerPorFecha($fecha)
    {
        $stmt = $this->db->prepare("SELECT * FROM gastos WHERE DATE(fecha) = ? ORDER BY fecha DESC");
        $stmt->execute([$fecha]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTotalesPorFecha($fecha)
    {
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(*) as total_gastos,
                SUM(monto) as total_monto,
                SUM(CASE WHEN metodo_pago = 'efectivo' THEN monto ELSE 0 END) as total_efectivo,
                SUM(CASE WHEN metodo_pago = 'tarjeta' THEN monto ELSE 0 END) as total_tarjeta,
                SUM(CASE WHEN metodo_pago = 'transferencia' THEN monto ELSE 0 END) as total_transferencia
            FROM gastos 
            WHERE DATE(fecha) = ?
        ");
        $stmt->execute([$fecha]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM gastos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($id, $datos)
    {
        $stmt = $this->db->prepare("UPDATE gastos SET descripcion = ?, monto = ?, fecha = ?, categoria = ?, metodo_pago = ? WHERE id = ?");
        return $stmt->execute([
            $datos['descripcion'],
            $datos['monto'],
            $datos['fecha'],
            $datos['categoria'] ?? null,
            $datos['metodo_pago'],
            $id
        ]);
    }

    public function eliminar($id)
    {
        $stmt = $this->db->prepare("DELETE FROM gastos WHERE id = ?");
        return $stmt->execute([$id]);
    }
}