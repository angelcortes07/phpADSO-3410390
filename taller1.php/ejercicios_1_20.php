<?php
date_default_timezone_set('America/Bogota');

// 1. Mostrar la fecha y hora del sistema en diferentes formatos
echo "<h3>1. Fecha y hora del sistema</h3>";
echo date("d/m/Y") . "<br>";
echo date("Y-m-d H:i:s") . "<br>";
echo date("l, d F Y - h:i:s A") . "<hr>";

// 2. Inicializar las siguientes variables y con gettype() mostrar tipo de dato
echo "<h3>2. Tipos de datos con gettype()</h3>";
$a = 5;
$b = "Hola";
$c = 5.7;
$d = true;

echo "\$a: " . gettype($a) . "<br>";
echo "\$b: " . gettype($b) . "<br>";
echo "\$c: " . gettype($c) . "<br>";
echo "\$d: " . gettype($d) . "<hr>";

// 3. Mostrar el resultado de isset() teniendo como parámetro la variable $b
echo "<h3>3. Resultado de isset(\$b)</h3>";
var_dump(isset($b));
echo "<hr>";

// 4. Aplicar a la variable b la función unset(). Mostrar resultado de isset($b)
echo "<h3>4. Aplicar unset(\$b) y mostrar isset(\$b)</h3>";
unset($b);
var_dump(isset($b));
echo "<hr>";

// 5. Mostrar el resultado de empty() teniendo como parámetro la variable $c
echo "<h3>5. Resultado de empty(\$c)</h3>";
var_dump(empty($c));
echo "<hr>";

// 6. Crear el arreglo escalar, mostrarlo, aplicar sort() y rsort()
echo "<h3>6. Arreglo escalar, sort() y rsort()</h3>";
$nombres = array("Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro");
echo "Original:<br>";
print_r($nombres);
echo "<br><br>Con sort():<br>";
sort($nombres);
print_r($nombres);
echo "<br><br>Con rsort():<br>";
rsort($nombres);
print_r($nombres);
echo "<hr>";

// 7. Crear el arreglo asociativo, mostrarlo, aplicar ksort() y krsort()
echo "<h3>7. Arreglo asociativo, ksort() y krsort()</h3>";
$prendas = array(
    48 => "Camisa",
    75 => "Pantalon",
    26 => "Chaqueta",
    35 => "Gorra",
    45 => "Camiseta",
    22 => "Medias",
    17 => "Correa",
    15 => "Zapatos"
);
echo "Original:<br>";
print_r($prendas);
echo "<br><br>Con ksort():<br>";
ksort($prendas);
print_r($prendas);
echo "<br><br>Con krsort():<br>";
krsort($prendas);
print_r($prendas);
echo "<hr>";

// 8. Obtener en $subcadena la frase "definida por los parametros" a partir de $cadena
echo "<h3>8. Extraer subcadena</h3>";
$cadena = "Devuelve una parte del string definida por los parametros start y length.";
$subcadena = substr($cadena, 30, 27);
echo $subcadena . "<hr>";

// 9. Mostrar la cantidad de caracteres que tiene la frase del SENA
echo "<h3>9. Cantidad de caracteres de la frase</h3>";
$frase_sena = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";
echo "Cantidad de caracteres: " . mb_strlen($frase_sena, "UTF-8") . "<hr>";

// 10. Convertir el string "Rosa*Juan*Pedro*Jose" en un arreglo
echo "<h3>10. String a arreglo con explode()</h3>";
$cadena_nombres = "Rosa*Juan*Pedro*Jose";
$arreglo_nombres = explode("*", $cadena_nombres);
print_r($arreglo_nombres);
echo "<hr>";

// 11. Reemplazar vocales minúsculas por vocales mayúsculas
echo "<h3>11. Reemplazar vocales minúsculas por mayúsculas</h3>";
$frase_php = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.";
$vocales_min = array("a", "e", "i", "o", "u", "á", "é", "í", "ó", "ú");
$vocales_may = array("A", "E", "I", "O", "U", "Á", "É", "Í", "Ó", "Ú");
echo str_replace($vocales_min, $vocales_may, $frase_php) . "<hr>";

// Datos personales para los ejercicios 12 al 20
$nombre = "miguel angel cortes";
$email = "MIGUEL1232CORTES@GMAIL.COM";
$peso = 80;

// 12. Mostrar el nombre con Mayúscula inicial
echo "<h3>12. Nombre con Mayúscula inicial</h3>";
echo ucfirst($nombre) . "<hr>";

// 13. Mostrar el email en minúscula
echo "<h3>13. Email en minúscula</h3>";
$email_min = strtolower($email);
echo $email_min . "<hr>";

// 14. Mostrar cuántas letras tiene el nombre
echo "<h3>14. Cuántas letras tiene el nombre</h3>";
echo "El nombre tiene " . mb_strlen($nombre, "UTF-8") . " caracteres<hr>";

// 15. Mostrar solamente el nombre del correo sin @ ni dominio (strstr)
echo "<h3>15. Nombre del correo sin @ ni dominio (strstr)</h3>";
echo strstr($email_min, "@", true) . "<hr>";

// 16. Reemplazar la letra "a" por "@", la letra "e" por 3 y la letra "i" por 1
echo "<h3>16. Reemplazar 'a' por '@', 'e' por 3 y 'i' por 1</h3>";
$buscar = array("a", "e", "i", "A", "E", "I");
$cambiar = array("@", "3", "1", "@", "3", "1");
echo str_replace($buscar, $cambiar, $nombre) . "<hr>";

// 17. Mostrar en qué posición se encuentra la "@" en el email ingresado
echo "<h3>17. Posición de la '@' en el email</h3>";
echo "Posición: " . strpos($email_min, "@") . "<hr>";

// 18. Mostrar la raíz cuadrada del peso (sqrt)
echo "<h3>18. Raíz cuadrada del peso (sqrt)</h3>";
echo sqrt($peso) . "<hr>";

// 19. Mostrar los últimos 4 caracteres del nombre
echo "<h3>19. Últimos 4 caracteres del nombre</h3>";
echo substr($nombre, -4) . "<hr>";

// 20. Definir un vector de nombres y decir si el nombre de la persona ingresado ya existe
echo "<h3>20. Verificar si el nombre ya existe en el vector</h3>";

$vector_nombres = array(
    "esteban quiceno",
    "santiago gomez",
    "luz emilce cortes",
    "mauricio cortes",
    "miguel angel cortes"
);

echo "<strong>Lista de nombres registrados:</strong>";
echo "<ul>";
foreach ($vector_nombres as $item) {
    echo "<li>" . ucwords($item) . "</li>";
}
echo "</ul>";

if (in_array(strtolower($nombre), $vector_nombres)) {
    echo "El nombre '<strong>" . ucwords($nombre) . "</strong>' <strong>YA EXISTE</strong> en la lista.";
} else {
    echo "El nombre '<strong>" . ucwords($nombre) . "</strong>' <strong>NO EXISTE</strong> en la lista.";
}