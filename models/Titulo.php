<?php
require_once __DIR__ . '/../config/Conexion.php';

class Titulo {
    private PDO $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public function listar(): array {
        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(string $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM titulos WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    public function obtenerPublicadores(): array {
        $stmt = $this->db->query("SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub ASC");
        return $stmt->fetchAll();
    }

    public function crear(array $datos): bool {
        $sql = "INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)";
        $stmt = $this->db->prepare($sql);

        $fecha = !empty($datos['fecha_pub']) ? $datos['fecha_pub'] . ' 12:00:00' : date('Y-m-d H:i:s');

        return $stmt->execute([
            ':id_titulo'    => strtoupper(trim($datos['id_titulo'])),
            ':titulo'       => trim($datos['titulo']),
            ':tipo'         => trim($datos['tipo']),
            ':id_pub'       => trim($datos['id_pub']),
            ':precio'       => ($datos['precio'] === '' || $datos['precio'] === null) ? null : (float) $datos['precio'],
            ':avance'       => ($datos['avance'] === '' || $datos['avance'] === null) ? null : (float) $datos['avance'],
            ':total_ventas' => ($datos['total_ventas'] === '' || $datos['total_ventas'] === null) ? null : (int) $datos['total_ventas'],
            ':notas'        => trim($datos['notas'] ?? ''),
            ':fecha_pub'    => $fecha,
            ':contrato'     => isset($datos['contrato']) && $datos['contrato'] === '1' ? '1' : '0',
        ]);
    }

    public function actualizar(string $id, array $datos): bool {
        $sql = "UPDATE titulos
                SET titulo       = :titulo,
                    tipo         = :tipo,
                    id_pub       = :id_pub,
                    precio       = :precio,
                    avance       = :avance,
                    total_ventas = :total_ventas,
                    notas        = :notas,
                    fecha_pub    = :fecha_pub,
                    contrato     = :contrato
                WHERE id_titulo  = :id_titulo";
        $stmt = $this->db->prepare($sql);

        $fecha = !empty($datos['fecha_pub']) ? $datos['fecha_pub'] . ' 12:00:00' : date('Y-m-d H:i:s');

        return $stmt->execute([
            ':titulo'       => trim($datos['titulo']),
            ':tipo'         => trim($datos['tipo']),
            ':id_pub'       => trim($datos['id_pub']),
            ':precio'       => ($datos['precio'] === '' || $datos['precio'] === null) ? null : (float) $datos['precio'],
            ':avance'       => ($datos['avance'] === '' || $datos['avance'] === null) ? null : (float) $datos['avance'],
            ':total_ventas' => ($datos['total_ventas'] === '' || $datos['total_ventas'] === null) ? null : (int) $datos['total_ventas'],
            ':notas'        => trim($datos['notas'] ?? ''),
            ':fecha_pub'    => $fecha,
            ':contrato'     => isset($datos['contrato']) && $datos['contrato'] === '1' ? '1' : '0',
            ':id_titulo'    => $id,
        ]);
    }

    public function eliminar(string $id): bool {
        $stmt = $this->db->prepare("DELETE FROM titulos WHERE id_titulo = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function contar(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM titulos")->fetchColumn();
    }

    public function sumarVentas(): int {
        return (int) $this->db->query("SELECT COALESCE(SUM(total_ventas), 0) FROM titulos")->fetchColumn();
    }

    public function contarPublicadores(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM publicadores")->fetchColumn();
    }
}