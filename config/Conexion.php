<?php

class Conexion {
    private static string $host = "mysql-elian-maker.alwaysdata.net";
    private static string $db   = "elian-maker_dblibreria";
    private static string $user = "elian-maker";
    private static string $pass = "H#N37Gi4S@Shik8";
    private static string $charset = "utf8mb4";

    public static function conectar(): PDO {
        $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$db . ";charset=" . self::$charset;
        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            return new PDO($dsn, self::$user, self::$pass, $opciones);
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }
}