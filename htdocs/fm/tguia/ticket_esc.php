<?php

	function imprime_ticket_esc( $codpedido, $copias ) {

		header('Content-type: text/html; charset=utf-8');
		include ("../funciones/trae_parametros.php");	
		include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 
	
		$conn_localprt = new mysqli( $Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l );

		$reinicia = comando_esc(param( 'reinicia', 'valor' ));
		$salta1linea = comando_esc(param( 'salta1linea', 'valor' ));
		$negrita = comando_esc(param( 'negrita', 'valor' ));
		$izquierda = comando_esc(param( 'izquierda', 'valor' ));
		$centro = comando_esc(param( 'centro', 'valor' ));
		$derecha = comando_esc(param( 'derecha', 'valor' ));
		$saltanlineas = comando_esc(param( 'saltanlineas', 'valor' ));
		$codigo1 = comando_esc(param( 'codigo1', 'valor' ));
		$codigo2 = comando_esc(param( 'codigo2', 'valor' ));
		$codigo3 = comando_esc(param( 'codigo3', 'valor' ));
		$corteparcial = comando_esc(param( 'corteparcial', 'valor' ));
		$apaganegrita = comando_esc(param( 'apaganegrita', 'valor' ));
		$altocodigobarras = comando_esc(param( 'altocodigobarras', 'valor' ));
		$anchocodigobarras = comando_esc(param( 'anchocodigobarras', 'valor' ));
		$tamanoletra = comando_esc(param( 'tamanoletra', 'valor' ));
	
		$sel_facturas = " SELECT pe.descuentototal, pe.impresora, pe.codvendedor, cl.nombre, cl.nif, numfacturaimpresa ";
		$sel_facturas.= " , local, codtransportef, ub.descripcion ";
		$sel_facturas.= " FROM guias_salida pe ";
		$sel_facturas.= " LEFT JOIN clientes cl ON pe.codcliente=cl.codcliente ";	
		$sel_facturas.= " LEFT JOIN ubicaciones as ub ON pe.local = ub.nombre ";
		$sel_facturas.= " WHERE pe.codpedido='$codpedido' AND ub.tipo=2 ";

		$rs_factura = $conn_localprt->query($sel_facturas);
		$datos = $rs_factura->fetch_assoc();
 
		$impresora=$datos['impresora'];
		$numfacturaimpresa=$datos['numfacturaimpresa'];
		$codvendedor=$datos['codvendedor'];
		$nombre_clie=$datos['nombre'];
		$local=$datos['descripcion'];
		$codtransportef=$datos['codtransportef'];
		$rut_clie=$datos['nif'];

//		echo $impresora."<BR>";
//		echo $impresora."<BR>";
//		echo $numfacturaimpresa."<BR>";
//		echo $codvendedor."<BR>";
//		echo $rut_clie."<BR>";
//		echo $nombre_clie."<BR>";

		$numcopias=0;
		$datosimprime='';
		
		while( $numcopias<$copias ) { 

			$datosimprime.=$reinicia;
		
			//======================================
			//       Imprime codigo de barras
			//======================================
			$datosimprime.=$izquierda;
			$datosimprime.=$altocodigobarras;
			$datosimprime.=$codigo1;
			$datosimprime.=$codigo2;
			$datosimprime.=$codigo3;
			//======================================
			//    FIN Imprime codigo de barras
			//======================================
/*			
			$datosimprime.=$reinicia;
			$datosimprime.=$salta1linea;
			//$largo_codigo=mb_strlen( $codigo,'UTF-8' )+3;
			$largo_codigo=3;
			$pL=$largo_codigo%256;
			if ( $pL==0 ) { $pH=(int)($largo_codigo/256); }
			else { $pH=(int)($largo_codigo/256); }
			
			$datosimprime.=comando_esc("29;40;107;$pL;$pH;48;80;48;");
			$datosimprime.=comando_esc("29;40;107;3;0;48;65;13;");
			$datosimprime.=comando_esc("29;40;107;3;0;48;66;0;");
			$datosimprime.=comando_esc("29;40;107;3;0;48;67;2;");
			$datosimprime.=comando_esc("29;40;107;3;0;48;68;2;");
			$datosimprime.=comando_esc("29;40;107;4;0;48;69;48;48;");
			$datosimprime.=comando_esc("29;40;107;3;0;48;70;0;");
			$datosimprime.=comando_esc("29;40;107;3;0;48;81;48;");
			$datosimprime.=$salta1linea;
			$datosimprime.=$reinicia;
			$datosimprime.=$salta1linea;
			$datosimprime.=$salta1linea;
			$datosimprime.=$salta1linea;
			
			//======================================
			//       FIN PRUEBAS CODIGO PDF417
			//======================================
*/			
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
			$nombresucsii_emp=param( 'NOMBRE_SUCSII', 'valor' );			

			$datosimprime.=$salta1linea;
			$datosimprime.=comando_esc( '29;33;1;' );

			$datosimprime.=$centro;
			$datosimprime.="DETALLE SALIDA EMBALAJES XIANZHU";
			$datosimprime.=$salta1linea;
			$datosimprime.=$salta1linea;
		
			$datosimprime.=$tamanoletra;
			$datosimprime.=$negrita;
			$datosimprime.=$izquierda;
			
			$datosimprime.=esp_der( "NUMERO :".$codpedido, 25 )."Fecha: ".Date("d/m/y");
			$datosimprime.=$salta1linea;
			$datosimprime.=$izquierda;

			$datosimprime.=$izquierda;
			$datosimprime.=esp_der( "USUARIO : ", 25 )."Hora: ".Date("H:i:s a");
			$datosimprime.=$salta1linea;
			
			$datosimprime.=$izquierda;
			$datosimprime.="LOCAL DESTINO : ".$local;
			$datosimprime.=$salta1linea;

			$datosimprime.=$izquierda;
			$datosimprime.="CAMION : ".$codtransportef;
			$datosimprime.=$salta1linea;
			$datosimprime.=$salta1linea;

			$datosimprime.=$izquierda;
//			$datosimprime.="ID  SKU       CAJAS  DESCRIPCION          ";
			$datosimprime.="ID  SKU         CAJAS          DESCRIPCION";
//			$datosimprime.="SKU         CAJAS  DESCRIPCION            ";
			$datosimprime.=$salta1linea;
			$datosimprime.=$izquierda;
			$datosimprime.="------------------------------------------";
			
			$sel_lineas = " SELECT * FROM guias_salida_lineas ";
			$sel_lineas.= " WHERE ";
			$sel_lineas.= " codpedido='$codpedido' ORDER BY numlinea ASC";
			$rs_factura_linea = $conn_localprt->query($sel_lineas);
			
			$datosimprime.=$apaganegrita;
			
			$id_reg=1;
			while( $datos_linea = $rs_factura_linea->fetch_assoc() ) { 
			
				$cbarras = $datos_linea['cbarras'];
				$sku = $datos_linea['sku'];
				if ( $sku=='NoSku' ) {
					$sku=$cbarras;
				} 
				$sku = esp_der( $sku, 11 ) ;
				
				$descripcion=$datos_linea['nomsku'];
				$cantidad=number_format($datos_linea['cantidad'],0,",",".");
				
				$datosimprime.=$izquierda;
				$datosimprime.=esp_der( $id_reg, 4 );
				$datosimprime.=$sku;
				$datosimprime.=esp_izq( $cantidad, 4 );
				$datosimprime.=esp_izq( trim(mb_substr($descripcion,0,21,'UTF-8')), 21 );
				$datosimprime.=$salta1linea;
				
				$id_reg++;
			}

			$datosimprime.=$centro;
			$datosimprime.="------------------------------------------";
			$datosimprime.=$salta1linea;
			$datosimprime.=$salta1linea;
			$datosimprime.=$salta1linea;
			$datosimprime.=$corteparcial;
			$datosimprime.=$reinicia;
			
			$numcopias=$numcopias+1;
		}	
		
		header('Content-Description: File Transfer');
		header('Content-Type: text/css'); 
		header('Content-Disposition: attachment; filename=Guia_Salida_'.$codpedido.'_'.$numcopias.'.css');
		header('Content-Length: ' . strlen($datosimprime));
		header('Pragma: no-cache');
		header('Expires: 0');
			
		echo $datosimprime;
		
	}
	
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
