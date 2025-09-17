<?php
// URL del archivo JSON con los íconos de Bootstrap desde GitHub
$url = "https://raw.githubusercontent.com/ianautiyal/bootstrap-icons-json/main/icons.json";
$destino = "bootstrap-icons.json";

// Descargar el contenido desde la URL
$contenido = @file_get_contents($url);

// Validar si la descarga fue exitosa
if ($contenido === false) {
    echo "<p style='color:red;'>❌ Error: No se pudo descargar el archivo desde $url</p>";
    exit;
}

// Guardar localmente el archivo
$resultado = file_put_contents($destino, $contenido);

// Confirmar el resultado
if ($resultado === false) {
    echo "<p style='color:red;'>❌ Error: No se pudo guardar el archivo localmente como $destino</p>";
} else {
    echo "<p style='color:green;'>✅ Archivo descargado y guardado como <strong>$destino</strong> correctamente.</p>";
}
?>
