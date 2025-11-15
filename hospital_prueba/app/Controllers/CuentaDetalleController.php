<?php
// app/Controllers/CuentaDetalleController.php
declare(strict_types=1);

require_once __DIR__ . '/../Models/CuentaDetalle.php';
require_once __DIR__ . '/../Models/Cuenta.php';

class CuentaDetalleController {

    private CuentaDetalle $model;
    private Cuenta $cuentaModel;

    public function __construct() {
        $this->model = new CuentaDetalle();
        $this->cuentaModel = new Cuenta();
    }

    // LISTA
    public function index(array $get): void {
        $cuentaId = (int)($get['cuenta_id'] ?? 0);
        $detalles = $this->model->allByCuenta($cuentaId);
        $cuenta = $this->cuentaModel->find($cuentaId);

        require __DIR__ . '/../Views/cuentas_detalle/index.php';
    }

    // FORMULARIO NUEVO
    public function create(array $get): void {
        $cuentaId = (int)($get['cuenta_id'] ?? 0);
        require __DIR__ . '/../Views/cuentas_detalle/form.php';
    }

    // GUARDAR NUEVO
    public function store(array $post): void {

        $data = [
            'cuenta_id' => (int)$post['cuenta_id'],
            'cargo' => $post['cargo'],
            'valor' => (float)$post['valor'],
            'cantidad' => (int)$post['cantidad'],
            'fecha_cargo' => $post['fecha_cargo'],
            'fecha_registro' => $post['fecha_registro'] ?? date('Y-m-d'),
        ];

        $this->model->create($data);

        header("Location: /hospital_prueba/public/?route=cuentas_detalle&cuenta_id=" . $data['cuenta_id']);
        exit;
    }

    // FORMULARIO EDITAR
    public function edit(array $get): void {
        $id = (int)($get['id'] ?? 0);
        $detalle = $this->model->find($id);

        require __DIR__ . '/../Views/cuentas_detalle/form.php';
    }

    // ACTUALIZAR
    public function update(array $post): void {

        $id = (int)$post['cuentas_detalle_id'];

        $data = [
            'cargo' => $post['cargo'],
            'valor' => (float)$post['valor'],
            'cantidad' => (int)$post['cantidad'],
            'fecha_cargo' => $post['fecha_cargo'],
            'fecha_registro' => $post['fecha_registro'],
        ];

        // Saber de qué cuenta es
        $detalle = $this->model->find($id);
        $cuentaId = $detalle['cuenta_id'];

        $this->model->update($id, $data);

        header("Location: /hospital_prueba/public/?route=cuentas_detalle&cuenta_id=" . $cuentaId);
        exit;
    }

    // BORRAR
    public function delete(array $get): void {
        $id = (int)$get['id'];

        // Obtener cuenta antes
        $detalle = $this->model->find($id);
        $cuentaId = $detalle['cuenta_id'];

        $this->model->delete($id);

        header("Location: /hospital_prueba/public/?route=cuentas_detalle&cuenta_id=" . $cuentaId);
        exit;
    }
}
