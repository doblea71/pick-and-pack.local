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
		$sel_facturas.= " FROM guias_salida pe ";
		$sel_facturas.= " LEFT JOIN clientes cl ON pe.codcliente=cl.codcliente ";	
		$sel_facturas.= " WHERE pe.codpedido='$codpedido'";

		$rs_factura = $conn_localprt->query($sel_facturas);
		$datos = $rs_factura->fetch_assoc();
 
		$impresora=$datos['impresora'];
		$numfacturaimpresa=$datos['numfacturaimpresa'];
		$codvendedor=$datos['codvendedor'];
		$nombre_clie=$datos['nombre'];
		$rut_clie=$datos['nif'];

/*		
		$rs_factura=mysql_query($sel_facturas); 
		$impresora=mysql_result($rs_factura,0,"impresora");
		$numfacturaimpresa=mysql_result($rs_factura,0,"numfacturaimpresa");
		$codvendedor=mysql_result($rs_factura,0,"codvendedor");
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
		$codsalida=genera_ean13($codpedido);


		$imprimeconprtwin=param( 'imprimeconprtwin', 'estado' );
		$imprimeremoto=param( 'imprimeremoto', 'estado' );
		$dir_doc=$_SERVER['DOCUMENT_ROOT'];
        $dir_doc2=str_replace('/public_html','',$dir_doc);
        $dir_doc2=str_replace('/htdocs','',$dir_doc2);
*/	
	
		$numcopias=0;
		while( $numcopias<$copias ) { 
		
			$directorio='C:/PrtWrk/PRT1/';
			$archivo=$directorio.$codpedido."_".$numcopias.".txt";
	
			$handle = fopen( $archivo, "w" );		
			fwrite($handle, $reinicia );
		
			//======================================
			//       Imprime codigo de barras
			//======================================
			fwrite($handle, $izquierda ); 
			fwrite($handle, $altocodigobarras );	//  29;104;70; ( GS h n )
			fwrite($handle, $codigo1 );  			// 	27;97;1;   ( ESC a n )
			fwrite($handle, $codigo2 );				//  29;107;2;  ( GS k m ) Selecciona el tipo de codigo	
//			fwrite($handle, $codsalida );	
			fwrite($handle, $codigo3 );				//  0;
			//======================================
			//    FIN Imprime codigo de barras
			//======================================
			
			//======================================
			//       PRUEBAS CODIGO PDF417
			//======================================
			
			fwrite($handle, $reinicia );
			fwrite($handle, $salta1linea );
/*		
			$codigo='<TED version="1.0"><DD><RE>76175824-1</RE><TD>33</TD><F>285</F><FE>2015-07-21</FE><RR>76038624-3</RR><RSR>VALOR UNICO LIMITADA</RSR><MNT>2300</MNT><IT1>LAPIZ DELINEADOR PARA OJOS (CAFE CLARO)X</IT1><CAF version="1.0"><DA><RE>76175824-1</RE><RS>ASESORIAS INFORMATICAS OSCAR PIZARRO CRU</RS><TD>33</TD><RNG><D>265</D><H>312</H></RNG><FA>2015-06-01</FA><RSAPK><M>n+Y+RTJXw2RW6xxqXshvl6Gmr9rgall99NoiMqyWxg8u2KODzSVw87lIpcJ8Bv1qYwZ9RodplrDeTvfePZ2Yrw==</M><E>Aw==</E></RSAPK><IDK>100</IDK></DA><FRMA algoritmo="SHA1withRSA">SU21d9575khBUFezRc9mgzq8XyuZISXCKvRyV08Ii3hkSvX6dVWGEp+iF/iqQKHwVbN80BwF2DFggwomyGV1NQ==</FRMA></CAF><TSTED>2015-07-21T12:32:02</TSTED></DD><FRMT algoritmo="SHA1withRSA">lRg7k7a90EAO/mBqsGth+Li/dYEFb4aXfIubggk8iGIVQsm1mQ0sQ7GxjC9XJgYomzKFEc1mgOMdZ76fsTjnxg==</FRMT></TED>';	
			$largo_codigo=mb_strlen( $codigo,'UTF-8' )+3;
			
			$pL=$largo_codigo%256;
			if ( $pL==0 ) { $pH=(int)($largo_codigo/256); }
			else { $pH=(int)($largo_codigo/256); }
			
			fwrite($handle, comando_esc("29;40;107;$pL;$pH;48;80;48;") );	//  Store the received data in the symbol storage area 
			fwrite($handle, $codigo );				
			fwrite($handle, comando_esc("29;40;107;3;0;48;65;13;") );		//  Specify the number of columns,  When n=0, automatic processing is set 
			fwrite($handle, comando_esc("29;40;107;3;0;48;66;0;") );		//  Specify the number of rows,  When n=0, automatic processing is set  
			fwrite($handle, comando_esc("29;40;107;3;0;48;67;2;") );		//  Specify the width of module, Default: n = 3  
			fwrite($handle, comando_esc("29;40;107;3;0;48;68;2;") );		//  Specify the module height, Default: n = 3  
			fwrite($handle, comando_esc("29;40;107;4;0;48;69;48;48;") );	//  Specify the error correction level 
			fwrite($handle, comando_esc("29;40;107;3;0;48;70;0;") );		//  Selecciona codigo pdf417, Default: m = 0, 0 Select the standard PDF417, 1 Select the simplified PDF417   
			fwrite($handle, comando_esc("29;40;107;3;0;48;81;48;") );		//  Print the symbol data in the symbol storage area 
			fwrite($handle, $salta1linea );
			fwrite($handle, $reinicia );
			fwrite($handle, $salta1linea );
			fwrite($handle, $salta1linea );
			fwrite($handle, $salta1linea );
*/			
			//======================================
			//       FIN PRUEBAS CODIGO PDF417
			//======================================

			//fwrite($handle, comando_esc("27;116;16;") );		
			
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


			fwrite($handle, $salta1linea ); 
			fwrite($handle, comando_esc( '29;33;1;' ) );
			fwrite($handle, $centro ); fwrite($handle, $rut_emp."-".$dvrut_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, $razon_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, $razon2_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $tamanoletra );
			fwrite($handle, $centro ); fwrite($handle, $giro_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, $giro2_emp ); fwrite($handle, $salta1linea ); 

			fwrite($handle, $centro ); fwrite($handle, trim($direc_emp).", ".$comuna_emp.", ".$ciudad_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, "Telefono :".$fonos_emp ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, $web_emp ); fwrite($handle, $salta1linea ); 
		
			fwrite($handle, $tamanoletra );
			fwrite($handle, $negrita );
			fwrite($handle, $izquierda ); fwrite($handle, esp_der( "COTIZACION :".$codpedido, 27 )."Fecha: ".Date("d/m/y") ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, esp_der( "Vendedor :", 25 )."Hora: ".Date("H:i:s a") ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, "RUT :".$rut_clie ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, $nombre_clie ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, "ARTICULO    CANT        UNIDAD       VALOR" ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $izquierda ); fwrite($handle, "__________________________________________" ); fwrite($handle, $salta1linea ); 
		

/*
			$sel_lineas = " SELECT pedidolinea.*,articulos.* ";
			$sel_lineas.= " FROM pedidolinea,articulos ";
			$sel_lineas.= " WHERE ";
			$sel_lineas.= " pedidolinea.codpedido='$codpedido' AND pedidolinea.codigo=articulos.codarticulo ORDER BY articulos.descripcion ASC";
			$rs_lineas=mysql_query($sel_lineas);
			$preciototal=0;
			$iva=0;
			$preciofinal=0;

			$numero_decimales=param( 'NUMERO_DECIMALES_PDF', 'valor' );	
			
			fwrite($handle, $apaganegrita );
			//fwrite($handle, comando_esc("29;102;49;") );
			for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) { 	
				$referencia=mb_substr(mysql_result($rs_lineas,$i,"referencia"),0,15,'UTF-8');
				$descripcion=mysql_result($rs_lineas,$i,"descripcion");
				$cantidad=mysql_result($rs_lineas,$i,"cantidad");
				//$precio=mysql_result($rs_lineas,$i,"precio");
				$pre_iva=mysql_result($rs_lineas,$i,"pre_iva");
				//$importe=mysql_result($rs_lineas,$i,"importe");
				$importe_iva=mysql_result($rs_lineas,$i,"importe_iva");
				$preciototal=$preciototal+$importe_iva;

				fwrite($handle, $izquierda ); fwrite($handle, "(".$referencia.")"." ".mb_substr($descripcion,0,25,'UTF-8') ); fwrite($handle, $salta1linea ); 
				fwrite($handle, $derecha ); fwrite($handle, number_format($cantidad,$numero_decimales,",",".")."    ".$simbolomoneda." ".esp_izq( number_format($pre_iva,0,",","."), 12)." ".$simbolomoneda." ".esp_izq( number_format($importe_iva,0,",","."), 12 ) ); fwrite($handle, $salta1linea ); 
			}

			$descuentototal=mysql_result($rs_factura,0,"descuentototal");
			$mondesc=($preciototal*(number_format($descuentototal,0,",",".")/100));
			$subtotal=$preciototal-$mondesc; 
*/
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $salta1linea ); 
			fwrite($handle, $negrita );
			fwrite($handle, comando_esc( '29;33;1;' ) );
			fwrite($handle, $derecha ); fwrite($handle, "TOTAL : "); fwrite($handle, $salta1linea ); 
			fwrite($handle, $tamanoletra );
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
