<?php 
    
	if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {   

		$username = $_POST['username'];
		$password = $_POST['password'];
		
		// Limpiar el RUT (eliminar puntos y guion)
//		$username = preg_replace('/[^kK0-9]/', '', $username); // Eliminar puntos y guion
		
		// Validar el formato del RUT
		if (!validarRUT($username)) {
			$error = 'RUT incorrecto...';
		} else {

			include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );
		
			$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
			
			$stmt = $mysqli->prepare("SELECT password FROM users WHERE username = ?");
			$stmt->bind_param("s", $username);
			$stmt->execute();
			$stmt->store_result();

			if ($stmt->num_rows > 0) {
				
				$stmt->bind_result($hashed_password);
				$stmt->fetch();

				if (password_verify($password, $hashed_password)) {
					
					session_start();
					$_SESSION['datos_sesion'] = array();
					$_SESSION['datos_sesion']['username'] = $username;

					$consulta_user = " SELECT * FROM users WHERE username='$username' ";
					$rs_tabla_user = $mysqli->query($consulta_user);
					if ( $rs_tabla_user->num_rows > 0 ) {

						$datosuser = $rs_tabla_user->fetch_assoc();
						$rut_emisor = $datosuser['rut_emisor'];
						$loc_emp = $datosuser['loc_emp'];
						$perfil = $datosuser['perfil'];
						$idusuario = $datosuser['id'];
						$nombreusuario = $datosuser['nombre'];
						$estado = $datosuser['estado'];
						$celular = $datosuser['celphone'];
						$alias = $datosuser['alias'];

                        if ( $estado==0 ) {
                            $error = 'Usuario no habilitado...';
                        } else {

                            $sqllocal = " 
                                SELECT * 
                                FROM locales 
                                WHERE 
                                    numlocal = $loc_emp AND 
                                    rut_emi = '$rut_emisor'
                            ";
                            $direccion_loc = 'Sin Direccion';
                            $resultlocal = $mysqli->query($sqllocal);
                            if ( $resultlocal->num_rows > 0 ) {
                                $rowlocal = $resultlocal->fetch_assoc();
                                $direccion_loc = $rowlocal['direccion']; 
                            }

                            $RznSocialEmisor = paramx("$rut_emisor", $loc_emp, 'RAZONSOCIAL', 'valor');
                            $AmbienteEjecucion = paramx("$rut_emisor", $loc_emp, 'AMBIENTE', 'valor');

                            if ( strpos($_SERVER['DOCUMENT_ROOT'], 'public_html') !== false ) {
                                $_SESSION['datos_sesion']['localohosting']  = 'hosting';
                            } else {
                                $_SESSION['datos_sesion']['localohosting']  = 'local';
                            }

                            $_SESSION['datos_sesion']['rut_emisor']  = $rut_emisor;
                            $_SESSION['datos_sesion']['loc_emp'] = $loc_emp;
                            $_SESSION['datos_sesion']['perfil'] = $perfil;
                            $_SESSION['datos_sesion']['RznSocialEmisor'] = $RznSocialEmisor;
                            $_SESSION['datos_sesion']['DireccionOrigen'] = $direccion_loc;
                            $_SESSION['datos_sesion']['idusuario'] = $idusuario;
                            $_SESSION['datos_sesion']['ambiente'] = $AmbienteEjecucion;
                            $_SESSION['datos_sesion']['nombreusuario'] = $nombreusuario;
                            $_SESSION['datos_sesion']['celular'] = $celular;
                            $_SESSION['datos_sesion']['alias'] = $alias;
                            header("Location: index.php");
                            exit();
                        }

                    }
				} else {
					$error = 'Clave Incorrecta...';
				}
			} else {
				$error = 'Usuario no existe...';
			}
			$stmt->close();	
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

    function validarRUT($input) {
        // Verificación básica de entrada
        if (!is_string($input)) return false;
        
        $input = strtolower(trim($input));
        
        // Detección simple de RUT (contiene guión y termina en número o k)
        $posGuion = strrpos($input, '-');
        $esRUT = ($posGuion !== false) && 
                 (strlen($input) - $posGuion === 2) && 
                 in_array(substr($input, -1), ['0','1','2','3','4','5','6','7','8','9','k']);
        
        if ($esRUT) {
            $rut = str_replace(['.', '-'], '', $input);
            $numero = substr($rut, 0, -1);
            $dv = substr($rut, -1);
            
            // Caso especial 37-1
            if ($numero === '37' && $dv === '1') return true;
            
            if (!ctype_digit($numero)) return false;
            
            $suma = 0;
            $multiplicador = 2;
            
            for ($i = strlen($numero) - 1; $i >= 0; $i--) {
                $suma += $numero[$i] * $multiplicador;
                $multiplicador = ($multiplicador == 7) ? 2 : $multiplicador + 1;
            }
            
            $dvEsperado = 11 - ($suma % 11);
            if ($dvEsperado == 11) {
                $dvEsperado = '0';
            } elseif ($dvEsperado == 10) {
                $dvEsperado = 'k';
            } else {
                $dvEsperado = (string)$dvEsperado;
            }
            
            return ($dv === $dvEsperado);
        }
        
        // Validación mínima de username (solo longitud)
        return strlen($input) >= 3;
    }
    
   
    	
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            height: 100vh;
            margin: 0;
            background-color: #F9F9F9;
            display: flex;
            justify-content: center;
            align-items: center;       /* Centramos completamente vertical y horizontal */
            align-items: flex-start;   /* Cambiamos a flex-start para mover el contenido hacia arriba */
            padding-top: 100px;        /* Añadimos un padding superior para mover el contenido más arriba */
        }
        .login-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
        }
        .login-container h2 {
            margin-bottom: 30px;
            font-size: 24px;
            color: #333333;
        }
        .login-container label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            font-size: 16px;
            color: #333333;
        }
        .login-container input {
            display: block;
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #DDDDDD;
            border-radius: 8px;
            font-size: 16px;
            color: #004085;
        }
        .login-container button {
            width: 100%;
            padding: 12px;
            background-color: #0A74DA;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 8px;
            font-size: 18px;
        }
        .login-container button:hover {
            background-color: #085aab;
        }
        .error {
            color:rgb(255, 51, 0);
            margin-bottom: 20px;
            font-size: 21px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <form action="login.php" method="POST">
            <h2>Ingresar a FactureMas</h2>
            <?php if(isset($error)) { echo "<p class='error'>$error</p>"; } ?>
            <label for="username">Usuario:</label>
            <input type="text" name="username" required>

            <label for="password">Contraseña:</label>
            <input type="password" name="password" autocomplete="current-password-off" required>

            <button type="submit">Ingresar</button>
        </form>
    </div>
</body>
</html>
