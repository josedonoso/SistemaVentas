<?php

class Venta
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }

    private function formatearRut($rut) {
        // Limpiar el RUT de cualquier formato previo
        $rut = preg_replace('/[^0-9kK]/', '', $rut);
        
        // Obtener el dígito verificador
        $dv = substr($rut, -1);
        // Obtener el cuerpo del RUT
        $numero = substr($rut, 0, -1);
        
        // Formatear el número con puntos
        $numero = number_format($numero, 0, '', '.');
        
        // Retornar el RUT formateado
        return $numero . '-' . $dv;
    }
    public function obtenerTodas()
    {
        $stmt = $this->db->query("SELECT v.*, CONCAT(c.nombre,' ',c.apellido) AS 'cliente', CONCAT(u.nombre, ' ', u.apellido) as empleado 
                                    FROM ventas v 
                                    JOIN clientes c ON v.id_cliente = c.id 
                                    JOIN usuarios u ON v.id_usuario = u.id 
                                    ORDER BY v.fecha DESC;");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorUsuario($id_usuario)
    {
        $stmt = $this->db->prepare("SELECT v.*, CONCAT(c.nombre, ' ', c.apellido) as cliente, CONCAT(u.nombre, ' ', u.apellido) as empleado 
                                    FROM ventas v 
                                    JOIN clientes c ON v.id_cliente = c.id 
                                    JOIN usuarios u ON v.id_usuario = u.id 
                                    WHERE v.id_usuario = ?
                                    ORDER BY v.fecha DESC");
        $stmt->execute([$id_usuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id_venta)
    {
        $stmt = $this->db->prepare("SELECT v.*, concat(c.nombre, ' ',c.apellido) as cliente, c.rut as cliente_rut_raw, 
                                    CONCAT(u.nombre, ' ', u.apellido) as empleado 
                                    FROM ventas v 
                                    JOIN clientes c ON v.id_cliente = c.id 
                                    JOIN usuarios u ON v.id_usuario = u.id  
                                    WHERE v.id = ?");
        $stmt->execute([$id_venta]);
        $venta = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($venta) {
            // Formatear el RUT
            $venta['cliente_rut'] = $this->formatearRut($venta['cliente_rut_raw']);
            unset($venta['cliente_rut_raw']); // Eliminar el RUT sin formato
        }
        
        return $venta;
    }

    public function obtenerDetallesPorVenta($id_venta)
    {
        $stmt = $this->db->prepare("SELECT dv.*, p.nombre as producto, p.codigo_barra
                                    FROM detalles_ventas dv 
                                    JOIN productos p ON dv.id_producto = p.id 
                                    LEFT JOIN marcas m ON p.id_marca = m.id 
                                    WHERE dv.id_venta = ?");
        $stmt->execute([$id_venta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

    public function obtenerEstadisticasMes()
    {
        $stmt = $this->db->query("SELECT 
            COUNT(*) as total_ventas,
            COALESCE(SUM(total), 0) as total_monto,
            COALESCE(AVG(total), 0) as promedio_venta
        FROM ventas 
        WHERE MONTH(fecha) = MONTH(CURRENT_DATE())
        AND YEAR(fecha) = YEAR(CURRENT_DATE())");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerEstadisticasHoy()
    {
        $stmt = $this->db->query("SELECT 
            COUNT(*) as total_ventas,
            COALESCE(SUM(total), 0) as total_monto,
            COALESCE(AVG(total), 0) as promedio_venta
        FROM ventas 
        WHERE DATE(fecha) = CURRENT_DATE()");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerEstadisticasPorUsuario($id_usuario)
    {
        $stmt = $this->db->prepare("SELECT 
            COUNT(*) as total_ventas,
            COALESCE(SUM(total), 0) as total_monto,
            COALESCE(AVG(total), 0) as promedio_venta
        FROM ventas 
        WHERE id_usuario = ?
        AND MONTH(fecha) = MONTH(CURRENT_DATE())
        AND YEAR(fecha) = YEAR(CURRENT_DATE())");
        $stmt->execute([$id_usuario]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerEstadisticasHoyPorUsuario($id_usuario)
    {
        $stmt = $this->db->prepare("SELECT 
            COUNT(*) as total_ventas,
            COALESCE(SUM(total), 0) as total_monto,
            COALESCE(AVG(total), 0) as promedio_venta
        FROM ventas 
        WHERE id_usuario = ?
        AND DATE(fecha) = CURRENT_DATE()");
        $stmt->execute([$id_usuario]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerVentasRecientes($limite = 5)
    {
        $stmt = $this->db->prepare("SELECT v.*, CONCAT(c.nombre, ' ', c.apellido) as cliente, CONCAT(u.nombre, ' ', u.apellido) as empleado 
                                    FROM ventas v 
                                    JOIN clientes c ON v.id_cliente = c.id 
                                    JOIN usuarios u ON v.id_usuario = u.id 
                                    ORDER BY v.fecha DESC 
                                    LIMIT ?");
        $stmt->execute([$limite]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerVentasRecientesxUsuario($id_usuario, $limite = 5)
    {
        $stmt = $this->db->prepare("SELECT v.*, CONCAT(c.nombre, ' ', c.apellido) as cliente, CONCAT(u.nombre, ' ', u.apellido) as empleado 
                                    FROM ventas v 
                                    JOIN clientes c ON v.id_cliente = c.id 
                                    JOIN usuarios u ON v.id_usuario = u.id 
                                    WHERE v.id_usuario = ?
                                    ORDER BY v.fecha DESC 
                                    LIMIT ?");
        $stmt->execute([$id_usuario, $limite]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarVentas($filtros = [])
    {
        $sql = "SELECT v.*, CONCAT(c.nombre, ' ', c.apellido) as cliente, CONCAT(u.nombre, ' ', u.apellido) as empleado 
                FROM ventas v 
                JOIN clientes c ON v.id_cliente = c.id 
                JOIN usuarios u ON v.id_usuario = u.id 
                WHERE 1=1";
        $params = [];

        if (!empty($filtros['cliente'])) {
            $sql .= " AND c.nombre LIKE ?";
            $params[] = '%' . $filtros['cliente'] . '%';
        }

        if (!empty($filtros['fecha_desde'])) {
            $sql .= " AND DATE(v.fecha) >= ?";
            $params[] = $filtros['fecha_desde'];
        }

        if (!empty($filtros['fecha_hasta'])) {
            $sql .= " AND DATE(v.fecha) <= ?";
            $params[] = $filtros['fecha_hasta'];
        }

        $sql .= " ORDER BY v.fecha DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function crear($data)
    {
        // Inserta la venta
        $stmt = $this->db->prepare("INSERT INTO ventas (id_cliente, id_usuario, fecha, total) VALUES (?, ?, NOW(), ?)");
        $stmt->execute([$data['id_cliente'], $data['id_usuario'], $data['total']]);
        $id_venta = $this->db->lastInsertId();

        // Inserta los detalles
        foreach ($data['productos'] as $i => $id_producto) {
            $cantidad = $data['cantidades'][$i];
            $precio = $data['precios'][$i];
            $stmt2 = $this->db->prepare("INSERT INTO detalles_ventas (id_venta, id_producto, cantidad, precio) VALUES (?, ?, ?, ?)");
            $stmt2->execute([$id_venta, $id_producto, $cantidad, $precio]);
        }
    }

    public function crearVentaCompleta($datos)
    {
        try {
            $this->db->beginTransaction();

            // Calcular total
            $total = 0;
            $productos = $datos['productos'];
            $cantidades = $datos['cantidades'];

            // Obtener precios de productos
            $stmt = $this->db->prepare("SELECT id, precio FROM productos WHERE id IN (" . str_repeat('?,', count($productos) - 1) . "?)");
            $stmt->execute($productos);
            $precios_productos = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

            // Calcular total y validar stock
            foreach ($productos as $i => $id_producto) {
                if (!isset($precios_productos[$id_producto])) {
                    throw new Exception("Producto no encontrado");
                }
                
                $precio = $precios_productos[$id_producto];
                $cantidad = (int)$cantidades[$i];
                $total += $precio * $cantidad;

                // Verificar stock
                $stmt = $this->db->prepare("SELECT stock FROM productos WHERE id = ?");
                $stmt->execute([$id_producto]);
                $stock_actual = $stmt->fetchColumn();
                
                if ($stock_actual < $cantidad) {
                    throw new Exception("Stock insuficiente para el producto ID: " . $id_producto);
                }
            }

            // Insertar venta
            $stmt = $this->db->prepare("INSERT INTO ventas (id_cliente, id_usuario, fecha, total, metodo_pago, observaciones) VALUES (?, ?, NOW(), ?, ?, ?)");
            $stmt->execute([
                $datos['id_cliente'],
                $datos['id_usuario'],
                $total,
                $datos['metodo_pago'],
                $datos['observaciones']
            ]);
            
            $id_venta = $this->db->lastInsertId();

            // Insertar detalles y actualizar stock
            foreach ($productos as $i => $id_producto) {
                $cantidad = (int)$cantidades[$i];
                $precio = $precios_productos[$id_producto];
                
                // Insertar detalle
                $stmt = $this->db->prepare("INSERT INTO detalles_ventas (id_venta, id_producto, cantidad, precio) VALUES (?, ?, ?, ?)");
                $stmt->execute([$id_venta, $id_producto, $cantidad, $precio]);
                
                // Actualizar stock
                $stmt = $this->db->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$cantidad, $id_producto]);
            }

            $this->db->commit();
            return $id_venta;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function obtenerTodosConMarca()
    {
        $stmt = $this->db->query("
        SELECT p.*, m.nombre AS marca_nombre
        FROM productos p
        LEFT JOIN marcas m ON p.marca_id = m.id
        ORDER BY p.nombre ASC
    ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


}
