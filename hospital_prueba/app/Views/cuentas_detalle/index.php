<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Detalle de cuenta <?= htmlspecialchars($cuenta['cuenta_id']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
<div class="container">

  <h1>Detalles de la cuenta <?= htmlspecialchars($cuenta['cuenta_id']) ?></h1>

  <a class="btn btn-primary mb-3"
     href="/hospital_prueba/public/?route=cuentas_detalle&action=create&cuenta_id=<?= $cuenta['cuenta_id'] ?>">
     Agregar detalle
  </a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID Detalle</th>
        <th>Cargo</th>
        <th>Valor</th>
        <th>Cantidad</th>
        <th>Fecha cargo</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($detalles as $d): ?>
      <tr>
        <td><?= $d['cuentas_detalle_id'] ?></td>
        <td><?= $d['cargo'] ?></td>
        <td>$<?= number_format($d['valor'], 2) ?></td>
        <td><?= $d['cantidad'] ?></td>
        <td><?= $d['fecha_cargo'] ?></td>

        <td>
          <a class="btn btn-warning btn-sm"
             href="/hospital_prueba/public/?route=cuentas_detalle&action=edit&id=<?= $d['cuentas_detalle_id'] ?>">
             Editar
          </a>

          <a class="btn btn-danger btn-sm"
             onclick="return confirm('¿Eliminar registro?')"
             href="/hospital_prueba/public/?route=cuentas_detalle&action=delete&id=<?= $d['cuentas_detalle_id'] ?>">
             Borrar
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <a href="/hospital_prueba/public/?route=cuentas" class="btn btn-secondary">Volver</a>

</div>
</body>
</html>
