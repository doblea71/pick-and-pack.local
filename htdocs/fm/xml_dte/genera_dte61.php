<?php

	function genera_dte_timbrado( $numfolio ) {	

		require_once( "../funciones/trae_parametros.php" );	
	
		//====================================================================
		//                          Datos del Emisor
		//====================================================================
		//$RUTdelEmisor = '76175824-1';			// Rut del emisor con guion y digito verificador
		//$RznSocialEmisor = 'ASESORIAS INFORMATICAS OSCAR PIZARRO CRUZ EIRL';	
		//$GiroEmisor = 'DESARROLLO DE SISTEMAS Y ASESORIAS INFORMATICAS';	
		//$Acteconomica = '726000';				// Codigo de actividad economica de FactureMas	
												// 726000 = EMPRESAS DE SERVICIOS INTEGRALES DE INFORMATICA	
												// 724000 = PROCESAMIENTO DE DATOS Y ACTIVIDADES RELACIONADAS CON BASES DE DATOS	
		//$CdgSIISucursal = '672';				// Codigo numerico entregado por SII que identifica a cada sucursal que esta identificada 
												// en el SII. Si no hay sucursal se puede omitir
		//$DireccionOrigen = 'Antuhuenu 7277, Santa Rosa de Huechuraba';
		//$ComunaOrigen = 'Huechuraba';
		//$CiudadOrigenDoc = 'Santiago';
		//$RutEnvia = '9123910-8';
		//$FchResol='2014-08-21';		
		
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
		$consulta = "Select *, ncred.codvendedor as codven from ncred, clientes where ncred.borrado=0 and ncred.numdocimpreso=$numfolio and ncred.codcliente=clientes.codcliente";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);

		$Razon_referencia = $lafila["observacion"];;
		$codref = $lafila["codref"];;

		if ( $codref==1 ) { $texto_razon_refe = 'Anula Factura de Referencia';  }
		if ( $codref==11 ) { $texto_razon_refe = 'Anula Nota de Debito de Referencia';  }
		if ( $codref==2 ) { $texto_razon_refe = 'Corrige Texto del Documento de Referencia';  }
		if ( $codref==3 ) { $texto_razon_refe = 'Corrige Montos factura electronica';  }
		if ( $codref==4 ) { $texto_razon_refe = 'Anula Boleta de Referencia';  }
		if ( $codref==5 ) { $texto_razon_refe = 'Corrige Montos boleta electronica';  }
		
		//====================================================================
		//       SI LA NOTA DE CREDITO ANULA UN DTE
		//       ES DECIR CODREF = 1 anula factura electronica; 
		//       ES DECIR CODREF = 2 Corrige Texto; 
		//       ES DECIR CODREF = 3 corrige montos; 
		//       ES DECIR CODREF = 4 anula boleta electronica, despues se cambia a 1; 
		//       ES DECIR CODREF = 5 Corrige Montos boleta electronica, despues se cambia a 3; 
		//====================================================================
		$folio_factura=$lafila["codfactura"];
		
		if ( $codref==1 or $codref==2 or $codref==3 ) {
			if ( $folio_factura>0 ) {
				$consulta_factura = "Select * from facturas where numfacturaimpresa=$folio_factura and borrado=0 ";
				$resul_factura = mysql_query($consulta_factura);
				$fecha_doc = mysql_result($resul_factura,0,"fecha");
				$tipodte_doc = mysql_result($resul_factura,0,"tipodte");
			}
		}
		if ( $codref==4 or $codref==5 ) {  // Esto para anular boletas
			$folio_factura=$lafila["codfactura"];
			if ( $folio_factura>0 ) {
				$consulta_factura = "Select * from facturas where boleta=$folio_factura and borrado=0 ";
				//$consulta_factura = "Select * from facturas where codfactura=$folio_factura and borrado=0 ";
				$resul_factura = mysql_query($consulta_factura);
				$fecha_doc = mysql_result($resul_factura,0,"fecha");
				$tipodte_doc = mysql_result($resul_factura,0,"tipodte");
			}
		}
		if ( $codref==11 ) {
			if ( $folio_factura>0 ) {
				$consulta_factura = "Select * from ndebito where numdocimpreso=$folio_factura and borrado=0 ";
				$resul_factura = mysql_query($consulta_factura);
				$fecha_doc = mysql_result($resul_factura,0,"fecha");
				$tipodte_doc = mysql_result($resul_factura,0,"tipodte");
			}
		}
		
		$codcliente=utf8_decode($lafila["codcliente"]);
		$coddireccion=utf8_decode($lafila["coddir"]);
		$sel_direccion="SELECT * FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
		$rs_dir=mysql_query($sel_direccion);		
		if ( mysql_num_rows($rs_dir) > 0 ) {		
			
			//$DirReceptor=car_xml(strtoupper(mysql_result($rs_dir,0,"direccion")));
			//$DirReceptor=strtoupper( substr( $DirReceptor, 0, 69 ) ) ;
			$DirReceptor=car_xml(strtoupper(mysql_result($rs_dir,0,"direccion")));
			$DirReceptor=strtoupper( mb_substr( $DirReceptor, 0, 69,'UTF-8') ) ;
			
			//$CiudadReceptor=utf8_decode(mysql_result($rs_dir,0,"dircodprovincia"));
			//$CiudadReceptor=strtoupper( substr( $CiudadReceptor, 0, 19 ) ) ;
			$CiudadReceptor=mysql_result($rs_dir,0,"dircodprovincia");
			$CiudadReceptor=strtoupper( mb_substr( $CiudadReceptor, 0, 19,'UTF-8') ) ;
			
			$dircodpostal=utf8_decode(mysql_result($rs_dir,0,"dircodpostal"));
			
			//$CmnaReceptor=utf8_decode(mysql_result($rs_dir,0,"dirlocalidad"));
			//$CmnaReceptor=strtoupper( substr( $CmnaReceptor, 0, 19 ) ) ;
			$CmnaReceptor=mysql_result($rs_dir,0,"dirlocalidad");
			$CmnaReceptor=strtoupper( mb_substr( $CmnaReceptor, 0, 19,'UTF-8') ) ;			
			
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
		
		$GiroReceptor=car_xml($lafila["girocliente"]);
		$GiroReceptor=substr( $GiroReceptor, 0, 40 );
		
		//$RznSocialRecep=utf8_decode(strtoupper( substr( $lafila["nombre"], 0, 40 ) ));
		$RznSocialRecep = $lafila["nombre"];
		$RznSocialRecep=car_xml( $RznSocialRecep );
		$RznSocialRecep=strtoupper( substr( $RznSocialRecep, 0, 40 ) ) ;
		//$RznSocialRecep=utf8_decode($RznSocialRecep );  // de UTF-8 a ISO-8859-1
		//$RznSocialRecep=utf8_encode($RznSocialRecep );  // de ISO-8859-1 a UTF-8
		
		//====================================================================
		//                          Calcula Totales
		//====================================================================
		$consulta2 = "Select * from ncred_linea where coddoc=".utf8_decode($lafila["coddoc"])." order by numlinea ASC";
		$resultado2 = mysql_query($consulta2);
		$contador=0;
		while ( $contador < mysql_num_rows($resultado2) ) {
			$codarticulo=utf8_decode(mysql_result($resultado2,$contador,"codigo"));
			$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codarticulo ";
			$rs_articulos=mysql_query($sel_articulos);
				
			$excento=utf8_decode(mysql_result($rs_articulos,0,"excento"));
			if ( $contador==0 ) {
				$descripcion_articulo = utf8_decode( substr(mysql_result($rs_articulos,0,"descripcion"), 0, 40) );
				$descripcion_articulo = car_xml( $descripcion_articulo );
				//$descripcion_articulo = substr($descripcion_articulo, 0, 40);			
				}		

			$precio=utf8_decode(mysql_result($resultado2,$contador,"precio"));
			$cantidad=utf8_decode(mysql_result($resultado2,$contador,"cantidad"));
			$importe=utf8_decode(mysql_result($resultado2,$contador,"importe"));
			
			$cod_impto=mysql_result($resultado2,$contador,"cod_impto");	
			$por_impto=mysql_result($resultado2,$contador,"por_impto");	
			$ret_impto=mysql_result($resultado2,$contador,"ret_impto");					
				
			$dcto_prod=mysql_result($resultado2,$contador,"dcto");
			$monto_dcto = number_format( $cantidad * $precio * ( $dcto_prod/100 ),0,"","");
			
			if ( $excento==1 ) {
				$subtot_excento = $subtot_excento + ( $cantidad * $precio ) - $monto_dcto;		// Acumula el valor total sin IVA de productos excentos	
			} else {
				$subtot_noexcento = $subtot_noexcento + ( $cantidad * $precio ) - $monto_dcto;	// Acumula el valor total sin IVA de productos NO excentos	
			}
			
			//======================================================================
			//  SE SUMAN IMPUESTOS CON EL DESCUENTO PARCIAL DEL ITEM
			//======================================================================
			if ( $cod_impto>0 ) {
				$tot_impto = $tot_impto + ( ( (($cantidad*$precio)-$monto_dcto) * $por_impto ) / 100 );
			}			
			//======================================================================
			
			$contador++;
		}		
		$ivai=utf8_decode($lafila["iva"]);		
		$dcto=utf8_decode($lafila["descuentototal"]);

		// CALCULA PORCENTAJE DE DCTO 
		if ( $dcto>0 ) {
			$pdesc = ( $dcto * 100 ) / $subtot_noexcento;
		} else {
			$pdesc = 0;
		}		
		
		//======================================================================
		$tot_impto = $tot_impto - (( $tot_impto * $pdesc ) /100 );
//		$subtot_excento = $subtot_excento - (( $subtot_excento * $pdesc ) /100 );
		//======================================================================
		
		if ( $subtot_noexcento>0 ) {
			$subtot_noexcento_dcto = $subtot_noexcento - $dcto;
//			$MontoNeto = number_format( $subtot_noexcento_dcto,0,",","");		
			$MontoNeto = $subtot_noexcento_dcto;		
		} else {
			$MontoNeto = 0;	
			$subtot_noexcento_dcto = 0;	
		}

		$totiva = $MontoNeto*($ivai/100);
//		$totiva = number_format( $totiva,0,",","");			
		
		//========================================================
		//  AJUSTE DEL PESO
		//========================================================
		$MontoTotalD = number_format( $MontoNeto + $totiva,0,",","");
		$MontoNetoD = ($MontoTotalD*100)/119;
		$MontoNetoD = number_format( $MontoNetoD, 0,",","" );
		$totivaD = $MontoTotalD - $MontoNetoD;
		
		$MontoTotal = $MontoNetoD + $totivaD + $subtot_excento + $tot_impto;	
		
		$MontoTotal = number_format($MontoTotal,0,",","");	
		$MontoNeto = number_format($MontoNetoD,0,",","");	
		$camoMntExe = number_format($subtot_excento,0,",","");	
		$ValorIVA = $totivaD;	
		
		//====================================================================
		//               SE LLENAN LAS VARIABLES DEL DOCUMENTO
		//====================================================================
		
		$dir_doc=$_SERVER['DOCUMENT_ROOT'];
        $dir_doc2=str_replace('/public_html','',$dir_doc);
        $dir_doc2=str_replace('/htdocs','',$dir_doc2);
		
		$Tipo_de_DTE = '61';									// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito,   
		$Folio_DTE = $numfolio;									// Folio del documento autorizado por el SII
		$FchEmisDoc = utf8_decode($lafila["fecha"]);			// Fecha de emision contable del documento AAAA-MM-DD
		
		$nombre_doc_ted = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_TED.xml';
		$nombre_doc_caratula = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_caratula.xml';
		$nombre_doc = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_timbrado.xml';
		$nombre_doc_firmado = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_firmado.xml';
		
		//====================================================================
		//    CALCULO DE LA FIRMA PARA EL TIMBRE ELECTRONICO DEL DTE (TED)
		//====================================================================
		$timestamp = date( "Y-m-d" ).'T'.date( "H:i:s" );
		
		//====================================================================
		//                          LECTURA DEL CAF
		//====================================================================
		$query =" SELECT * FROM sii_folios WHERE tipodte=$Tipo_de_DTE AND $numfolio>=inicio AND $numfolio<=fin AND vigentes=1";
		$rs_query=mysql_query($query);
		if ( mysql_num_rows($rs_query) > 0 ) {
			$inicio=mysql_result($rs_query,0,"inicio");
			$fin=mysql_result($rs_query,0,"fin");
			$fecha_carga=mysql_result($rs_query,0,"fecha_carga");
			$archivo_caf=$dir_doc2.'/xmlsec/bin/caf_'.$Tipo_de_DTE.'_'.$inicio.'_'.$fin.'_'.$fecha_carga.'_.xml';	
			$archivo_llave=$dir_doc2.'/xmlsec/bin/llave_privada_'.$Tipo_de_DTE.'_'.$inicio.'_'.$fin.'_'.$fecha_carga.'_.pem';	
		}
		
		//====================================================================
		//                LECTURA DEL CAF ENTREGADO POR SII
		//====================================================================
		//if ( $Tipo_de_DTE==61 ) { $archivo_caf = 'C:\xampplite\xmlsec\bin\CAF_61_19.xml'; }
		$fp = fopen( $archivo_caf, "r" );
		$caf_sii = fread($fp, filesize( $archivo_caf ) );
		fclose($fp);
		
		//==============================================================================
		//  Para generar el TED se eliminan los saltos de linea y blancos entre tags
		//==============================================================================
		$MontoTimbre=$MontoTotal;
		if ( $codref==2 ) { 
			$MontoTimbre=0;
			$MontoTimbre=number_format( $MontoTimbre, 0, ", ", "" ); 
		}
		$mensaje = '<DD><RE>'.$RUTdelEmisor.'</RE><TD>'.$Tipo_de_DTE.'</TD><F>'.$Folio_DTE.'</F><FE>'.$FchEmisDoc.'</FE><RR>'.$RUTReceptor.'</RR><RSR>'.$RznSocialRecep.'</RSR><MNT>'.$MontoTimbre.'</MNT><IT1>'.$descripcion_articulo.'</IT1>';
		$mensaje.= $caf_sii;
		$mensaje.= '<TSTED>'.$timestamp.'</TSTED></DD>';	
		//$mensaje = car_xml2($mensaje);

		//==============================================================================
		//    LECTURA DE LLAVE PRIVADA ENTREGADA POR SII DESDE ARCHIVO EN FORMATO PEM
		//==============================================================================
		//if ( $Tipo_de_DTE==61 ) { $archivo_llave = 'C:\xampplite\xmlsec\bin\llave_privada_61_19.pem'; }

		$fp = fopen( $archivo_llave, "r" );
		$priv_key = fread($fp, filesize( $archivo_llave ) );
		fclose($fp);
		$pkeyid = openssl_get_privatekey($priv_key);
		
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
		file_put_contents( $dir_doc.'/fm/xml_dte/ncredito//'.$nombre_doc_ted, $ted_para_pdf417 );
	
		//====================================================================
		//                            INICIO DTE
		//====================================================================
		$xml = new DomDocument('1.0', 'ISO-8859-1');
		$DTE=$xml->createElement('DTE');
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

						$FmaPago=$xml->createElement('FmaPago', 1 );
						$resultado=$IdDoc->appendChild($FmaPago);

						$FchCancel=$xml->createElement('FchCancel', $FchEmisDoc );
						$resultado=$IdDoc->appendChild($FchCancel);

						$FchVenc=$xml->createElement('FchVenc', $FchEmisDoc );
						$resultado=$IdDoc->appendChild($FchVenc);
						
					$Emisor=$xml->createElement('Emisor');
					$resultado=$Encabezado->appendChild($Emisor);
						
						$RUTEmisor=$xml->createElement('RUTEmisor', $RUTdelEmisor);
						$resultado=$Emisor->appendChild($RUTEmisor);

						//$RznSoc=$xml->createElement('RznSoc', utf8_decode( $RznSocialEmisor ) );
						$RznSoc=$xml->createElement('RznSoc', car_xml( $RznSocialEmisor ) );
						$resultado=$Emisor->appendChild($RznSoc);

						$GiroEmis=$xml->createElement('GiroEmis', $GiroEmisor );
						$resultado=$Emisor->appendChild($GiroEmis);

						$Acteco=$xml->createElement('Acteco', $Acteconomica );
						$resultado=$Emisor->appendChild($Acteco);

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

						$RznSocRecep=$xml->createElement('RznSocRecep', $RznSocialRecep );
						$resultado=$Receptor->appendChild($RznSocRecep);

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
						
					$Totales=$xml->createElement('Totales');
					$resultado=$Encabezado->appendChild($Totales);
						
						if ( $MontoNeto>0  ) {	
							if ( $codref<>2 ) {
								$MntNeto=$xml->createElement('MntNeto', $MontoNeto );
								$resultado=$Totales->appendChild($MntNeto);
							} else {
								//$MntNeto=$xml->createElement('MntNeto', 0 );
								//$resultado=$Totales->appendChild($MntNeto);
							}								
						}
								
						if ( $camoMntExe>0  ) {	
							if ( $codref<>2 ) {
								$MntExe=$xml->createElement('MntExe', $camoMntExe );
								$resultado=$Totales->appendChild($MntExe);
							} else {
								//$MntExe=$xml->createElement('MntExe', 0 );
								//$resultado=$Totales->appendChild($MntExe);
							}	
						}
								
						if ( $MontoNeto>0  ) {	
							$TasaIVA=$xml->createElement('TasaIVA', $ivai );
							$resultado=$Totales->appendChild($TasaIVA);
						}

						if ( $codref<>2 ) {
							if ( $ValorIVA>0  ) {	
								$IVA=$xml->createElement('IVA', $ValorIVA );
								$resultado=$Totales->appendChild($IVA);
							}	
						} else {
							//$IVA=$xml->createElement('IVA', 0 );
							//$resultado=$Totales->appendChild($IVA);
						}
								
						//======================================================================
						//======================================================================
						// CONSULTA Y AGRUPA IMPUESTOS ADICIONALES		
						//======================================================================
						$query_imptos = " SELECT fa.coddoc, fl.cod_impto as TipoImp, fl.por_impto as TasaImp, sum(fl.importe*fl.por_impto/100) as MontoImp ";
						$query_imptos.= " FROM ncred AS fa ";
						$query_imptos.= " LEFT JOIN ncred_linea AS fl ON fa.coddoc=fl.coddoc ";
						$query_imptos.= " WHERE fl.cod_impto>0 AND fa.coddoc=".utf8_decode($lafila["coddoc"]);
						$query_imptos.= " GROUP BY fa.coddoc, fl.cod_impto ";
						$query_imptos.= " ORDER BY fl.cod_impto ASC ";
						$rs_query_imptos=mysql_query($query_imptos);
						$conta_imptos=0;
						while ( mysql_num_rows($rs_query_imptos) > $conta_imptos ) {
							
							$ImptoReten=$xml->createElement('ImptoReten');
							$resultado=$Totales->appendChild($ImptoReten);
							
							$TipoImpd=number_format(mysql_result($rs_query_imptos,$conta_imptos,"TipoImp"),0,"","");
							$TasaImpd=number_format(mysql_result($rs_query_imptos,$conta_imptos,"TasaImp"),2,".","");
							$MontoImpd=number_format(mysql_result($rs_query_imptos,$conta_imptos,"MontoImp"),0,"","");

							$TipoImp=$xml->createElement('TipoImp', $TipoImpd );
							$resultado=$ImptoReten->appendChild($TipoImp);
							
							$TasaImp=$xml->createElement('TasaImp', $TasaImpd );
							$resultado=$ImptoReten->appendChild($TasaImp);
							
							//======================================================================
							$MontoImpd = $MontoImpd - (( $MontoImpd * $pdesc ) /100 );
							$MontoImp=$xml->createElement('MontoImp', number_format( $MontoImpd,0,",","") );
							//======================================================================							
							
							$resultado=$ImptoReten->appendChild($MontoImp);
							
							$conta_imptos++;	
						}			
						//======================================================================
						//======================================================================								
								
						if ( $codref<>2 ) {
							$MntTotal=$xml->createElement('MntTotal', $MontoTotal );
							$resultado=$Totales->appendChild($MntTotal);
						} else {
							$MntTotal=$xml->createElement('MntTotal', 0 );
							$resultado=$Totales->appendChild($MntTotal);
						}
							
			//==================================================================		
			//                SE GENERA DETALLE DE NOTA DE CREDITO
			//==================================================================	
			if ( $codref<>2 ) {
			
				$consulta2 = "Select * from ncred_linea where coddoc=".utf8_decode($lafila["coddoc"])." order by numlinea ASC";
				$resultado2 = mysql_query($consulta2);
				$contador=0;
				while ( $contador < mysql_num_rows($resultado2) ) {

					$codarticulo=utf8_decode(mysql_result($resultado2,$contador,"codigo"));
					$preciou=utf8_decode(mysql_result($resultado2,$contador,"precio"));
					$glosa_linea = car_xml(mysql_result($resultado2,$contador,"glosa"));
					$glosa_linea = substr( $glosa_linea, 0, 70) ;
					
					$cod_impto=utf8_decode(mysql_result($resultado2,$contador,"cod_impto"));	
					$por_impto=utf8_decode(mysql_result($resultado2,$contador,"por_impto"));	
					$ret_impto=utf8_decode(mysql_result($resultado2,$contador,"ret_impto"));						
					
					$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codarticulo ";
					$rs_articulos=mysql_query($sel_articulos);
					$acotado = car_xml( substr(mysql_result($rs_articulos,0,"descripcion"), 0, 40) );
					//$acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 40) ;
					$referencia = car_xml(mysql_result($rs_articulos,0,"referencia"));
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
							$NmbItem=$xml->createElement('NmbItem', $acotado );
							$resultado=$Detalle->appendChild($NmbItem);
								
							$DscItem=$xml->createElement('DscItem', $acotado );
							$resultado=$Detalle->appendChild($DscItem);
						} else {
							$NmbItem=$xml->createElement('NmbItem', $glosa_linea );
							$resultado=$Detalle->appendChild($NmbItem);
								
							$DscItem=$xml->createElement('DscItem', $glosa_linea );
							$resultado=$Detalle->appendChild($DscItem);
						}
							
						$cant_prod=mysql_result($resultado2,$contador,"cantidad");	
						$QtyItem=$xml->createElement('QtyItem', number_format( utf8_decode(mysql_result($resultado2,$contador,"cantidad")), 3, ".", "" ) );
						$resultado=$Detalle->appendChild($QtyItem);
						
						$sel_codembalaje="SELECT * FROM embalajes WHERE codembalaje=$codembalaje ";
						$rs_codembalaje=mysql_query($sel_codembalaje);
						if ( 0 < mysql_num_rows($rs_codembalaje) ) {
							$nom_embalaje=mysql_result($rs_codembalaje,0,"nombre");	
						} else {
							$nom_embalaje='';	
						}
						$UnmdItem=$xml->createElement('UnmdItem', $nom_embalaje );
						$resultado=$Detalle->appendChild($UnmdItem);						
						
						$prec_prod=mysql_result($resultado2,$contador,"precio");
						$PrcItem=$xml->createElement('PrcItem', number_format(utf8_decode(mysql_result($resultado2,$contador,"precio")), 2, ".", "") );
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

						if ( $cod_impto > 0 ) {	
							$CodImpAdic=$xml->createElement('CodImpAdic', number_format( $cod_impto,0,"","") );
							$resultado=$Detalle->appendChild($CodImpAdic);
						}						

						if ( $codref==4 and $codref==4 ) { 
							$imp_prod = $prec_prod * $cant_prod;
							$MontoItem=$xml->createElement('MontoItem', number_format($imp_prod,0,",","") );
							$resultado=$Detalle->appendChild($MontoItem);
						} else {
							$MontoItem=$xml->createElement('MontoItem', number_format(utf8_decode(mysql_result($resultado2,$contador,"importe")),0,",","") );
							$resultado=$Detalle->appendChild($MontoItem);
						}	
				
					$contador++;
				}			
			
			} else {
			
				$Detalle=$xml->createElement('Detalle');
				$resultado=$Documento->appendChild($Detalle);
					
					$NroLinDet=$xml->createElement('NroLinDet', 1 );
					$resultado=$Detalle->appendChild($NroLinDet);						
							
					$NmbItem=$xml->createElement('NmbItem', "CORRECCION DATO" );
					$resultado=$Detalle->appendChild($NmbItem);

					$MontoItem=$xml->createElement('MontoItem', 0 );
					$resultado=$Detalle->appendChild($MontoItem);
							
			}
			
			if ( $dcto>0 AND $codref<>2) {
			
				$DscRcgGlobal=$xml->createElement('DscRcgGlobal' );
				$resultado=$Documento->appendChild($DscRcgGlobal);

				$NroLinDR=$xml->createElement('NroLinDR', '1' );
				$resultado=$DscRcgGlobal->appendChild($NroLinDR);
				
				$TpoMov=$xml->createElement('TpoMov', 'D' );
				$resultado=$DscRcgGlobal->appendChild($TpoMov);
				
				$TpoValor=$xml->createElement('TpoValor', '$' );
				$resultado=$DscRcgGlobal->appendChild($TpoValor);
				
				$ValorDR=$xml->createElement('ValorDR', number_format( $dcto, 2, ".", "" ) );
				$resultado=$DscRcgGlobal->appendChild($ValorDR);
			
			}
				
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
					$resultado=$Referencia->appendChild($RazonRef);
					
					$num_referencia=2;
			}	
			
			$Referencia=$xml->createElement('Referencia');
			$resultado=$Documento->appendChild($Referencia);
						 
				$NroLinRef=$xml->createElement('NroLinRef', $num_referencia );
				$resultado=$Referencia->appendChild($NroLinRef);						
						
				$TpoDocRef=$xml->createElement('TpoDocRef', $tipodte_doc );
				$resultado=$Referencia->appendChild($TpoDocRef);
						
				//$IndGlobal=$xml->createElement('IndGlobal', 0 );
				//$resultado=$Referencia->appendChild($IndGlobal);
						
				$FolioRef=$xml->createElement('FolioRef', $folio_factura );
				$resultado=$Referencia->appendChild($FolioRef);
						
				$FchRef=$xml->createElement('FchRef', $fecha_doc );
				$resultado=$Referencia->appendChild($FchRef);
						
				if ( $codref==11 OR $codref==4 ) { $codref=1; }		
				if ( $codref==5 ) { $codref=3; }		
				$CodRefer=$xml->createElement('CodRef', $codref );
				$resultado=$Referencia->appendChild($CodRefer);
						
				$RazonRef=$xml->createElement('RazonRef', "$texto_razon_refe" );
				$resultado=$Referencia->appendChild($RazonRef);
		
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
		$xml->save( $dir_doc.'/fm/xml_dte/ncredito//'.$nombre_doc );
		//unset($xml);
		
		//file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\ncredito\\'.$nombre_doc, $xml->saveXML());
		
		/*	
		$xmlWriter = new XMLWriter();
		$xmlWriter->openMemory();
		$xmlWriter->startDocument('1.0', 'UTF-8');
		for ($i=0; $i<=10000000; ++$i) {
			$xmlWriter->startElement('message');
			$xmlWriter->writeElement('content', 'Example content');
			$xmlWriter->endElement();
			// Flush XML in memory to file every 1000 iterations
			if (0 == $i%1000) {
				file_put_contents('example.xml', $xmlWriter->flush(true), FILE_APPEND);
			}
		}
		// Final flush to make sure we haven't missed anything
		file_put_contents('example.xml', $xmlWriter->flush(true), FILE_APPEND);		
		*/
		
		
		//====================================================================
		//                     SE LEE ARCHIVO A ENVAR
		//====================================================================		
		$fenvio = fopen( $dir_doc.'/fm/xml_dte/ncredito//'.$nombre_doc, "r+" );
		$formato_envio_timbrado = fread( $fenvio, filesize($dir_doc.'/fm/xml_dte/ncredito//'.$nombre_doc) );
		fclose($fenvio);	

		//====================================================================
		//                     SE LEE TED
		//====================================================================		
		$fenvio = fopen( $dir_doc.'/fm/xml_dte/ncredito//'.$nombre_doc_ted, "r+" );
		$formato_ted = fread( $fenvio, filesize($dir_doc.'/fm/xml_dte/ncredito//'.$nombre_doc_ted) );
		fclose($fenvio);	
		
		//====================================================================
		//            			SE AGREGA TED 
		//====================================================================
		$formato_envio_timbrado = str_replace( '<ELTED/>', $formato_ted, $formato_envio_timbrado );
		$fenvio = fopen( $dir_doc.'/fm/xml_dte/ncredito//'.$nombre_doc, "w" );
		fwrite( $fenvio, $formato_envio_timbrado );
		fclose($fenvio);	
				
		//=======================================================
		//        SE FIRMA DTE CON CERTIFICADO DIGITAL
		//=======================================================
		$nombre_doc_timbrado = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_timbrado.xml';
		$nombre_doc_firmado  = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_firmado.xml';
		if ( file_exists( $dir_doc.'/fm/xml_dte/ncredito//'.$nombre_doc_timbrado ) ) {
			$nombre_cert=param( 'certificado', 'valor' );
			$nombre_cert_clave=param( 'certificadolla', 'valor' );
			$comando = "$dir_doc2".'/xmlsec/bin/xmlsec --sign --pkcs12 '."$dir_doc2".'/xmlsec/bin/'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file '."$dir_doc2".'/xmlsec/bin/uri.dtd --id-attr:ID F'.$Folio_DTE.'T61 --output '."$dir_doc".'/fm/xml_dte/ncredito/';
			$comando.= $nombre_doc_firmado;
			$comando.= ' '."$dir_doc".'/fm/xml_dte/ncredito/';
			$comando.= $nombre_doc_timbrado;
			exec($comando); 
			
			//=======================================================
			//           ACTUALIZA LA NCREDITO Y LIBRODIARIO
			//=======================================================
			$sel_act="UPDATE ncred SET estado=5 WHERE ncred.numdocimpreso=$numfolio";
			$rs_act=mysql_query($sel_act);

			$fecha_ingreso=date( "Y-m-d" );
			
			$numerodelocal=param( 'numerodelocal', 'valor' );
			$codigo_ncred=$lafila["coddoc"];
			$sel_act="UPDATE librodiario SET numdoc=$numfolio, fecha_libro='$fecha_ingreso', enviada=5 WHERE local=$numerodelocal and coddocumento=$codigo_ncred and tipodocumento=61";
			$rs_act=mysql_query($sel_act);
			
		} else { 
			echo "No existe: ".$dir_doc.'/fm/xml_dte/ncredito//'.$nombre_doc_timbrado; 
		}
		
	}	
	
	function car_xml( $entrada ) {
		$entrada = str_replace( '&', '&amp;', $entrada );
		$entrada = str_replace( '<', '&lt;', $entrada );
		$entrada = str_replace( '>', '&gt;', $entrada );
		//$entrada = str_replace( '"', '&quot;', $entrada );
		//$entrada = str_replace( "'", '&apos;', $entrada );
		return $entrada;
	}
	
	function car_xml2( $entrada ) {
		$entrada = str_replace( '&', '&amp;', $entrada );
		return $entrada;
	}	
	
?> 

