<?php
include("conexion.php");
$conn = conectate();
$nivel_usuario = 1; // nivel del usuario

// Consulta dinámica
$sql = "SELECT id, nombre_reporte, ruta_reporte, categoria, icono 
        FROM reporteweb 
        WHERE status = 1 AND nivel <= ? 
        ORDER BY categoria, nombre_reporte";

$stmt = sqlsrv_query($conn, $sql, [$nivel_usuario]);
if (!$stmt) {
    die(print_r(sqlsrv_errors(), true));
}

// Agrupar por categoría
$agrupados = [];
while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $categoria = $r['categoria'] ?? 'Sin Categoría';
    $agrupados[$categoria][] = $r;
}

// Función para íconos por categoría o carpeta
function obtenerIcono($ruta) {
    if (preg_match("#/Reports/report/([^/]+)/#i", $ruta, $match)) {
        $carpeta = strtolower($match[1]);
    } else {
        $carpeta = 'default';
    }

    $iconos = [
        'admin'     => 'briefcase-fill',
        'ventas'    => 'bar-chart-line-fill',
        'finanzas'  => 'currency-dollar',
        'inventario'=> 'boxes',
        'tesoreria' => 'piggy-bank-fill'
    ];

    return $iconos[$carpeta] ?? 'file-earmark-bar-graph';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Portal de Reportes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .reporte-card i.bi {
      font-size: 2.5rem;
      color: #5a5a5a;
    }
    .card-title {
      font-size: 1rem;
      margin-top: 10px;
    }
    .reporte-card {
      padding: 1rem;
      text-align: center;
      border-radius: 12px;
      transition: all 0.2s ease-in-out;
    }
    .reporte-card:hover {
      transform: scale(1.03);
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }
  </style>
</head>
<body class="bg-light">



<div class="container mt-4">
  <div class="row mb-3">
    <div class="col-md-6">
      <input type="text" id="buscador" class="form-control" placeholder="🔍 Buscar reporte por nombre...">
    </div>
    <div class="col-md-6">
      <select id="filtroCategoria" class="form-control">
        <option value="">📁 Todas las categorías</option>
        <?php foreach (array_keys($agrupados) as $cat): ?>
          <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
        <?php endforeach ?>
      </select>
    </div>
  </div>

  <div class="accordion" id="accordionReportes">
    <?php foreach ($agrupados as $categoria => $lista): ?>
      <?php $uid = md5($categoria); ?>
      <div class="card">
        <div class="card-header" id="heading<?= $uid ?>">
          <h5 class="mb-0">
            <button class="btn btn-link" type="button"
              data-toggle="collapse" data-target="#collapse<?= $uid ?>"
              aria-expanded="true" aria-controls="collapse<?= $uid ?>">
              📁 <?= htmlspecialchars($categoria) ?>
            </button>
          </h5>
        </div>

        <div id="collapse<?= $uid ?>" class="collapse show" data-parent="#accordionReportes">
          <div class="card-body">
            <div class="row">
              <?php foreach ($lista as $reporte): ?>
                <?php $icono = obtenerIcono($reporte['ruta_reporte']); ?>
                <div class="col-md-3 col-sm-6 mb-4 reporte-card-container"
                     data-nombre="<?= strtolower($reporte['nombre_reporte']) ?>"
                     data-categoria="<?= $reporte['categoria'] ?>">
                  <div class="card h-100 reporte-card shadow-sm">
                  
                  
					<?php $icono = $reporte['icono'] ?: 'file-earmark-bar-graph'; ?>
                    <i class="bi bi-<?= htmlspecialchars($icono) ?>"></i>

                  
                  
                    <h5 class="card-title"><?= htmlspecialchars($reporte['nombre_reporte']) ?></h5>
                    <a href="<?= $reporte['ruta_reporte'] ?>"
                       target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                      Ver Reporte
                    </a>
                  </div>
                </div>
              <?php endforeach ?>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach ?>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$('#buscador, #filtroCategoria').on('input change', function() {
  const texto = $('#buscador').val().toLowerCase();
  const categoria = $('#filtroCategoria').val();
  $('.reporte-card-container').each(function() {
    const nombre = $(this).data('nombre');
    const cat = $(this).data('categoria');
    const visible = nombre.includes(texto) && (!categoria || cat === categoria);
    $(this).toggle(visible);
  });
});
</script>
</body>
</html>