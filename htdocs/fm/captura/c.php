<?php 

	header('Content-type: text/html; charset=utf-8');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 
	include ( "tamanos.php" );
	
	if (isset($_POST["sku"])) { $sku=$_POST["sku"]; }	
	if (isset($_POST["graba"])) { $graba=$_POST["graba"]; }	
	if (isset($_POST["bodega"])) { $bodega=strtoupper($_POST["bodega"]); }	
	if (isset($_POST["pasillo"])) { $pasillo=$_POST["pasillo"]; }	
	if (isset($_POST["pasillos"])) { $pasillos=$_POST["pasillos"]; }	
	if (isset($_POST["cantidad"])) { $cantidad=$_POST["cantidad"]; }	
	if (isset($_POST["busqcaproddesc"])) { $ncodigo=$_POST["busqcaproddesc"]; }	
	if (isset($_POST["ent_piso"])) { $ent_piso=$_POST["ent_piso"]; }	
	if (isset($_POST["sector"])) { $sector=strtoupper($_POST["sector"]); }	
	if (isset($_POST["nuevosku"])) { $nuevosku=$_POST["nuevosku"]; }	
	if (isset($_POST["nombresku"])) { $nombresku=$_POST["nombresku"]; }	
	if (isset($_POST["ano"])) { $ano=$_POST["ano"]; }	
	if (isset($_POST["mes"])) { $mes=$_POST["mes"]; }	
	if (isset($_POST["dia"])) { $dia=$_POST["dia"]; }	
	if (isset($_POST["cambiabodega"])) { $cambiabodega=$_POST["cambiabodega"]; }	
	if (isset($_POST["cantidad_inv"])) { $cantidad_inv=$_POST["cantidad_inv"]; }	
	if (isset($_POST["dispositivo"])) { $dispositivo=$_POST["dispositivo"]; }	
	if (isset($_POST["porcual"])) { $porcual=$_POST["porcual"]; }	
	if (isset($_POST["listanomb"])) { $listanomb=$_POST["listanomb"]; }	
	if (isset($_POST["salirs"])) { $salirs=$_POST["salirs"]; }	
	
	if (!isset($sku)) { $sku=""; }
	if (!isset($graba)) { $graba="0"; }
	if (!isset($bodega)) { $bodega="BUZETA"; }
	if (!isset($cantidad)) { $cantidad=""; }
	if (!isset($ncodigo)) { $ncodigo=""; }
	if (!isset($ent_piso)) { $ent_piso=""; }
	if (!isset($sector)) { $sector="B01"; }
	if (!isset($nuevosku)) { $nuevosku="NO"; }
	if (!isset($nombresku)) { $nombresku=""; }
	if (!isset($ano)) { $ano=""; }
	if (!isset($mes)) { $mes=""; }
	if (!isset($dia)) { $dia="01"; }
	if (!isset($pasillo)) { $pasillo=""; }
	if (!isset($pasillos)) { $pasillos=""; }
	if (!isset($cambiabodega)) { $cambiabodega=1; }
	if (!isset($cantidad_inv)) { $cantidad_inv=0; }
	if (!isset($dispositivo)) { $dispositivo=2; }
	if (!isset($porcual)) { $porcual=0; }
	if (!isset($listanomb)) { $listanomb=''; }
	if (!isset($salirs)) { $salirs=0; }
	if (!isset($user)) { $user=''; }

	if ( $salirs==1 ) {
		session_start(); // Iniciar la sesión
		// Destruir todas las variables de sesión
		$_SESSION = array();
		// Si se desea destruir la sesión completamente, también se deben eliminar las cookies de sesión.
		if (ini_get("session.use_cookies")) {
			$params = session_get_cookie_params();
			setcookie(session_name(), '', time() - 42000,
				$params["path"], $params["domain"],
				$params["secure"], $params["httponly"]
			);
		}
		// Finalmente, destruir la sesión
		session_destroy();
		// Redirigir al usuario a la página de inicio de sesión
		header("Location: login.php");
		exit();	
	} else {
		session_start();
		if (!isset($_SESSION['username'])) {
			header("Location: login.php");
			exit();
		}
		$usuario=strtoupper(htmlspecialchars($_SESSION['username']));
	}
	
	$fechahoy=date("Y-m-d");
		
	$conn_local = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );
	
	$serverName = $Servidor_r;
	$connectionOptions = array( "Database" => "$BaseDeDatos_r", "Uid" => "$Usuario_r",  "PWD" => "$Password_r" );  
