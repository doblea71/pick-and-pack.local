<?php

	function genera_dte_boleta_timbrado( $numfolio, $tipo_dte, $user_j ) {	

		include( "../funciones/trae_parametros.php" ); 
	
		//====================================================================
		//                          Datos del Emisor
		//====================================================================
		$RUTdelEmisor=param( 'RUT', 'valor' )."-".param( 'DVRUT', 'valor' );
		$RznSocialEmisor=param( 'RAZONSOCIAL', 'valor' );
		$GiroEmisor=param( 'GIROEMISOR', 'valor' );
		$Acteconomica=param( 'ACTIVIDADECO', 'valor' );
		$CdgSIISucursal=param( 'SUCURSALSII', 'valor' );
		$DireccionOrigen=param( 'DIRECCION', 'valor' );
		$ComunaOrigen=param( 'COMUNAORIGEN', 'valor' );
		$CiudadOrigenDoc=param( 'CIUDADORIGEN', 'valor' );
		$FchResol=param( 'FECHARESOLUCION', 'valor' );
		$RutEnvia=param( 'RUTENVIA', 'valor' )."-".param( 'DVRUTENVIA', 'valor' );
		
		//====================================================================
		//                   Datos del Receptor ( Cliente )
		//====================================================================
		$consulta = "Select * from facturas, clientes where facturas.boleta=$numfolio and facturas.tipodte=$tipo_dte and  facturas.codcliente=clientes.codcliente";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);

		$codcliente=utf8_decode($lafila["codcliente"]);
		$coddireccion=utf8_decode($lafila["coddir"]);
		$sel_direccion="SELECT * FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
		$rs_dir=mysql_query($sel_direccion);		
		if ( mysql_num_rows($rs_dir) > 0 ) {		
			$DirReceptor=car_xml_b(strtoupper(mysql_result($rs_dir,0,"direccion")));
			$DirReceptor=strtoupper( substr( $DirReceptor, 0, 69 ) ) ;
			$CiudadReceptor=utf8_decode(mysql_result($rs_dir,0,"dircodprovincia"));
			$CiudadReceptor=strtoupper( substr( $CiudadReceptor, 0, 19 ) ) ;
			$dircodpostal=utf8_decode(mysql_result($rs_dir,0,"dircodpostal"));
			$CmnaReceptor=utf8_decode(mysql_result($rs_dir,0,"dirlocalidad"));
			$CmnaReceptor=strtoupper( substr( $CmnaReceptor, 0, 19 ) ) ;
			$dirtelefono=utf8_decode(mysql_result($rs_dir,0,"dirtelefono"));
			$dirmovil=utf8_decode(mysql_result($rs_dir,0,"dirmovil"));
		} else {
			$DirReceptor="SinDireccion";
			$CiudadReceptor="SinDireccion";
			$dircodpostal="SinDireccion";
			$CmnaReceptor="SinDireccion";
			$dirtelefono="SinDireccion";
			$dirmovil="SinDireccion";
		}
		$RUTReceptor=utf8_decode($lafila["nif"]);
		$RUTReceptor=str_replace( ".", "", $RUTReceptor ) ;
		$RUTReceptor='1-9' ;		
		
		//$GiroReceptor=utf8_decode($lafila["girocliente"]);
		$GiroReceptor=car_xml_b($lafila["girocliente"]);
		$GiroReceptor=substr( $GiroReceptor, 0, 40 );
		
		$RznSocialRecep=$lafila["nombre"];
		$RznSocialRecep=car_xml_b( $RznSocialRecep );
		$RznSocialRecep=strtoupper( substr( $RznSocialRecep, 0, 40 ) ) ;
		//$RznSocialRecep=utf8_decode($RznSocialRecep );  // de UTF-8 a ISO-8859-1
		//$RznSocialRecep=utf8_encode($RznSocialRecep );  // de ISO-8859-1 a UTF-8
		$RznSocialRecep='Cliente Boleta';		
		
		//====================================================================
		//                          Calcula Totales
		//====================================================================
		$consulta2 = "Select * from factulinea where codfactura=".utf8_decode($lafila["codfactura"])." order by numlinea ASC";
		$resultado2 = mysql_query($consulta2);
		$subtot_excento=0;
		$subtot_noexcento=0;
		$contador=0;
		while ( $contador < mysql_num_rows($resultado2) ) {
			$codarticulo=utf8_decode(mysql_result($resultado2,$contador,"codigo"));
			$descripcion_articulo_be=utf8_decode(mysql_result($resultado2,$contador,"glosa"));
			$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codarticulo ";
			$rs_articulos=mysql_query($sel_articulos);
				
			$excento=utf8_decode(mysql_result($rs_articulos,0,"excento"));
			if ( $contador==0 ) {
				$descripcion_articulo = utf8_decode( substr(mysql_result($rs_articulos,0,"descripcion"), 0, 40) );
				//$descripcion_articulo = mysql_result($rs_articulos,0,"descripcion");
				//$descripcion_articulo = substr($descripcion_articulo, 0, 40);
				$descripcion_articulo = car_xml_b( $descripcion_articulo );
			}		

			$importe=utf8_decode(mysql_result($resultado2,$contador,"importe"));
			$importe_iva=utf8_decode(mysql_result($resultado2,$contador,"importe_iva"));
			if ( $excento==1 ) {
				$subtot_excento = $subtot_excento + $importe_iva;					// Acumula el valor total sin IVA de productos excentos	
			} else {
				$subtot_noexcento = $subtot_noexcento + $importe_iva;			// Acumula el valor total con IVA de productos NO excentos	
			}
			$contador++;
		}
		$ivai=utf8_decode($lafila["iva"]);		
		$dcto=utf8_decode($lafila["descuentototal"]);

		// CALCULA PORCENTAJE DE DCTO 
		if ( $dcto>0 ) {
			$pdesc = ( $dcto * 100 ) / $subtot_noexcento;
			//$pdesc = number_format( $pdesc, 2, ",", "" );
		} else {
			$pdesc = 0;
		}	
		$MontoNetoExc = number_format( $subtot_excento,0,",","");		
		
		if ( $subtot_noexcento>0 ) {
			$subtot_noexcento_dcto = $subtot_noexcento - $dcto;
			$MontoNeto = number_format( $subtot_noexcento_dcto,0,",","");		
		} else {
			$MontoNeto = 0;	
			$subtot_noexcento_dcto = 0;	
		}
		
		//========================================================================
		//  CALCULAMOS PRECIO TOTAL NETO A PARTIR DE PRECIO CONIVA
		//========================================================================
		$MontoNeto = $subtot_noexcento_dcto * 100 / 119;						
		$MontoNeto = number_format( $MontoNeto,0,",","");
		
		$totiva = $MontoNeto*($ivai/100);
		$totiva = number_format( $totiva,0,",","");		
		
		//$MontoTotal = $MontoNeto + $totiva + $subtot_excento;	
		$MontoTotal = number_format($subtot_noexcento_dcto + $subtot_excento,0,",","");	
		$ValorIVA = $totiva;	

		$Razon_referencia = $lafila["observacion"];		
		
		//====================================================================
		//               SE LLENAN LAS VARIABLES DEL DOCUMENTO
		//====================================================================
		$Tipo_de_DTE = $tipo_dte;			
		$Folio_DTE = $numfolio;						// Folio del documento autorizado por el SII
		$FchEmisDoc = utf8_decode($lafila["fecha"]);			// Fecha de emision contable del documento AAAA-MM-DD
		
		$nombre_doc_ted = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_TED.xml';
		$nombre_doc_caratula = 'boletas/DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_caratula.xml';
		$nombre_doc = 'boletas/DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_timbrado.xml';
		$nombre_doc_firmado = 'boletas/DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_firmado.xml';
		
		//====================================================================
		//    CALCULO DE LA FIRMA PARA EL TIMBRE ELECTRONICO DEL DTE (TED)
		//====================================================================
		$timestamp = date( "Y-m-d" ).'T'.date( "H:i:s" );

		//====================================================================
		//                          LECTURA DEL CAF
		//====================================================================
		
		$dir_doc=$_SERVER['DOCUMENT_ROOT'];
        $dir_doc2=str_replace('/public_html','',$dir_doc);
        $dir_doc2=str_replace('/htdocs','',$dir_doc2);
		
		$query =" SELECT * FROM sii_folios WHERE tipodte=$Tipo_de_DTE AND $numfolio>=inicio AND $numfolio<=fin ";
		$rs_query=mysql_query($query);
		if ( mysql_num_rows($rs_query) > 0 ) {
			$inicio=mysql_result($rs_query,0,"inicio");
			$fin=mysql_result($rs_query,0,"fin");
			$fecha_carga=mysql_result($rs_query,0,"fecha_carga");
			$archivo_caf=$dir_doc2.'/xmlsec/bin/caf_'.$Tipo_de_DTE.'_'.$inicio.'_'.$fin.'_'.$fecha_carga.'_.xml';	
			$archivo_llave=$dir_doc2.'/xmlsec/bin/llave_privada_'.$Tipo_de_DTE.'_'.$inicio.'_'.$fin.'_'.$fecha_carga.'_.pem';	
		}
		
		if ( file_exists( $archivo_caf ) ) {
			$fp = fopen( $archivo_caf, "r" );
			$caf_sii = fread($fp, filesize( $archivo_caf ) );
			fclose($fp);
		} else {
			?><script>
				alert( "No existe CAF, debe generar CAF y Llave privada..." );
				window.close();
			</script><?	
			exit;
		}	
		
		//==============================================================================
		//  Para generar el TED se eliminan los saltos de linea y blancos entre tags
		//==============================================================================
		$mensaje = '<DD><RE>'.$RUTdelEmisor.'</RE><TD>'.$Tipo_de_DTE.'</TD><F>'.$Folio_DTE.'</F><FE>'.$FchEmisDoc.'</FE><RR>'.$RUTReceptor.'</RR><RSR>'.$RznSocialRecep.'</RSR><MNT>'.$MontoTotal.'</MNT><IT1>'.$descripcion_articulo_be.'</IT1>';
		$mensaje.= $caf_sii;
		$mensaje.= '<TSTED>'.$timestamp.'</TSTED></DD>';	
		//$mensaje = car_xml22($mensaje);

		//==============================================================================
		//    LECTURA DE LLAVE PRIVADA ENTREGADA POR SII DESDE ARCHIVO EN FORMATO PEM
		//==============================================================================
		if ( file_exists( $archivo_llave ) ) {
			$fp = fopen( $archivo_llave, "r" );
			$priv_key = fread($fp, filesize( $archivo_llave ) );
			fclose($fp);
			$pkeyid = openssl_get_privatekey($priv_key);
		} else {
			?><script>
				alert( "No existe llave privada, debe generar CAF y Llave privada..." );
				window.close();
			</script><?	
			exit;
		}	
		
		//==============================================================================
		//               GENERA LA FIRMA DIGITAL CON LA LLAVE PRIVADA
		//==============================================================================
		//$mensaje=utf8_decode($mensaje);
		$firmaTED = null;	
		if ( openssl_sign( $mensaje, $firmaTED, $pkeyid ) ) {

			$firmaTED = base64_encode($firmaTED);
			openssl_free_key($pkeyid);
			
		} else {
			echo "No se genero la firma...";
		}

		//====================================================================
		//             SE GENERA TED PARA CODIFICARLO EN PDF417
		//====================================================================
		$ted_para_pdf417 = '<TED version="1.0">'.$mensaje.'<FRMT algoritmo="SHA1withRSA">'.$firmaTED.'</FRMT></TED>';
		file_put_contents( $dir_doc.'/fm/xml_dte/boletas//'.$nombre_doc_ted, $ted_para_pdf417 );
	
		//====================================================================
		//                            INICIO DTE
		//====================================================================
		$xml = new DomDocument('1.0', 'ISO-8859-1');
		$DTE=$xml->createElement('DTE');

		$atributo=$xml->createAttribute('xmlns');
		$atributo->value = 'http://www.sii.cl/SiiDte';
		$resultado=$DTE->appendChild($atributo);	
		
		$atributo=$xml->createAttribute('version');
		$atributo->value = '1.0';
		$resultado=$DTE->appendChild($atributo);	
		
		$resultado=$xml->appendChild($DTE);					
							
			$Documento=$xml->createElement('Documento');
			$atributo=$xml->createAttribute('ID');
			$atributo->value = 'F'.$Folio_DTE.'T'.$Tipo_de_DTE;
			$resultado=$Documento->appendChild($atributo);	
			$resultado=$DTE->appendChild($Documento);

				$Encabezado=$xml->createElement('Encabezado');
				$resultado=$Documento->appendChild($Encabezado);
					
					$IdDoc=$xml->createElement('IdDoc');
					$resultado=$Encabezado->appendChild($IdDoc);
						
						$TipoDTE=$xml->createElement('TipoDTE', $Tipo_de_DTE );
						$resultado=$IdDoc->appendChild($TipoDTE);

						$Folio=$xml->createElement('Folio', $Folio_DTE );
						$resultado=$IdDoc->appendChild($Folio);

						$FchEmis=$xml->createElement('FchEmis', $FchEmisDoc );
						$resultado=$IdDoc->appendChild($FchEmis);

						$IndServicio=$xml->createElement('IndServicio', 3 );
						$resultado=$IdDoc->appendChild($IndServicio);

						$FchVenc=$xml->createElement('FchVenc', $FchEmisDoc );
						$resultado=$IdDoc->appendChild($FchVenc);
						
						// El objetivo del indicador es  identificar el tipo de transacción
						// 1 Boletas de servicios periódicos
						// 2 Boletas de servicios periódicos domiciliarios 
						// 3 Boletas de venta y servicios 
						// 4 Boleta de Espectáculo emitida por cuenta de Terceros 

						//$FmaPago=$xml->createElement('FmaPago', 1 );
						//$resultado=$IdDoc->appendChild($FmaPago);

						//$FchCancel=$xml->createElement('FchCancel', $FchEmisDoc );
						//$resultado=$IdDoc->appendChild($FchCancel);


					$Emisor=$xml->createElement('Emisor');
					$resultado=$Encabezado->appendChild($Emisor);
						
						$RUTEmisor=$xml->createElement('RUTEmisor', $RUTdelEmisor);
						$resultado=$Emisor->appendChild($RUTEmisor);

						//$RznSoc=$xml->createElement('RznSoc', utf8_decode( $RznSocialEmisor ) );
						$RznSocEmisor=$xml->createElement('RznSocEmisor', car_xml_b( $RznSocialEmisor ) );
						$resultado=$Emisor->appendChild($RznSocEmisor);

						$GiroEmisor_d=$xml->createElement('GiroEmisor', $GiroEmisor );
						$resultado=$Emisor->appendChild($GiroEmisor_d);

						//$Acteco=$xml->createElement('Acteco', $Acteconomica );
						//$resultado=$Emisor->appendChild($Acteco);

						$CdgSIISucur=$xml->createElement('CdgSIISucur', $CdgSIISucursal );
						$resultado=$Emisor->appendChild($CdgSIISucur);

						$DirOrigen=$xml->createElement('DirOrigen', $DireccionOrigen );
						$resultado=$Emisor->appendChild($DirOrigen);
								
						$CmnaOrigen=$xml->createElement('CmnaOrigen', $ComunaOrigen );
						$resultado=$Emisor->appendChild($CmnaOrigen);

						$CiudadOrigen=$xml->createElement('CiudadOrigen', $CiudadOrigenDoc );
						$resultado=$Emisor->appendChild($CiudadOrigen);

					$Receptor=$xml->createElement('Receptor');
					$resultado=$Encabezado->appendChild($Receptor);
						
						$RUTRecep=$xml->createElement('RUTRecep', $RUTReceptor );
						$resultado=$Receptor->appendChild($RUTRecep);
						
						/*		
						Cuerpo numérico, guión y dígito 
						verificador alfanumérico entre 0 y 
						9  o  K. Debe venir un 0, cuando 
						el cliente se identifica sólo con 
						código interno. 
						 
						Sólo en caso de Boletas de 
						Ventas y Servicios no periódicos 
						ni Domiciliarios, en caso de no 
						contar con el RUT o código 
						interno del cliente, se debe 
						utilizar el RUT genérico 
						66666666-6 
						*/
						
						$RznSocRecep=$xml->createElement('RznSocRecep', 'RUT GENERICO' );
						$resultado=$Receptor->appendChild($RznSocRecep);

						/*

						$GiroRecep=$xml->createElement('GiroRecep', $GiroReceptor );
						$resultado=$Receptor->appendChild($GiroRecep);

						$DirRecep=$xml->createElement('DirRecep', $DirReceptor );
						$resultado=$Receptor->appendChild($DirRecep);

						$CmnaRecep=$xml->createElement('CmnaRecep', $CmnaReceptor );
						$resultado=$Receptor->appendChild($CmnaRecep);

						$CiudadRecep=$xml->createElement('CiudadRecep', $CiudadReceptor );
						$resultado=$Receptor->appendChild($CiudadRecep);
						
						
					$RUTSolicita=$xml->createElement('RUTSolicita', $RutEnvia );
					$resultado=$Encabezado->appendChild($RUTSolicita);
					*/
					
					$Totales=$xml->createElement('Totales');
					$resultado=$Encabezado->appendChild($Totales);

						
						if ( $MontoNeto>0  ) {	
							$MntNeto=$xml->createElement('MntNeto', $MontoNeto );
							$resultado=$Totales->appendChild($MntNeto);
						}
						/*	
						if ( $MontoNetoExc>0  ) {	
							$MntExe=$xml->createElement('MntExe', $MontoNetoExc );
							$resultado=$Totales->appendChild($MntExe);
						}
							
						if ( $MontoNeto>0  ) {	
							$TasaIVA=$xml->createElement('TasaIVA', $ivai );
							$resultado=$Totales->appendChild($TasaIVA);
						}
						*/
						if ( $ValorIVA>0  ) {	
							$IVA=$xml->createElement('IVA', $ValorIVA );
							$resultado=$Totales->appendChild($IVA);
						}	
							
							
						$MntTotal=$xml->createElement('MntTotal', $MontoTotal );
						$resultado=$Totales->appendChild($MntTotal);
								
			//==================================================================		
			//                SE GENERA DETALLE DE FACTURA
			//==================================================================		
			$consulta2 = "Select * from factulinea where codfactura=".utf8_decode($lafila["codfactura"])." order by numlinea ASC";
			$resultado2 = mysql_query($consulta2);
			$contador=0;
			while ( $contador < mysql_num_rows($resultado2) ) {

				$codarticulo=utf8_decode(mysql_result($resultado2,$contador,"codigo"));
				$preciou=utf8_decode(mysql_result($resultado2,$contador,"precio"));
				$glosa_linea= car_xml_b( mysql_result($resultado2,$contador,"glosa") );
				
				$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codarticulo ";
				$rs_articulos=mysql_query($sel_articulos);
				
				$acotado = mysql_result( $rs_articulos,0,"descripcion");
				$acotado = substr( $acotado, 0, 40);
				$acotado = car_xml_b( $acotado );
				//$acotado = utf8_decode( substr(mysql_result( $rs_articulos,0,"descripcion"), 0, 40) );
				
				$referencia = car_xml_b(mysql_result($rs_articulos,0,"referencia"));
				$excento = utf8_decode(mysql_result($rs_articulos,0,"excento"));
				$codembalaje = utf8_decode(mysql_result($rs_articulos,0,"codembalaje"));

				$Detalle=$xml->createElement('Detalle');
				$resultado=$Documento->appendChild($Detalle);
						 
					$NroLinDet=$xml->createElement('NroLinDet', $contador+1 );
					$resultado=$Detalle->appendChild($NroLinDet);						
						
					$CdgItem=$xml->createElement('CdgItem');
					$resultado=$Detalle->appendChild($CdgItem);
					
						$TpoCodigo=$xml->createElement('TpoCodigo', 'ALFA20' );
						//$TpoCodigo=$xml->createElement('TpoCodigo', 'INT1' );
						$resultado=$CdgItem->appendChild($TpoCodigo);
						
						$VlrCodigo=$xml->createElement('VlrCodigo', $referencia );
						$resultado=$CdgItem->appendChild($VlrCodigo);

					if ( $excento==1 ) {	
						$IndExe=$xml->createElement('IndExe', '1' );
						$resultado=$Detalle->appendChild($IndExe);						
					} 
						
					if ( $referencia<>'GLOSA' and $referencia<>'glosa' ) {
						$NmbItem=$xml->createElement('NmbItem', $glosa_linea );
						$resultado=$Detalle->appendChild($NmbItem);
							
						//$DscItem=$xml->createElement('DscItem', $acotado );
						//$resultado=$Detalle->appendChild($DscItem);
					} else {
						$NmbItem=$xml->createElement('NmbItem', substr( $glosa_linea, 0, 79 ) );
						$resultado=$Detalle->appendChild($NmbItem);
							
						//$DscItem=$xml->createElement('DscItem', $glosa_linea );
						//$resultado=$Detalle->appendChild($DscItem);
					}
						
					$QtyItem=$xml->createElement('QtyItem', number_format( utf8_decode(mysql_result($resultado2,$contador,"cantidad")), 3, ".", "" ) );
					$resultado=$Detalle->appendChild($QtyItem);
							
					$sel_codembalaje="SELECT * FROM embalajes WHERE codembalaje=$codembalaje ";
					$rs_codembalaje=mysql_query($sel_codembalaje);
					if ( 0 < mysql_num_rows($rs_codembalaje) ) {
						$nom_embalaje=mysql_result($rs_codembalaje,0,"nombre");	
					} else {
						$nom_embalaje='';	
					}
					if ( $nom_embalaje<>'Un' ) {
						$UnmdItem=$xml->createElement('UnmdItem', $nom_embalaje );
						$resultado=$Detalle->appendChild($UnmdItem);
					}
					
					$PrcItem=$xml->createElement('PrcItem', number_format(utf8_decode(mysql_result($resultado2,$contador,"pre_iva")), 2, ".", "") );
					$resultado=$Detalle->appendChild($PrcItem);

					$descuento_item = mysql_result($resultado2,$contador,"dcto");
					if ( $descuento_item > 0 ) {	

						$importe_item = mysql_result($resultado2,$contador,"importe");
						$cantidad_item = mysql_result($resultado2,$contador,"cantidad");
						$precio_item = mysql_result($resultado2,$contador,"precio");
						$Monto_item_dcto = ( $cantidad_item * $precio_item ) - $importe_item;
						
						$DescuentoPct=$xml->createElement('DescuentoPct', number_format(utf8_decode(mysql_result($resultado2,$contador,"dcto")), 2, ".", "") );
						$resultado=$Detalle->appendChild($DescuentoPct);
						
						$DescuentoMonto=$xml->createElement('DescuentoMonto', number_format($Monto_item_dcto,0,",","") );
						$resultado=$Detalle->appendChild($DescuentoMonto);
					}
						
					$MontoItem=$xml->createElement('MontoItem', number_format(utf8_decode(mysql_result($resultado2,$contador,"importe_iva")),0,",","") );
					$resultado=$Detalle->appendChild($MontoItem);
						
				$contador++;
			}
			
			if ( $dcto>0 ) {
				$DscRcgGlobal=$xml->createElement('DscRcgGlobal' );
				$resultado=$Documento->appendChild($DscRcgGlobal);

				$NroLinDR=$xml->createElement('NroLinDR', '1' );
				$resultado=$DscRcgGlobal->appendChild($NroLinDR);
				
				$TpoMov=$xml->createElement('TpoMov', 'D' );
				$resultado=$DscRcgGlobal->appendChild($TpoMov);
				
				$GlosaDR=$xml->createElement('GlosaDR', 'Descuento Global' );
				$resultado=$DscRcgGlobal->appendChild($GlosaDR);
				
				$TpoValor=$xml->createElement('TpoValor', '%' );
				$resultado=$DscRcgGlobal->appendChild($TpoValor);
				
				$ValorDR=$xml->createElement('ValorDR', number_format( $pdesc, 2, ".", "" ) );
				$resultado=$DscRcgGlobal->appendChild($ValorDR);
				
				if ( $subtot_excento>0 AND $subtot_noexcento==0 ) {
					$IndExeDR=$xml->createElement('IndExeDR', 1 );
					$resultado=$DscRcgGlobal->appendChild($IndExeDR);
				}
			}
			
			/*
			$num_referencia=1;
			$desa=param( 'AMBIENTE', 'valor' );
			if ( $desa==1 ) {
				$Referencia=$xml->createElement('Referencia');
				$resultado=$Documento->appendChild($Referencia);
							 
					$NroLinRef=$xml->createElement('NroLinRef', $num_referencia );
					$resultado=$Referencia->appendChild($NroLinRef);						
							
					$TpoDocRef=$xml->createElement('TpoDocRef', 'SET' );
					$resultado=$Referencia->appendChild($TpoDocRef);
							
					$FolioRef=$xml->createElement('FolioRef', $Folio_DTE );
					$resultado=$Referencia->appendChild($FolioRef);
							
					$FchRef=$xml->createElement('FchRef', $FchEmisDoc );
					$resultado=$Referencia->appendChild($FchRef);
							
					//$CodRefer=$xml->createElement('CodRef', 1 );
					//$resultado=$Referencia->appendChild($CodRefer);
							
					$RazonRef=$xml->createElement('RazonRef', "$Razon_referencia" );
					//$RazonRef=$xml->createElement('RazonRef', "Etapa de simulación" );
					$resultado=$Referencia->appendChild($RazonRef);
					
					$num_referencia=2;
			}	
			*/
			
			$guiadespacho=$lafila["guia"];
			if ( $guiadespacho>0 ) {
			
				$cons_guia = "Select * from guias where numdocimpreso=$guiadespacho ";
				$res_guia = mysql_query($cons_guia);
				if ( mysql_num_rows($res_guia) > 0 ) {		
					$fecha_guia=utf8_decode(mysql_result($res_guia,0,"fecha"));
				}
			
				$Referencia=$xml->createElement('Referencia');
				$resultado=$Documento->appendChild($Referencia);
							 
					$NroLinRef=$xml->createElement('NroLinRef', $num_referencia );
					$resultado=$Referencia->appendChild($NroLinRef);						
							
					$TpoDocRef=$xml->createElement('TpoDocRef', 52 );
					$resultado=$Referencia->appendChild($TpoDocRef);
							
					$FolioRef=$xml->createElement('FolioRef', $guiadespacho );
					$resultado=$Referencia->appendChild($FolioRef);
							
					$FchRef=$xml->createElement('FchRef', $fecha_guia );
					$resultado=$Referencia->appendChild($FchRef);
							
					//$CodRefer=$xml->createElement('CodRef', $codref );
					//$resultado=$Referencia->appendChild($CodRefer);
							
					$RazonRef=$xml->createElement('RazonRef', "Factura Guía de Despacho" );
					$resultado=$Referencia->appendChild($RazonRef);			
			}
			
			//=========================================================
			//                     SE AGREGA TED
			//=========================================================
				$ELTED=$xml->createElement('ELTED');
				$resultado=$Documento->appendChild($ELTED);
	
				$TmstFirma=$xml->createElement('TmstFirma', $timestamp );
				$resultado=$Documento->appendChild($TmstFirma);

			//====================================================================
			//   SE AGREGA ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
			//====================================================================
			$Signature=$xml->createElement('Signature');
			$atributo=$xml->createAttribute('xmlns');
			$atributo->value = 'http://www.w3.org/2000/09/xmldsig#';
			$resultado=$Signature->appendChild($atributo);	
			$resultado=$DTE->appendChild($Signature);
							
				$SignedInfo=$xml->createElement('SignedInfo');
				$resultado=$Signature->appendChild($SignedInfo);
							
					$CanonicalizationMethod=$xml->createElement('CanonicalizationMethod');
					$atributo=$xml->createAttribute('Algorithm');
					$atributo->value = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315';
					$resultado=$CanonicalizationMethod->appendChild($atributo);	
					$resultado=$SignedInfo->appendChild($CanonicalizationMethod);

					$SignatureMethod=$xml->createElement('SignatureMethod');
					$atributo=$xml->createAttribute('Algorithm');
					$atributo->value = 'http://www.w3.org/2000/09/xmldsig#rsa-sha1';
					$resultado=$SignatureMethod->appendChild($atributo);	
					$resultado=$SignedInfo->appendChild($SignatureMethod);

					$Reference=$xml->createElement('Reference');
					$atributo=$xml->createAttribute('URI');
					$atributo->value = '#F'.$Folio_DTE.'T'.$Tipo_de_DTE;
					$resultado=$Reference->appendChild($atributo);	
					$resultado=$SignedInfo->appendChild($Reference);

						$Transforms=$xml->createElement('Transforms');
						$resultado=$Reference->appendChild($Transforms);

							$Transform=$xml->createElement('Transform');
							$atributo=$xml->createAttribute('Algorithm');
							$atributo->value = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315';
							$resultado=$Transform->appendChild($atributo);	
							$resultado=$Transforms->appendChild($Transform);

						$DigestMethod=$xml->createElement('DigestMethod');
						$atributo=$xml->createAttribute('Algorithm');
						$atributo->value = 'http://www.w3.org/2000/09/xmldsig#sha1';
						$resultado=$DigestMethod->appendChild($atributo);	
						$resultado=$Reference->appendChild($DigestMethod);

						$DigestValue=$xml->createElement('DigestValue');
						$resultado=$Reference->appendChild($DigestValue);

				$SignatureValue=$xml->createElement('SignatureValue');
				$resultado=$Signature->appendChild($SignatureValue);

				$KeyInfo=$xml->createElement('KeyInfo');
				$resultado=$Signature->appendChild($KeyInfo);
						
					$KeyValue=$xml->createElement('KeyValue');
					$resultado=$KeyInfo->appendChild($KeyValue);
						
					$X509Data=$xml->createElement('X509Data');
					$resultado=$KeyInfo->appendChild($X509Data);
									
						$X509Certificate=$xml->createElement('X509Certificate');
						$resultado=$X509Data->appendChild($X509Certificate);
								
			//====================================================================
			//       FIN ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
			//====================================================================
			
		//====================================================================
		//                            FIN DTE
		//====================================================================
		$xml->formatOutput = true;
		$strings_xml = $xml->saveXML();		
		$xml->save( $dir_doc.'/fm/xml_dte//'.$nombre_doc );
		
		//====================================================================
		//                     SE LEE ARCHIVO A ENVAR
		//====================================================================		
		$fenvio = fopen( $dir_doc.'/fm/xml_dte//'.$nombre_doc, "r+" );
		$formato_envio_timbrado = fread( $fenvio, filesize($dir_doc.'/fm/xml_dte//'.$nombre_doc) );
		fclose($fenvio);	

		//====================================================================
		//                     SE LEE TED
		//====================================================================		
		$fenvio = fopen( $dir_doc.'/fm/xml_dte/boletas//'.$nombre_doc_ted, "r+" );
		$formato_ted = fread( $fenvio, filesize($dir_doc.'/fm/xml_dte/boletas//'.$nombre_doc_ted) );
		fclose($fenvio);	
		
		//====================================================================
		//            			SE AGREGA TED 
		//====================================================================
		$formato_envio_timbrado = str_replace( '<ELTED/>', $formato_ted, $formato_envio_timbrado );
		$fenvio = fopen( $dir_doc.'/fm/xml_dte//'.$nombre_doc, "w" );
		fwrite( $fenvio, $formato_envio_timbrado );
		fclose($fenvio);	
				
		//=======================================================
		//        SE FIRMA DTE CON CERTIFICADO DIGITAL
		//=======================================================
		$nombre_doc_timbrado = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_timbrado.xml';
		$nombre_doc_firmado  = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_firmado.xml';
		if ( file_exists( $dir_doc.'/fm/xml_dte/boletas//'.$nombre_doc_timbrado ) ) {
			$nombre_cert=param( 'certificado', 'valor' );
			$nombre_cert_clave=param( 'certificadolla', 'valor' );
			$comando = $dir_doc2.'/xmlsec/bin/xmlsec --sign --pkcs12 '.$dir_doc2.'/xmlsec/bin//'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file '.$dir_doc2.'/xmlsec/bin/uri.dtd --id-attr:ID F'.$Folio_DTE.'T33 --output '.$dir_doc.'/fm/xml_dte/boletas//';
			$comando.= $nombre_doc_firmado;
			$comando.= ' '.$dir_doc.'/fm/xml_dte/boletas//';
			$comando.= $nombre_doc_timbrado;
			exec($comando); 
			
			//=======================================================
			//           ACTUALIZA LA BOLETA Y LIBRODIARIO
			//=======================================================
			$sel_act="UPDATE facturas SET estado=5 WHERE facturas.boleta=$numfolio";
			$rs_act=mysql_query($sel_act);

			$fecha_ingreso=date( "Y-m-d" );
			
			$codigo_factura=$lafila["codfactura"];
			$sel_act="UPDATE librodiario SET numdoc=$numfolio, fecha_libro='$fecha_ingreso', enviada=5 WHERE coddocumento=$codigo_factura and tipodocumento=39";
			$rs_act=mysql_query($sel_act);
			
			$codformapagof = $lafila["codformapagof"];
			if($codformapagof==99){
			$sel_act="UPDATE pagos_saldos SET num_factura=$numfolio WHERE pagos_saldos.cod_factura=$codigo_factura AND operacion=11";//operacion 11:ingreso boleta
			$rs_act=mysql_query($sel_act);
			}

			//=======================================================
			//        REGISTRA LA BOLETA EN TABLA DE CONSULTA LOCAL
			//=======================================================
			$query_operacion = " INSERT INTO sii_consulta_boletas ";
			$query_operacion.= " ( id, numboleta, fecha, totalboleta, observacion, local, tipodte, trackid, nombre_archivo, rut, nombre_emisor )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ( '', $numfolio, '$fecha_ingreso', $MontoTotal, '', 1, '39', '', '$nombre_doc_firmado', '$RUTdelEmisor', '$RznSocialEmisor' )";					
			$rs_operacion=mysql_query($query_operacion);
			
			//=======================================================
			//        REGISTRA LA BOLETA EN TABLA DE CONSULTA
			//     LA TABLA ESTA EN BD HOSTING WWW.FACTUREMAS.COM
			//=======================================================
			$Usuario="facturem_root";  
			$Password="mp5252";
			$Servidor="www.facturemas.com"; 
			$BaseDeDatos="facturem_boletas";
			//$conexion_hosting=mysql_connect($Servidor,$Usuario,$Password);
			if ( $conexion_hosting==true ) {
				//$descriptor=mysql_select_db($BaseDeDatos,$conexion_hosting);
				$query_operacion = " INSERT INTO sii_consulta_boletas ";
				$query_operacion.= " ( id, numboleta, fecha, totalboleta, observacion, local, tipodte, trackid, nombre_archivo, rut, nombre_emisor )";
				$query_operacion.= " VALUES ";
				$query_operacion.= " ( '', $numfolio, '$fecha_ingreso', $MontoTotal, '', 1, '39', '', '$nombre_doc_firmado', '$RUTdelEmisor', '$RznSocialEmisor' )";					
				//$rs_operacion=mysql_query($query_operacion,$conexion_hosting);
				//mysql_close($conexion_hosting);
			}	
			
		} else { 
			echo "No existe: ".$dir_doc.'/fm/xml_dte/boletas//'.$nombre_doc_timbrado; 
		}
		
	}	
	
	
	function car_xml_b( $entrada ) {
		$entrada = str_replace( '&', '&amp;', $entrada );
		$entrada = str_replace( '<', '&lt;', $entrada );
		$entrada = str_replace( '>', '&gt;', $entrada );
		//$entrada = str_replace( "'", '&apos;', $entrada );
		//$entrada = str_replace( '"', '&quot;', $entrada );
		
		//$entrada = str_replace( "/", '&#47;', $entrada );
		//$entrada = str_replace( "ñ", '&ntilde;', $entrada );
		//$entrada = str_replace( "Ñ", '&ntilde;', $entrada );
		return $entrada;
	}
	
	
	function car_xml22( $entrada ) {
		$entrada = str_replace( '&', '&amp;', $entrada );
		return $entrada;
	}	
	
?> 

