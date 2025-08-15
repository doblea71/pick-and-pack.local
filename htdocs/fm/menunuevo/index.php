<?php
	session_start();
	if (!isset($_SESSION['username'])) {
		header("Location: login.php");
		exit;
	}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página principal</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilos para el header fijo */
        headerss {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background-color: #4CAF50;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            z-index: 1000; /* Mantiene el header encima del contenido */
        }

        /* Espaciado para evitar que el contenido se oculte debajo del header */
        .contentss {
            margin-top: 60px; /* Debe ser igual a la altura del header */
            padding: 20px;
            height: 2000px; /* Solo para demostrar el scroll */
            background-color: #f0f0f0;
        }
		
		
.banner {
    position: relative; /* Necesario para la posición absoluta de la imagen superpuesta */
    display: inline-block; /* Opcional, depende de cómo quieras alinear el banner */
}

.banner-img {
    width: 100%; /* Ajusta la imagen de fondo al ancho del contenedor */
    height: auto;
}

.overlay-img {
    position: absolute;
    top: 37%; /* Centra verticalmente la imagen superpuesta */
    right: 0; /* Ubica la imagen en el extremo derecho */
    transform: translateY(-50%); /* Ajusta para centrar verticalmente */
    max-width: 100px; /* Ajusta el tamaño de la imagen superpuesta */
    height: auto;
}
    </style>	
</head>
<body>
    <header>
		
		<div class="banner">
			<!-- Aquí puedes incluir la imagen o texto en el banner -->
			<img src="/fm/menunuevo/DALLe.jpg" alt="Banner" class="banner">
			
			<img src="/fm/menunuevo/Recurso27.jpg" alt="Superpuesta" class="overlay-img">
		</div>
		<div>
			<?php include 'menu.php'; displayMenu(); ?>
		</div>
		
    </header>
    
    <!-- iframe donde se mostrará el contenido del menú -->
    <iframe id="contentFrame" src="image.html" name="contentFrame" style="width: 100%; height: 800px; border: none;"></iframe>
	
</body>
</html>