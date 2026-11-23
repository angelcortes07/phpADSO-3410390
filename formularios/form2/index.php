<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

    <div class="form-container">
        <h1>Usuario</h1>
        
        <form action="process.php" method="POST">
            
            <!-- Campo Nombre -->
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <!-- Radio Buttons: Tipo de estudio -->
            <div class="form-group">
                <label class="main-label">Tipo de estudio</label>
                <div class="options-group">
                    <label><input type="radio" name="estudio" value="Estudios Primarios" checked> Estudios Primarios</label>
                    <label><input type="radio" name="estudio" value="Estudios secundarios"> Estudios secundarios</label>
                    <label><input type="radio" name="estudio" value="Posgrado"> Posgrado</label>
                    <label><input type="radio" name="estudio" value="No tiene estudios"> No tiene estudios</label>
                </div>
            </div>

            <!-- Checkboxes: Deportes -->
            <div class="form-group">
                <label class="main-label">¿Qué deportes<br>practica?</label>
                <div class="options-group">
                    <!-- OJO: El name lleva [] para que PHP sepa que son varios -->
                    <label><input type="checkbox" name="deportes[]" value="Baloncesto" checked> Baloncesto</label>
                    <label><input type="checkbox" name="deportes[]" value="Futbol"> Futbol</label>
                    <label><input type="checkbox" name="deportes[]" value="Tenis" checked> Tenis</label>
                    <label><input type="checkbox" name="deportes[]" value="Vóleibol" checked> Vóleibol</label>
                </div>
            </div>

            <!-- Textarea: Observaciones -->
            <div class="form-group">
                <label for="observaciones">Observaciones<br>de salud</label>
                <textarea id="observaciones" name="observaciones" placeholder="Ingrese sus observaciones de salud"></textarea>
            </div>

            <!-- Botón Enviar -->
            <button type="submit">Enviar</button>

        </form>
    </div>

</body>
</html>