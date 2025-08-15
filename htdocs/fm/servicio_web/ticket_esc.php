<?php

	function imprime_ticket_esc( $codpedido, $copias ) {

		include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );	

		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
		$locempresa = $_SESSION['datos_sesion']['loc_emp'];	
		$nombreusuario = $_SESSION['datos_sesion']['nombreusuario'];	

		$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
		$rut_cli = substr($rut_cli, 0, -1);		

		if ( $locempresa>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$locempresa; } else { $tab_articulos = 'articulos_'.$rut_cli; }
		
		$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
		if ($mysqli->connect_error) {
			die("Error de conexión: " . $mysqli->connect_error);
		}
	
		$reinicia = comando_esc(paramx( "$rutempresa", $locempresa, 'reinicia', 'valor' ));
		$salta1linea = comando_esc(paramx( "$rutempresa", $locempresa, 'salta1linea', 'valor' ));
		$negrita = comando_esc(paramx( "$rutempresa", $locempresa, 'negrita', 'valor' ));
		$izquierda = comando_esc(paramx( "$rutempresa", $locempresa, 'izquierda', 'valor' ));
		$centro = comando_esc(paramx( "$rutempresa", $locempresa, 'centro', 'valor' ));
		$derecha = comando_esc(paramx( "$rutempresa", $locempresa, 'derecha', 'valor' ));
		$saltanlineas = comando_esc(paramx( "$rutempresa", $locempresa, 'saltanlineas', 'valor' ));
		$codigo1 = comando_esc(paramx( "$rutempresa", $locempresa, 'codigo1', 'valor' ));
		$codigo2 = comando_esc(paramx( "$rutempresa", $locempresa, 'codigo2', 'valor' ));
		$codigo3 = comando_esc(paramx( "$rutempresa", $locempresa, 'codigo3', 'valor' ));
		$corteparcial = comando_esc(paramx( "$rutempresa", $locempresa, 'corteparcial', 'valor' ));
		$apaganegrita = comando_esc(paramx( "$rutempresa", $locempresa, 'apaganegrita', 'valor' ));
		$altocodigobarras = comando_esc(paramx( "$rutempresa", $locempresa, 'altocodigobarras', 'valor' ));
		$anchocodigobarras = comando_esc(paramx( "$rutempresa", $locempresa, 'anchocodigobarras', 'valor' ));
		$tamanoletra = comando_esc(paramx( "$rutempresa", $locempresa, 'tamanoletra', 'valor' ));
	
		$sel_facturas = " 
			SELECT pe.descuentototal, pe.impresora, cl.nombre, cl.nif 
			FROM pedidos_$rut_cli pe 
			LEFT JOIN clientes_$rut_cli cl ON pe.codcliente=cl.codcliente 	
			WHERE pe.codpedido='$codpedido'
		";

		$rs_factura = $mysqli->query($sel_facturas);
		if ($rs_factura->num_rows > 0) {
			$row = $rs_factura->fetch_assoc();
			$impresora = $row["impresora"];
			$nombre_clie = strtoupper(trim(mb_substr($row["nombre"], 0, 43, 'UTF-8')));
			$rut_clie = $row["nif"];
		} else {
			$rut_clie = '';
		}
	
		$usuariouser=13;
		$codsalida=genera_ean13($codpedido);

		$numcopias=0;

		$archivo= dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/dtes/" . $codpedido . "_" . $numcopias . ".txt";	

		$handle = fopen( $archivo, "w" );	
		fwrite($handle, $reinicia );
		fwrite($handle, $salta1linea );
		fwrite($handle, $salta1linea );
		fwrite($handle, $corteparcial );			
	
		while( $numcopias<$copias ) { 
		
			fwrite($handle, $reinicia );
		
			//======================================
			//       Imprime codigo de barras
			//======================================
			fwrite($handle, $izquierda ); 
			fwrite($handle, $altocodigobarras );	//  29;104;70; ( GS h n )
			fwrite($handle, $codigo1 );  			// 	27;97;1;   ( ESC a n )
			fwrite($handle, $codigo2 );				//  29;107;2;  ( GS k m ) Selecciona el tipo de codigo	
			fwrite($handle, $codsalida );	
			fwrite($handle, $codigo3 );				//  0;
			//======================================
			//    FIN Imprime codigo de barras
			//======================================
			
			$razon_emp=paramx( "$rutempresa", $locempresa,  'RAZONS_PDF', 'valor' );			
			$razon2_emp=paramx( "$rutempresa", $locempresa,  'RAZONS_PDF2', 'valor' );			
			$giro_emp=paramx( "$rutempresa", $locempresa,  'GIROE_PDF', 'valor' );			
			$giro2_emp=paramx( "$rutempresa", $locempresa,  'GIROE_PDF2', 'valor' );				
			$direc_emp=paramx( "$rutempresa", $locempresa,  'DIRECCION', 'valor' );			
			$ciudad_emp=paramx( "$rutempresa", $locempresa,  'CIUDADORIGEN', 'valor' );			
			$comuna_emp=paramx( "$rutempresa", $locempresa,  'COMUNAORIGEN', 'valor' );			
			$fonos_emp=paramx( "$rutempresa", $locempresa,  'TELEFONOS', 'valor' );			
			$web_emp=paramx( "$rutempresa", $locempresa,  'WEB', 'valor' );			
			$rut_emp=paramx( "$rutempresa", $locempresa,  'RUT_PDF', 'valor' );			
			$dvrut_emp=paramx( "$rutempresa", $locempresa,  'DVRUT', 'valor' );			
			$nombresucsii_emp=paramx( "$rutempresa", $locempresa,  'NOMBRE_SUCSII', 'valor' );	

            //=====================================
            //  BUSCA DIRECCION DE LA SUCURSAL
            //=====================================
            $query_sucursal = "
                SELECT * 
                FROM locales 
                WHERE 
                    rut_emi='$rutempresa' AND
                    numlocal=$locempresa
            ";
            $res_local = mysqli_query( $mysqli, $query_sucursal );
            if ( mysqli_num_rows($res_local) > 0) {
                $row_locales = mysqli_fetch_assoc($res_local);
                $direc_emp = $row_locales["direccion"];
                $comuna_emp = $row_locales["comuna"];
                $ciudad_emp = $row_locales["ciudad"];
                $web_emp = $row_locales["email"];
                $fonos_emp = $row_locales["celular"];
            } else {
                $direc_emp = 'Sin direccion';
                $comuna_emp = 'Sin comuna';
                $ciudad_emp = 'Sin ciudad';
                $web_emp = 'Sin email';
                $fonos_emp = 'Sin celular';
            }
            //=====================================
            //  FIN BUSCA DIRECCION DE LA SUCURSAL
            //=====================================

			fwrite($handle, $salta1linea ); 
			fwrite($handle, comando_esc( '29;33;1;' ) );
			fwrite($handle, $centro ); fwrite($handle, $rut_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, $razon_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, $razon2_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $tamanoletra );
			fwrite($handle, $centro ); fwrite($handle, $giro_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, $giro2_emp ); fwrite($handle, $salta1linea ); 

			fwrite($handle, $centro ); fwrite($handle, trim($direc_emp).", ".$comuna_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, "Telefono :".$fonos_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, $web_emp ); fwrite($handle, $salta1linea ); 
		
			fwrite($handle, $tamanoletra );
			fwrite($handle, $negrita );
			fwrite($handle, $izquierda ); fwrite($handle, esp_der( "COTIZACION :".$codpedido, 27 )."Fecha: ".Date("d/m/y") ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, esp_der( "Vendedor :".substr($nombreusuario,0,13), 25 )."Hora: ".Date("H:i:s a") ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, "RUT :".$rut_clie ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, $nombre_clie ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, "ARTICULO    CANT        UNIDAD       VALOR" ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, "__________________________________________" ); fwrite($handle, $salta1linea ); 
			
			$sel_lineas = " SELECT p.*, a.* ";
			$sel_lineas.= " FROM pedidolinea_$rut_cli as p, $tab_articulos as a";
			$sel_lineas.= " WHERE ";
			$sel_lineas.= " p.codpedido='$codpedido' AND p.codigo=a.codarticulo ORDER BY a.descripcion ASC";
			$rs_lineas = $mysqli->query($sel_lineas);
			$preciototal=0;
			$iva=0;
			$preciofinal=0;
			$simbolomoneda='';

			$numero_decimales=paramx( "$rutempresa", $locempresa,  'NUMERO_DECIMALES_PDF', 'valor' );	
			
			fwrite($handle, $apaganegrita );
			while ($row_lineas = $rs_lineas->fetch_assoc()) {
				$referencia = mb_substr($row_lineas["referencia"], 0, 15, 'UTF-8');
				$descripcion = $row_lineas["descripcion"];
				$cantidad = $row_lineas["cantidad"];
				$pre_iva = $row_lineas["pre_iva"];
				$importe_iva = $row_lineas["importe_iva"]; 
				$preciototal += $importe_iva;

				fwrite($handle, $izquierda ); fwrite($handle, $referencia." ".mb_substr($descripcion,0,25,'UTF-8') ); fwrite($handle, $salta1linea ); 
//				fwrite($handle, $derecha ); fwrite($handle, number_format($cantidad,0,",",".")."    ".$simbolomoneda." ".esp_izq( number_format($pre_iva,0,",","."), 12)." ".$simbolomoneda." ".esp_izq( number_format($importe_iva,0,",","."), 12 ) ); fwrite($handle, $salta1linea ); 
				//fwrite($handle, $derecha ); fwrite($handle, number_format($cantidad,0,",",".")."    ".esp_izq( number_format($pre_iva,0,",","."), 12)." ".esp_izq( number_format($importe_iva,0,",","."), 12 ) ); fwrite($handle, $salta1linea ); 
				fwrite($handle, $derecha ); fwrite($handle, number_format($cantidad,2,",",".")."    ".esp_izq( number_format($pre_iva,0,",","."), 12)." ".esp_izq( number_format($importe_iva,0,",","."), 12 ) ); fwrite($handle, $salta1linea ); 
			}

			$rs_factura->data_seek(0); // Reset the result pointer to the first row
			$row_factura = $rs_factura->fetch_assoc();
			$descuentototal = $row_factura["descuentototal"];
			$mondesc = ($preciototal * (number_format($descuentototal, 0, ",", ".") / 100));
			$subtotal = $preciototal - $mondesc;

			fwrite($handle, $salta1linea ); 
			fwrite($handle, $negrita );
			fwrite($handle, comando_esc( '29;33;1;' ) );
			fwrite($handle, $derecha ); fwrite($handle, "TOTAL : ".$simbolomoneda." ".number_format($preciototal,0,",",".")); fwrite($handle, $salta1linea ); 
			fwrite($handle, $tamanoletra );
			fwrite($handle, $centro ); fwrite($handle, "__________________________________________" ); fwrite($handle, $salta1linea ); 
			
			fwrite($handle, $centro ); fwrite($handle, "Gracias por su visita" );  fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, "Desarrollado por FactureMas.cl" );  fwrite($handle, $salta1linea ); 

			fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea); 

			// Asegurar que todo se envía antes de cortar
			fflush($handle);  // Forzar el envío del buffer
			fwrite($handle, $corteparcial);
			fflush($handle); 
		
			fwrite($handle, $reinicia );
			$numcopias=$numcopias+1;
		}

		fclose($handle); 
		if (file_exists($archivo)) {
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename="' . basename($archivo) . '"');
			header('Expires: 0');
			header('Cache-Control: must-revalidate');
			header('Pragma: public');
			header('Content-Length: ' . filesize($archivo));
			readfile($archivo);
			exit;
		}
			
	}
	
	function genera_ean13($codigoin) {
			
		$codaux=$codigoin;
		while (strlen($codaux)<6) {
			$codaux="0".$codaux;
		}

		// 780 representa a CHILE, 000 representa la empresa y los siguientes representan el producto
		// Mas informacion en: http://www.planetacodigo.com/planeta/4009/ean-13/
				
		$codigoean13="780000".$codaux;
		$pares=$codigoean13[0] + $codigoean13[2] + $codigoean13[4] + $codigoean13[6] + $codigoean13[8] + $codigoean13[10];
		$impares=$codigoean13[1] + $codigoean13[3] + $codigoean13[5] + $codigoean13[7] + $codigoean13[9] + $codigoean13[11];
		$impares=$impares * 3;
		$total=$impares + $pares;
		$resto = $total % 10;
		if($resto == 0){
			$valor = 0;
		} else {
			$valor = 10 - $resto;
		}
		$codigoean13=$codigoean13."".$valor;		

		return $codigoean13;	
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

	function comando_esc( $parametro ) {
		$array_reinicia = explode(";",$parametro);	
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
