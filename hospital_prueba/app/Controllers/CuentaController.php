<?php
// app/Controllers/CuentaController.php
declare(strict_types=1);

require_once __DIR__ . '/../Models/Cuenta.php';
require_once __DIR__ . '/../Models/CuentaDetalle.php';

class CuentaController {

    private Cuenta $model;
    private CuentaDetalle $detalleModel;

    public function __construct() {
        $this->model = new Cuenta();
        $this->detalleModel = new CuentaDetalle();
    }

    public function index(): void {
        $cuentas = $this->model->all();
        require __DIR__ . '/../Views/cuentas/index.php';
    }

    public function show(array $get): void {
        $id = (int)($get['id'] ?? 0);
        $cuenta = $this->model->find($id);
        $detalles = $this->detalleModel->allByCuenta($id);

        require __DIR__ . '/../Views/cuentas/show.php';
    }

    public function create(array $post): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'cuenta_id' => (int)($post['cuenta_id'] ?? 0),
                'plan_id' => (int)($post['plan_id'] ?? 0),
                'ingreso_id' => (int)($post['ingreso_id'] ?? 0),
                'fecha_registro' => $post['fecha_registro'] ?? date('Y-m-d'),
            ];

            $this->model->create($data);

            // REDIRECCIÓN CORRECTA
            header("Location: /hospital_prueba/public/?route=cuentas");
            exit;
        }

        require __DIR__ . '/../Views/cuentas/form.php';
    }

    public function edit(array $get, array $post): void {
        $id = (int)($get['id'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'plan_id' => (int)($post['plan_id'] ?? 0),
                'ingreso_id' => (int)($post['ingreso_id'] ?? 0),
                'fecha_registro' => $post['fecha_registro'] ?? date('Y-m-d'),
            ];

            $this->model->update($id, $data);

            // REDIRECCIÓN CORRECTA
            header("Location: /hospital_prueba/public/?route=cuentas");
            exit;
        }

        $cuenta = $this->model->find($id);
        require __DIR__ . '/../Views/cuentas/form.php';
    }

    public function delete(array $get): void {
        $id = (int)($get['id'] ?? 0);
        $this->model->delete($id);

        // REDIRECCIÓN CORRECTA
        header("Location: /hospital_prueba/public/?route=cuentas");
        exit;
    }
}
