<?php
// app/Models/CuentaDetalle.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/Database.php';

class CuentaDetalle
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /** Obtener todos los detalles de una cuenta */
    public function allByCuenta(int $cuentaId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM cuentas_detalle WHERE cuenta_id = ?");
        $stmt->execute([$cuentaId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Buscar un detalle por ID */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM cuentas_detalle WHERE cuentas_detalle_id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    /** Crear un detalle */
    public function create(array $data): bool
    {
        $sql = "INSERT INTO cuentas_detalle 
                (cuenta_id, cargo, valor, cantidad, fecha_cargo, fecha_registro)
                VALUES (:cuenta_id, :cargo, :valor, :cantidad, :fecha_cargo, :fecha_registro)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':cuenta_id' => $data['cuenta_id'],
            ':cargo'     => $data['cargo'],
            ':valor'     => $data['valor'],
            ':cantidad'  => $data['cantidad'],
            ':fecha_cargo' => $data['fecha_cargo'],
            ':fecha_registro' => $data['fecha_registro']
        ]);
    }

    /** Actualizar un detalle */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE cuentas_detalle SET
                cargo = :cargo,
                valor = :valor,
                cantidad = :cantidad,
                fecha_cargo = :fecha_cargo,
                fecha_registro = :fecha_registro
                WHERE cuentas_detalle_id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':cargo' => $data['cargo'],
            ':valor' => $data['valor'],
            ':cantidad' => $data['cantidad'],
            ':fecha_cargo' => $data['fecha_cargo'],
            ':fecha_registro' => $data['fecha_registro'],
            ':id' => $id
        ]);
    }

    /** Eliminar un detalle */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM cuentas_detalle WHERE cuentas_detalle_id = ?");
        return $stmt->execute([$id]);
    }
}
