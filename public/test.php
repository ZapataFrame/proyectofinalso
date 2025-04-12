<?php
// Ejecutar systemctl y capturar el output completo en un array
exec('systemctl status apache2', $output, $return_code);

// Verificar si el comando se ejecutó correctamente
if ($return_code !== 0) {
    die("❌ Error al obtener el estado de Apache2. ¿Está instalado?");
}

// Convertir el array a un string para procesarlo
$apache_status = implode("\n", $output);

// Extraer datos clave
$uptime = '';
$memory_current = '';
$memory_peak = '';

// 1. Tiempo de actividad (since)
if (preg_match('/Active:.*since (.*?)\n/', $apache_status, $matches)) {
    $uptime = trim($matches[1]);
}

// 2. Memoria actual y pico
if (preg_match('/Memory: ([\d.]+[KMG]B).*peak: ([\d.]+[KMG]B)/', $apache_status, $matches)) {
    $memory_current = $matches[1];
    $memory_peak = $matches[2];
}

// Mostrar resultados en HTML
echo "<h3>Estado de Apache2</h3>";
echo "<ul>";
echo "<li><strong>⏳ Tiempo de actividad:</strong> " . htmlspecialchars($uptime) . "</li>";
echo "<li><strong>💾 Memoria actual:</strong> " . htmlspecialchars($memory_current) . "</li>";
echo "<li><strong>🚀 Memoria pico:</strong> " . htmlspecialchars($memory_peak) . "</li>";
echo "</ul>";
?>