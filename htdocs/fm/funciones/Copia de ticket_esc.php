<?
	//include ("../conectar.php");	
	//include ("../funciones/trae_parametros.php");	
	//include ("../funciones/ean13.php");		

	function imprime_ticket_esc( $codpedido, $copias ) {
	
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
	
		$sel_facturas = " SELECT descuentototal, name, impresora, codvendedor";
		$sel_facturas.= " FROM pedidos ";
		$sel_facturas.= " LEFT JOIN jos_users ON pedidos.codvendedor=jos_users.id";	
		$sel_facturas.= " WHERE pedidos.codpedido='$codpedido'";
		$rs_factura=mysql_query($sel_facturas); 
		$impresora=mysql_result($rs_factura,0,"impresora");
		$codvendedor=mysql_result($rs_factura,0,"codvendedor");

		//=================================
		//   SACA DATOS DE LA IMPRESORA
		//=================================
		$sel_impre = " SELECT * FROM impr_ticket WHERE id=$impresora";
		$rs_impre=mysql_query($sel_impre); 
		$puerto=mysql_result($rs_impre,0,"puerto");
		
		$usuariouser=$codvendedor;
		$codsalida=genera_ean13($codpedido);

		$numcopias=0;
		$imprimeconprtwin=param( 'imprimeconprtwin', 'estado' );
		
		while( $numcopias<$copias ) { 
		
			if ( 1==$imprimeconprtwin ) {
				$directorio='C:/PrtWrk/PRT1/';
				if ( strtoupper($puerto)=='LPT1' ) { $directorio='C:/PrtWrk/PRT1/'; }
				if ( strtoupper($puerto)=='LPT2' ) { $directorio='C:/PrtWrk/PRT2/'; }
				if ( strtoupper($puerto)=='LPT3' ) { $directorio='C:/PrtWrk/PRT3/'; }
				if ( strtoupper($puerto)=='LPT4' ) { $directorio='C:/PrtWrk/PRT4/'; }
				if ( strtoupper($puerto)=='LPT5' ) { $directorio='C:/PrtWrk/PRT5/'; }
				if ( strtoupper($puerto)=='LPT6' ) { $directorio='C:/PrtWrk/PRT6/'; }
				if ( strtoupper($puerto)=='LPT7' ) { $directorio='C:/PrtWrk/PRT7/'; }
				if ( strtoupper($puerto)=='LPT8' ) { $directorio='C:/PrtWrk/PRT8/'; }
				if ( strtoupper($puerto)=='LPT9' ) { $directorio='C:/PrtWrk/PRT9/'; }
				$archivo=$directorio.$codpedido."_".$numcopias.".txt";		
			} else{
				$archivo=$puerto;		
			}	

			$handle = fopen( $archivo, "w" );		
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
			fwrite($handle, $salta1linea );
			//======================================
			//    FIN Imprime codigo de barras
			//======================================
			
			fwrite($handle, $tamanoletra );
			fwrite($handle, $negrita );
			fwrite($handle, $izquierda ); fwrite($handle, esp_der( "COTIZACION : ".$codpedido, 27 )."Fecha: ".Date("d/m/y") ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, esp_der( "Vendedor : ".$usuariouser, 25 )."Hora: ".Date("H:i:s a") ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, "ARTICULO    CANT        UNIDAD       VALOR" ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, "__________________________________________" ); fwrite($handle, $salta1linea ); 

			$sel_lineas = " SELECT pedidolinea.*,articulos.* ";
			$sel_lineas.= " FROM pedidolinea,articulos ";
			$sel_lineas.= " WHERE ";
			$sel_lineas.= " pedidolinea.codpedido='$codpedido' AND pedidolinea.codigo=articulos.codarticulo ORDER BY pedidolinea.numlinea ASC";
			$rs_lineas=mysql_query($sel_lineas);
			$preciototal=0;
			$iva=0;
			$preciofinal=0;
			
			fwrite($handle, $apaganegrita );
			//fwrite($handle, comando_esc("29;102;49;") );
			for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) { 	
				$referencia=substr(mysql_result($rs_lineas,$i,"referencia"),0,15);
				$descripcion=mysql_result($rs_lineas,$i,"descripcion");
				$cantidad=mysql_result($rs_lineas,$i,"cantidad");
				$precio=mysql_result($rs_lineas,$i,"precio");
				$importe=mysql_result($rs_lineas,$i,"importe");
				$preciototal=$preciototal+$importe;

				fwrite($handle, $izquierda ); fwrite($handle, "(".$referencia.")"." ".substr($descripcion,0,25) ); fwrite($handle, $salta1linea ); 
				fwrite($handle, $derecha ); fwrite($handle, $cantidad."    ".$simbolomoneda." ".esp_izq( number_format($precio,0,",","."), 12)." ".$simbolomoneda." ".esp_izq( number_format($importe,0,",","."), 12 ) ); fwrite($handle, $salta1linea ); 
			}

			$descuentototal=mysql_result($rs_factura,0,"descuentototal");
			$mondesc=($preciototal*(number_format($descuentototal,0,",",".")/100));
			$subtotal=$preciototal-$mondesc; 

			fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $negrita );
			fwrite($handle, $derecha ); fwrite($handle, "TOTAL : ".$simbolomoneda." ".number_format($preciototal,0,",",".")); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, "__________________________________________" ); fwrite($handle, $salta1linea ); 
			
			fwrite($handle, $centro ); fwrite($handle, "Gracias por su visita" );  

			fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $corteparcial );
		
			fwrite($handle, $reinicia );
			fclose($handle); 
			
			$numcopias=$numcopias+1;
		}
		
	}
	
	function comando_esc( $parametro ) {
		$array_reinicia = split(";",$parametro);	
		$i = substr_count($parametro, ';'); 	
		
		$comando=''; $j=0;
		while ( $j < $i ) { 
			$comando = $comando . chr($array_reinicia[$j]); $j=$j+1;
		}	
		return $comando;	
	}	
	
	function esp_der( $dato, $largo ) {
		$larg = strlen($dato);
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = $dato.' '; $larg++; }	
		}
		return $dato;
	}
	
	function esp_izq( $dato, $largo ) {
		$larg = strlen($dato);
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = ' '.$dato; $larg++; }	
		}
		return $dato;
	}
	
?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>