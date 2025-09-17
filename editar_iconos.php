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

// Obtener reportes
$sql = "SELECT id, nombre_reporte, icono FROM reporteweb ORDER BY nombre_reporte";
$stmt = sqlsrv_query($conn, $sql);
$reportes = [];
while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $reportes[] = $r;
}

// Cargar lista de íconos
$iconosDisponibles = [];
$json = file_get_contents('bootstrap-icons.json');
if ($json) {
    $iconosDisponibles = json_decode($json, true);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <title>Editor de Íconos</title>
	<meta http-equiv="Content-type" content="text/html"; charset="UTF-8"/>
	<meta http-equiv="content-type" content="text/html"; charset="ISO-8859-1"/>
	<meta http-equiv="Content-Type" content="text/html;" charset="utf-8"/>
    <link rel='shortcut icon' type='image/x-icon' href="ICO/favicon.ico"/>
	
    <!-- Required meta tags -->
    <meta charset="utf-8">	
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no, user-scalable=no">
    <meta http-equiv="Expires" content="0" />
    <meta http-equiv="Pragma"  content="no-cache" />
    <!-- Bootstrap core CSS -->

    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">




  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <style>
    .select2-results__option i,
    .select2-selection__rendered i {
      margin-right: 8px;
    }
  </style>
</head>
<body class="bg-light">
<div style="background-color: #f8f9fa; padding: 2rem;">
<div class="container my-5">
  <h3 class="text-center mb-4">🎯 Editor de Íconos de Reportes</h3>
  <form method="POST">
    <table class="table table-bordered bg-white shadow-sm">
      <thead class="thead-dark">
        <tr>
          <th>#</th>
          <th>Reporte</th>
          <th>Ícono Actual</th>
          <th>Seleccionar Ícono</th>
          <th>Vista Previa</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reportes as $r): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= htmlspecialchars($r['nombre_reporte']) ?></td>
          <td style="text-align: center;"><i class="bi bi-<?= $r['icono'] ?>" style="font-size: 1.5rem; text-align: center;"></i></td>
          <td>
            <select name="icono[<?= $r['id'] ?>]" class="form-control icon-select" data-id="<?= $r['id'] ?>">
              <?php foreach ($iconosDisponibles as $icono): ?>
              <option value="<?= $icono ?>" <?= $icono === $r['icono'] ? 'selected' : '' ?>>
                <?= $icono ?>
              </option>
              <?php endforeach ?>
            </select>
          </td>
          <td style="text-align: center;"><i id="preview-<?= $r['id'] ?>" class="bi bi-<?= $r['icono'] ?>" style="font-size: 1.5rem; text-align: center;"></i></td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
    <div class="text-center mt-4">
      <button type="submit" class="btn btn-success">Guardar Cambios</button>
    </div>
  </form>
</div>  


<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  function formatIcon(option) {
    if (!option.id) return option.text;
    return $('<span><i class="bi bi-' + option.id + '"></i> ' + option.text + '</span>');
  }

  $(document).ready(function() {
    $('.icon-select').select2({
      width: 'resolve',
      templateResult: formatIcon,
      templateSelection: formatIcon
    });

    $('.icon-select').on('change', function () {
      const id = $(this).data('id');
      const icono = $(this).val();
      $('#preview-' + id).attr('class', 'bi bi-' + icono);
    });
  });
</script>
</body>
</html>
