<?php
class Conexion {
    private static $pdo = null;

    public static function getConexion() {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=localhost;dbname=ventas;charset=utf8';
            $usuario = 'root';
            $contrasena = 'root';
            try {
                self::$pdo = new PDO($dsn, $usuario, $contrasena);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                self::$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            } catch (PDOException $e) {
                error_log('Error de conexión a la base de datos: ' . $e->getMessage());
                die('Error de conexión a la base de datos. Por favor, contacte al administrador.');
            }
        }
        return self::$pdo;
    }

    public static function cerrarConexion() {
        self::$pdo = null;
    }
}
