<?php
// app/Views/cuentas/form.php

$editing = isset($cuenta);

// Ruta base correcta
$baseUrl = "/hospital_prueba/public/?route=cuentas";

$actionUrl = $editing
    ? $baseUrl . "&action=edit&id=" . $cuenta['cuenta_id']
    : $baseUrl . "&action=create";
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= $editing ? 'Editar Cuenta' : 'Crear Cuenta' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
<div class="container">

  <h1><?= $editing ? 'Editar Cuenta' : 'Crear Cuenta' ?></h1>

  <form method="post" action="<?= $actionUrl ?>">

    <!-- Eliminado: cuenta_id (AUTOINCREMENTAL EN BD) -->

    <div class="mb-3">
      <label>Plan ID</label>
      <input name="plan_id" class="form-control"
             value="<?= $editing ? htmlspecialchars($cuenta['plan_id']) : '' ?>"
             required>
    </div>

    <div class="mb-3">
      <label>Ingreso ID</label>
      <input name="ingreso_id" class="form-control"
             value="<?= $editing ? htmlspecialchars($cuenta['ingreso_id']) : '' ?>"
             required>
    </div>

    <div class="mb-3">
      <label>Fecha registro</label>
      <input type="date" name="fecha_registro" class="form-control"
             value="<?= $editing ? $cuenta['fecha_registro'] : date('Y-m-d') ?>"
             required>
    </div>

    <button class="btn btn-primary">
        <?= $editing ? 'Actualizar' : 'Crear' ?>
    </button>

    <!-- Botón cancelar con ruta correcta -->
    <a class="btn btn-secondary"
       href="/hospital_prueba/public/?route=cuentas">
       Cancelar
    </a>

  </form>

</div>
</body>
</html>
