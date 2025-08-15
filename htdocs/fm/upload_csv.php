<?php
$message = ""; // Variable para el mensaje de éxito o error

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verificar si el archivo ha sido subido
    if (isset($_FILES['csvFile']) && $_FILES['csvFile']['error'] == 0) {
        // Verificar si el archivo tiene la extensión .csv
        $fileExtension = pathinfo($_FILES['csvFile']['name'], PATHINFO_EXTENSION);
        if (strtolower($fileExtension) === 'csv') {
            // Guardar el archivo subido temporalmente
            $csvFile = $_FILES['csvFile']['tmp_name'];

            // Configuración de la base de datos
        	$username="tuinvent_opc";  
        	$password="Mp52523232!";
        	$servername="www.tuinventario360.cl"; 
        	$dbname="tuinvent_inventario";

            // Crear la conexión
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Verificar la conexión
            if ($conn->connect_error) {
                die("Conexión fallida: " . $conn->connect_error);
            }

            // Abrir el archivo CSV
            if (($handle = fopen($csvFile, "r")) !== FALSE) {
                // Omitir la primera línea (cabecera)
                fgetcsv($handle, 1000, ",");

                // Preparar la sentencia SQL para la inserción
                $sql = "INSERT INTO maestros ( idcliente, EAN, SKU, Nombre, Categoria, Subcategoria, Marca) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";

                // Preparar la declaración SQL
                if ($stmt = $conn->prepare($sql)) {
                    // Configurar parámetros
                    $stmt->bind_param("iiissss", $idcliente, $EAN, $SKU, $Nombre, $Categoria, $Subcategoria, $Marca);

                    // Variable para almacenar el último idmaestro por idcliente
                    $last_idmaestro_by_cliente = [];

                    // Leer cada fila del archivo CSV
                    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                        $idcliente = 32;
                        $EAN = $data[1];
                        $SKU = $data[2];
                        $Nombre = $data[3];
                        $Categoria = $data[4];
                        $Subcategoria = $data[5];
                        $Marca = 'Marca';

                        // Ejecutar la inserción
                        if (!$stmt->execute()) {
                            echo "Error al insertar: " . $stmt->error;
                        }
                    }

                    // Cerrar la declaración
                    $stmt->close();
                    $message = "<p class='success'>Datos cargados correctamente.</p>";
                } else {
                    $message = "<p class='error'>Error al preparar la consulta: " . $conn->error . "</p>";
                }

                // Cerrar el archivo
                fclose($handle);
            } else {
                $message = "<p class='error'>Error al abrir el archivo.</p>";
            }

            // Cerrar la conexión
            $conn->close();
        } else {
            $message = "<p class='error'>Por favor, suba un archivo CSV válido.</p>";
        }
    } else {
        $message = "<p class='error'>Error al subir el archivo.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargar CSV</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }
        form {
            display: inline-block;
        }
        label {
            font-weight: bold;
            margin-right: 10px;
        }
        input[type="file"] {
            margin-right: 10px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        p {
            margin-top: 20px;
            font-size: 16px;
        }
        .success {
            color: green;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h1>Subir archivo CSV para cargar datos</h1>
            <form action="" method="post" enctype="multipart/form-data">
                <label for="csvFile">Seleccione el archivo CSV:</label>
                <input type="file" name="csvFile" id="csvFile" accept=".csv" required>
                <input type="submit" value="Cargar CSV">
            </form>
            <!-- Mostrar mensaje después del formulario -->
            <?php echo $message; ?>
        </div>
    </div>
</body>
</html>