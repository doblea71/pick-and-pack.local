<?php

	header('Content-type: text/html; charset=utf-8');
	include ("../funciones/trae_parametros.php");	
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 
		
	$conn_localprt = new mysqli( $Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l );
	
	$serverName = $Servidor_r;
	$connectionOptions = array( "Database" => "$BaseDeDatos_r", "Uid" => "$Usuario_r",  "PWD" => "$Password_r" );  
	$conn_sqlsrv_guia = sqlsrv_connect($serverName, $connectionOptions);
	
	if (isset($_POST["codpedido"])) { $codpedido=$_POST["codpedido"]; }	
	if (isset($_GET["codpedido"])) { $codpedido=$_GET["codpedido"]; }	
	if (!isset($codpedido)) { $codpedido="0"; }
	
	session_start();
	if (!isset($_SESSION['username'])) {
		header("Location: loginguias.php");
		exit();
	}
	$user_id=strtoupper(htmlspecialchars($_SESSION['username']));	
	
	$sel_facturas = " SELECT pe.descuentototal, pe.impresora, pe.codvendedor, cl.nombre, cl.nif, numfacturaimpresa ";
	$sel_facturas.= " , local, codtransportef, fecha ";
	$sel_facturas.= " FROM guias_salida pe ";
	$sel_facturas.= " LEFT JOIN clientes cl ON pe.codcliente=cl.codcliente ";	
	$sel_facturas.= " WHERE pe.codpedido='$codpedido'";
	
	$rs_factura = $conn_localprt->query($sel_facturas);
	$datos = $rs_factura->fetch_assoc();

 	$impresora=$datos['impresora'];
	$numfacturaimpresa=$datos['numfacturaimpresa'];
	$codvendedor=$datos['codvendedor'];
	$nombre_clie=$datos['nombre'];
	$local=$datos['local'];
	$codtransportef=$datos['codtransportef'];
	$rut_clie=$datos['nif'];
	$fecha=$datos['fecha'];
	
	$fecha_ok = str_replace('-', '', $fecha);
	
	$precio='';
	$datosimprime='';
	$salta1linea=PHP_EOL;
	
	$razon_emp=param( 'RAZONS_PDF', 'valor' );			
	$razon2_emp=param( 'RAZONS_PDF2', 'valor' );			
	$giro_emp=param( 'GIROE_PDF', 'valor' );			
	$giro2_emp=param( 'GIROE_PDF2', 'valor' );				
	$direc_emp=param( 'DIRECCION', 'valor' );			
	$ciudad_emp=param( 'CIUDADORIGEN', 'valor' );			
	$comuna_emp=param( 'COMUNAORIGEN', 'valor' );			
	$fonos_emp=param( 'TELEFONOS', 'valor' );			
	$web_emp=param( 'WEB', 'valor' );			
	$rut_emp=param( 'RUT_PDF', 'valor' );			
	$dvrut_emp=param( 'DVRUT', 'valor' );			
	
	$sel_lineas = " SELECT * FROM guias_salida_lineas ";
	$sel_lineas.= " WHERE ";
	$sel_lineas.= " codpedido='$codpedido' ORDER BY numlinea ASC";
	$rs_factura_linea = $conn_localprt->query($sel_lineas);
	
	while( $datos_linea = $rs_factura_linea->fetch_assoc() ) { 
		$sku = esp_der( trim(mb_substr($datos_linea['sku'],0,14,'UTF-8')), 11 ) ;
		$descripcion=$datos_linea['nomsku'];
		$bodegaorigen=$datos_linea['bodega'];
		$cantidadcajas=number_format($datos_linea['cantidad'],0,",",".");
		
			$query_unidades = " SELECT KOPR, NOKOPR, UD01PR, UD02PR, RLUD ";
			$query_unidades.= " FROM rd112bd01.dbo.MAEPR ";
			$query_unidades.= " WHERE Upper(KOPR)='".trim(strtoupper($sku))."' ";
			
			//echo $query_unidades;

			$result_unidades = sqlsrv_query( $conn_sqlsrv_guia, $query_unidades );
			$numRows_unidades = sqlsrv_has_rows($result_unidades);

			$unidades_caja=0;
			if ( $numRows_unidades>0 ) {		
				if ( $fila_unidades = sqlsrv_fetch_array($result_unidades, SQLSRV_FETCH_ASSOC)) {
					$unidades_caja=$fila_unidades['RLUD'];
					$cantidad=$cantidadcajas*$unidades_caja;
				}	
			}  else {
				$cantidad='NoEnRandom';
			}	
		
		$datosimprime.=esp_der( $sku, 20 ).';';
		$datosimprime.=esp_izq( $cantidad, 10 ).';';
		$datosimprime.=esp_izq( $cantidadcajas, 10 ).';';
		$datosimprime.='1'.';';
		$datosimprime.=esp_der( $bodegaorigen, 3 ).';';
		$datosimprime.=';';                                  // esp_izq( $precio, 10 ).';';
		$datosimprime.=';';                                  // $fecha_ok.';';
//		$datosimprime.=esp_der( 'Observacion', 200 ).';';
		$datosimprime.=';';
		$datosimprime.=$salta1linea;
	}
	
	header('Content-Description: File Transfer');
	header('Content-Type: text/plain'); 
//	header('Content-Disposition: attachment; filename=Archivo_Guia_Salida_'.$codpedido.'.txt');
	header('Content-Length: ' . strlen($datosimprime));
	header('Pragma: no-cache');
	header('Expires: 0');
		
	echo $datosimprime;
	
	function comando_esc( $parametro ) {
		$array_reinicia = explode(";", $parametro);
		
		$i = mb_substr_count($parametro, ';','UTF-8'); 	
		
		$comando=''; $j=0;
		while ( $j < $i ) { 
			$comando = $comando . chr($array_reinicia[$j]); $j=$j+1;
		}	
		return $comando;	
	}	
	
	function esp_der( $dato, $largo ) {
		$larg = mb_strlen($dato,'UTF-8');
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = $dato.' '; $larg++; }	
		}
		return $dato;
	}
	
	function esp_izq( $dato, $largo ) {
		$larg = mb_strlen($dato,'UTF-8');
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = ' '.$dato; $larg++; }	
		}
		return $dato;
	}
	
?>