//	$conn_sqlsrv = sqlsrv_connect( $serverName, $connectionOptions );
	
    // Registrar el acceso
    $stmt = $conn_local->prepare( "INSERT INTO access_logs (username, access_time, app ) VALUES ( ?, NOW(), 'Consulta' )" );
    $stmt->bind_param( "s", $usuario );
    $stmt->execute();
    $stmt->close();

	if ( $cambiabodega==1 ) {
		$busqueda_nombodega = "SELECT * FROM ubicaciones Where borrado=0 AND upper(descripcion)='$bodega' ";
		$resultd_nbodega = $conn_local->query($busqueda_nombodega);		
		$datos_loc = $resultd_nbodega->fetch_assoc();
		$sector=strtoupper($datos_loc['nombre']);
		$cambiabodega=0;
		$cantidad_inv='';
	}	

	$sinCbarra=0;
	if ( ( $ncodigo<>'' or $sku<>'' or $nombresku<>'' ) and $graba=='0' ) {

		if ( $ncodigo<>'' ) {
			
			$consulta_sku = " SELECT * FROM maestro_productos WHERE codigobarra='$ncodigo'  ";
			$rs_tabla_sku = $conn_local->query($consulta_sku);
			if ( $rs_tabla_sku->num_rows > 0 ) {
				$datos = $rs_tabla_sku->fetch_assoc();
				$sku=trim($datos['sku']);
				$desc_sku=$datos['descripcion'];
				$nombresku=$desc_sku;
				$skumay=strtoupper($sku);
				$bodegamay=strtoupper($bodega);
				$porcual=1;
			} else {
				
				//==================================================================	
				//     SI NO ENCUENTRA EL PRODUCTO EN MAESTRO SE BUSCA EN RANDOM
				//==================================================================
				$query_cb = " SELECT mp.KOPR as codpro, mp.NOKOPR as nombpro, cb.KOPRAL as codbarra ";  	// Tabla de STOCK RANDOM
				$query_cb.= " FROM rd112bd01.dbo.MAEPR mp ";  										 		// Tabla de STOCK RANDOM
				$query_cb.= " LEFT JOIN rd112bd01.dbo.TABCODAL cb ON mp.KOPR = cb.KOPR ";           		// Tabla de CODIGO BARRAS RANDOM
				$query_cb.= " WHERE cb.KOPRAL='$ncodigo' ";   								        		// Tabla de CODIGO BARRAS RANDOM
				
//				SELECT mp.KOPR as codpro, mp.NOKOPR as nombpro, cb.KOPRAL as codbarra 
//				FROM rd112bd01.dbo.MAEPR mp 
//				LEFT JOIN rd112bd01.dbo.TABCODAL cb ON mp.KOPR = cb.KOPR 
//				WHERE cb.KOPRAL='$ncodigo' 				
				
				$result = sqlsrv_query($conn_sqlsrv, $query_cb);
				$numRows = sqlsrv_has_rows($result);
				if ( $numRows>0 ) {
					if ( $row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC) ) {
						$sku=$row['codpro'];
						$skumay=strtoupper($sku);
						$desc_sku=$row['nombpro'];
						$nombresku=$row['nombpro'];
						$sinCbarra=1;
					}
				} else {
					$sku='';
					$desc_sku='';
					$nombresku='';
					$skumay='';
					$bodegamay='';
					$ncodigo='NoCodBarraR';
				}	
			}	 
		}	 
			
		if ( ( $sku<>'' and $porcual==0 ) or ( $listanomb<>'' and $porcual==3 ) ) {
			
			if ( $sku<>'' ) { $sku=strtoupper($sku); }
			if ( $listanomb<>'' ) { $sku=strtoupper($listanomb); }
			
			$consulta_sku = " SELECT * FROM maestro_productos WHERE trim(sku)='$sku'  ";
			$rs_tabla_sku = $conn_local->query($consulta_sku);
			if ( $rs_tabla_sku->num_rows > 0 ) {
				$datos = $rs_tabla_sku->fetch_assoc();
				$ncodigo=trim($datos['codigobarra']);
				$sku=trim($datos['sku']);
				$desc_sku=$datos['descripcion'];
				$nombresku=$desc_sku;
				$skumay=strtoupper($sku);
				$bodegamay=strtoupper($bodega);
				$porcual=2;
			} else {
				$sku='NoSku';
				$desc_sku='NoSku';
				$nuevosku='SI';
				$skumay='';
			}
			
		}	

	$sinCbarra=1;

		if ( $nombresku<>'' and $porcual==0 ) {
		
			$porcual=3;
			$skumay='';
		
		}
		
		$precio_embalaje=0;
		$precio_mayor=0;
		$precio_detalle=0;
		$Unidades=0;
		if ( 0 < $porcual and $porcual < 3 ) {
			
			//==================================================================================================	
			//     BUSCA PRECIOS DEL PRODUCTO	
			//==================================================================================================

			if ( $sku<>'' and $sku<>'NoSku' ) {
				$query_foto = " SELECT rd112bd01.dbo.TABPRE.KOPR, rd112bd01.dbo.TABPRE.RLUD as RLUD, rd112bd01.dbo.TABPRE.KOLT, rd112bd01.dbo.TABPRE.PP01UD, rd112bd01.dbo.TABPRE.RLUD ";  		
				$query_foto.= " FROM  rd112bd01.dbo.TABPRE ";                  						
				$query_foto.= " WHERE Upper(rd112bd01.dbo.TABPRE.KOPR)='$sku' and ( KOLT='01P' or KOLT='02P' or KOLT='03P' ) ";		

				$result_foto = sqlsrv_query($conn_sqlsrv, $query_foto);
				$numRows_foto = sqlsrv_has_rows($result_foto);

				if ( $numRows_foto>0 ) {
					while ( $fila_foto = sqlsrv_fetch_array($result_foto, SQLSRV_FETCH_ASSOC)) {
						$tipo_precio=$fila_foto['KOLT'];
						$Unidades=$fila_foto['RLUD'];
						
						if ( $tipo_precio=='01P' ) {
							$precio_embalaje=$fila_foto['PP01UD'];
						}	
						if ( $tipo_precio=='02P' ) {
							$precio_mayor=$fila_foto['PP01UD'];
						}	
						if ( $tipo_precio=='03P' ) {
							$precio_detalle=$fila_foto['PP01UD'];
						}	
					}
				}			
			} 			
			
			//==================================================================================================	
			//     BUSCA UBICACION Y CANTIDAD EN EL PASILLO EN LA TABLA DE LA ULTIMA CAPTURA DE INVENTARIO	
			//==================================================================================================
			$buscaencaptura = " SELECT *, sum(cantidad) as cantidad FROM captura WHERE upper(sku)='$skumay' and upper(zona)='$sector' GROUP BY SKU";
			$rs_captura = $conn_local->query($buscaencaptura);
			if ( $rs_captura->num_rows > 0 ) {
				$capdat = $rs_captura->fetch_assoc();
				$ent_piso=$capdat['piso'];
				$sector=strtoupper($capdat['zona']);
				$pasillo=$capdat['pasillo'];
				$vencimiento=$capdat['vencimiento'];
				$cantidad_inv=$capdat['cantidad'];
				$ano=substr($vencimiento,0,4);
				$mes=substr($vencimiento,5,2);
			}	
		
			//==================================================================================================	
			//     BUSCA CANTIDAD DE CAJAS EN LA TABLA DE STOCK DE RANDOM EN LAS 3 BODEGAS	
			//     Y LAS SUMA, ES LA CANTIDAD DE TODO BUZETA PARA EL SKU 
			//==================================================================================================	
			$locmayus = strtoupper( $sector );
			$query_rnd = " SELECT rd112bd01.dbo.MAEST.KOPR, sum(rd112bd01.dbo.MAEST.STFI2) as CAJAS ";  // Tabla de STOCK RANDOM
			$query_rnd.= " FROM rd112bd01.dbo.MAEST ";                  						
			$query_rnd.= " WHERE ( Upper(rd112bd01.dbo.MAEST.KOBO)='B02'   OR ";
			$query_rnd.= "         Upper(rd112bd01.dbo.MAEST.KOBO)='B01'   OR ";
	//		$query_rnd.= "         Upper(rd112bd01.dbo.MAEST.KOBO)='BSR'   OR ";
			$query_rnd.= "         Upper(rd112bd01.dbo.MAEST.KOBO)='B00' ) AND ";
			$query_rnd.= " Upper(rd112bd01.dbo.MAEST.KOPR)='$skumay' ";
			$query_rnd.= " group by rd112bd01.dbo.MAEST.KOPR ";

			/*		
			SELECT rd112bd01.dbo.MAEST.KOPR, sum(rd112bd01.dbo.MAEST.STFI2) as CAJAS 
			FROM rd112bd01.dbo.MAEST                   						
			WHERE Upper(rd112bd01.dbo.MAEST.KOPR)='MM01' and 
				( Upper(rd112bd01.dbo.MAEST.KOBO)='B02' OR
				  Upper(rd112bd01.dbo.MAEST.KOBO)='B01' OR 
				  Upper(rd112bd01.dbo.MAEST.KOBO)='B00' )
			group by rd112bd01.dbo.MAEST.KOPR;		

			*/		
		
			$result_rnd = sqlsrv_query($conn_sqlsrv, $query_rnd);
			if ($result_rnd === false) {
				echo "Error en la consulta: " . print_r(sqlsrv_errors(), true);
			} else {
				$numRows = sqlsrv_has_rows($result_rnd);
				if ( $numRows>0 ) {
					if ($row_rnd = sqlsrv_fetch_array($result_rnd, SQLSRV_FETCH_ASSOC)) {
						$cantidad=$row_rnd['CAJAS'];
					}
				}
			}
		}
	}
	
	if ( $dispositivo==1 ) {
		$tamanoletra=15;         
		$anchocampos=150;  
		$altocampos=24;  

		$anchocampocant=106;  

		$alto_boton=23;          
		$ancho_boton=91;          
		$tamano_letra_boton=15;  
		$color_input='#FFD700';  
		
		$ancho_guias=91;          
		$margen_div_botones=4;          
	}

	if ( $dispositivo==2 ) {
	
		$tamanoletra=68;         
		$letrauser=40;         
		$tamanoletratab=40;         
		$anchocampos=600;  
		$anchovence=250;  
		$altocampos=70;  
		$anchoid=170;  

		$anchocampocant=400;  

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
  		
	}
	
