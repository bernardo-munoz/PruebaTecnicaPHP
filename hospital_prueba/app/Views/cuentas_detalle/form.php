<?php
$isEdit = isset($detalle);
$cuentaId = $detalle['cuenta_id'] ?? ($_GET['cuenta_id'] ?? 0);
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= $isEdit ? "Editar Detalle" : "Nuevo Detalle" ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
<div class="container">

  <h1><?= $isEdit ? "Editar detalle" : "Agregar detalle" ?></h1>

  <!-- MUY IMPORTANTE: acción correcta -->
  <form method="POST"
      action="/hospital_prueba/public/?route=cuentas_detalle&action=<?= $isEdit ? 'update' : 'store' ?>">

    <input type="hidden" name="cuenta_id" value="<?= htmlspecialchars($cuentaId) ?>">

    <?php if ($isEdit): ?>
      <input type="hidden" name="cuentas_detalle_id" value="<?= $detalle['cuentas_detalle_id'] ?>">
    <?php endif; ?>

    <div class="mb-3">
      <label class="form-label">Cargo</label>
      <input type="number" name="cargo" class="form-control"
             value="<?= $detalle['cargo'] ?? '' ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Valor</label>
      <input type="number" step="0.01" name="valor" class="form-control"
             value="<?= $detalle['valor'] ?? '' ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Cantidad</label>
      <input type="number" name="cantidad" class="form-control"
             value="<?= $detalle['cantidad'] ?? 1 ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Fecha cargo</label>
      <input type="date" name="fecha_cargo" class="form-control"
             value="<?= $detalle['fecha_cargo'] ?? date('Y-m-d') ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Fecha registro</label>
      <input type="date" name="fecha_registro" class="form-control"
             value="<?= $detalle['fecha_registro'] ?? date('Y-m-d') ?>" required>
    </div>

    <button class="btn btn-success"><?= $isEdit ? "Actualizar" : "Guardar" ?></button>

    <!-- RUTA DE CANCELAR CORRECTA -->
    <a href="/hospital_prueba/public/?route=cuentas_detalle&cuenta_id=<?= $cuentaId ?>" 
       class="btn btn-secondary">Cancelar</a>
  </form>

</div>
</body>
</html>
