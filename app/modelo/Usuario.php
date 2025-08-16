<?php
class Usuario {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function verificarCredenciales($usuario, $clave) {
        $sql = "SELECT * FROM usuarios WHERE nombre_usuario = :usuario AND clave = SHA2(:clave, 256) LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':usuario' => $usuario,
            ':clave' => $clave,
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

      
    public function obtenerTodos() {
        $sql = "SELECT id, 
                nombre, 
                apellido,
                email, 
                nombre_usuario,
                id_cargo 
                FROM usuarios 
                ORDER BY nombre, apellido";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT id, nombre, apellido, nombre_usuario, email, id_cargo 
                FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($datos) {
        try {
            // Validar datos requeridos
            if (empty($datos['nombre']) || empty($datos['apellido']) || 
                empty($datos['nombre_usuario']) || empty($datos['clave'])) {
                return ['success' => false, 'message' => 'Todos los campos requeridos deben estar completos'];
            }

            // Verificar si el usuario ya existe
            $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE nombre_usuario = :nombre_usuario");
            $stmt->execute([':nombre_usuario' => $datos['nombre_usuario']]);
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'El nombre de usuario ya está en uso'];
            }

            $sql = "INSERT INTO usuarios (nombre, apellido, email, nombre_usuario, clave, id_cargo) 
                    VALUES (:nombre, :apellido, :email, :nombre_usuario, SHA2(:clave, 256), :id_cargo)";
            
            $stmt = $this->db->prepare($sql);
            $resultado = $stmt->execute([
                ':nombre' => $datos['nombre'],
                ':apellido' => $datos['apellido'],
                ':email' => $datos['email'],
                ':nombre_usuario' => $datos['nombre_usuario'],
                ':clave' => $datos['clave'],
                ':id_cargo' => $datos['id_cargo'] ?? 1
            ]);

            if ($resultado) {
                return ['success' => true, 'message' => 'Usuario creado exitosamente'];
            }
            return ['success' => false, 'message' => 'Error al crear el usuario'];

        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error en la base de datos: ' . $e->getMessage()];
        }
    }

    public function actualizar($datos) {
        try {
            if (empty($datos['id']) || empty($datos['nombre']) || 
                empty($datos['apellido']) || empty($datos['nombre_usuario'])) {
                return ['success' => false, 'message' => 'Datos incompletos'];
            }

            // Verificar si el usuario existe (excepto para el mismo ID)
            $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE nombre_usuario = :nombre_usuario AND id != :id");
            $stmt->execute([
                ':nombre_usuario' => $datos['nombre_usuario'],
                ':id' => $datos['id']
            ]);
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'El nombre de usuario ya está en uso'];
            }

            // Construir la consulta SQL base
            $sql = "UPDATE usuarios SET 
                    nombre = :nombre,
                    apellido = :apellido,
                    nombre_usuario = :nombre_usuario,
                    email = :email,
                    id_cargo = :id_cargo";

            // Si se proporciona una nueva contraseña, incluirla en la actualización
            if (!empty($datos['clave'])) {
                $sql .= ", clave = SHA2(:clave, 256)";
            }
            
            $sql .= " WHERE id = :id";

            $stmt = $this->db->prepare($sql);
            
            $params = [
                ':id' => $datos['id'],
                ':nombre' => $datos['nombre'],
                ':apellido' => $datos['apellido'],
                ':nombre_usuario' => $datos['nombre_usuario'],
                ':email' => $datos['email'],
                ':id_cargo' => $datos['id_cargo'] ?? 1
            ];

            if (!empty($datos['clave'])) {
                $params[':clave'] = $datos['clave'];
            }

            $resultado = $stmt->execute($params);

            if ($resultado) {
                return ['success' => true, 'message' => 'Usuario actualizado exitosamente'];
            }
            return ['success' => false, 'message' => 'Error al actualizar el usuario'];

        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error en la base de datos: ' . $e->getMessage()];
        }
    }

    public function eliminar($id) {
        try {
            $sql = "DELETE FROM usuarios WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $resultado = $stmt->execute([':id' => $id]);

            if ($resultado) {
                return ['success' => true, 'message' => 'Usuario eliminado exitosamente'];
            }
            return ['success' => false, 'message' => 'Error al eliminar el usuario'];

        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error en la base de datos: ' . $e->getMessage()];
        }
    }
}