//	$conn_local->close();

/*
	echo "graba :".$graba."<BR>";	
	echo "bodega :".$bodega."<BR>";	
	echo "sector :".$sector."<BR>";	
	echo "ncodigo :".$ncodigo."<BR>";	
	echo "cantidad IV:".$cantidad."<BR>";	
	echo "pasillo :".$pasillo."<BR>";	
	echo "sku :".$sku."<BR>";	
	echo "nombresku :".$nombresku."<BR>";	
	echo "dispositivo : ".$dispositivo."<BR>";	
*/
 
?>
<html>
	<head>
		<title>Consulta productos XianZhu Chile</title>
		<link href="../estilos/tp.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<script language="javascript">

			function inicio( sku, graba ){

				var codsku=document.formulario_producto.sku.value;
				var cantidad=document.formulario_producto.cantidad.value;
				var pasillo=document.formulario_producto.pasillo.value;
				var bodega=document.formulario_producto.bodega.value;
				var ano=document.formulario_producto.ano.value;
				var mes=document.formulario_producto.mes.value;

				if ( document.formulario_producto.sinCbarra.value==0 ) {
					var codprod=document.formulario_producto.busqcaproddesc.value;

					document.formulario_producto.busqcaproddesc.focus();
					
					if ( codprod!='' ) {
						document.formulario_producto.pasillo.select();
						document.formulario_producto.pasillo.focus();
					} 
				}

				if ( codsku=='NoSku' ) {
					document.formulario_producto.sku.focus();
					document.formulario_producto.sku.select();
				} 
				if ( graba=='1' ) {
					document.formulario_producto.busqcaproddesc.value='';
					//document.formulario_producto.sku.value='';
					document.formulario_producto.cantidad.value='';
					document.formulario_producto.ano.value='';
					document.formulario_producto.mes.value='';
					document.formulario_producto.graba.value='0';
					document.formulario_producto.busqcaproddesc.focus();
				} 
			}			
			
			function pasa_bodega(){
				document.formulario_producto.busqcaproddesc.focus();
			}			
			
			function pasa_campo(){
				document.formulario_producto.graba.value='0';
				document.formulario_producto.submit();			
			}			
			
			function lee_cant(){
				var cantidad=document.formulario_producto.cantidad.value;
				if ( cantidad>0 ) {
					document.formulario_producto.ent_piso.select();
					document.formulario_producto.ent_piso.focus();
				} else {
					alert("Ingrese cantidad...");
				}		
			}			
			
			function lee_sku(){
    			document.formulario_producto.nombresku.focus();
				document.formulario_producto.nuevosku.value='SI';
			}		
			
			function lee_nombresku(){
				document.formulario_producto.cantidad.select();
    			document.formulario_producto.cantidad.focus();
			}			
			
			function pasa_almes(){
    			document.formulario_producto.mes.focus();
			}			
			
			function pasa_aldia(){
				document.formulario_producto.graba.value='1';
				document.formulario_producto.ingresa.focus();
			}			
			
			function lee_fecha(){
				document.formulario_producto.graba.value='1';
				document.formulario_producto.submit();
			}			
			
			function lee_pata(){
				document.formulario_producto.graba.value='1';
				document.formulario_producto.ingresa.focus();
			}			
			
			function lee_piso(){
				document.formulario_producto.pasillo.select();
				document.formulario_producto.pasillo.focus();
			}			
			
			function lee_sector(){
				document.formulario_producto.pasillo.focus();
			}			
			
			function nuevo(){	

				var val_pasillo=document.formulario_producto.pasillo.value;
				var val_cantidad=document.formulario_producto.cantidad.value;
				var val_ent_piso=document.formulario_producto.ent_piso.value;

				if ( val_pasillo>0 ) {	
					document.formulario_producto.graba.value='1';
					document.formulario_producto.submit();
				} else {
					alert ("Ingrese la informacion...");
					if ( val_ent_piso=='' ) {	
						document.formulario_producto.ent_piso.focus();
					}
					if ( val_pasillo=='' ) {	
						document.formulario_producto.pasillo.focus();
					}
					if ( val_cantidad=='' ) {	
						document.formulario_producto.cantidad.focus();
					}
				}
					
			}	
			
			function otroregistro(){	

				document.formulario_producto.ano.value='';
				document.formulario_producto.mes.value='';
				document.formulario_producto.sku.value='';
				document.formulario_producto.nombresku.value='';
				document.formulario_producto.pasillo.value='';
				document.formulario_producto.cantidad.value='';
				document.formulario_producto.ent_piso.value='';
				document.formulario_producto.porcual.value='0';
				
				if ( document.formulario_producto.sinCbarra.value==0 ) {
					document.formulario_producto.busqcaproddesc.value='';
				}

				document.formulario_producto.graba.value='0';
				document.formulario_producto.submit();
				
			}	
			
			function listabodega(){		
				document.formulario_producto.graba.value='0';
				document.formulario_producto.cambiabodega.value='1';
				document.formulario_producto.submit();
			}	

			function listazona(){		
				document.formulario_producto.graba.value='0';
				document.formulario_producto.submit();
			}	
			
			function salirsecion(){		
				document.formulario_producto.salirs.value='1';
				document.formulario_producto.submit();
			}	

			function tamanoapp(){		
				var dispo=document.formulario_producto.dispositivo.value;
				dispo=dispo*1;
				if ( dispo < 2 ) { 
					dispo++;
					document.formulario_producto.dispositivo.value=dispo; 
				} else {
					document.formulario_producto.dispositivo.value=1;
				}
				document.formulario_producto.submit();			
			}	

		</script>
	</head>
	
	<body onLoad='inicio("<?php echo $sku?>","<?php echo $graba?>")' style="font-size: <?php echo $tamanoletra;?>px;" >
		<form id="formulario_producto" name="formulario_producto" method="post" action="c.php" >
			<div id="cancss" style="width:100%; font-size:<?php echo $letrauser ?>px; " >
				<tr>
					<td width="10%" align="rigth" style="padding: 8px; text-align: left;" >
						<?php echo "BIENVENIDO ".$usuario;?>
					</td>
				</tr>
			</div>		
			<div id="bodcss" style="width:100%" >
				<tr cellspacing="10" style="border-bottom: 2px" >
					<td width="10%" align="left">BOD</td>
					<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px; padding: 8px; text-align: left; " >
						<select id="bodega" onchange="listabodega()" style='width:<?php echo $anchocampos ?>px; height:<?php echo $altocampos;?>px; font-size:<?php echo $tamanoletra;?>px;'  name="bodega" onFocus="javascript:style.background='#00ffff';" onBlur="javascript:style.background='#FFFFFF';" >
							<?php
							$busca_bodega = " SELECT DISTINCT descripcion FROM ubicaciones WHERE borrado=0 and tipo=1";
							$rs_tabla_sku = $conn_local->query($busca_bodega);
							while ( $datos = $rs_tabla_sku->fetch_assoc() ) {  ?>
								<option value="<?php echo $datos['descripcion'] ?>" <?php if ( strtoupper($datos['descripcion'])=="$bodega" ) echo 'selected'; ?> ><?php echo $datos['descripcion'] ?></option>
								<?php 
							} ?>									  
						</select>						
					</td>
				</tr>
			</div>

			<div id="todotit" style="width:100%; margin-bottom: 10px;" >
				<table border="1" cellspacing="0" cellpadding="5" align="center" style='height:<?php echo $altoctabla;?>px;' >
					<?php
					$cuando_venceb02='';
					$cuando_venceb01='';
					$cuando_venceb00='';
					if ( $sku!='' ) { ?>
						<tr cellspacing="10" style='border-bottom: 2px; height:<?php echo $altoctabla;?>px; ' >
							<?php
							$busca_bodega = " SELECT * FROM captura WHERE trim(sku)='$sku' and trim(zona)='B02' ";
							$rs_tabla_sku = $conn_local->query($busca_bodega);
							if ( $datos_pasi = $rs_tabla_sku->fetch_assoc() ) { 
								$cuando_venceb02=$datos_pasi['vencimiento']; ?>
								<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' >B02 - <?php echo $datos_pasi['pasillo']; ?></td>
							<?php } else { 
								$cuando_venceb02=''; ?>
								<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' >B02 - 0</td>
							<?php } 
								
							$busca_bodega = " SELECT * FROM captura WHERE trim(sku)='$sku' and trim(zona)='B01' ";
								$rs_tabla_sku = $conn_local->query($busca_bodega);
								if ( $datos_pasi = $rs_tabla_sku->fetch_assoc() ) { 
									$cuando_venceb01=$datos_pasi['vencimiento']; ?>
									<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' >B01 - <?php echo $datos_pasi['pasillo']; ?></td>
								<?php } else { 
									$cuando_venceb01=''; ?>
									<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' >B01 - 0</td>
								<?php } 

								$busca_bodega = " SELECT * FROM captura WHERE trim(sku)='$sku' and trim(zona)='B00' ";
								$rs_tabla_sku = $conn_local->query($busca_bodega);
								if ( $datos_pasi = $rs_tabla_sku->fetch_assoc() ) { 
									$cuando_venceb00=$datos_pasi['vencimiento']; ?>
									<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' >B00 - <?php echo $datos_pasi['pasillo']; ?></td>
								<?php } else { 
									$cuando_venceb00=''; ?>
									<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' >B00 - 0</td>
								<?php } ?>
							</tr>
							<tr cellspacing="10" style='border-bottom: 2px; height:<?php echo $altoctabla;?>px; ' >
								<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' ><?php echo $cuando_venceb02;?></td>
								<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' ><?php echo $cuando_venceb01;?></td>
								<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' ><?php echo $cuando_venceb00;?></td>
							</tr>
							<tr cellspacing="10" style='border-bottom: 2px; height:<?php echo $altoctabla;?>px; ' >
								<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' ><?php echo "D: $".number_format($precio_detalle,0,",",".");?></td>
								<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' ><?php echo "M: $".number_format($precio_mayor,0,",",".");?></td>
								<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' ><?php echo "E: $".number_format($precio_embalaje,0,",",".");?></td>
							</tr>
							
						<?php } else { ?>	
							<tr cellspacing="10" style='border-bottom: 2px; height:<?php echo $altoctabla;?>px; ' >
								<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' >B02</td>
								<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' >B01</td>
								<td style='height: <?php echo $altoctabla;?>px; width:<?php echo $anchoctabla ?>px; font-size:<?php echo $tamanoletratab;?>px; text-align: center; ' >B00</td>
							</tr>
						<?php } ?>
				</table>
			</div>				
			
			<div id="patacss" style="width:100%" >
				<tr>
					<td width="10%" align="left">ZON</td>
					<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px  padding: 8px; text-align: left;" >
						<select id="sector" onchange="listazona()" style='width:<?php echo $anchocampos ?>px; height:<?php echo $altocampos;?>px; font-size:<?php echo $tamanoletra;?>px'  name="sector" onFocus="javascript:style.background='#00ffff';" onBlur="javascript:style.background='#FFFFFF';" >
							<?php
							$busca_bodega = " SELECT nombre, descripcion FROM ubicaciones WHERE borrado=0 and descripcion='$bodega' ";
							$rs_tabla_sku = $conn_local->query($busca_bodega);
							while ( $datos = $rs_tabla_sku->fetch_assoc() ) { ?>
								<option value="<?php echo $datos['nombre'] ?>" <?php if ( strtoupper($datos['nombre'])=="$sector" ) echo 'selected'; ?> ><?php echo $datos['nombre'] ?></option>
								<?php 
							} ?>									  
						</select>					
					</td>
				</tr>
			</div>				
			<div id="patacss" style="width:100%" >
				<tr>
					<td width="10%" align="left">PAS</td>
					<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px  padding: 8px; text-align: left;" >
						<select id="pasillos" style='width:<?php echo $anchocampos ?>px; height:<?php echo $altocampos;?>px; font-size:<?php echo $tamanoletra;?>px'  name="pasillos" onFocus="javascript:style.background='#00ffff';" onBlur="javascript:style.background='#FFFFFF';" >
							<?php
							if (  $sku!='' ) {
								$busca_bodega = " SELECT * FROM captura WHERE trim(sku)='$sku' and trim(zona)='$sector' ";
								$rs_tabla_sku = $conn_local->query($busca_bodega);
								while ( $datos_pasi = $rs_tabla_sku->fetch_assoc() ) { ?>
									<option value="<?php echo $datos_pasi['codcaptura'] ?>" ><?php echo $datos_pasi['pasillo'] ?></option>
									<?php 
								} 									  
							} ?>									  
						</select>					
					</td>
				</tr>
			</div>				
				
					<?php if ( $sinCbarra==0 ) { ?>
							<div id="codcss" style="width:100%" >
							<tr>
								<td width="10%" align="left">COD</td>
								<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px  padding: 8px; text-align: left;" >
									<input onchange="pasa_campo()" style='cursor: text;  width:<?php echo $anchocampos ?>px; height:<?php echo $altocampos ?>px; font-size: <?php echo $tamanoletra ?>px' name="busqcaproddesc" type="text" id="busqcaproddesc"  value="<?php echo $ncodigo ?>" size="14" maxlength="14"   onFocus="javascript:style.background='#bbff00';" onBlur="javascript:style.background='#FFFFFF';" >
								</td>
							</tr>
							</div>
					<?php } else { 
					
								$query_skur = " SELECT mp.KOPR as codpro, mp.NOKOPR as nombpro, cb.KOPRAL as codbarra ";  	
								$query_skur.= " FROM rd112bd01.dbo.MAEPR mp ";  										 
								$query_skur.= " LEFT JOIN rd112bd01.dbo.TABCODAL cb ON mp.KOPR = cb.KOPR ";         
								$query_skur.= " WHERE upper(cb.KOPR)='$skumay' ";   								
									
								$resultsku = sqlsrv_query($conn_sqlsrv, $query_skur);
								$numRowsSku = sqlsrv_has_rows($resultsku);
								if ( $numRowsSku>0 ) {
									while ( $rowsku = sqlsrv_fetch_array($resultsku, SQLSRV_FETCH_ASSOC) ) { 
									
										$sku=$rowsku['codpro'];
										$skumay=strtoupper($sku);
										$codbarra=$rowsku['codbarra']; ?>
										<div id="codcss" style="width:100%" >
										<tr>
										<td width="10%" align="left">COD</td> 
										<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px  padding: 8px; text-align: left;" >
											<input readonly style='cursor: text;  width:<?php echo $anchocampos ?>px; height:<?php echo $altocampos ?>px; font-size: <?php echo $tamanoletra ?>px' name="codxx" type="text" id="codxx"  value="<?php echo $codbarra ?>" size="14" maxlength="14"   onFocus="javascript:style.background='#bbff00';" onBlur="javascript:style.background='#FFFFFF';" >
										</td>
										</tr>
										</div>

									<?php }
								} 
								
					} ?>
				
			<div id="skucss" style="width:100%" >
				<tr>
					<td width="10%" align="left">SKU</td>
					<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px padding: 8px; text-align: left;" >
						<input onchange="pasa_campo()" style='cursor: text;  width:<?php echo $anchocampos ?>px; height:<?php echo $altocampos ?>px; font-size: <?php echo $tamanoletra ?>px' name="sku" type="text" id="sku"  value="<?php echo $sku ?>" size="14" maxlength="14"   onFocus="javascript:style.background='#bbff00';" onBlur="javascript:style.background='#FFFFFF';" >
					</td>
				</tr>
			</div>
			<div id="skucss" style="width:100%" >
				<tr>
					<td width="10%" align="left">NOM</td>
					<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px padding: 8px; text-align: left;" >
						<?php if ( $porcual==0 or $porcual==1 or $porcual==2 ) { ?>
							<input onchange="pasa_campo()" style='cursor: text;  width:<?php echo $anchocampos ?>px; height:<?php echo $altocampos ?>px; font-size: <?php echo $tamanoletra ?>px' name="nombresku" type="text" id="nombresku"  value="<?php echo substr($nombresku,0,50) ?>" size="14" maxlength="60"   onFocus="javascript:style.background='#bbff00';" onBlur="javascript:style.background='#FFFFFF';" >
						<?php } ?>
						<?php if ( $porcual==3 ) { ?>
							<select onchange="pasa_campo()" id="listanomb" style='width:<?php echo $anchocampos ?>px; height:<?php echo $altocampos;?>px; font-size:<?php echo $tamanoletra;?>px'  name="listanomb" onFocus="javascript:style.background='#00ffff';" onBlur="javascript:style.background='#FFFFFF';" >
								<?php
								if (  $nombresku!='' ) {
									$consulta_nom = " SELECT * FROM maestro_productos WHERE trim(descripcion) LIKE '%$nombresku%' ";
									$rs_tabla_nom = $conn_local->query($consulta_nom);
									while ( $datos_noms = $rs_tabla_nom->fetch_assoc() ) { ?>
										<option value="<?php echo $datos_noms['sku'] ?>" ><?php echo $datos_noms['descripcion'] ?></option>
										<?php 
									} 									  
								} ?>	
							</select>					
						<?php } ?>
					</td>
				</tr>
			</div>
			<div id="cancss" style="width:100%" >
				<tr>
					<td width="10%" align="left">CAN</td>
					<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px padding: 8px; text-align: left;" >
						<input readonly style='cursor: text;  width:<?php echo $anchocampocant ?>px; height:<?php echo $altocampos ?>px; font-size: <?php echo $tamanoletra ?>px' name="cantidad" type="text" id="cantidad"  value="<?php echo $cantidad ?>" size="14" maxlength="14"   onFocus="javascript:style.background='#bbff00';" onBlur="javascript:style.background='#FFFFFF';" >
						<?php echo "IV: ".$cantidad_inv;?>
					</td>
				</tr>
			</div>
			<div id="patacss" style="width:100%" >
				<tr>
					<td width="10%" align="left">PAS</td>
					<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px  padding: 8px; text-align: left;" >
						<input readonly style='cursor: text;  width:<?php echo $anchocampos ?>px; height:<?php echo $altocampos ?>px; font-size: <?php echo $tamanoletra ?>px' name="pasillo" type="text" id="pasillo"  value="<?php echo $pasillo ?>" size="14" maxlength="14"   onFocus="javascript:style.background='#00ffff';" onBlur="javascript:style.background='#FFFFFF';" >
					</td>
				</tr>
			</div>			
			<div id="fecha_ven" style="width:100%" >
				<tr>
					<td width="10%" align="left">VENCE</td>
					<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px padding: 8px; text-align: left;" >
						<input readonly style='cursor: text;  width:<?php echo $anchovence ?>px; height:<?php echo $altocampos ?>px; font-size: <?php echo $tamanoletra ?>px' name="ano" type="text" id="ano"  value="<?php echo $ano ?>" size="2" maxlength="4"   onFocus="javascript:style.background='#00ffff';" onBlur="javascript:style.background='#FFFFFF';" >
						<input readonly style='cursor: text;  width:<?php echo $anchovence ?>px; height:<?php echo $altocampos ?>px; font-size: <?php echo $tamanoletra ?>px' name="mes" type="text" id="mes"  value="<?php echo $mes ?>" size="2" maxlength="4"   onFocus="javascript:style.background='#00ffff';" onBlur="javascript:style.background='#FFFFFF';" >
					</td>
				</tr>
			</div>
			<div id="nuevo" style="width:100%; margin-bottom: 10px;" >
				<tr>
					<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px padding: 8px; text-align: left;" >
						<input style='width: <?php echo $ancho_bsalir;?>px; height:<?php echo $alto_boton;?>px; font-size:<?php echo $tamano_letra_boton;?>px' type="button" onClick="salirsecion()" id="botsalir" width="15" height="44" value="SALIR" />
					</td>
					<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px padding: 8px; text-align: left;" >
						<input style='width: <?php echo $ancho_boton;?>px; height:<?php echo $alto_boton;?>px; font-size:<?php echo $tamano_letra_boton;?>px' type="button" onClick="otroregistro()" id="otro" width="15" height="44" value="NUEVO" />
					</td>
					<td width="10%" align="rigth" style="font-size:<?php echo $tamanoletra;?>px padding: 8px; text-align: left;" >
						<input style='width: <?php echo $ancho_btam;?>px; height:<?php echo $alto_boton;?>px; font-size:<?php echo $tamano_letra_boton;?>px' type="button" onClick="tamanoapp()" id="tamano" width="15" height="44" value="T-<?php echo $dispositivo?>"  />
					</td>
				</tr>
			</div>
			<div>
				<?php 
				$fotografia="..//fotos_xianzhu//".trim($sku).".jpg";
				if ( file_exists($fotografia) ) { ?>
						<img style="border: 2px solid black;" width="<?php echo $anchofoto?>" id="imagen_prod" class="img-responsive" src="..//fotos_xianzhu//<?php echo trim($sku) ?>.jpg"  >
				<?php } else { ?>
						<img style="border: 2px solid black;" width="<?php echo $anchofoto?>" id="imagen_prod" class="img-responsive" src="..//fotos_xianzhu//xianzhu.jpg"  >
				<?php }	?>
			</div>			
			<input id="graba" name="graba" value="<?php echo $graba ?>" type="hidden" >
			<input id="nuevosku" name="nuevosku" value="<?php echo $nuevosku ?>" type="hidden" >
			<input id="cambiabodega" name="cambiabodega" value="<?php echo $cambiabodega ?>" type="hidden" >
			<input id="cantidad_inv" name="cantidad_inv" value="<?php echo $cantidad_inv ?>" type="hidden" >
			<input id="ent_piso" name="ent_piso" value="<?php echo $ent_piso ?>" type="hidden" >
			<input id="dispositivo" name="dispositivo" value="<?php echo $dispositivo ?>" type="hidden" >
			<input id="porcual" name="porcual" value="<?php echo $porcual ?>" type="hidden" >
			<input id="salirs" name="salirs" value="<?php echo $salirs ?>" type="hidden" >
			<input id="sinCbarra" name="sinCbarra" value="<?php echo $sinCbarra ?>" type="hidden" >
			<?php if ( $porcual==3 ) { ?>
				<input id="nombresku" name="nombresku" value="<?php echo $nombresku ?>" type="hidden" >
			<?php } ?>
		</form>	
	</body>
</html>
