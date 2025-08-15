<?php

	$user='usr_enmonegocios';
	$pass='*.,3nm0n,,c105!*';
	$database='rd112bd01';	
	$Puerto_r='8058';
	$server='cloud.random.cl'.','.$Puerto_r;

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Diagnóstico ODBC Completo</h2>";

// 1. Verificar si la extensión ODBC está cargada
if (!extension_loaded('odbc')) {
    die("<p style='color:red'>❌ La extensión ODBC no está instalada en PHP</p>");
}

// 2. Listar todos los controladores ODBC disponibles
echo "<h3>Controladores ODBC detectados:</h3>";
$drivers = odbc_drivers();

if (empty($drivers)) {
    echo "<p style='color:red'>No hay controladores ODBC instalados en el sistema</p>";
} else {
    echo "<ul>";
    foreach ($drivers as $driver) {
        echo "<li>" . htmlspecialchars($driver) . "</li>";
    }
    echo "</ul>";
}

// 3. Verificar archivos de controladores físicamente
echo "<h3>Archivos de controladores en el sistema:</h3>";
$possible_drivers = [
    'ODBC Driver 17 for SQL Server' => [
        '/usr/lib64/libmsodbcsql-17.so',
        '/usr/lib/x86_64-linux-gnu/odbc/libmsodbcsql-17.so',
        '/opt/microsoft/msodbcsql17/lib64/libmsodbcsql-17.so'
    ],
    'FreeTDS' => [
        '/usr/lib/x86_64-linux-gnu/odbc/libtdsodbc.so',
        '/usr/lib64/libtdsodbc.so'
    ]
];

foreach ($possible_drivers as $driver_name => $paths) {
    echo "<h4>Buscando $driver_name:</h4>";
    $found = false;
    foreach ($paths as $path) {
        if (file_exists($path)) {
            echo "<p style='color:green'>✔ Encontrado en: " . htmlspecialchars($path) . "</p>";
            $found = true;
        } else {
            echo "<p style='color:gray'>✖ No existe: " . htmlspecialchars($path) . "</p>";
        }
    }
    if (!$found) {
        echo "<p style='color:red'>$driver_name no está instalado</p>";
    }
}

// 4. Intentar conexión con cualquier controlador disponible
if (!empty($drivers)) {
    echo "<h3>Intentando conexión con controladores disponibles:</h3>";
    
    $server = 'tu_servidor,8058';
    $database = 'tu_base_datos';
    $user = 'tu_usuario';
    $pass = 'tu_contraseña';
    
    foreach ($drivers as $driver) {
        echo "<h4>Probando con: " . htmlspecialchars($driver) . "</h4>";
        
        try {
            $dsn = "odbc:Driver={$driver};Server=$server;Database=$database;";
            $conn = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 5
            ]);
            
            echo "<p style='color:green'>✅ Conexión exitosa con $driver</p>";
            
            // Prueba simple
            $stmt = $conn->query("SELECT 1 AS test");
            $result = $stmt->fetch();
            echo "<pre>" . print_r($result, true) . "</pre>";
            
            break; // Si una conexión funciona, detenemos las pruebas
            
        } catch (PDOException $e) {
            echo "<p style='color:orange'>⚠ Error con $driver: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
} else {
    echo "<p style='color:red'>No hay controladores ODBC para probar</p>";
}

echo "<h3>Recomendaciones:</h3>";
echo "<ol>";
echo "<li>Contacta a tu proveedor de hosting para que instalen: <strong>msodbcsql17</strong></li>";
echo "<li>Solicita específicamente el paquete: <strong>unixODBC y Microsoft ODBC Driver for SQL Server</strong></li>";
echo "<li>Como alternativa, implementa una API intermedia en otro servidor</li>";
echo "</ol>";

?>
