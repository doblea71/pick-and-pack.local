<?php
	session_start();
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 
	include ( "tamanos.php" );

	if (isset($_SESSION['username'])) {
		header( "Location: index.php" );
		exit();
	}

	$error = '';

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$username = $_POST['username'];
		$password = $_POST['password'];
		
		// Limpiar el RUT (eliminar puntos y guion)
		$rut = preg_replace('/[^kK0-9]/', '', $username); // Eliminar puntos y guion
		
		// Validar el formato del RUT
		if (!validarRUT($rut)) {
			$error = 'RUT inválido';
		} else {
			// Si el RUT es válido, proceder a buscar en la base de datos
			$connlocall = new mysqli($Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l);

			$stmt = $connlocall->prepare("SELECT password FROM users WHERE username = ?");
			$stmt->bind_param("s", $rut);
			$stmt->execute();
			$stmt->store_result();

			if ($stmt->num_rows > 0) {
				$stmt->bind_result($hashed_password);
				$stmt->fetch();

				if (password_verify($password, $hashed_password)) {
					$_SESSION['username'] = $rut;
					header("Location: index.php");
					exit();
				} else {
					$error = 'Credenciales incorrectas';
				}
			} else {
				$error = 'Credenciales incorrectas';
			}
			$stmt->close();
		}
		
	}
	
//	if ( $dispositivo==2 ) {
	
		$tamanoletra=68;         
		$letrauser=40;         
		$tamanoletratab=40;         
		$anchocampos=300;  
		$anchovence=250;  
		$altocampos=70;  
		$anchoid=170;  

		$anchocampocant=400;  
		$ancho_ingresar=500;  

		$alto_boton=100;          
		$ancho_boton=380;          
		$ancho_bsalir=225;          
		$ancho_btam=125;          
		$tamano_letra_boton=55;  
		$color_input='#FFD700';  
		
		$margen_div_botones=12; 
		$ancho_guias=372;     		
		$anchoctabla=240;     		
		$altoctabla=10;   

		$anchofoto=755;
		$altofoto=600;
  		
//	}	

	// Función para validar el RUT chileno
	function validarRUT($rut) {
		if (!preg_match("/^[0-9]+[kK0-9]{1}$/", $rut)) {
			return false; // Formato inválido
		}

		$numero = substr($rut, 0, -1); // Todos los números excepto el último
		$digitoVerificador = strtolower(substr($rut, -1)); // Último dígito

		// Calcular el dígito verificador
		$suma = 0;
		$factor = 2;
		for ($i = strlen($numero) - 1; $i >= 0; $i--) {
			$suma += $numero[$i] * $factor;
			$factor = $factor == 7 ? 2 : $factor + 1;
		}

		$modulo = 11 - ($suma % 11);
		if ($modulo == 11) {
			$digitoCalculado = '0';
		} elseif ($modulo == 10) {
			$digitoCalculado = 'k';
		} else {
			$digitoCalculado = (string)$modulo;
		}

		return $digitoVerificador == $digitoCalculado;
	}
	
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Login Captura</title>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<script language="javascript">

			function inicio(){
				document.formulario_login.username.value='';
				document.formulario_login.password.value='';
				document.formulario_login.username.focus();
			}			

		</script>				
	</head>
	<body onLoad='inicio();' style="font-size: <?php echo $tamanoletra;?>px;">
		<h2 align="center"  >Captura Inventario</h2>
		<form id="formulario_login" name="formulario_login" method="POST" align="center"  >
			<div id="userna" style="width:100%" >
				<tr>
					<td width="10%" >USUARIO:&nbsp;</td>
					<td width="10%" style="font-size:<?php echo $tamanoletra;?>px padding: 8px; text-align: center;" >
						<input autocomplete="off" required value="" style='cursor: text;  width:<?php echo $anchocampos ?>px; height:<?php echo $altocampos ?>px; font-size: <?php echo $tamanoletra ?>px' name="username" type="text" id="username"  size="14" maxlength="14" onFocus="javascript:style.background='#bbff00';" onBlur="javascript:style.background='#FFFFFF';" >
					</td>
				</tr>
			</div>
			<div id="passw" style="width:100%; margin-bottom: 60px; " >
				<tr>
					<td width="10%" >CLAVE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;</td>
					<td width="10%" style="font-size:<?php echo $tamanoletra;?>px padding: 8px; text-align: center;" >
						<input autocomplete="new-password" required value="" style='cursor: text;  width:<?php echo $anchocampos ?>px; height:<?php echo $altocampos ?>px; font-size: <?php echo $tamanoletra ?>px' name="password" type="password" id="password"  size="14" maxlength="14" onFocus="javascript:style.background='#bbff00';" onBlur="javascript:style.background='#FFFFFF';" >
					</td>
				</tr>
			</div>
			<div id="passw" style="width:100%; margin-bottom: 60px; " >
				<tr>
					<td width="10%" style="font-size:<?php echo $tamanoletra;?>px padding: 8px; text-align: center;" >
						<button style='width: <?php echo $ancho_ingresar;?>px; height:<?php echo $alto_boton;?>px; font-size:<?php echo $tamano_letra_boton;?>px' type="submit">Ingresar</button>
					</td>
				</tr>
			</div>
		</form>
		<div id="msgerror" style="width:100%; text-align: center; color: red;" >
			<tr>
				<td width="10%" style="font-size:<?php echo $tamanoletra;?>px padding: 8px; text-align: center;" >
					<?php echo $error; ?>
				</td>
			</tr>
		</div>
	</body>
</html>
