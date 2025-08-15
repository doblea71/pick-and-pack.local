<?php
	 include ( "trae_parametro.php" );

	 imprime_boleta_esc();

	 function imprime_boleta_esc( ) {

		session_start();
		$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
		$locempresa = $_SESSION['datos_sesion']['loc_emp'];	
	
		$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
		$directorio_39  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/39/"; 


			$reinicia = comando_esc_b( paramx($rutempresa, $locempresa,  'reinicia', 'valor' ) );
			$salta1linea = comando_esc_b(paramx($rutempresa, $locempresa,  'salta1linea', 'valor' ));
			$negrita = comando_esc_b(paramx($rutempresa, $locempresa,  'negrita', 'valor' ));
			$izquierda = comando_esc_b(paramx($rutempresa, $locempresa,  'izquierda', 'valor' ));
			$centro = comando_esc_b(paramx($rutempresa, $locempresa,  'centro', 'valor' ));
			$derecha = comando_esc_b(paramx($rutempresa, $locempresa,  'derecha', 'valor' ));
			$saltanlineas = comando_esc_b(paramx($rutempresa, $locempresa,  'saltanlineas', 'valor' ));
			$codigo1 = comando_esc_b(paramx($rutempresa, $locempresa,  'codigo1', 'valor' ));
			$codigo2 = comando_esc_b(paramx($rutempresa, $locempresa,  'codigo2', 'valor' ));
			$codigo3 = comando_esc_b(paramx($rutempresa, $locempresa,  'codigo3', 'valor' ));
			$corteparcial = comando_esc_b(paramx($rutempresa, $locempresa,  'corteparcial', 'valor' ));
			$apaganegrita = comando_esc_b(paramx($rutempresa, $locempresa,  'apaganegrita', 'valor' ));
			$altocodigobarras = comando_esc_b(paramx($rutempresa, $locempresa,  'altocodigobarras', 'valor' ));
			$anchocodigobarras = comando_esc_b(paramx($rutempresa, $locempresa,  'anchocodigobarras', 'valor' ));
			$tamanoletra = comando_esc_b(paramx($rutempresa, $locempresa,  'tamanoletra', 'valor' ));

			$razon_emp=paramx($rutempresa, $locempresa,  'RAZONS_PDF', 'valor' );			
			$razon2_emp=paramx($rutempresa, $locempresa,  'RAZONS_PDF2', 'valor' );			
			$giro_emp=paramx($rutempresa, $locempresa,  'GIROE_PDF', 'valor' );			
			$giro2_emp=paramx($rutempresa, $locempresa,  'GIROE_PDF2', 'valor' );				
			$direc_emp=paramx($rutempresa, $locempresa,  'DIRECCION', 'valor' );			
			$ciudad_emp=paramx($rutempresa, $locempresa,  'CIUDADORIGEN', 'valor' );			
			$comuna_emp=paramx($rutempresa, $locempresa,  'COMUNAORIGEN', 'valor' );			
			$fonos_emp=paramx($rutempresa, $locempresa,  'TELEFONOS', 'valor' );			
			$web_emp=paramx($rutempresa, $locempresa,  'WEB', 'valor' );			
			$rut_emp=paramx($rutempresa, $locempresa,  'RUT_PDF', 'valor' );			
			$dvrut_emp=paramx($rutempresa, $locempresa,  'DVRUT', 'valor' );			
			$nombresucsii_emp=paramx($rutempresa, $locempresa,  'NOMBRE_SUCSII', 'valor' );		
			$NumResol=paramx($rutempresa, $locempresa,  'resolucion', 'valor' );			
			$FchResol=paramx($rutempresa, $locempresa,  'FECHARESOLUCION', 'valor' );


			$archivo="prueba.txt";

			$handle = fopen($archivo, "w"); // Abrir en binario

			fwrite($handle, $reinicia );

	//		$paracodificar='<TED version="1.0"><DD><RE>77776347-4</RE><TD>39</TD><F>11</F><FE>2025-02-19</FE><RR>15326977-7</RR><RSR>ALEJANDRA GABRIELA PIZARRO CANO</RSR><MNT>4034</MNT><IT1>SERRUCHO DE PODAR P/EXTENDER      </IT1><CAF version="1.0"><DA><RE>77776347-4</RE><RS>IMPORTADORA Y EXPORTADORA HAOBAO LIMITAD</RS><TD>39</TD><RNG><D>1</D><H>50</H></RNG><FA>2023-09-17</FA><RSAPK><M>x0mxbFy5GajV96Lt+BDQBCGj2/03sw/d8YKdsjBmGDXu0sj8SDg7hcILK4VU4y/D+LxMoUa+2BxqNOhoEtFnoQ==</M><E>Aw==</E></RSAPK><IDK>100</IDK></DA><FRMA algoritmo="SHA1withRSA">ht/JxC9WN6BNMWtguBbFnb735nFMK++qdAt6qUQX7x79QMkngKsWO7JnOX412NWzSmDKHwfnVeKeru7A76KuVQ==</FRMA></CAF><TSTED>2025-02-19T21:39:40</TSTED></DD><FRMT algoritmo="SHA1withRSA">fuTY77aatQpwScNqESFgE5EPERy8u/nC7vM3HJdZjiwUHS/35vXP5yIyIOH0XZ3xhzwM7gxxXuCr5bq8I5DeSw==</FRMT></TED>';
	//		$paracodificar='<TED version="1.0"><DD><RE>77776347-4</RE><TD>39</TD><F>29</F><FE>2025-02-20</FE><RR>77776347-4</RR><RSR>IMPORTADORA Y EXPORTADORA HAOBAO LIMITA</RSR><MNT>454</MNT><IT1>Productos de ferreterÃ­a</IT1><CAF version="1.0"><DA><RE>77776347-4</RE><RS>IMPORTADORA Y EXPORTADORA HAOBAO LIMITAD</RS><TD>39</TD><RNG><D>1</D><H>50</H></RNG><FA>2023-09-17</FA><RSAPK><M>x0mxbFy5GajV96Lt+BDQBCGj2/03sw/d8YKdsjBmGDXu0sj8SDg7hcILK4VU4y/D+LxMoUa+2BxqNOhoEtFnoQ==</M><E>Aw==</E></RSAPK><IDK>100</IDK></DA><FRMA algoritmo="SHA1withRSA">ht/JxC9WN6BNMWtguBbFnb735nFMK++qdAt6qUQX7x79QMkngKsWO7JnOX412NWzSmDKHwfnVeKeru7A76KuVQ==</FRMA></CAF><TSTED>2025-02-20T13:51:58</TSTED></DD><FRMT algoritmo="SHA1withRSA">F5MAjRKK5GwWr4g8f4C5RDY4VEU82o9krEzlbxtYuGkirnAwWKA3wvJJaTuGsvlSeFc5cDtnfquvEjLJCovEcQ==</FRMT></TED>';
	//		$paracodificar='<TED version="1.0"><DD><RE>77776347-4</RE><TD>39</TD><F>29</F><FE>2025-02-20</FE><RR>77776347-4</RR><RSR>IMPORTADORA Y EXPORTADORA HAOBAO LIMITA</RSR><MNT>454</MNT><IT1>Productos de ferreter</IT1><CAF version="1.0"><DA><RE>77776347-4</RE><RS>IMPORTADORA Y EXPORTADORA HAOBAO LIMITAD</RS><TD>39</TD><RNG><D>1</D><H>50</H></RNG><FA>2023-09-17</FA><RSAPK><M>x0mxbFy5GajV96Lt+BDQBCGj2/03sw/d8YKdsjBmGDXu0sj8SDg7hcILK4VU4y/D+LxMoUa+2BxqNOhoEtFnoQ==</M><E>Aw==</E></RSAPK><IDK>100</IDK></DA><FRMA algoritmo="SHA1withRSA">ht/JxC9WN6BNMWtguBbFnb735nFMK++qdAt6qUQX7x79QMkngKsWO7JnOX412NWzSmDKHwfnVeKeru7A76KuVQ==</FRMA></CAF><TSTED>2025-02-20T13:51:58</TSTED></DD><FRMT algoritmo="SHA1withRSA">F5MAjRKK5GwWr4g8f4C5RDY4VEU82o9krEzlbxtYuGkirnAwWKA3wvJJaTuGsvlSeFc5cDtnfquvEjLJCovEcQ==</FRMT></TED>';
	
			$paracodificar='<TED version="1.0"><DD><RE>77776347-4</RE><TD>39</TD><F>21</F><FE>2025-02-19</FE><RR>77776347-4</RR><RSR>IMPORTADORA Y EXPORTADORA HAOBAO LIMITA</RSR><MNT>888</MNT><IT1>Productos de ferretería</IT1><CAF version="1.0"><DA><RE>77776347-4</RE><RS>IMPORTADORA Y EXPORTADORA HAOBAO LIMITAD</RS><TD>39</TD><RNG><D>1</D><H>50</H></RNG><FA>2023-09-17</FA><RSAPK><M>x0mxbFy5GajV96Lt+BDQBCGj2/03sw/d8YKdsjBmGDXu0sj8SDg7hcILK4VU4y/D+LxMoUa+2BxqNOhoEtFnoQ==</M><E>Aw==</E></RSAPK><IDK>100</IDK></DA><FRMA algoritmo="SHA1withRSA">ht/JxC9WN6BNMWtguBbFnb735nFMK++qdAt6qUQX7x79QMkngKsWO7JnOX412NWzSmDKHwfnVeKeru7A76KuVQ==</FRMA></CAF><TSTED>2025-02-19T19:06:25</TSTED></DD><FRMT algoritmo="SHA1withRSA">OMvNnk6YS7nzpvCZafVodzeVSSx6/Rt9sgZD14lMnTogahApuMj8L7ecOfbdO4NuHPPdPyQOxjB2232U8t+YLw==</FRMT></TED>';

			// Convertir a UTF-8
//			$paracodificar = mb_convert_encoding($paracodificar, 'ISO-8859-1', 'UTF-8');

			$paracodificar = car_especial_b($paracodificar);
			$largo_codigo = mb_strlen( $paracodificar )+3;
		
			$pL=$largo_codigo%256;
			if ( $pL==0 ) { $pH=(int)($largo_codigo/256); }
			else { $pH=(int)($largo_codigo/256); }
							
			$pdf417_ancho=paramx($rutempresa, $locempresa,  'pdf417_ancho', 'valor' );
			$pdf417_alto=paramx($rutempresa, $locempresa,  'pdf417_alto', 'valor' );
							
			fwrite($handle, comando_esc_b("29;40;107;$pL;$pH;48;80;48;") );	//  Store the received data in the symbol storage area 
			fwrite($handle, $paracodificar );				
			fwrite($handle, comando_esc_b("29;40;107;3;0;48;65;$pdf417_ancho;") );	//  Specify the number of columns,  When n=0, automatic processing is set 
			fwrite($handle, comando_esc_b("29;40;107;3;0;48;66;3;") );		//  Specify the number of rows,  When n=0, automatic processing is set  
			fwrite($handle, comando_esc_b("29;40;107;3;0;48;67;2;") );		//  Specify the width of module, Default: n = 3  
			fwrite($handle, comando_esc_b("29;40;107;3;0;48;68;$pdf417_alto;") );		//  Specify the module height, Default: n = 3  
			fwrite($handle, comando_esc_b("29;40;107;4;0;48;69;48;48;") );	//  Specify the error correction level 
			fwrite($handle, comando_esc_b("29;40;107;3;0;48;70;1;") );		//  Selecciona codigo pdf417, Default: m = 0, 0 Select the standard PDF417, 1 Select the simplified PDF417   
			fwrite($handle, comando_esc_b("29;40;107;3;0;48;81;48;") );		//  Print the symbol data in the symbol storage area 
			//fwrite($handle, $salta1linea );
			fwrite($handle, $centro ); fwrite($handle, 'Timbre Electronico SII' ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, 'Res. Numero '.$NumResol.' del '.$FchResol ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, 'Verifique este documento en:' ); fwrite($handle, $salta1linea ); 
			fwrite($handle, $centro ); fwrite($handle, 'www.facturemas.com/fmas' ); //fwrite($handle, $salta1linea ); 
			fwrite( $handle, $salta1linea ); 
			fwrite( $handle, $salta1linea ); 
			fwrite( $handle, $salta1linea ); 
			fwrite( $handle, $salta1linea ); 
							fwrite($handle, $corteparcial );

			fclose($handle); 

// Descarga del archivo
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

		return(1);

	}
	
	function comando_esc_b( $parametro ) {
		$array_reinicia = explode(";",$parametro);	
		$i = mb_substr_count($parametro, ';','UTF-8'); 	
		
		$comando=''; $j=0;
		while ( $j < $i ) { 
			$comando = $comando . chr($array_reinicia[$j]); $j=$j+1;
		}	
		return $comando;	
	}	
	
	function esp_derecha( $dato, $largo ) {
		$larg = mb_strlen($dato,'UTF-8');
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = $dato.' '; $larg++; }	
		}
		return $dato;
	}
	
	function esp_izquierda( $dato, $largo ) {
		$larg = mb_strlen($dato,'UTF-8');
		if ( $larg < $largo ) {
			while ( $larg < $largo ) { $dato = ' '.$dato; $larg++; }	
		}
		return $dato;
	}
		
	function car_especial_b( $entrada ) {
		$entrada = str_replace( 'á', 'a', $entrada );
		$entrada = str_replace( 'é', 'e', $entrada );
		$entrada = str_replace( 'í', 'i', $entrada );
		$entrada = str_replace( 'ó', 'o', $entrada );
		$entrada = str_replace( "ú", 'u', $entrada );
		$entrada = str_replace( "Á", 'A', $entrada );
		$entrada = str_replace( "É", 'E', $entrada );
		$entrada = str_replace( "Í", 'I', $entrada );
		$entrada = str_replace( "Ó", 'O', $entrada );
		$entrada = str_replace( "Ú", 'U', $entrada );
		$entrada = str_replace( "Ñ", 'N', $entrada );
		$entrada = str_replace( "ñ", 'n', $entrada );
		$entrada = str_replace( "°", '', $entrada );
		return $entrada;
	}

?>

