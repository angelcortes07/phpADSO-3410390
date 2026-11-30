<?php
require_once 'clases/Persona.php';
//Creamos el objeto.
$persona = new Persona('Fernando', 'Gaitan', 26);
//Seteamos las propiedades.
$persona->nombre = 'Fernando';
$persona->apellido = 'Gaitan';
$persona->edad = 26;
//Mostramos el resultado de las propiedades.

echo $persona->saludar();
//Destruimos el objeto.
unset($persona);
?>