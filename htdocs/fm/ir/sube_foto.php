
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Visualizar Imagen Antes de Enviar</title>
	</head>
	<body>
		<h2>Seleccione archivo para subir al servidor</h2>
		<form action="" method="post" enctype="multipart/form-data">
			<input type="file" name="imagen" id="imagenInput" accept="image/*">
			<button type="submit" name="submit">Enviar</button>
		</form>

		<h2>Vista previa en caso de imagen solamente:</h2>
		<div id="vistaPrevia"></div>

		<script>
		
			function mostrarVistaPrevia(input) {
				if (input.files && input.files[0]) {
					var reader = new FileReader();

					reader.onload = function(e) {
						var vistaPrevia = document.getElementById('vistaPrevia');
						vistaPrevia.innerHTML = '<img src="' + e.target.result + '" alt="Vista previa" style="max-width: 300px; max-height: 300px;">';
					}
					reader.readAsDataURL(input.files[0]);
				}
			}

			document.getElementById('imagenInput').addEventListener('change', function() {
				mostrarVistaPrevia(this);
			});
			
		</script>
	</body>
</html>

<?php
if(isset($_POST['submit'])){
    if(isset($_FILES['imagen'])){
        $nombreArchivo = $_FILES['imagen']['name'];
        $archivoTemporal = $_FILES['imagen']['tmp_name'];

		if ( $nombreArchivo!='' ) {
			
			// Obtiene la información del archivo
			$info_archivo = pathinfo($nombreArchivo);

			// Obtiene la extensión del archivo
			$extension = $info_archivo['extension'];
			
			$rutaDestino='0';

			if ( $extension=='jpg' OR $extension=='JPG' ) {
				$rutaDestino = "../fotos_xianzhu/" . "$nombreArchivo";
			}	
			if ( $extension=='xls' OR $extension=='XLS' OR $extension=='xlsx' OR $extension=='XLSX' ) {
				$rutaDestino = "../facturas/" . "$nombreArchivo";
			}	

			if ( $rutaDestino!='0' ) {
				if( move_uploaded_file( "$archivoTemporal", "$rutaDestino" ) ){
					echo "<p>Archivo se subio correctamente.</p>";
					if ( $extension=='jpg' OR $extension=='JPG' ) {
						echo "<img src='$rutaDestino' alt='Imagen cargada'>";
					}	
				} else {
					echo "<p>Ocurrió un error al subir archivo al servidor.</p>";
				}
			} else {
				echo "La extensión:  ".strtoupper($extension)." no esta permitida ...";
			}
			
		} else {

			echo "Seleccione una archivo ...";
			
		}	
    }
}
?>