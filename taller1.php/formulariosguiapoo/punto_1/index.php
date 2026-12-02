<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 1 - Registro de Empleado</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .contenedor {
            background-color: #ffffff;
            padding: 30px 35px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 440px;
        }
        h2 {
            color: #1e293b;
            margin-bottom: 22px;
            text-align: center;
            font-size: 24px;
        }
        .grupo-campo {
            margin-bottom: 16px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: #475569;
            font-weight: 600;
            font-size: 14px;
        }
        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="date"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            color: #1e293b;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .fila-doble {
            display: flex;
            gap: 12px;
        }
        .fila-doble .grupo-campo {
            flex: 1;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            transition: background-color 0.2s;
        }
        input[type="submit"]:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Registro de Empleado</h2>
        <form action="procesardatos.php" method="POST">
            <div class="grupo-campo">
                <label>Nombre completo:</label>
                <input type="text" name="nombre" placeholder="Ej: Miguel Cortes" required>
            </div>

            <div class="grupo-campo">
                <label>Sueldo ($):</label>
                <input type="number" name="sueldo" step="0.01" placeholder="Ej: 2500000" required>
            </div>

            <div class="grupo-campo">
                <label>Correo electrónico:</label>
                <input type="email" name="email" placeholder="correo@ejemplo.com" required>
            </div>

            <div class="grupo-campo">
                <label>Fecha de nacimiento:</label>
                <input type="date" name="fecha_nacimiento" required>
            </div>

            <div class="fila-doble">
                <div class="grupo-campo">
                    <label>Peso (kg):</label>
                    <input type="number" name="peso" step="0.1" placeholder="Ej: 70" required>
                </div>

                <div class="grupo-campo">
                    <label>Altura (m):</label>
                    <input type="number" name="altura" step="0.01" placeholder="Ej: 1.75" required>
                </div>
            </div>

            <input type="submit" value="Procesar Empleado">
        </form>
    </div>
</body>
</html>