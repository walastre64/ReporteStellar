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
<title>- REPORTES -</title>
<head>
    <meta charset="UTF-8">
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


<head>
<style>

	
body {
  background-color: #f8f9fa;
}

.container {
  border: 1px solid #333333; /* borde negro fino */
  border-radius: 8px;
  padding: 20px;
  background-color: #ffffff; /* opcional: para hacerlo destacar */
}

.encabezado-reportes {
  background-color: #003366;
  padding: 15px 25px;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  border: 1px solid #002244;
}

.encabezado-reportes h4 {
  color: #f9c300;
  font-weight: bold;
  letter-spacing: 1px;
  text-transform: uppercase;
}

.encabezado-reportes .icono-feed {
  color: #f9c300;
  cursor: pointer;
  transition: transform 0.3s ease;
}

.encabezado-reportes .icono-feed:hover {
  transform: scale(1.2);
}

.logo-empresa {
  width: 36px;
  height: 36px;
  object-fit: contain;
  margin-left: 10px;
}

.icono-feed {
  color: #f9c300;
  transition: transform 0.3s ease;
}

.icono-feed:hover {
  transform: scale(1.2);
}


.card-header {
  background-color: #003366;
  color: #ffffff;
}

.btn-link {
  color: #f9c300;
  font-weight: bold;
}

.reporte-card {
  background-color: #ffffff;
  border: 1px solid #dee2e6;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.reporte-card:hover {
  transform: scale(1.03);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
}

.reporte-card i.bi {
  font-size: 2.5rem;
  color: #003366;
}

.card-title {
  font-size: 1rem;
  margin-top: 10px;
  color: #333333;
}

.btn-outline-primary {
  border-color: #003366;
  color: #003366;
}

.btn-outline-primary:hover {
  background-color: #003366;
  color: #ffffff;
}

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
  
  background-color: #f8f9fa; /* gris claro */
  border: 1px solid #dee2e6;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
 

.reporte-card:hover {
  transform: scale(1.08);
  box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}
	
  </style>
</head>
<body class="bg-light">


<div id="div_titulo" class="encabezado-reportes d-flex justify-content-between align-items-center mb-4">
  <h4 id="titulo_pantalla" class="mb-0">
    <strong>REPORTES</strong>
  </h4>
  <div class="d-flex align-items-center gap-2">
    <span class="icono-feed fas fa-rss-square fa-2x mr-3"></span>
    <img src="ICO/logo.png" alt="Bahiasupermarket" class="logo-empresa">
  </div>
</div>

	 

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