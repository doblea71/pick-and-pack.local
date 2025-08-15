<?php

	header('Content-type: text/html; charset=utf-8');
	date_default_timezone_set('America/Santiago');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );
	
	$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}	

	session_start();
	
	if (isset($_POST["rutSelect"])) { $rutSelect = $_POST["rutSelect"]; }	
	if (!isset($rutSelect)) { $rutSelect = 0; }

	if (isset($_POST['guardarEmpresa'])) {
	    $rut_emp = $mysqli->real_escape_string($_POST['rutSelect']);
	    $nom_emp = $mysqli->real_escape_string($_POST['nombreEmpresa']);
	    $dir_emp = $mysqli->real_escape_string($_POST['direccionEmpresa']);
	    $tel_emp = $mysqli->real_escape_string($_POST['telefonoEmpresa']);
	    $giro_emp = $mysqli->real_escape_string($_POST['giroEmpresa']);
	    $locSelect = $mysqli->real_escape_string($_POST['locSelect']);
		
	    $insertQuery = " DELETE FROM empresa ";
	    $mysqli->query($insertQuery);
		
	    $insertQuery = "INSERT INTO empresa (rut_emp, nom_emp, dir_emp, tel_emp, giro_emp, loc_emp ) VALUES ('$rut_emp', '$nom_emp', '$dir_emp', '$tel_emp', '$giro_emp', '$locSelect')";
	
	    if ($mysqli->query($insertQuery)) {
		
			$lastInsertId = $mysqli->insert_id;
			
			$_SESSION['id_emp']  = $lastInsertId;
			$_SESSION['rut_emp'] = $rut_emp;
			$_SESSION['loc_emp'] = $locSelect;
			$_SESSION['nom_emp'] = $nom_emp;		
		
	        echo "<script>alert('Empresa guardada exitosamente.');</script>";
	    } else {
	        echo "<script>alert('Error al guardar la empresa: " . $mysqli->error . "');</script>";
	    }
	}

	if ($rutSelect <> '') {
		$RznSocialEmisor = paramx("$rutSelect", 1, 'RAZONSOCIAL', 'valor');
		$DireccionOrigen = trim(paramx("$rutSelect", 1, 'DIRECCION', 'valor'));
		$telefonoEmpresa  = paramx("$rutSelect", 1, 'telefonos', 'valor');
		$certificado     = paramx("$rutSelect", 1, 'certificado', 'valor');
		$giroEmpresa     = paramx("$rutSelect", 1, 'GIROEMISOR', 'valor');
		$user_correo     = paramx("$rutSelect", 1, 'user_correo', 'valor');
	} else {
	    $selectQuery = "SELECT * FROM empresa WHERE 1 ";
	    $rs_tabla_audit = $mysqli->query($selectQuery);
		if ( $datosaud = $rs_tabla_audit->fetch_assoc() ) {
			$rutSelect=$datosaud['rut_emp'];
			$RznSocialEmisor=$datosaud['nom_emp'];
			$DireccionOrigen=$datosaud['dir_emp'];
			$telefonoEmpresa=$datosaud['tel_emp'];
			$giroEmpresa=$datosaud['giro_emp'];
			$locSelect=$datosaud['loc_emp'];
		}
	}

	function paramx($empresa, $local, $nombre_parametro, $campo) {	
		include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );
		$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
		$mysqli->set_charset("utf8");
		$res = $mysqli->query("SELECT * FROM parametros_fm WHERE rutemisor='$empresa' and codlocal='$local' and nombre='$nombre_parametro'");

		if ($res->num_rows > 0) {
			$valores = $res->fetch_assoc();
			$valor_parametro = $valores[$campo];
		} else {
			$valor_parametro = 'NOEXISTE';
		} 
		return $valor_parametro;	
	}

?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Seleccionar Empresa</title>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
		<script>
			function busca_datos() {
				document.empresaForm.submit();			
			}
		</script>
	</head>
	<body>
		<div class="container mt-5">
			<h2 class="text-center">Seleccione el RUT de la Empresa</h2>

			<form id="empresaForm" name="empresaForm" method="post" action="config_cli.php" >
				<div class="row justify-content-center mt-4">
					<div class="col-md-6">
						<div class="mb-3">
							<label for="rutSelect" class="form-label">Seleccione RUT de la Empresa</label>
							<select class="form-select" id="rutSelect" name="rutSelect" onchange="busca_datos()">
								<?php
								$busca_bodega = "SELECT DISTINCT rutemisor FROM parametros_fm";
								$rs_tabla_sku = $mysqli->query($busca_bodega); ?>
								<option value="0">Seleccione Empresa...</option>
								<?php
								while ($datos = $rs_tabla_sku->fetch_assoc()) { ?>
									<option value="<?php echo $datos['rutemisor'] ?>" <?php if ($datos['rutemisor'] == "$rutSelect") echo 'selected'; ?>><?php echo $datos['rutemisor'] ?></option>
								<?php } ?>	
							</select>
						</div>
						<div class="mb-3">
							<label for="locSelect" class="form-label">Seleccione un Local de la Empresa</label>
							<select class="form-select" id="locSelect" name="locSelect" >
								<?php
								$busca_loc = "SELECT DISTINCT codlocal FROM parametros_fm WHERE rutemisor='$rutSelect' ";
								$rs_tabla_loc = $mysqli->query($busca_loc); ?>
								<option value="0">Seleccione Local...</option>
								<?php
								while ($datosloc = $rs_tabla_loc->fetch_assoc()) { ?>
									<option value="<?php echo $datosloc['codlocal'] ?>" <?php if ($datosloc['codlocal'] == "$locSelect") echo 'selected'; ?>><?php echo $rutSelect." - Local : ".$datosloc['codlocal'] ?></option>
								<?php } ?>	
							</select>
						</div>
					</div>
				</div>

				<div class="row justify-content-center">
					<div class="col-md-8">
						<div class="card">
							<div class="card-header">Detalles de la Empresa</div>
							<div class="card-body">
								<div class="mb-3">
									<label for="nombreEmpresa" class="form-label">Nombre</label>
									<input type="text" class="form-control" id="nombreEmpresa" name="nombreEmpresa" value="<?php echo $RznSocialEmisor ?>">
								</div>
								<div class="mb-3">
									<label for="giroEmpresa" class="form-label">Giro</label>
									<input type="text" class="form-control" id="giroEmpresa" name="giroEmpresa" value="<?php echo $giroEmpresa ?>">
								</div>
								<div class="mb-3">
									<label for="direccionEmpresa" class="form-label">Dirección</label>
									<input type="text" class="form-control" id="direccionEmpresa" name="direccionEmpresa" value="<?php echo $DireccionOrigen ?>">
								</div>
								<div class="mb-3">
									<label for="telefonoEmpresa" class="form-label">Teléfono</label>
									<input type="text" class="form-control" id="telefonoEmpresa" name="telefonoEmpresa" value="<?php echo $telefonoEmpresa ?>">
								</div>
								<div class="text-center">
									<button type="submit" name="guardarEmpresa" class="btn btn-primary">Seleccionar la Empresa</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</body>
</html>
