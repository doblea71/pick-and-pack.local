<?php

	$username = "tuinvent_opc";  
	$password = "Mp52523232!";
	$host = "www.tuinventario360.cl"; 
	$dbname = "tuinvent_inventario";

// Límite de líneas por lote
$lote = 10000; 

ini_set('max_execution_time', 300);  // 5 minutos
ini_set('memory_limit', '512M');
ini_set('post_max_size', '200M');
ini_set('upload_max_filesize', '200M');
set_time_limit(0);

// Conectar a la base de datos para obtener clientes
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Obtener los clientes
    $stmt = $pdo->query("SELECT codcliente, nombre FROM clientes WHERE borrado = '0' ORDER BY nombre ASC");
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("<p class='error'>Error en la conexión: " . $e->getMessage() . "</p>");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['archivo_csv'])) {
    $idcliente = $_POST['idcliente'];
    $codlocal = $_POST['codlocal']; // Obtener el valor del local seleccionado
    $archivoCSV = $_FILES['archivo_csv']['tmp_name'];

    // Validar el idcliente y codlocal
    if (!is_numeric($idcliente) || !is_numeric($codlocal)) {
        die("<p class='error'>El idcliente y el codlocal deben ser números válidos.</p>");
    }

    // Validar la subida del archivo CSV
    if ($_FILES['archivo_csv']['error'] !== UPLOAD_ERR_OK) {
        die("<p class='error'>Error al subir el archivo CSV.</p>");
    }

    // Verificar que el archivo tenga formato CSV
    $ext = pathinfo($_FILES['archivo_csv']['name'], PATHINFO_EXTENSION);
    if ($ext != 'csv') {
        die("<p class='error'>Por favor, sube un archivo en formato CSV.</p>");
    }

    // Línea desde la que continuar (en caso de reanudación)
    $lineaInicio = 0;
    $archivoProgreso = 'progreso_teorico.txt';
    
    // Eliminar registros anteriores del cliente y local
    try {
        if (!file_exists($archivoProgreso)) {
            $deleteSQL = "DELETE FROM teorico WHERE idcliente = ? AND Almacen = ?";
            $stmtDelete = $pdo->prepare($deleteSQL);
            $stmtDelete->execute([$idcliente, $codlocal]);
            echo "<p class='info'>Registros anteriores del cliente $idcliente y local $codlocal eliminados.</p>";
        }
    } catch (PDOException $e) {
        die("<p class='error'>Error al eliminar registros anteriores: " . $e->getMessage() . "</p>");
    }

    if (file_exists($archivoProgreso)) {
        $lineaInicio = (int)file_get_contents($archivoProgreso);
    }

    // Detectar el delimitador (coma o punto y coma)
    $handle = fopen($archivoCSV, 'r');
    if (!$handle) {
        die("<p class='error'>No se pudo abrir el archivo CSV.</p>");
    }

    $primeraLinea = fgets($handle); // Leer la primera línea del archivo
    fclose($handle); // Cerrar temporalmente el archivo

    // Detectar delimitador
    $delimitador = (strpos($primeraLinea, ';') !== false) ? ';' : ',';

    $handle = fopen($archivoCSV, 'r');
    if (!$handle) {
        die("<p class='error'>No se pudo abrir el archivo CSV.</p>");
    }

    // Avanzar hasta la última línea procesada
    for ($i = 0; $i < $lineaInicio; $i++) {
        fgets($handle);
    }

    $contadorLineas = $lineaInicio;
    $datosLote = [];

    // Verificar si el archivo contiene títulos y descartarlos si es necesario
    $primeraLinea = fgetcsv($handle, 1000, $delimitador);
    if (esTitulo($primeraLinea)) {
        echo "<p class='info'>Títulos detectados en el archivo CSV, serán descartados.</p>";
    } else {
        // Si no contiene títulos, la primera línea es un dato válido
        // echo "<p class='info'>Procesando primera línea como datos.</p>";
        $datosLote[] = prepararFila($primeraLinea, $idcliente, $codlocal);
        $contadorLineas++;
    }

    // Procesar las siguientes líneas
    while (($linea = fgetcsv($handle, 1000, $delimitador)) !== false) {
        // echo "<pre>Línea leída: " . print_r($linea, true) . "</pre>"; // Imprimir el contenido de la línea

        // Limpiar espacios en blanco
        $linea = array_map('trim', $linea);

        // Verificar que el archivo tenga el formato correcto (mínimo 5 columnas, en este caso 7)
        if (count($linea) < 5) {
            echo "<p class='error'>Línea con formato incorrecto detectada y saltada.</p>";
            continue; // Saltar línea si no tiene las columnas esperadas
        }

        // Añadir los datos al lote
        $datosLote[] = prepararFila($linea, $idcliente, $codlocal);
        $contadorLineas++;

        // Insertar el lote cuando alcanzamos el límite
        if (count($datosLote) == $lote) {
            insertarLote($pdo, $datosLote);
            $datosLote = []; // Limpiar lote
            echo "<p class='success'>Procesadas $contadorLineas líneas.</p>";
            flush(); 

            // Guardar progreso
            file_put_contents($archivoProgreso, $contadorLineas);

            // Detener si alcanzamos 160.000 líneas y mostrar mensaje
            if ($contadorLineas % 160000 == 0) {
                fclose($handle);
                die("<p class='info'>Se han procesado $contadorLineas líneas. Reinicia el proceso para continuar.</p>");
            }
        }
    }

    // Insertar cualquier dato restante si el lote no se completó
    if (count($datosLote) > 0) {
        insertarLote($pdo, $datosLote);
        echo "<p class='success'>Importación completada con $contadorLineas líneas.</p>";
    }

    // Cerrar el archivo CSV
    fclose($handle);

    // Eliminar el archivo de progreso si la importación se completó
    if (file_exists($archivoProgreso)) {
        unlink($archivoProgreso);
    }
}

