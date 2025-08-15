<?
	//include ("../conectar.php");	
	//include ("../funciones/trae_parametros.php");	
	//include ("../funciones/ean13.php");		
	include ("../funciones/enviar_ftp.php");

	function imprime_factura_esc( $numero_factura, $copias, $tipo_dte, $impresora ) {
	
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
		
		//======================================
		//   	SE BUSCA LA FACTURA
		//======================================
		if ( $numero_factura > 0 ) {
			$consulta = "Select *, facturas.codvendedor as codven from facturas, clientes where facturas.borrado=0 and facturas.numfacturaimpresa=$numero_factura and facturas.tipodte=$tipo_dte and facturas.codcliente=clientes.codcliente";
			$resultado = mysql_query($consulta);
			$lafila=mysql_fetch_array($resultado);
			$tipodte=$lafila["tipodte"];
		}

		if ( 0 < mysql_num_rows($resultado) ) {
		
			$numerofactura=$lafila["numfacturaimpresa"];	
			$boleta=$lafila["boleta"];	
			$fechapdf = $lafila["fecha"];
			$fecha = implota($lafila["fecha"]);
			$dia1=substr($fecha,0,2);
			$mes1=substr($fecha,3,2);
			$mes1=mes($mes1);
			$ano1=substr($fecha,6,4);			
		
			//======================================
			//   	SE BUSCA VENDEDOR
			//======================================	
			$codvendedor=$lafila["codven"];
			if ($codvendedor<>0) {
				$query_vendedor="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
				$res_vendedor=mysql_query($query_vendedor);
				if ( mysql_num_rows($res_vendedor) > 0 ) {
					$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
				} else {
					$nombrevendedor="Sin determinar";						
				}
			} else {
				$nombrevendedor="Sin determinar";						
			}
			$cod_fac=$lafila["codfactura"];
			$consulta_numfilas = "SELECT * FROM factulinea WHERE codfactura=$cod_fac" ;
			$res_numfilas = mysql_query($consulta_numfilas);
			$num_productos = mysql_num_rows($res_numfilas); 
			
			//====================================================
			//    VALIDA SI HAY REFERENCIAS A OTROS DOCUMENTOS
			//====================================================
			$codguia=$lafila["guia"];	
			if ( $codguia>0 ) {
				$busca_factura_ref = "Select * from guias where numdocimpreso=$codguia and borrado=0";
				$result_factura_ref = mysql_query($busca_factura_ref);
				if ( 0 < mysql_num_rows($result_factura_ref) ) { $filas_adicionales=15; } else { $filas_adicionales=0; } 
			}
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

			//=================================
			//   SACA DATOS DE LA IMPRESORA
			//=================================
			$sel_impre = " SELECT * FROM impr_ticket WHERE factura=1";
			$rs_impre=mysql_query($sel_impre); 
			$cont_impr=0;
			$imprimeremoto=param( 'imprimeremoto', 'estado' );
			$dir_doc=$_SERVER['DOCUMENT_ROOT'];
			$dir_doc2=str_replace('/public_html','',$dir_doc);
			$dir_doc2=str_replace('/htdocs','',$dir_doc2);	
			
			while ( $cont_impr < mysql_num_rows($rs_impre) ) {	
	
				$puerto=mysql_result($rs_impre,$cont_impr,"puerto");
				$numcopias=0;
				$imprimeconprtwin=param( 'imprimeconprtwin', 'estado' );
				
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
					$archivo=$directorio.$numero_factura."_".$numcopias.".txt";		
					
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
						$archivo=$directorio.$numero_factura."_".$numcopias.".txt";
						$arch = $numero_factura."_".$numcopias.".txt";
					}
				} else{
					$archivo=$puerto;		
				}	
				
				if ( $impresora>0 ) {
					if ( $impresora==1 ) { $directorio='C:/PrtWrk/PRT1/'; }
					if ( $impresora==2 ) { $directorio='C:/PrtWrk/PRT2/'; }
					if ( $impresora==3 ) { $directorio='C:/PrtWrk/PRT3/'; }
					if ( $impresora==4 ) { $directorio='C:/PrtWrk/PRT4/'; }
					if ( $impresora==5 ) { $directorio='C:/PrtWrk/PRT5/'; }
					if ( $impresora==6 ) { $directorio='C:/PrtWrk/PRT6/'; }
					if ( $impresora==7 ) { $directorio='C:/PrtWrk/PRT7/'; }
					if ( $impresora==8 ) { $directorio='C:/PrtWrk/PRT8/'; }
					if ( $impresora==9 ) { $directorio='C:/PrtWrk/PRT9/'; }		
					$archivo=$directorio.$numero_factura."_".$numcopias.".txt";					
				}				
				
				$handle = fopen( $archivo, "w" );		
				fwrite($handle, $reinicia );
				
				fwrite($handle, comando_esc("27;82;12;") );

				while( $numcopias<$copias ) { 
				
					$paginas=0;
					while( $paginas<2 ) { 
						
						fwrite($handle, $centro ); fwrite($handle, '==========================================' );
						fwrite($handle, $salta1linea ); 
						fwrite($handle, $tamanoletra );
						fwrite($handle, comando_esc("29;33;16;") );
						fwrite($handle, $negrita );
						if ( $tipodte==33 ) {					
							fwrite($handle, $centro ); fwrite($handle, 'R.U.T.: '.$rut_emp.'-'.$dvrut_emp ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $centro ); fwrite($handle, 'FACTURA ELECTRONICA' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $centro ); fwrite($handle, 'Numero '.$numerofactura ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $salta1linea ); 
						}
						if ( $tipodte==34 ) {					
							fwrite($handle, $centro ); fwrite($handle, 'R.U.T.: '.$rut_emp.'-'.$dvrut_emp ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $centro ); fwrite($handle, 'FACTURA NO AFECTA O' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $centro ); fwrite($handle, 'EXENTA  ELECTRONICA' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $centro ); fwrite($handle, 'Numero '.$numerofactura ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $salta1linea ); 
						}
						fwrite($handle, $centro ); fwrite($handle, $nombresucsii_emp ); fwrite($handle, $salta1linea ); 
						fwrite($handle, comando_esc("29;33;0;") );
						fwrite($handle, $centro ); fwrite($handle, '==========================================' );
						fwrite($handle, $salta1linea ); 

						//==========================================================
						//                       IMPRIMIR EMISOR
						//==========================================================
						fwrite($handle, $tamanoletra );
						fwrite($handle, $centro ); fwrite($handle, $razon_emp ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $centro ); fwrite($handle, $razon2_emp ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $centro ); fwrite($handle, $giro_emp ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $centro ); fwrite($handle, $giro2_emp ); fwrite($handle, $salta1linea ); 
						$casamatriz_termica=param( 'casamatriz_termica', 'valor' );	
						fwrite($handle, $centro ); fwrite($handle, $casamatriz_termica.$direc_emp.', '.$comuna_emp ); fwrite($handle, $salta1linea ); 
						
//						fwrite($handle, $centro ); fwrite($handle, 'SUCURSALES: DIEGO PORTALES 911,' ); fwrite($handle, $salta1linea ); 
//						fwrite($handle, $centro ); fwrite($handle, 'MANUEL BULNES 390' ); fwrite($handle, $salta1linea ); 
//						fwrite($handle, $centro ); fwrite($handle, 'KILOMETRO 3 CAMINO FREIRE A VILLARRICA' ); fwrite($handle, $salta1linea ); 
						
						
						fwrite($handle, $centro ); fwrite($handle, 'FONO :'.$fonos_emp ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $centro ); fwrite($handle, $web_emp ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $salta1linea ); 
						
						$codcliente=$lafila["codcliente"];
						$coddireccion=$lafila["coddir"];
						$sel_direccion="SELECT * FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
						$rs_dir=mysql_query($sel_direccion);		
						if ( mysql_num_rows($rs_dir) > 0 ) {		
							$direccion=mysql_result($rs_dir,0,"direccion");
							$direccion=strtoupper( mb_substr( $direccion, 0, 69,'UTF-8') ) ;
							$provincia=mysql_result($rs_dir,0,"dircodprovincia");
							$provincia=strtoupper( mb_substr( $provincia, 0, 29,'UTF-8') ) ;
							$dircodpostal=mysql_result($rs_dir,0,"dircodpostal");
							$dirlocalidad=mysql_result($rs_dir,0,"dirlocalidad");
							$dirlocalidad=strtoupper( mb_substr( $dirlocalidad, 0, 29,'UTF-8') ) ;
							$dirtelefono=mysql_result($rs_dir,0,"dirtelefono");
							$dirmovil=mysql_result($rs_dir,0,"dirmovil");
						} else {
							$direccion="SinDireccion";
							$provincia="SinDireccion";
							$dircodpostal="SinDireccion";
							$dirlocalidad="SinDireccion";
							$dirtelefono="SinDireccion";
							$dirmovil="SinDireccion";
						}
						//===========================================
						//      IMPRIME FECHA
						//===========================================	
						fwrite($handle, $centro ); fwrite($handle, strtoupper($ciudad_emp).', '.$dia1.' de '.$mes1.' de '.$ano1 ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $salta1linea ); 
						fwrite($handle, $apaganegrita );

						//===========================================
						//      IMPRIME NOMBRE DEL CLIENTE
						//===========================================	
						$nom_cliente=car_especial(strtoupper($lafila["nombre"]));
						fwrite($handle, $izquierda ); fwrite($handle, $negrita );fwrite($handle, 'Senor(es)' ); fwrite($handle, $apaganegrita );
						if ( mb_strlen($nom_cliente,'UTF-8')>30 ) {
							$parte1=mb_substr($nom_cliente,0,29,'UTF-8');
							$parte2=mb_substr($nom_cliente,29,'UTF-8');
							fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $parte1 ) ) ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $parte2 ) ) ); fwrite($handle, $salta1linea ); 
						} else {
							fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $nom_cliente ) ) ); fwrite($handle, $salta1linea ); 
						}
							
						//===========================================
						//      IMPRIME DIRECCION
						//===========================================	
						$dir_cliente=car_especial(strtoupper($direccion));
						fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Direccion' ); fwrite($handle, $apaganegrita );
						if ( mb_strlen($dir_cliente,'UTF-8')>30 ) {
							$parte1=mb_substr($dir_cliente,0,29,'UTF-8');
							$parte2=mb_substr($dir_cliente,29,'UTF-8');
							fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $parte1 ) ) ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $parte2 ) ) ); fwrite($handle, $salta1linea ); 
						} else {
							fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $dir_cliente ) ) ); fwrite($handle, $salta1linea ); 
						}
							
						//======================================
						//   	IMPRIME GIRO CLIENTE
						//======================================	
						$girocliente=car_especial($lafila["girocliente"]);	
						fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Giro' ); fwrite($handle, $apaganegrita );
						fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper( mb_substr($girocliente,0,55,'UTF-8')) ) ) ); fwrite($handle, $salta1linea ); 
							
						//===========================================
						//      IMPRIME TELEFONO
						//===========================================	
						fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Fono' ); fwrite($handle, $apaganegrita );
						fwrite($handle, $izquierda ); fwrite($handle, ': '.car_especial($dirtelefono) ); fwrite($handle, $salta1linea ); 
							
						//===========================================
						//      IMPRIME RUT
						//===========================================	
						fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'RUT' ); fwrite($handle, $apaganegrita );
						fwrite($handle, $izquierda ); fwrite($handle, ': '.$lafila["nif"] ); fwrite($handle, $salta1linea ); 

						//===========================================
						//      IMPRIME COMUNA
						//===========================================	
						fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Comuna' ); fwrite($handle, $apaganegrita );
						fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial(strtoupper($dirlocalidad)) ) ) ); fwrite($handle, $salta1linea ); 

						//===========================================
						//      IMPRIME CIUDAD
						//===========================================	
						fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Ciudad' ); fwrite($handle, $apaganegrita );
						fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial(strtoupper($provincia)) ) ) ); fwrite($handle, $salta1linea ); 
							
						//===========================================
						//      IMPRIME CONTACTO
						//===========================================	
						$contacto=$lafila["contactof"];
						fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Contacto' ); fwrite($handle, $apaganegrita );
						fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial($contacto) ) ) ); fwrite($handle, $salta1linea ); 
							
						//===========================================
						//      IMPRIME VENDEDOR
						//===========================================	
						fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Vendedor' ); fwrite($handle, $apaganegrita );
						fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial($nombrevendedor) ) ) ); fwrite($handle, $salta1linea ); 
									
						//===========================================
						//      IMPRIME CONDICIONES DE PAGO
						//===========================================	
						$codfpago=$lafila["codformapagof"]; // Esta es la forma de pago del cliente en la tabla de clientes
						$consulta_fp="select * from formapago where codformapago='$codfpago'";
						$query_formp=mysql_query($consulta_fp);
						$row_fp=mysql_fetch_array($query_formp);
						fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'Condiciones de venta' ); fwrite($handle, $apaganegrita );
						fwrite($handle, $izquierda ); fwrite($handle, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial($row_fp["nombrefp"]) ) ) ); fwrite($handle, $salta1linea ); 
							
						//====================================================
						//           RECUPERA DETALLE DE LA FACTURA
						//====================================================
						$consulta2 = "Select * from factulinea where codfactura=".$lafila["codfactura"]." order by numlinea";
						$resultado2 = mysql_query($consulta2);
							
						$contador=0; $importe=0;
						$totpreciosconiva=0; $totsubtotal = 0; $totiva = 0; $totimpto_ben = 0;		
						$ivai=$lafila["iva"];
						$subtot_excento = 0;
						$subtot_noexcento = 0;				
						$tot_impto = 0;				
							
						//=====================================================
						//     SI EXISTE REFERENCIA A UNA GUIA DE DESPACHO
						//=====================================================
						$codguia=$lafila["guia"];	
						if ( $codguia>0 ) {
							$busca_factura = "Select * from guias where numdocimpreso=$codguia and borrado=0";
							$result_factura = mysql_query($busca_factura);
							$fecha_dte = mysql_result($result_factura,0,"fecha");
							$tipo_dtef = mysql_result($result_factura,0,"tipodte");
							if ( $tipo_dtef==56 ) { $nombre_dte = "Nota de debito electronica"; }
							if ( $tipo_dtef==52 ) { $nombre_dte = "Guia de despacho electronica"; }
							if ( $tipo_dtef==61 ) { $nombre_dte = "Nota de credito electronica"; }
							if ( $tipo_dtef==33 ) { $nombre_dte = "Factura electronica"; }
							if ( $tipo_dtef==34 ) { $nombre_dte = "factura excenta electronica"; }

							fwrite($handle, $izquierda ); fwrite($handle, 'DOCUMENTOS DE REFERENCIA' ); 
							fwrite($handle, $izquierda ); fwrite($handle, 'Tipo Documento : '.$nombre_dte ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, 'Folio : '.$codguia.'   Fecha : '.$fecha_dte ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, 'Razón referencia : Factura Guía de Despacho' ); fwrite($handle, $salta1linea ); 
						}

						//===========================================
						//      ENCABEZADOS DE DETALLE
						//===========================================	
						fwrite($handle, $salta1linea ); 
						fwrite($handle, $negrita );
						fwrite($handle, $izquierda ); fwrite($handle, "ARTICULO    CANT      UNIDAD         VALOR" ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $izquierda ); fwrite($handle, '==========================================' ); fwrite($handle, $salta1linea );
						fwrite($handle, $apaganegrita );
						while ( $contador < mysql_num_rows($resultado2) ) {
						
							$codarticulo=mysql_result($resultado2,$contador,"codigo");
							$codfamilia=mysql_result($resultado2,$contador,"codfamilia");		
							$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codarticulo ";
							$rs_articulos=mysql_query($sel_articulos);
								
							if ( 0 < mysql_num_rows($rs_articulos) ) {
								$acotado = mb_substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45,'UTF-8');
								$referencia = mysql_result($rs_articulos,0,"referencia");
								$imptobencina=mysql_result($rs_articulos,0,"impuesto");	
								$excento=mysql_result($rs_articulos,0,"excento");	
							} else {
								$acotado = "No existe producto";
								$referencia = "Codigo";
								$imptobencina = 0;	
							}
								
							$precio=mysql_result($resultado2,$contador,"precio");	
							$importe=mysql_result($resultado2,$contador,"importe");
							$cantidad=mysql_result($resultado2,$contador,"cantidad");
							$cod_impto=mysql_result($resultado2,$contador,"cod_impto");	
							$por_impto=mysql_result($resultado2,$contador,"por_impto");	
							$ret_impto=mysql_result($resultado2,$contador,"ret_impto");	
							$refemayuscula=strtoupper($referencia);

							//===========================================
							//  IMPRIME DESCRIPCION
							//===========================================	
							if ( $refemayuscula<>'GLOSA' ) {
								$descri = utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper(mb_substr($acotado,0,40,'UTF-8')) ) );
								fwrite($handle, $izquierda ); fwrite($handle, car_especial($descri) ); 
							} else {	
								$acotado=mysql_result($resultado2,$contador,"glosa");
								$descri = utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper(mb_substr($acotado,0,400,'UTF-8')) ) );
								fwrite($handle, $izquierda ); fwrite($handle, car_especial($descri) ); 
							}	
							
							//========================================================================
							// CALCULA EL MONTO DEL DESCUENTO DEL PRODUCTO A PARTIR DEL %
							//========================================================================
							$dcto_prod=mysql_result($resultado2,$contador,"dcto");
							$monto_dcto = number_format( $cantidad * $precio * ( $dcto_prod/100 ),0,"","");
							
							//========================================================================
							// ACUMULA TOTAL EXCENTO O NETO CON DESCUENTO
							//========================================================================
							if ( $excento==1 ) {
								$subtot_excento = $subtot_excento + ( $cantidad * $precio ) - $monto_dcto;	
							} else {
								$subtot_noexcento = $subtot_noexcento + ( $cantidad * $precio ) - $monto_dcto;	
							}
							fwrite($handle, $salta1linea );
							
							//========================================================================
							// ACUMULA MONTO TOTAL DEL IMPUESTO CON DCTO AL ARTICULO PORQUE EL PRECIO
							// DEL ARTOICULO YA TIENE DCTO.
							//========================================================================
							if ( $cod_impto>0 ) {
								$tot_impto = $tot_impto + ( ( ( $cantidad * $precio ) * $por_impto ) / 100 );
							}					
							
							//===========================================
							//  IMPRIME REFERENCIA
							//===========================================
							$refe_com=car_especial(mb_substr($refemayuscula,0,11,'UTF-8'));
							$largdatao=mb_strlen( $refe_com,'UTF-8' );
							$blancos='                              ';
							$blancos_com=mb_substr($blancos,0,12-$largdatao,'UTF-8');
							if ( $refemayuscula<>'GLOSA' AND $refemayuscula<>'glosa' ) {
								fwrite($handle, $izquierda ); fwrite($handle, $refe_com ); 
								fwrite($handle, $blancos_com ); 
							} else {
								fwrite($handle, $izquierda ); fwrite($handle, '' ); 
							}

							//===========================================
							//  IMPRIME CANTIDAD
							//===========================================	
							$numero_decimales=param( 'NUMERO_DECIMALES_PDF', 'valor' );	
							$cant_item=mysql_result($resultado2,$contador,"cantidad");
							$cant_item=number_format($cant_item,$numero_decimales,".",",");
							$largdatao=mb_strlen( $cant_item,'UTF-8' );
							$blancos_com=mb_substr($blancos,0,10-$largdatao,'UTF-8');
							if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
								fwrite($handle, $izquierda ); fwrite($handle, $cant_item ); 
								fwrite($handle, $blancos_com ); 
							} else {
								fwrite($handle, $izquierda ); fwrite($handle, '' ); 
							}
						
							//===========================================
							//  IMPRIME PRECIO
							//===========================================		
							$precio_form=number_format($precio,2,",",".");
							$largdatao=mb_strlen( $precio_form,'UTF-8' );
							$blancos_com=mb_substr($blancos,0,12-$largdatao,'UTF-8');
							if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
								fwrite($handle, $izquierda ); fwrite($handle, $precio_form ); 
								fwrite($handle, $blancos_com ); 
							} else {
								fwrite($handle, $izquierda ); fwrite($handle, '' );  
							}
								
							//===========================================
							//  IMPRIME DESCUENTO
							//===========================================		
							if ( mysql_result($resultado2,$contador,"dcto")==0 ) {
								fwrite($handle, $izquierda ); fwrite($handle, '' ); 
							} else { 
								fwrite($handle, $izquierda ); fwrite($handle, mysql_result($resultado2,$contador,"dcto") . ' %' );  
							}
						
							//===========================================
							//  IMPRIME TOTAL
							//===========================================	
							$impr_esc=number_format($importe,0,",",".");
							if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
								fwrite($handle, $derecha ); fwrite($handle, $impr_esc );  
							} else {	
								fwrite($handle, $derecha ); fwrite($handle, '' ); 
							}
							fwrite($handle, $salta1linea ); 
				
							$contador++;
						}
						
						//========================================================================
						//     CALCULAMOS EL PRECIO CON IVA A PARTIR DEL NETO MAS IMPTOS
						//========================================================================
						$totiva = ( $subtot_noexcento * 119 / 100 ) + $tot_impto;
						
						//========================================================================
						//     CALCULAMOS % DE DESCUENTO GLOBAL RESPECTO TOTAL NETO
						//========================================================================
						$dcto=$lafila["descuentototal"];
						if ( $subtot_noexcento>0 ) {
							$porc_desc = ( $dcto * 100 ) / $subtot_noexcento;
						} else {	
							if ( $subtot_excento>0 ) {
								$porc_desc = ( $dcto * 100 ) / $subtot_excento;
							} else {
								$porc_desc = 0;
							}				
						}				
						
						//========================================================================
						//     CALCULAMOS IMPTOS MENOS DCTO GLOBAL
						//========================================================================
						$tot_impto = number_format( $tot_impto - ( $tot_impto*$porc_desc/100 ), 0, "", "." );
						
						//========================================================================
						//  CALCULAMOS TOTAL CON IVA MENOS DCTO GLOBAL E IMPTO
						//========================================================================
						$totiva_sin = $totiva - ( $totiva*$porc_desc/100 ) - $tot_impto;	
					
						//========================================================================
						//  CALCULAMOS PRECIO TOTAL NETO A PARTIR DE PRECIO CONIVA
						//========================================================================
						$baseimp = $totiva_sin * 100 / 119;
						$subtot_noexcento_dcto = $baseimp;
						$MontoNeto = $baseimp;
						
						//========================================================================
						//  CALCULAMOS EL IVA
						//========================================================================
						$totiva = ( $baseimp * 19 ) / 100;
						
						//========================================================================
						//  CALCULAMOS SUBTOTAL EXCENTO 
						//========================================================================
						$subtot_excento_dcto = $subtot_excento - (( $subtot_excento * $porc_desc ) /100 );	
						$subtot_excento_dcto = $subtot_excento;	
						
						//========================================================================
						//  CALCULAMOS EL TOTAL
						//========================================================================
						$MontoTotal = $baseimp + $totiva + $tot_impto + $subtot_excento;

						//========================================================================
						//  FORMATEAMOS VALORES PARA IMPRIMIR
						//========================================================================
						$ValorIVA = number_format($totiva,0,",",".");	
						
						$ancho_tot=$ancho_codigo+$ancho_cant+$ancho_precio+$ancho_dcto;
						$ancho_totales=$ancho_total;
						//===========================================
						//            IMPRIME SUB TOTAL
						//===========================================
						if ( $dcto>0 ) {
							fwrite($handle, $salta1linea );
							fwrite($handle, $derecha ); fwrite($handle, 'Sub Total :'.number_format($subtot_noexcento,0,",",".") ); fwrite($handle, $salta1linea ); 
						} else {
							fwrite($handle, $salta1linea ); 
						}
								
						//===========================================
						//     IMPRIME % DESCUENTO y MONTO DCTO.
						//===========================================
						if ( $totpreciosconiva>0 ) {
							$porc_desc = ( $dcto * 100 ) / $totpreciosconiva;
						} else {	
							$porc_desc = 0;
						}
						if ( $dcto>0 ) {
							fwrite($handle, $derecha ); fwrite($handle, 'Descuento :'.number_format($dcto,0,",",".") ); fwrite($handle, $salta1linea ); 
						}	
						
						//===========================================
						//      		IMPRIME NETO
						//===========================================
						if ( $subtot_noexcento_dcto>0 ) {
							fwrite($handle, $derecha ); fwrite($handle, 'Monto Neto :'.number_format($subtot_noexcento_dcto,0,",",".") ); fwrite($handle, $salta1linea ); 
						}			

						//===========================================
						//        IMPRIME MONTO EXCENTO SI > 0
						//===========================================
						if ( $subtot_excento>0 ) {
							fwrite($handle, $derecha ); fwrite($handle, 'Monto Exento :'.number_format($subtot_excento,0,",",".") ); fwrite($handle, $salta1linea ); 
						}			
						
						//===========================================
						//        IMPRIME IMPUESTOS SI > 0
						//===========================================
						if ( $tot_impto>0 ) {
							fwrite($handle, $derecha ); fwrite($handle, 'Otros Imptos :'.number_format($tot_impto,0,",",".") ); fwrite($handle, $salta1linea ); 
						}			
					
						//===========================================
						//      		IMPRIME IVA 
						//===========================================
						if ( $totiva>0 and $subtot_noexcento_dcto>0 ) {
							fwrite($handle, $derecha ); fwrite($handle, 'IVA(19%) :'.number_format($totiva,0,",",".") ); fwrite($handle, $salta1linea ); 
						}
						
						//===========================================
						//              IMPRIME TOTAL 
						//===========================================
						fwrite($handle, $salta1linea );
						fwrite($handle, comando_esc( '29;33;1;' ) );
						fwrite($handle, $derecha ); fwrite($handle, 'Monto Total :'.number_format($MontoTotal,0,",",".") ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $tamanoletra );
						fwrite($handle, $apaganegrita );
						
						//===========================================
						//   IMPRIME ORDEN DE COMPRA / OBSERVACION 
						//===========================================
						$oc_observacion=$lafila["comentario"];				
						if ( $oc_observacion<>'' ) {
							$indice_o=0;
							$largo_fila=0;
							$largo_o=mb_strlen( $oc_observacion );
							fwrite($handle, $salta1linea );
							fwrite($handle, $izquierda ); fwrite($handle, $negrita ); fwrite($handle, 'OC/OBSERVACION :' ); fwrite($handle, $apaganegrita ); fwrite($handle, $salta1linea );
							
							$lineas_obs=split(";",$oc_observacion);
							foreach ( $lineas_obs as $v ) {
								fwrite($handle, $izquierda );
								fwrite($handle, utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial_b($v) ) ) );
								fwrite($handle, $salta1linea );
							}
							
							//while ( $indice_o < $largo_o ) {
							//	fwrite($handle, utf8_decode( iconv( "iso-8859-9", "utf-8", car_especial($oc_observacion[$indice_o]) ) ) ); 
							//	if ( $largo_fila==41 ) {
							//		fwrite($handle, $salta1linea );
							//		fwrite($handle, $izquierda );							
							//		$largo_fila=0;
							//	}	
							//	$indice_o++;
							//	$largo_fila++;
							//}
							
							
							//fwrite($handle, $salta1linea ); 
						}	
				
						//===========================================
						//              IMPRIME CEDENTE 
						//===========================================
						fwrite($handle, $salta1linea ); 
						if ( $paginas==0 ) { 
							fwrite($handle, $izquierda ); fwrite($handle, 'Nombre:___________________________________' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, 'Rut:_________________ Fecha:______________' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, 'Recinto:__________________________________' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $salta1linea ); 
							fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, 'Firma:____________________________________' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, comando_esc("29;33;0;") );
							fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, 'El acuse de recibo que se declara en este ' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, 'acto, de acuerdo a lo dispuesto en la     ' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, 'letra b) del Art. 4 y la letra c) del Art.' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, '5to de la Ley 19.983, acredita que la     ' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, 'entrega de mercaderia(s) o servicio(s)    ' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, $izquierda ); fwrite($handle, 'prestado(s) ha(n) sido recibido(s).       ' ); fwrite($handle, $salta1linea ); 
							fwrite($handle, comando_esc("29;33;0;") );
							fwrite($handle, $salta1linea );
						}	
						
						//===========================================
						//       LECTURA DE TED PARA CODIFICAR
						//===========================================
						$fp = fopen( $dir_doc.'/fm/xml_dte/dte/DTE_'.$tipodte.'_'.$numerofactura.'_'.$fechapdf.'_TED.xml', "r" );
						$paracodificar = fread($fp, filesize( $dir_doc.'/fm/xml_dte/dte/DTE_'.$tipodte.'_'.$numerofactura.'_'.$fechapdf.'_TED.xml' ) );
						fclose($fp);
						
						$desa=param( 'AMBIENTE', 'valor' );	
						if ( $desa==1 ) {
							$NumResol=0;
							$FchResol=param( 'FECHARESCERTIFICACION', 'valor' );
						} else {		
							$NumResol=param( 'resolucion', 'valor' );			
							$FchResol=param( 'FECHARESOLUCION', 'valor' );
						}

						//======================================
						//       IMPRIME CODIGO PDF417
						//======================================
						fwrite($handle, $reinicia );
												
						$largo_codigo=mb_strlen( $paracodificar )+3;
							
						$pL=$largo_codigo%256;
						if ( $pL==0 ) { $pH=(int)($largo_codigo/256); }
						else { $pH=(int)($largo_codigo/256); }
							
						$pdf417_ancho=param( 'pdf417_ancho', 'valor' );
						$pdf417_alto=param( 'pdf417_alto', 'valor' );
							
						fwrite($handle, comando_esc("29;40;107;$pL;$pH;48;80;48;") );	//  Store the received data in the symbol storage area 
						fwrite($handle, $paracodificar );				
						fwrite($handle, comando_esc("29;40;107;3;0;48;65;$pdf417_ancho;") );	//  Specify the number of columns,  When n=0, automatic processing is set 
						fwrite($handle, comando_esc("29;40;107;3;0;48;66;3;") );		//  Specify the number of rows,  When n=0, automatic processing is set  
						fwrite($handle, comando_esc("29;40;107;3;0;48;67;2;") );		//  Specify the width of module, Default: n = 3  
						fwrite($handle, comando_esc("29;40;107;3;0;48;68;$pdf417_alto;") );		//  Specify the module height, Default: n = 3  
						fwrite($handle, comando_esc("29;40;107;4;0;48;69;48;48;") );	//  Specify the error correction level 
						fwrite($handle, comando_esc("29;40;107;3;0;48;70;0;") );		//  Selecciona codigo pdf417, Default: m = 0, 0 Select the standard PDF417, 1 Select the simplified PDF417   
						fwrite($handle, comando_esc("29;40;107;3;0;48;81;48;") );		//  Print the symbol data in the symbol storage area 
						fwrite($handle, $salta1linea );
						fwrite($handle, $centro ); fwrite($handle, 'Timbre Electronico SII' ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $centro ); fwrite($handle, 'Res. Numero '.$NumResol.' del '.$FchResol ); fwrite($handle, $salta1linea ); 
						fwrite($handle, $centro ); fwrite($handle, 'Verifique este documento en: www.sii.cl' ); fwrite($handle, $salta1linea ); 
						if ( $paginas==0 ) { 
							fwrite($handle, $derecha ); fwrite($handle, 'CEDIBLE' ); fwrite($handle, $salta1linea ); 
						}
						$paginas=$paginas+1;
						if ( $paginas==1 ) {
							fwrite($handle, $salta1linea );
							fwrite($handle, $salta1linea );
							fwrite($handle, $salta1linea );
							fwrite($handle, $salta1linea );
							fwrite($handle, $reinicia );
							fwrite($handle, $corteparcial );
						}
					}
					$numcopias=$numcopias+1;
					fwrite($handle, $salta1linea );
					fwrite($handle, $salta1linea );
					fwrite($handle, $salta1linea );
					fwrite($handle, $salta1linea );
					fwrite($handle, $reinicia );
					fwrite($handle, $corteparcial );
				}
				fclose($handle); 
				$cont_impr=$cont_impr+1;
				
				if (1==$imprimeremoto) {
					$servidorremoto=param( 'servidorremoto', 'valor' );
					enviar_archivo( $servidorremoto, $userftp, 'mp5252', $dir_doc2.'/PrtWrk//', '', $arch, $arch );
				}
			}		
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
	
	?><script>
		window.close();
	</script><?		
	
	function car_especial( $entrada ) {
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

<html>
	<head>
	</head>
	<body>
	</body>
</html>