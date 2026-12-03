<?php
require_once __DIR__ . '/../config/Conexion.php';

class Tienda {
    private PDO $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public function listar(): array {
        $stmt = $this->db->query("SELECT * FROM tiendas ORDER BY nombre_tienda ASC");
        return $stmt->fetchAll();
    }

    public function obtenerPorId(string $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    public function crear(array $datos): bool {
        $sql = "INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tienda'     => strtoupper(trim($datos['id_tienda'])),
            ':nombre_tienda' => trim($datos['nombre_tienda']),
            ':direcc_tienda' => trim($datos['direcc_tienda']),
            ':ciudad'        => trim($datos['ciudad']),
            ':estado'        => strtoupper(trim($datos['estado'])),
            ':pais'          => strtoupper(trim($datos['pais'])),
            ':cod_postal'    => trim($datos['cod_postal']),
            ':terminos'      => trim($datos['terminos']),
        ]);
    }

    public function actualizar(string $id, array $datos): bool {
        $sql = "UPDATE tiendas
                SET nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad        = :ciudad,
                    estado        = :estado,
                    pais          = :pais,
                    cod_postal    = :cod_postal,
                    terminos      = :terminos
                WHERE id_tienda   = :id_tienda";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre_tienda' => trim($datos['nombre_tienda']),
            ':direcc_tienda' => trim($datos['direcc_tienda']),
            ':ciudad'        => trim($datos['ciudad']),
            ':estado'        => strtoupper(trim($datos['estado'])),
            ':pais'          => strtoupper(trim($datos['pais'])),
            ':cod_postal'    => trim($datos['cod_postal']),
            ':terminos'      => trim($datos['terminos']),
            ':id_tienda'     => $id,
        ]);
    }

    public function eliminar(string $id): bool {
        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id_tienda = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function contar(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM tiendas")->fetchColumn();
    }
}