// Función para insertar un lote de datos
function insertarLote($pdo, $datosLote) {
    $sql = "INSERT INTO teorico (idcliente, Sku, Descripcion, Cant, Costo, Valor, Almacen)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    foreach ($datosLote as $fila) {
        try {
 //           echo "<pre>Insertando: " . print_r($fila, true) . "</pre>"; // Mostrar los datos a insertar
            $stmt->execute($fila);
        } catch (PDOException $e) {
            echo "<p class='error'>Error al insertar: " . $e->getMessage() . "</p>";
        }
    }
}

// Función para preparar la fila
function prepararFila($fila, $idcliente, $codlocal) {
    // Si la última columna (Almacen) no viene, se inserta "SinAlmacen"
    list($Sku, $Descripcion, $Cant, $Costo, $Valor, $Almacen) = array_pad($fila, 6, 'SinAlmacen');
//    echo "<pre>Fila preparada: " . print_r([$idcliente, $Sku, $Descripcion, $Cant, $Costo, $Valor, $codlocal], true) . "</pre>"; // Mostrar la fila preparada
    return [$idcliente, $Sku, $Descripcion, $Cant, $Costo, $Valor, $codlocal];
}

// Función para verificar si la línea es un título
function esTitulo($linea) {
    return !is_numeric($linea[0]); // Asume que la primera columna debe ser numérica para no ser un título
}

?>

<!-- Interfaz para seleccionar cliente y local, y subir archivo CSV -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Importar CSV a la tabla Teorico</title>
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
        select, input[type="file"] {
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
        .info {
            color: blue;
        }
    </style>
    <script>
        function fetchLocales() {
            var idCliente = document.getElementById('idcliente').value;
            var selectLocal = document.getElementById('codlocal');

            if (idCliente !== '') {
                fetch('fetch_locales.php?idcliente=' + idCliente)
                .then(response => response.json())
                .then(data => {
                    selectLocal.innerHTML = ''; // Limpiar opciones anteriores
                    if (data.length > 0) {
                        data.forEach(function(local) {
                            var option = document.createElement('option');
                            option.value = local.codlocal;
                            option.text = local.codlocal+' - '+local.nombrelocal;
                            selectLocal.add(option);
                        });
                    } else {
                        var option = document.createElement('option');
                        option.text = 'No hay locales disponibles';
                        selectLocal.add(option);
                    }
                })
                .catch(error => {
                    console.error('Error al obtener locales:', error);
                });
            } else {
                selectLocal.innerHTML = '<option value="">- Seleccione el Cliente primero -</option>';
            }
        }

	window.onkeydown = function(event) {
			if (event.key === "Escape") {
				window.close(); 
			}
	};

</script>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h1>Importar CSV a la tabla Teorico</h1>
            <form method="post" enctype="multipart/form-data">
                <label for="idcliente">Seleccione Cliente:</label>
                <select id="idcliente" name="idcliente" onchange="fetchLocales()" required>
                    <option value="">- Seleccione el Cliente -</option>
                    <?php foreach ($clientes as $cliente): ?>
                        <option value="<?= $cliente['codcliente']; ?>"><?= $cliente['codcliente']; ?> - <?= $cliente['nombre']; ?></option>
                    <?php endforeach; ?>
                </select>
                <br><br>

                <label for="codlocal">Seleccione Local:</label>
                <select id="codlocal" name="codlocal" required>
                    <option value="">- Seleccione el Cliente primero -</option>
                </select>
                <br><br>

                <label for="archivo_csv">Archivo CSV:</label>
                <input type="file" id="archivo_csv" name="archivo_csv" accept=".csv" required>
                <br><br>

                <input type="submit" value="Iniciar Importación">
            </form>
        </div>
    </div>
</body>
</html>
