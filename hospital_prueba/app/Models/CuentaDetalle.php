<?php
// app/Models/CuentaDetalle.php
declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

class CuentaDetalle extends BaseModel {
    protected string $table = 'cuentas_detalle';

    public function allByCuenta(int $cuentaId): array {
        $sql = "SELECT * FROM cuentas_detalle WHERE cuenta_id = :cuenta_id ORDER BY fecha_cargo DESC";
        return $this->fetchAll($sql, ['cuenta_id' => $cuentaId]);
    }

    public function find(int $id): ?array {
        $sql = "SELECT * FROM cuentas_detalle WHERE cuentas_detalle_id = :id LIMIT 1";
        return $this->fetch($sql, ['id' => $id]);
    }

    public function create(array $data): string {
        $sql = "INSERT INTO cuentas_detalle (cuentas_detalle_id, cuenta_id, cargo, valor, cantidad, fecha_cargo, fecha_registro)
                VALUES (:cuentas_detalle_id, :cuenta_id, :cargo, :valor, :cantidad, :fecha_cargo, :fecha_registro)";
        $this->execute($sql, $data);
        return $this->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE cuentas_detalle SET cargo = :cargo, valor = :valor, cantidad = :cantidad, fecha_cargo = :fecha_cargo, fecha_registro = :fecha_registro
                WHERE cuentas_detalle_id = :id";
        $data['id'] = $id;
        return $this->execute($sql, $data);
    }

    public function delete(int $id): bool {
        $sql = "DELETE FROM cuentas_detalle WHERE cuentas_detalle_id = :id";
        return $this->execute($sql, ['id' => $id]);
    }
}
