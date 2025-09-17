<?php
include("conexion.php");
$conn = conectate();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['icono'] as $id => $icono) {
        $sql = "UPDATE reporteweb SET icono = ? WHERE id = ?";
        sqlsrv_query($conn, $sql, [$icono, $id]);
    }
    echo "<div class='alert alert-success text-center'>Íconos actualizados correctamente ✅</div>";
}

// Obtener todos los reportes
$sql = "SELECT id, nombre_reporte, icono FROM reporteweb ORDER BY nombre_reporte";
$stmt = sqlsrv_query($conn, $sql);
$reportes = [];
while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $reportes[] = $r;
}

// Lista de íconos de Bootstrap recomendados
$iconosDisponibles = [
    "bar-chart-line-fill",
    "briefcase-fill",
    "piggy-bank-fill",
    "currency-dollar",
    "boxes",
    "clipboard-data",
    "file-earmark-bar-graph",
    "database-fill",
    "graph-up-arrow",
    "people-fill"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Íconos de Reportes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h3 class="mb-4 text-center">🛠️ Editor de Íconos de Reportes</h3>
  <form method="POST">
    <table class="table table-bordered table-hover bg-white shadow-sm">
      <thead class="thead-dark">
        <tr>
          <th>#</th>
          <th>Reporte</th>
          <th>Ícono Actual</th>
          <th>Seleccionar Nuevo Ícono</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reportes as $r): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= htmlspecialchars($r['nombre_reporte']) ?></td>
          <td><i class="bi bi-<?= htmlspecialchars($r['icono']) ?>" style="font-size: 1.5rem;"></i></td>
          <td>
            <select name="icono[<?= $r['id'] ?>]" class="form-control">
              <?php foreach ($iconosDisponibles as $icono): ?>
                <option value="<?= $icono ?>" <?= $icono === $r['icono'] ? 'selected' : '' ?>>
                  <?= $icono ?>
                </option>
              <?php endforeach ?>
            </select>
          </td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
    <div class="text-center">
      <button type="submit" class="btn btn-success">Guardar Cambios</button>
    </div>
  </form>
</div>
</body>
</html>