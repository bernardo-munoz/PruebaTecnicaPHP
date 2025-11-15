<?php
// app/Models/Cuenta.php
declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

class Cuenta extends BaseModel {

    protected string $table = 'cuentas';

    public function all(): array {
        $sql = "SELECT c.*, p.nombre_plan, i.paciente_id, i.fecha_ingreso
                FROM cuentas c
                LEFT JOIN planes p ON c.plan_id = p.plan_id
                LEFT JOIN ingresos i ON c.ingreso_id = i.ingreso_id
                ORDER BY c.fecha_registro DESC";
        return $this->fetchAll($sql);
    }

    public function find(int $id): ?array {
        return $this->fetch("SELECT * FROM cuentas WHERE cuenta_id = :id", [
            'id' => $id
        ]);
    }

    public function create(array $data): string {
        $sql = "INSERT INTO cuentas (cuenta_id, plan_id, ingreso_id, fecha_registro)
                VALUES (:cuenta_id, :plan_id, :ingreso_id, :fecha_registro)";
        $this->execute($sql, $data);
        return $this->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $data['cuenta_id'] = $id;
        $sql = "UPDATE cuentas 
                SET plan_id = :plan_id, ingreso_id = :ingreso_id, fecha_registro = :fecha_registro
                WHERE cuenta_id = :cuenta_id";
        return $this->execute($sql, $data);
    }

    public function delete(int $id): bool {
        return $this->execute("DELETE FROM cuentas WHERE cuenta_id = :id", [
            'id' => $id
        ]);
    }
}
