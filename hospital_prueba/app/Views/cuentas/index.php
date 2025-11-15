<?php
// app/Views/cuentas/index.php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cuentas - Lista</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h1>Cuentas</h1>

  <!-- BOTÓN CREAR -->
  <a class="btn btn-primary mb-3" href="/hospital_prueba/public/?route=cuentas&action=create">
      Crear Cuenta
  </a>

  <table class="table table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Plan</th>
        <th>Ingreso</th>
        <th>Fecha registro</th>
        <th>Acciones</th>
      </tr>
    </thead>

    <tbody>
    <?php foreach ($cuentas as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['cuenta_id']) ?></td>
        <td><?= htmlspecialchars($c['nombre_plan'] ?? '') ?></td>
        <td><?= htmlspecialchars($c['ingreso_id'] ?? '') ?></td>
        <td><?= htmlspecialchars($c['fecha_registro']) ?></td>

        <td>

          <!-- VER -->
          <a class="btn btn-sm btn-info"
             href="/hospital_prueba/public/?route=cuentas&action=show&id=<?= $c['cuenta_id'] ?>">
             Ver
          </a>

          <!-- EDITAR -->
          <a class="btn btn-sm btn-warning"
             href="/hospital_prueba/public/?route=cuentas&action=edit&id=<?= $c['cuenta_id'] ?>">
             Editar
          </a>

          <!-- BORRAR -->
          <a class="btn btn-sm btn-danger"
             href="/hospital_prueba/public/?route=cuentas&action=delete&id=<?= $c['cuenta_id'] ?>"
             onclick="return confirm('¿Eliminar cuenta <?= $c['cuenta_id'] ?>?')">
             Borrar
          </a>

        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>

  </table>
</div>
</body>
</html>
