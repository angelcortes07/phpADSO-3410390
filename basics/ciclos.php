<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ciclos en PHP</title>
</head>
<body>
    <?php
    //CICLOS EN PHP
    $limite = 50;
    for ($i = 0; $i < $limite; $i++) {
        # Impresion de los numeros del 0 al 50
        echo "Numero : $i <br>";
    }

    //Ciclo while
    $limite = rand(50, 100);
    $inicio = 1;
    echo "<hr>";
    # Impresion de los numeros del 1 al limite aleatorio (50 a 100)
    while ($inicio <= $limite) {
        echo "[WHILE] Numero: ".$inicio."<br>";
        $inicio++;
    }
    ?>
    
</body>
</html>