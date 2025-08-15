<?
	//include ("../conectar.php");	
	//include ("../funciones/trae_parametros.php");	
	//include ("../funciones/ean13.php");	
	include ("../funciones/enviar_ftp.php"); 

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
	
		$sel_facturas = " SELECT pe.descuentototal, ju.name, pe.impresora, pe.codvendedor, cl.nombre, cl.nif ";
		$sel_facturas.= " FROM despacho_pedidos pe ";
		$sel_facturas.= " LEFT JOIN jos_users ju ON pe.codvendedor=ju.id ";	
		$sel_facturas.= " LEFT JOIN clientes cl ON pe.codcliente=cl.codcliente ";	
		$sel_facturas.= " WHERE pe.cod_despacho='$codpedido'";
		
		$rs_factura=mysql_query($sel_facturas); 
		$impresora=mysql_result($rs_factura,0,"impresora");
		$codvendedor=mysql_result($rs_factura,0,"codvendedor");
		$name=mysql_result($rs_factura,0,"name");
		$nombre_clie = strtoupper(trim(mb_substr( mysql_result($rs_factura,0,"cl.nombre"), 0, 43,'UTF-8')));
		//$nombre_clie = mysql_result($rs_factura,0,"cl.nombre");
		//$nombre_clie = utf8_decode( iconv( "iso-8859-9", "utf-8", "$nombre_clie" ) );
		$rut_clie=mysql_result($rs_factura,0,"cl.nif");

		//=================================
		//   SACA DATOS DE LA IMPRESORA
		//=================================
		$sel_impre = " SELECT * FROM impr_ticket WHERE id=$impresora";
		$rs_impre=mysql_query($sel_impre); 
		$puerto=mysql_result($rs_impre,0,"puerto");
		
		$usuariouser=$codvendedor;
		$codsalida=genera_ean13($cod_despacho);

		$numcopias=0;
		$imprimeconprtwin=param( 'imprimeconprtwin', 'estado' );
		$imprimeremoto=param( 'imprimeremoto', 'estado' );
		$dir_doc=$_SERVER['DOCUMENT_ROOT'];
        $dir_doc2=str_replace('/public_html','',$dir_doc);
        $dir_doc2=str_replace('/htdocs','',$dir_doc2);
		
		$caja_inicial=1;
		$caja=1;
		$titulo=1;
		$foother=0;
		$copias=1;
		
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

				if (1==$imprimeremoto) {
					$directorio=$dir_doc2.'/PrtWrk/';
					if ( strtoupper($puerto)=='LPT1' ) { $directorio=$dir_doc2.'/PrtWrk/'; $userftp='edi1'; }
					if ( strtoupper($puerto)=='LPT2' ) { $directorio=$dir_doc2.'/PrtWrk/'; $userftp='edi2'; }
					if ( strtoupper($puerto)=='LPT3' ) { $directorio=$dir_doc2.'/PrtWrk/'; $userftp='edi3'; }
					if ( strtoupper($puerto)=='LPT4' ) { $directorio=$dir_doc2.'/PrtWrk/'; $userftp='edi4'; }
					if ( strtoupper($puerto)=='LPT5' ) { $directorio=$dir_doc2.'/PrtWrk/'; $userftp='edi5'; }
					if ( strtoupper($puerto)=='LPT6' ) { $directorio=$dir_doc2.'/PrtWrk/'; $userftp='edi6'; }
					if ( strtoupper($puerto)=='LPT7' ) { $directorio=$dir_doc2.'/PrtWrk/'; $userftp='edi7'; }
					if ( strtoupper($puerto)=='LPT8' ) { $directorio=$dir_doc2.'/PrtWrk/'; $userftp='edi8'; }
					if ( strtoupper($puerto)=='LPT9' ) { $directorio=$dir_doc2.'/PrtWrk/'; $userftp='edi9';  }
					$archivo=$directorio.$codpedido."_".$numcopias.".txt";
					$arch = $codpedido."_".$numcopias.".txt";
				}
			} else{
				$archivo=$puerto;		
			}	
	
			$handle = fopen( $archivo, "w" );		
			fwrite($handle, $reinicia );
			fwrite($handle, $apaganegrita );
				
			/*
			SELECT despachoslinea.*,articulos.* 
			FROM despachoslinea,articulos 
			WHERE despachoslinea.cod_despacho='$codpedido' AND despachoslinea.codigo=articulos.codarticulo 
			ORDER BY despachoslinea.dcto ASC, articulos.descripcion ASC
			*/

			$sel_lineas = " SELECT DISTINCT dcto FROM despachoslinea WHERE cod_despacho='$codpedido'";
			$rs_lineas = mysql_query($sel_lineas);
			$numcajas = mysql_num_rows($rs_lineas);
			
			$sel_lineas = " SELECT despachoslinea.*,articulos.* ";
			$sel_lineas.= " FROM despachoslinea,articulos ";
			$sel_lineas.= " WHERE despachoslinea.cod_despacho='$codpedido' AND despachoslinea.codigo=articulos.codarticulo ";
			$sel_lineas.= " ORDER BY despachoslinea.dcto ASC, articulos.descripcion ASC";
			$rs_lineas=mysql_query($sel_lineas);
			$numero_decimales=param( 'NUMERO_DECIMALES_PDF', 'valor' );	
			for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) { 	

				$referencia=mb_substr(mysql_result($rs_lineas,$i,"referencia"),0,15,'UTF-8');
				$descripcion=mysql_result($rs_lineas,$i,"descripcion");
				$cantidad=mysql_result($rs_lineas,$i,"cantidad");
				//$precio=mysql_result($rs_lineas,$i,"precio");
				$pre_iva=mysql_result($rs_lineas,$i,"pre_iva");
				//$importe=mysql_result($rs_lineas,$i,"importe");
				$importe_iva=mysql_result($rs_lineas,$i,"importe_iva");
				$caja=mysql_result($rs_lineas,$i,"dcto");
				
				if ( $caja<>$caja_inicial ) {	

					if ( $foother==1 ) {
						$descuentototal=mysql_result($rs_factura,0,"descuentototal");
						$mondesc=($preciototal*(number_format($descuentototal,0,",",".")/100));
						$subtotal=$preciototal-$mondesc; 

						fwrite($handle, $salta1linea ); 
						fwrite($handle, $salta1linea ); 
						fwrite($handle, $negrita );
						fwrite($handle, $derecha ); fwrite($handle, "TOTAL PESO: ".$simbolomoneda." ".number_format($preciototal,0,",",".")); fwrite($handle, $salta1linea ); 
						fwrite($handle, $centro ); fwrite($handle, "__________________________________________" ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $salta1linea ); 
						fwrite($handle, $salta1linea ); 
						fwrite($handle, $salta1linea ); 
						fwrite($handle, $salta1linea ); 
						fwrite($handle, $salta1linea ); 
						fwrite($handle, $corteparcial );
						fwrite($handle, $reinicia );				
					}
					$titulo=1;
					$caja_inicial=$caja;					
				}
			
				if( $titulo==1 ) {
					$iva=0;
					$titulo=0;
					$foother=1;
					$preciototal=0;
					$preciofinal=0;
					$caja_inicial=$caja;
					
					fwrite($handle, $izquierda ); fwrite($handle, "CAJA : ".$caja."/".$numcajas ); fwrite($handle, $salta1linea ); 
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
					
					fwrite($handle, $tamanoletra );
					fwrite($handle, $negrita );
					fwrite($handle, $izquierda ); fwrite($handle, esp_der( "NUMERO DE DESPACHO : ".$codpedido, 27 )."Fecha: ".Date("d/m/y") ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, esp_der( "Vendedor : ".$usuariouser." ".$name, 25 )."Hora: ".Date("H:i:s a") ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, "RUT :".$rut_clie ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, $nombre_clie ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, "ARTICULO    CANT        UNIDAD       VALOR" ); fwrite($handle, $salta1linea ); 
					fwrite($handle, $izquierda ); fwrite($handle, "__________________________________________" ); fwrite($handle, $salta1linea ); 
				}

				$preciototal=$preciototal+$importe_iva;
				fwrite($handle, $izquierda ); fwrite($handle, "(".$referencia.")"." ".mb_substr($descripcion,0,25,'UTF-8') ); fwrite($handle, $salta1linea ); 
				fwrite($handle, $derecha ); fwrite($handle, number_format($cantidad,$numero_decimales,",",".")."    ".$simbolomoneda." ".esp_izq( number_format($pre_iva,0,",","."), 12)." ".$simbolomoneda." ".esp_izq( number_format($importe_iva,0,",","."), 12 ) ); fwrite($handle, $salta1linea ); 

			}
			$numcopias=$numcopias+1;
		
		}
		
		$descuentototal=mysql_result($rs_factura,0,"descuentototal");
		$mondesc=($preciototal*(number_format($descuentototal,0,",",".")/100));
		$subtotal=$preciototal-$mondesc; 

		fwrite($handle, $salta1linea ); 
		fwrite($handle, $salta1linea ); 
		fwrite($handle, $negrita );
		fwrite($handle, $derecha ); fwrite($handle, "TOTAL PESO: ".$simbolomoneda." ".number_format($preciototal,0,",",".")); fwrite($handle, $salta1linea ); 
		fwrite($handle, $centro ); fwrite($handle, "__________________________________________" ); fwrite($handle, $salta1linea ); 
		fwrite($handle, $salta1linea ); 
		fwrite($handle, $salta1linea ); 
		fwrite($handle, $salta1linea ); 
		fwrite($handle, $salta1linea ); 
		fwrite($handle, $salta1linea ); 
		fwrite($handle, $corteparcial );
		fwrite($handle, $reinicia );
		
		fclose($handle); 

			
	    if (1==$imprimeremoto) {
			$servidorremoto=param( 'servidorremoto', 'valor' );
			enviar_archivo( $servidorremoto, $userftp, 'mp5252', $dir_doc2.'/PrtWrk//', '', $arch, $arch );
		}		

	}
	
	function comando_esc( $parametro ) {
		$array_reinicia = split(";",$parametro);	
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

<html>
	<head>
	</head>
	<body>
	</body>
</html>