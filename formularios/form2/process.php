<?php
// Recibimos los datos
$nombre = $_POST['nombre'] ?? 'No enviado';
$estudio = $_POST['estudio'] ?? 'No seleccionado';
$observaciones = $_POST['observaciones'] ?? 'Sin observaciones';

// Los checkboxes envían un Array (varios valores). 
// Usamos implode para unirlos con una coma y un espacio.
if (isset($_POST['deportes']) && is_array($_POST['deportes'])) {
    $deportes = implode(', ', $_POST['deportes']);
} else {
    $deportes = 'Ninguno';
}

// Mostramos los datos en pantalla con un diseño acorde
echo "<div style='font-family: Georgia, serif; max-width: 500px; margin: 50px auto; background: #f3f0e8; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'>";
echo "<h2 style='color: #3b74a8; text-align: center;'>¡Datos Recibidos!</h2>";
echo "<hr style='border: 1px solid #ddd; margin-bottom: 20px;'>";
echo "<p><strong>Nombre:</strong> " . htmlspecialchars($nombre) . "</p>";
echo "<p><strong>Tipo de estudio:</strong> " . htmlspecialchars($estudio) . "</p>";
echo "<p><strong>Deportes:</strong> " . htmlspecialchars($deportes) . "</p>";
echo "<p><strong>Observaciones:</strong> " . htmlspecialchars($observaciones) . "</p>";
echo "<br><div style='text-align: center;'><a href='index.php' style='background: #5b96d6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-family: Arial;'>Volver al formulario</a></div>";
echo "</div>";
?>