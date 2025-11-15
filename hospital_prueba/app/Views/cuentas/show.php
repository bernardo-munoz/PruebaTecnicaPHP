<?php
// app/Views/cuentas/show.php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cuenta <?= htmlspecialchars($cuenta['cuenta_id']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
<div class="container">

  <h1>Cuenta <?= htmlspecialchars($cuenta['cuenta_id']) ?></h1>

  <p><strong>Plan:</strong> <?= htmlspecialchars($cuenta['plan_id']) ?></p>
  <p><strong>Ingreso:</strong> <?= htmlspecialchars($cuenta['ingreso_id']) ?></p>
  <p><strong>Fecha registro:</strong> <?= htmlspecialchars($cuenta['fecha_registro']) ?></p>

  <h3>Detalle</h3>

  <a class="btn btn-sm btn-primary mb-2"
     href="/hospital_prueba/public/?route=cuentas_detalle&action=create&cuenta_id=<?= $cuenta['cuenta_id'] ?>">
      Agregar detalle
  </a>

  <table class="table">
    <thead>
      <tr>
        <th>ID</th><th>Cargo</th><th>Valor</th>
        <th>Cantidad</th><th>Fecha cargo</th><th>Acciones</th>
      </tr>
    </thead>
    <tbody>

      <?php foreach ($detalles as $d): ?>
      <tr>
        <td><?= $d['cuentas_detalle_id'] ?></td>
        <td><?= $d['cargo'] ?></td>
        <td><?= $d['valor'] ?></td>
        <td><?= $d['cantidad'] ?></td>
        <td><?= $d['fecha_cargo'] ?></td>

        <td>
          <a class="btn btn-sm btn-warning"
             href="/hospital_prueba/public/?route=cuentas_detalle&action=edit&id=<?= $d['cuentas_detalle_id'] ?>">
             Editar
          </a>

          <a class="btn btn-sm btn-danger"
             href="/hospital_prueba/public/?route=cuentas_detalle&action=delete&id=<?= $d['cuentas_detalle_id'] ?>"
             onclick="return confirm('Eliminar?')">
             Borrar
          </a>
        </td>
      </tr>
      <?php endforeach; ?>

    </tbody>
  </table>

  <a class="btn btn-secondary"
     href="/hospital_prueba/public/?route=cuentas">
     Volver
  </a>

</div>
</body>
</html>
