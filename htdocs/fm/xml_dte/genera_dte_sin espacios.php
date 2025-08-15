<?php

	function genera_dte_timbrado( $numfolio, $tipo_dte, $user_j ) {	

		include( "../funciones/trae_parametros.php" );	
		
		function car_xml( $entrada ) {
			$paso = str_replace( '&', '&amp;', $entrada );
			$paso = str_replace( '<', '&lt;', $paso );
			$paso = str_replace( '>', '&gt;', $paso );
			//$paso = str_replace( "'", '&apos;', $paso );
			//$paso = str_replace( '"', '&quot;', $paso );
			//$paso = str_replace( "/", '&#47;', $paso );
			//$paso = str_replace( "ñ", '&ntilde;', $paso );
			//$paso = str_replace( "Ñ", '&ntilde;', $paso );
			return $paso;
		}
	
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
		//$FchResol='2014-08-22';	 	
		
		$string_xml='';

        $dir_doc=$_SERVER['DOCUMENT_ROOT'];
        $dir_doc2=str_replace('/public_html','',$dir_doc);
        $dir_doc2=str_replace('/htdocs','',$dir_doc2);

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
		$consulta = "Select *, facturas.codvendedor as codven from facturas, clientes where facturas.borrado=0 and facturas.numfacturaimpresa=$numfolio and facturas.tipodte=$tipo_dte and  facturas.codcliente=clientes.codcliente";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);

		$codformapagof=$lafila["codformapagof"];		
		$codcliente=utf8_decode($lafila["codcliente"]);
		$coddireccion=utf8_decode($lafila["coddir"]);
		$sel_direccion="SELECT * FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
		$rs_dir=mysql_query($sel_direccion);		
		if ( mysql_num_rows($rs_dir) > 0 ) {		
			$DirReceptor=car_xml(strtoupper(mysql_result($rs_dir,0,"direccion")));
			$DirReceptor=strtoupper( mb_substr( $DirReceptor, 0, 69,'UTF-8') ) ;
			//$CiudadReceptor=utf8_decode(mysql_result($rs_dir,0,"dircodprovincia"));
			$CiudadReceptor=mysql_result($rs_dir,0,"dircodprovincia");
			$CiudadReceptor=strtoupper( mb_substr( $CiudadReceptor, 0, 19,'UTF-8') ) ;
			$dircodpostal=utf8_decode(mysql_result($rs_dir,0,"dircodpostal"));
			//$CmnaReceptor=utf8_decode(mysql_result($rs_dir,0,"dirlocalidad"));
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
		
		//$GiroReceptor=utf8_decode($lafila["girocliente"]);
		$GiroReceptor=car_xml($lafila["girocliente"]);
		$GiroReceptor=mb_substr( $GiroReceptor, 0, 40,'UTF-8');
		
		$RznSocialRecep=$lafila["nombre"];
		$RznSocialRecep=car_xml( $RznSocialRecep );
		$RznSocialRecep=strtoupper( mb_substr( $RznSocialRecep, 0, 40,'UTF-8') ) ;
		//$RznSocialRecep=utf8_decode($RznSocialRecep );  // de UTF-8 a ISO-8859-1
		//$RznSocialRecep=utf8_encode($RznSocialRecep );  // de ISO-8859-1 a UTF-8
		
		//====================================================================
		//                          Calcula Totales
		//====================================================================
		$consulta2 = "Select * from factulinea where codfactura=".utf8_decode($lafila["codfactura"])." order by numlinea ASC";
		$resultado2 = mysql_query($consulta2);
		$contador=0; $tot_impto=0; 
		while ( $contador < mysql_num_rows($resultado2) ) {
			$codarticulo=utf8_decode(mysql_result($resultado2,$contador,"codigo"));
			$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codarticulo ";
			$rs_articulos=mysql_query($sel_articulos);
				
			$excento=utf8_decode(mysql_result($rs_articulos,0,"excento"));
			if ( $contador==0 ) {
				$descripcion_articulo = utf8_decode( substr(mysql_result($rs_articulos,0,"descripcion"), 0, 40) );
				//$descripcion_articulo = mysql_result($rs_articulos,0,"descripcion");
				//$descripcion_articulo = mb_substr($descripcion_articulo, 0, 40,'UTF-8');
				//$descripcion_articulo = substr($descripcion_articulo, 0, 40);
				$descripcion_articulo = car_xml( $descripcion_articulo );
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
		if ( $tipo_dte==34 ) {
			$subtot_excento = $subtot_excento - (( $subtot_excento * $pdesc ) /100 );
		}
		$MontoNetoExc = number_format( $subtot_excento,0,",","");		
		//======================================================================
		
		if ( $subtot_noexcento>0 ) {
			$subtot_noexcento_dcto = $subtot_noexcento - $dcto;
			$MontoNeto = $subtot_noexcento_dcto;		
			//$MontoNeto = number_format( $subtot_noexcento_dcto,0,",","");		
		} else {
			$MontoNeto = 0;	
			$subtot_noexcento_dcto = 0;	
		}
		$totiva = $MontoNeto*($ivai/100);
		$totiva = number_format( $totiva,0,",","");		
		$MontoNeto = number_format( $subtot_noexcento_dcto,0,",","");		
		
		//======================================================================
		$MontoTotal = $MontoNeto + $totiva + $subtot_excento + $tot_impto;	
		//======================================================================
		
		$MontoTotal = number_format($MontoTotal,0,",","");	
		$ValorIVA = $totiva;	

		$Razon_referencia = $lafila["observacion"];		
		
		//====================================================================
		//               SE LLENAN LAS VARIABLES DEL DOCUMENTO
		//====================================================================
		if ( $subtot_noexcento>0 ) {
			$Tipo_de_DTE = '33';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito,   
		} else {
			$Tipo_de_DTE = '34';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito,   
		}
		$Folio_DTE = $numfolio;						// Folio del documento autorizado por el SII
		$FchEmisDoc = utf8_decode($lafila["fecha"]);			// Fecha de emision contable del documento AAAA-MM-DD
		
		$nombre_doc_ted = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_TED.xml';
		$nombre_doc_caratula = 'dte/DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_caratula.xml';
		$nombre_doc = 'dte/DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_timbrado.xml';
		$nombre_doc_firmado = 'dte/DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_firmado.xml';
		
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
		$mensaje = '<DD><RE>'.$RUTdelEmisor.'</RE><TD>'.$Tipo_de_DTE.'</TD><F>'.$Folio_DTE.'</F><FE>'.$FchEmisDoc.'</FE><RR>'.$RUTReceptor.'</RR><RSR>'.$RznSocialRecep.'</RSR><MNT>'.$MontoTotal.'</MNT><IT1>'.$descripcion_articulo.'</IT1>';
		$mensaje.= $caf_sii;
		$mensaje.= '<TSTED>'.$timestamp.'</TSTED></DD>';	

		//==============================================================================
		//    LECTURA DE LLAVE PRIVADA ENTREGADA POR SII DESDE ARCHIVO EN FORMATO PEM
		//==============================================================================
		//if ( $Tipo_de_DTE==33 ) { $archivo_llave = 'C:\xampplite\xmlsec\bin\llave_privada_33_5.pem'; }
		//if ( $Tipo_de_DTE==34 ) { $archivo_llave = 'C:\xampplite\xmlsec\bin\llave_privada_34.pem'; }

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
		file_put_contents( $dir_doc.'/fm/xml_dte/dte//'.$nombre_doc_ted, $ted_para_pdf417 );
	
		//====================================================================
		//                            INICIO DTE
		//====================================================================
		
		$string_xml ='<?xml version="1.0" encoding="ISO-8859-1"?>';
		$string_xml.='<DTE version="1.0">';
		$string_xml.='<Documento ID="F'.$Folio_DTE.'T'.$Tipo_de_DTE.'">';
		$string_xml.='<Encabezado>';
		$string_xml.='<IdDoc>';
		$string_xml.='<TipoDTE>'.$Tipo_de_DTE.'</TipoDTE>';
		$string_xml.='<Folio>'.$Folio_DTE.'</Folio>';
		$string_xml.='<FchEmis>'.$FchEmisDoc.'</FchEmis>';
		
		//$xml = new DomDocument('1.0', 'ISO-8859-1');
		//$DTE=$xml->createElement('DTE');
		//$atributo=$xml->createAttribute('version');
		//$atributo->value = '1.0';
		//$resultado=$DTE->appendChild($atributo);	
		//$resultado=$xml->appendChild($DTE);					
							
	//		$Documento=$xml->createElement('Documento');
	//		$atributo=$xml->createAttribute('ID');
	//		$atributo->value = 'F'.$Folio_DTE.'T'.$Tipo_de_DTE;
	//		$resultado=$Documento->appendChild($atributo);	
	//		$resultado=$DTE->appendChild($Documento);

		//		$Encabezado=$xml->createElement('Encabezado');
		//		$resultado=$Documento->appendChild($Encabezado);
					
				//	$IdDoc=$xml->createElement('IdDoc');
				//	$resultado=$Encabezado->appendChild($IdDoc);
						
				//		$TipoDTE=$xml->createElement('TipoDTE', $Tipo_de_DTE );
				//		$resultado=$IdDoc->appendChild($TipoDTE);

				//		$Folio=$xml->createElement('Folio', $Folio_DTE );
				//		$resultado=$IdDoc->appendChild($Folio);

					//	$FchEmis=$xml->createElement('FchEmis', $FchEmisDoc );
					//	$resultado=$IdDoc->appendChild($FchEmis);

						// Codigo FactureMas:
						//====================
						// 1  = Efectivo
						// 5  = Tarjeta Debito
						// 2  = Cheque
						// 3  = Tarjeta de Credito
						// 4  = Tarjeta G.Tiendas
						// 99 = Credito ( Cta Cte )
						
						// Codigo SII:
						//=============
						// 1: Contado;
						// 2: Crédito;
						// 3: Sin costo (entrega gratuita) 
						
						$forma_de_pago=1;
						if ( $codformapagof==1 OR $codformapagof==5 ) { $forma_de_pago=1; }
						if ( $codformapagof==2 OR $codformapagof==3 OR $codformapagof==4 OR $codformapagof==99 ) { $forma_de_pago=2; }
						
						$string_xml.='<FmaPago>'.$forma_de_pago.'</FmaPago>';
						
					//	$FmaPago=$xml->createElement('FmaPago', $forma_de_pago );
					//	$resultado=$IdDoc->appendChild($FmaPago);

						$string_xml.='<FchCancel>'.$FchEmisDoc.'</FchCancel>';

					//	$FchCancel=$xml->createElement('FchCancel', $FchEmisDoc );
					//	$resultado=$IdDoc->appendChild($FchCancel);

						$string_xml.='<FchVenc>'.$FchEmisDoc.'</FchVenc>';
						$string_xml.='</IdDoc>';
						$string_xml.='<Emisor>';
					
					//	$FchVenc=$xml->createElement('FchVenc', $FchEmisDoc );
					//	$resultado=$IdDoc->appendChild($FchVenc);

						$string_xml.='<RUTEmisor>'.$RUTdelEmisor.'</RUTEmisor>';
					
					//$Emisor=$xml->createElement('Emisor');
					//$resultado=$Encabezado->appendChild($Emisor);
						
						//$RUTEmisor=$xml->createElement('RUTEmisor', $RUTdelEmisor);
						//$resultado=$Emisor->appendChild($RUTEmisor);

						$string_xml.='<RznSoc>'.$RznSocialEmisor.'</RznSoc>';

						//$RznSoc=$xml->createElement('RznSoc', utf8_decode( $RznSocialEmisor ) );
						//$RznSoc=$xml->createElement('RznSoc', car_xml( $RznSocialEmisor ) );
						//$resultado=$Emisor->appendChild($RznSoc);

						$string_xml.='<GiroEmis>'.$GiroEmisor.'</GiroEmis>';

						//$GiroEmis=$xml->createElement('GiroEmis', $GiroEmisor );
						//$resultado=$Emisor->appendChild($GiroEmis);

						$string_xml.='<Acteco>'.$Acteconomica.'</Acteco>';

						//$Acteco=$xml->createElement('Acteco', $Acteconomica );
						//$resultado=$Emisor->appendChild($Acteco);

						$string_xml.='<CdgSIISucur>'.$CdgSIISucursal.'</CdgSIISucur>';

						//$CdgSIISucur=$xml->createElement('CdgSIISucur', $CdgSIISucursal );
						//$resultado=$Emisor->appendChild($CdgSIISucur);

						$string_xml.='<DirOrigen>'.$DireccionOrigen.'</DirOrigen>';

						//$DirOrigen=$xml->createElement('DirOrigen', $DireccionOrigen );
						//$resultado=$Emisor->appendChild($DirOrigen);
								
						$string_xml.='<CmnaOrigen>'.$ComunaOrigen.'</CmnaOrigen>';

						//$CmnaOrigen=$xml->createElement('CmnaOrigen', $ComunaOrigen );
						//$resultado=$Emisor->appendChild($CmnaOrigen);

						$string_xml.='<CiudadOrigen>'.$CiudadOrigenDoc.'</CiudadOrigen>';
						$string_xml.='</Emisor>';
						$string_xml.='<Receptor>';

						//$CiudadOrigen=$xml->createElement('CiudadOrigen', $CiudadOrigenDoc );
						//$resultado=$Emisor->appendChild($CiudadOrigen);
						
						$string_xml.='<RUTRecep>'.$RUTReceptor.'</RUTRecep>';
						
					//$Receptor=$xml->createElement('Receptor');
					//$resultado=$Encabezado->appendChild($Receptor);
						
						//$RUTRecep=$xml->createElement('RUTRecep', $RUTReceptor );
						//$resultado=$Receptor->appendChild($RUTRecep);

						$string_xml.='<RznSocRecep>'.$RznSocialRecep.'</RznSocRecep>';
						
						//$RznSocRecep=$xml->createElement('RznSocRecep', $RznSocialRecep );
						//$resultado=$Receptor->appendChild($RznSocRecep);

						$string_xml.='<GiroRecep>'.$GiroReceptor.'</GiroRecep>';

						//$GiroRecep=$xml->createElement('GiroRecep', $GiroReceptor );
						//$resultado=$Receptor->appendChild($GiroRecep);

						$string_xml.='<DirRecep>'.$DirReceptor.'</DirRecep>';

						//$DirRecep=$xml->createElement('DirRecep', $DirReceptor );
						//$resultado=$Receptor->appendChild($DirRecep);

						$string_xml.='<CmnaRecep>'.$CmnaReceptor.'</CmnaRecep>';

						//$CmnaRecep=$xml->createElement('CmnaRecep', $CmnaReceptor );
						//$resultado=$Receptor->appendChild($CmnaRecep);

						$string_xml.='<CiudadRecep>'.$CiudadReceptor.'</CiudadRecep>';

						//$CiudadRecep=$xml->createElement('CiudadRecep', $CiudadReceptor );
						//$resultado=$Receptor->appendChild($CiudadRecep);
						
						$string_xml.='</Receptor>';
						
						$string_xml.='<RUTSolicita>'.$RutEnvia.'</RUTSolicita>';

					//	$RUTSolicita=$xml->createElement('RUTSolicita', $RutEnvia );
					//$resultado=$Encabezado->appendChild($RUTSolicita);

					$string_xml.='<Totales>';
	
//					$Totales=$xml->createElement('Totales');
//					$resultado=$Encabezado->appendChild($Totales);
						
						if ( $MontoNeto>0  ) {	
							//$MntNeto=$xml->createElement('MntNeto', $MontoNeto );
							//$resultado=$Totales->appendChild($MntNeto);
							$string_xml.='<MntNeto>'.$MontoNeto.'</MntNeto>';
						}
							
						if ( $MontoNetoExc>0  ) {	
							//$MntExe=$xml->createElement('MntExe', $MontoNetoExc );
							//$resultado=$Totales->appendChild($MntExe);
							$string_xml.='<MntExe>'.$MontoNetoExc.'</MntExe>';
						}
							
						if ( $MontoNeto>0  ) {	
							//$TasaIVA=$xml->createElement('TasaIVA', $ivai );
							//$resultado=$Totales->appendChild($TasaIVA);
							$string_xml.='<TasaIVA>'.$ivai.'</TasaIVA>';
						}
							
						if ( $ValorIVA>0  ) {	
							//$IVA=$xml->createElement('IVA', $ValorIVA );
							//$resultado=$Totales->appendChild($IVA);
							$string_xml.='<IVA>'.$ValorIVA.'</IVA>';
						}	
								
						//======================================================================
						//======================================================================
						// CONSULTA Y AGRUPA IMPUESTOS ADICIONALES		
						//======================================================================
						$query_imptos = " SELECT fa.codfactura, fl.cod_impto as TipoImp, fl.por_impto as TasaImp, sum(fl.importe*fl.por_impto/100) as MontoImp ";
						$query_imptos.= " FROM facturas AS fa ";
						$query_imptos.= " LEFT JOIN factulinea AS fl ON fa.codfactura=fl.codfactura ";
						$query_imptos.= " WHERE fl.cod_impto>0 AND fa.codfactura=".utf8_decode($lafila["codfactura"]);
						$query_imptos.= " GROUP BY fa.codfactura, fl.cod_impto ";
						$query_imptos.= " ORDER BY fl.cod_impto ASC ";
						$rs_query_imptos=mysql_query($query_imptos);
						$conta_imptos=0;
						while ( mysql_num_rows($rs_query_imptos) > $conta_imptos ) {

							$string_xml.='<ImptoReten>';
							//$ImptoReten=$xml->createElement('ImptoReten');
							//$resultado=$Totales->appendChild($ImptoReten);
							
							$TipoImpd=number_format(mysql_result($rs_query_imptos,$conta_imptos,"TipoImp"),0,"","");
							$TasaImpd=number_format(mysql_result($rs_query_imptos,$conta_imptos,"TasaImp"),2,".","");
							$MontoImpd=number_format(mysql_result($rs_query_imptos,$conta_imptos,"MontoImp"),0,"","");

							$string_xml.='<TipoImp>'.$TipoImpd.'</TipoImp>';
							//$TipoImp=$xml->createElement('TipoImp', $TipoImpd );
							//$resultado=$ImptoReten->appendChild($TipoImp);
							
							$string_xml.='<TasaImp>'.$TasaImpd.'</TasaImp>';
							//$TasaImp=$xml->createElement('TasaImp', $TasaImpd );
							//$resultado=$ImptoReten->appendChild($TasaImp);
							
							//======================================================================
							$MontoImpd = $MontoImpd - (( $MontoImpd * $pdesc ) /100 );
							//$MontoImp=$xml->createElement('MontoImp', number_format( $MontoImpd,0,",","") );
							//======================================================================
							//$resultado=$ImptoReten->appendChild($MontoImp);

							$string_xml.='<MontoImp>'.number_format( $MontoImpd,0,",","").'</MontoImp>';
							
							$conta_imptos++;	
						}			
						//======================================================================
						//======================================================================
								
						//$MntTotal=$xml->createElement('MntTotal', $MontoTotal );
						//$resultado=$Totales->appendChild($MntTotal);
						
						$string_xml.='<MntTotal>'.$MontoTotal.'</MntTotal>';
						$string_xml.='</Totales>';
						$string_xml.='</Encabezado>';
								
			//==================================================================		
			//                SE GENERA DETALLE DE FACTURA
			//==================================================================		
			$consulta2 = "Select * from factulinea where codfactura=".utf8_decode($lafila["codfactura"])." order by numlinea ASC";
			$resultado2 = mysql_query($consulta2);
			$contador=0;
			while ( $contador < mysql_num_rows($resultado2) ) {

				$codarticulo=utf8_decode(mysql_result($resultado2,$contador,"codigo"));
				$preciou=utf8_decode(mysql_result($resultado2,$contador,"precio"));
				$glosa_linea= car_xml( mysql_result($resultado2,$contador,"glosa") );
				$glosa_linea= car_xml( $glosa_linea );
				
				$cod_impto=utf8_decode(mysql_result($resultado2,$contador,"cod_impto"));	
				$por_impto=utf8_decode(mysql_result($resultado2,$contador,"por_impto"));	
				$ret_impto=utf8_decode(mysql_result($resultado2,$contador,"ret_impto"));				
				
				$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codarticulo ";
				$rs_articulos=mysql_query($sel_articulos);
				
				$acotado = mysql_result( $rs_articulos,0,"descripcion");
				$acotado = substr( $acotado, 0, 40);
				$acotado = car_xml( $acotado );
				
				//$acotado = iconv("ISO-8859-1", "UTF-8", $acotado) ;
				
				//$acotado = utf8_decode( substr(mysql_result( $rs_articulos,0,"descripcion"), 0, 40) );
				
				$referencia = car_xml(mysql_result($rs_articulos,0,"referencia"));
				$excento = utf8_decode(mysql_result($rs_articulos,0,"excento"));
				$codembalaje = utf8_decode(mysql_result($rs_articulos,0,"codembalaje"));
				
				$string_xml.='<Detalle>';

				//$Detalle=$xml->createElement('Detalle');
				//$resultado=$Documento->appendChild($Detalle);
						 
					$linea_conta=$contador+1;
					$string_xml.='<NroLinDet>'.$linea_conta.'</NroLinDet>';	 
						 
					//$NroLinDet=$xml->createElement('NroLinDet', $contador+1 );
					//$resultado=$Detalle->appendChild($NroLinDet);						
						
					$string_xml.='<CdgItem>';
					//$CdgItem=$xml->createElement('CdgItem');
					//$resultado=$Detalle->appendChild($CdgItem);
					
						$string_xml.='<TpoCodigo>ALFA20</TpoCodigo>';
						//$TpoCodigo=$xml->createElement('TpoCodigo', 'ALFA20' );
						//$TpoCodigo=$xml->createElement('TpoCodigo', 'INT1' );
						//$resultado=$CdgItem->appendChild($TpoCodigo);
						
						$string_xml.='<VlrCodigo>'.$referencia.'</VlrCodigo>';
						//$VlrCodigo=$xml->createElement('VlrCodigo', $referencia );
						//$resultado=$CdgItem->appendChild($VlrCodigo);

					$string_xml.='</CdgItem>';
					
					if ( $excento==1 ) {	
						//$IndExe=$xml->createElement('IndExe', '1' );
						//$resultado=$Detalle->appendChild($IndExe);						
						$string_xml.='<IndExe>1</IndExe>';
					} 
						
					if ( $referencia<>'GLOSA' and $referencia<>'glosa' ) {
						//$NmbItem=$xml->createElement('NmbItem', "$acotado" );
						//$resultado=$Detalle->appendChild($NmbItem);
						$string_xml.='<NmbItem>'.$acotado.'</NmbItem>';
							
						//$DscItem=$xml->createElement('DscItem', "$acotado" );
						//$resultado=$Detalle->appendChild($DscItem);
						$string_xml.='<DscItem>'.$acotado.'</DscItem>';
					} else {
						//$NmbItem=$xml->createElement('NmbItem', mb_substr( $glosa_linea, 0, 79,'UTF-8') );
						//$resultado=$Detalle->appendChild($NmbItem);
						$string_xml.='<NmbItem>'.mb_substr( $glosa_linea, 0, 79,'UTF-8').'</NmbItem>';
							
						//$DscItem=$xml->createElement('DscItem', $glosa_linea );
						//$resultado=$Detalle->appendChild($DscItem);
						$string_xml.='<DscItem>'.$glosa_linea.'</DscItem>';
					}
						
					//$QtyItem=$xml->createElement('QtyItem', number_format( utf8_decode(mysql_result($resultado2,$contador,"cantidad")), 3, ".", "" ) );
					//$resultado=$Detalle->appendChild($QtyItem);
					$string_xml.='<QtyItem>'.number_format( utf8_decode(mysql_result($resultado2,$contador,"cantidad")), 3, ".", "" ).'</QtyItem>';
							
					if ( $excento==1 ) {	
						$unidades='UN';	
						if ( $codembalaje==2 ) { $unidades='Hora'; }	
						//$UnmdItem=$xml->createElement('UnmdItem', $unidades );
						//$resultado=$Detalle->appendChild($UnmdItem);
						$string_xml.='<UnmdItem>'.$unidades.'</UnmdItem>';
					}
					
					//$PrcItem=$xml->createElement('PrcItem', number_format(utf8_decode(mysql_result($resultado2,$contador,"precio")), 2, ".", "") );
					//$resultado=$Detalle->appendChild($PrcItem);
					$string_xml.='<PrcItem>'.number_format(utf8_decode(mysql_result($resultado2,$contador,"precio")), 2, ".", "").'</PrcItem>';

					$descuento_item = mysql_result($resultado2,$contador,"dcto");
					if ( $descuento_item > 0 ) {	

						$importe_item = mysql_result($resultado2,$contador,"importe");
						$cantidad_item = mysql_result($resultado2,$contador,"cantidad");
						$precio_item = mysql_result($resultado2,$contador,"precio");
						$Monto_item_dcto = ( $cantidad_item * $precio_item ) - $importe_item;
						
						//$DescuentoPct=$xml->createElement('DescuentoPct', number_format(utf8_decode(mysql_result($resultado2,$contador,"dcto")), 2, ".", "") );
						//$resultado=$Detalle->appendChild($DescuentoPct);
						$string_xml.='<DescuentoPct>'.number_format(utf8_decode(mysql_result($resultado2,$contador,"dcto")), 2, ".", "").'</DescuentoPct>';
						
						//$DescuentoMonto=$xml->createElement('DescuentoMonto', number_format($Monto_item_dcto,0,",","") );
						//$resultado=$Detalle->appendChild($DescuentoMonto);
						$string_xml.='<DescuentoMonto>'.number_format($Monto_item_dcto,0,",","").'</DescuentoMonto>';
					}
						
					if ( $cod_impto > 0 ) {	
						//$CodImpAdic=$xml->createElement('CodImpAdic', number_format( $cod_impto,0,"","") );
						//$resultado=$Detalle->appendChild($CodImpAdic);
						$string_xml.='<CodImpAdic>'.number_format( $cod_impto,0,"","").'</CodImpAdic>';
					}	
						
					//$MontoItem=$xml->createElement('MontoItem', number_format(utf8_decode(mysql_result($resultado2,$contador,"importe")),0,",","") );
					//$resultado=$Detalle->appendChild($MontoItem);
					$string_xml.='<MontoItem>'.number_format(utf8_decode(mysql_result($resultado2,$contador,"importe")),0,",","").'</MontoItem>';
					
					$string_xml.='</Detalle>';
					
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
			
			$num_referencia=1;
			$desa=param( 'AMBIENTE', 'valor' );
			if ( $desa==1 ) {
				$string_xml.='<Referencia>';
				//$Referencia=$xml->createElement('Referencia');
				//$resultado=$Documento->appendChild($Referencia);
							 
					$string_xml.='<NroLinRef>'.$num_referencia.'</NroLinRef>';
					//$NroLinRef=$xml->createElement('NroLinRef', $num_referencia );
					//$resultado=$Referencia->appendChild($NroLinRef);						
							
					$string_xml.='<TpoDocRef>SET</TpoDocRef>';
					//$TpoDocRef=$xml->createElement('TpoDocRef', 'SET' );
					//$resultado=$Referencia->appendChild($TpoDocRef);
							
					$string_xml.='<FolioRef>'.$Folio_DTE.'</FolioRef>';
					//$FolioRef=$xml->createElement('FolioRef', $Folio_DTE );
					//$resultado=$Referencia->appendChild($FolioRef);
							
					$string_xml.='<FchRef>'.$FchEmisDoc.'</FchRef>';
					//$FchRef=$xml->createElement('FchRef', $FchEmisDoc );
					//$resultado=$Referencia->appendChild($FchRef);
							
					//$CodRefer=$xml->createElement('CodRef', 1 );
					//$resultado=$Referencia->appendChild($CodRefer);
							
					$string_xml.='<RazonRef>'.$Razon_referencia.'</RazonRef>';
					//$RazonRef=$xml->createElement('RazonRef', "$Razon_referencia" );
					//$RazonRef=$xml->createElement('RazonRef', "Etapa de simulación" );
					//$resultado=$Referencia->appendChild($RazonRef);
					
					$string_xml.='</Referencia>';
					$num_referencia=2;
			}	
			
			$guiadespacho=$lafila["guia"];
			if ( $guiadespacho>0 ) {
			
				$cons_guia = "Select * from guias where numdocimpreso=$guiadespacho ";
				$res_guia = mysql_query($cons_guia);
				if ( mysql_num_rows($res_guia) > 0 ) {		
					$fecha_guia=utf8_decode(mysql_result($res_guia,0,"fecha"));
				}
			
				$string_xml.='<Referencia>';
				//$Referencia=$xml->createElement('Referencia');
				//$resultado=$Documento->appendChild($Referencia);
							 
					$string_xml.='<NroLinRef>'.$num_referencia.'</NroLinRef>';
					//$NroLinRef=$xml->createElement('NroLinRef', $num_referencia );
					//$resultado=$Referencia->appendChild($NroLinRef);						
							
					$string_xml.='<TpoDocRef>52</TpoDocRef>';
					//$TpoDocRef=$xml->createElement('TpoDocRef', 52 );
					//$resultado=$Referencia->appendChild($TpoDocRef);
							
					$string_xml.='<FolioRef>'.$guiadespacho.'</FolioRef>';
					//$FolioRef=$xml->createElement('FolioRef', $guiadespacho );
					//$resultado=$Referencia->appendChild($FolioRef);
							
					$string_xml.='<FchRef>'.$fecha_guia.'</FchRef>';
					//$FchRef=$xml->createElement('FchRef', $fecha_guia );
					//$resultado=$Referencia->appendChild($FchRef);
							
					//$CodRefer=$xml->createElement('CodRef', $codref );
					//$resultado=$Referencia->appendChild($CodRefer);
							
					$string_xml.='<RazonRef>Factura Guía de Despacho</RazonRef>';
					//$RazonRef=$xml->createElement('RazonRef', "Factura Guía de Despacho" );
					//$resultado=$Referencia->appendChild($RazonRef);			
				$string_xml.='</Referencia>';
			}
			
			//=========================================================
			//                     SE AGREGA TED
			//=========================================================
			
			//====================================================================
			//                     SE LEE TED
			//====================================================================		
			$fenvio = fopen( $dir_doc.'/fm/xml_dte/dte//'.$nombre_doc_ted, "r+" );
			$formato_ted = fread( $fenvio, filesize($dir_doc.'/fm/xml_dte/dte//'.$nombre_doc_ted) );
			fclose($fenvio);			

			$string_xml.=$formato_ted;
			
			
			//	$ELTED=$xml->createElement('ELTED');
			//	$resultado=$Documento->appendChild($ELTED);
	
			$string_xml.='<TmstFirma>'.$timestamp.'</TmstFirma>';
			$string_xml.='</Documento>';
			//	$TmstFirma=$xml->createElement('TmstFirma', $timestamp );
			//	$resultado=$Documento->appendChild($TmstFirma);

			//====================================================================
			//   SE AGREGA ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
			//====================================================================
			$string_xml.='<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">';
			$string_xml.='<SignedInfo>';
			$string_xml.='<CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"/>';
			$string_xml.='<SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"/>';

			//$Signature=$xml->createElement('Signature');
			//$atributo=$xml->createAttribute('xmlns');
			//$atributo->value = 'http://www.w3.org/2000/09/xmldsig#';
			//$resultado=$Signature->appendChild($atributo);	
			//$resultado=$DTE->appendChild($Signature);
							
				//$SignedInfo=$xml->createElement('SignedInfo');
				//$resultado=$Signature->appendChild($SignedInfo);
							
					//$CanonicalizationMethod=$xml->createElement('CanonicalizationMethod');
					//$atributo=$xml->createAttribute('Algorithm');
					//$atributo->value = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315';
					//$resultado=$CanonicalizationMethod->appendChild($atributo);	
					//$resultado=$SignedInfo->appendChild($CanonicalizationMethod);

					//$SignatureMethod=$xml->createElement('SignatureMethod');
					//$atributo=$xml->createAttribute('Algorithm');
					//$atributo->value = 'http://www.w3.org/2000/09/xmldsig#rsa-sha1';
					//$resultado=$SignatureMethod->appendChild($atributo);	
					//$resultado=$SignedInfo->appendChild($SignatureMethod);

					$string_xml.='<Reference URI="#F'.$Folio_DTE.'T'.$Tipo_de_DTE.'">';
					
					//$Reference=$xml->createElement('Reference');
					//$atributo=$xml->createAttribute('URI');
					//$atributo->value = '#F'.$Folio_DTE.'T'.$Tipo_de_DTE;
					//$resultado=$Reference->appendChild($atributo);	
					//$resultado=$SignedInfo->appendChild($Reference);

					$string_xml.='<Transforms>';
					$string_xml.='<Transform Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"/>';
					$string_xml.='</Transforms>';
						//$Transforms=$xml->createElement('Transforms');
						//$resultado=$Reference->appendChild($Transforms);

							//$Transform=$xml->createElement('Transform');
							//$atributo=$xml->createAttribute('Algorithm');
							//$atributo->value = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315';
							//$resultado=$Transform->appendChild($atributo);	
							//$resultado=$Transforms->appendChild($Transform);

					$string_xml.='<DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"/>';
						//$DigestMethod=$xml->createElement('DigestMethod');
						//$atributo=$xml->createAttribute('Algorithm');
						//$atributo->value = 'http://www.w3.org/2000/09/xmldsig#sha1';
						//$resultado=$DigestMethod->appendChild($atributo);	
						//$resultado=$Reference->appendChild($DigestMethod);

					//$string_xml.='<DigestValue>';
					$string_xml.='<DigestValue/>';
					$string_xml.='</Reference>';
					$string_xml.='</SignedInfo>';
						//$DigestValue=$xml->createElement('DigestValue');
						//$resultado=$Reference->appendChild($DigestValue);

					//$string_xml.='<SignatureValue>';
					$string_xml.='<SignatureValue/>';
				//$SignatureValue=$xml->createElement('SignatureValue');
				//$resultado=$Signature->appendChild($SignatureValue);

				$string_xml.='<KeyInfo>';
				//$KeyInfo=$xml->createElement('KeyInfo');
				//$resultado=$Signature->appendChild($KeyInfo);
						
				$string_xml.='<KeyValue/>';
					//$KeyValue=$xml->createElement('KeyValue');
					//$resultado=$KeyInfo->appendChild($KeyValue);
						
				$string_xml.='<X509Data>';
				//	$X509Data=$xml->createElement('X509Data');
				//	$resultado=$KeyInfo->appendChild($X509Data);
									
				$string_xml.='<X509Certificate/>';
				$string_xml.='</X509Data>';
				$string_xml.='</KeyInfo>';
				$string_xml.='</Signature>';
				$string_xml.='</DTE>';
					//	$X509Certificate=$xml->createElement('X509Certificate');
					//	$resultado=$X509Data->appendChild($X509Certificate);
								
			//====================================================================
			//       FIN ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
			//====================================================================
			
		//====================================================================
		//                            FIN DTE
		//====================================================================
		//$xml->formatOutput = true;
		//$strings_xml = $xml->saveXML();	
		//$xml->save( $nombre_doc );
		
		file_put_contents( $dir_doc.'/fm/xml_dte/'.$nombre_doc, $string_xml );
		
		
		//file_put_contents( $dir_doc.'/fm/xml_dte/dte/log.txt', $nombre_doc );
		
		//$f = fopen( $nombre_doc, 'w+');
		//fwrite($f, utf8_encode($xml->saveXML()));
		//fclose($f);
		
		
		//====================================================================
		//                     SE LEE ARCHIVO A ENVAR
		//====================================================================		
		$fenvio = fopen( $dir_doc.'/fm/xml_dte//'.$nombre_doc, "r+" );
		$formato_envio_timbrado = fread( $fenvio, filesize($dir_doc.'/fm/xml_dte//'.$nombre_doc) );
		fclose($fenvio);	

		//====================================================================
		//                     SE LEE TED
		//====================================================================		
	//	$fenvio = fopen( $dir_doc.'/fm/xml_dte/dte//'.$nombre_doc_ted, "r+" );
	//	$formato_ted = fread( $fenvio, filesize($dir_doc.'/fm/xml_dte/dte//'.$nombre_doc_ted) );
	//	fclose($fenvio);	
		
		//====================================================================
		//            			SE AGREGA TED 
		//====================================================================
		//$formato_envio_timbrado = str_replace( '<ELTED/>', $formato_ted, $formato_envio_timbrado );
		//$fenvio = fopen($dir_doc.'/fm/xml_dte//'.$nombre_doc, "w" );
		//fwrite( $fenvio, $formato_envio_timbrado );
		//fclose($fenvio);	
		
		//=======================================================
		//        SE FIRMA DTE CON CERTIFICADO DIGITAL
		//=======================================================
		$nombre_doc_timbrado = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_timbrado.xml';
		$nombre_doc_firmado  = 'DTE_'.$Tipo_de_DTE.'_'.$Folio_DTE.'_'.$FchEmisDoc.'_firmado.xml';
		if ( file_exists( $dir_doc.'/fm/xml_dte/dte//'.$nombre_doc_timbrado ) ) {
			$nombre_cert=param( 'certificado', 'valor' );
			$nombre_cert_clave=param( 'certificadolla', 'valor' );
			$comando = "$dir_doc2".'/xmlsec/bin/xmlsec --sign --pkcs12 '."$dir_doc2".'/xmlsec/bin/'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file '."$dir_doc2".'/xmlsec/bin/uri.dtd --id-attr:ID F'.$Folio_DTE.'T33 --output '."$dir_doc".'/fm/xml_dte/dte/';
			$comando.= $nombre_doc_firmado;
			$comando.= ' '."$dir_doc".'/fm/xml_dte/dte/';
			$comando.= $nombre_doc_timbrado;
			exec($comando); 
			//file_put_contents( $dir_doc.'/fm/xml_dte/dte/log.txt', $comando );
			
			//=======================================================
			//           ACTUALIZA LA FACTURA
			//=======================================================
			$sel_act="UPDATE facturas SET estado=5, trackid='' WHERE facturas.numfacturaimpresa=$numfolio";
			$rs_act=mysql_query($sel_act);
			
			//=======================================================
			//           ACTUALIZA LIBRODIARIO
			//=======================================================
			$fecha_ingreso=date( "Y-m-d" );
			$numerodelocal=param( 'numerodelocal', 'valor' );
			$codigo_factura=$lafila["codfactura"];
			$sel_act="UPDATE librodiario SET numdoc=$numfolio, fecha_libro='$fecha_ingreso', enviada=5 WHERE local=$numerodelocal and coddocumento=$codigo_factura and tipodocumento=33";
			$rs_act=mysql_query($sel_act);

			//==========================================================================
			//     SUMA ABONOS PARA CALCULAR SALDO IMPAGO DE LA FACTURA 
			//==========================================================================	
			$sel_insert_saldos =" SELECT sum(monto_abono_coniva) as abono, monto_doc_coniva ";
			$sel_insert_saldos.=" FROM pagos_saldos ";
			$sel_insert_saldos.=" WHERE num_factura='$numfolio' GROUP BY num_factura ";
			$res_insert_saldos=mysql_query($sel_insert_saldos);
			if ( 0 < mysql_num_rows($res_insert_saldos) ) {
				$abonos = mysql_result($res_insert_saldos,0,abono); 
			} else {
				$abonos = 0; 
			}
				
			//================================================
			//     REGISTRA EN TABLA DE FACTURAS IMPAGAS
			//================================================
			// Operacion=1 	 ; Inser de factura nueva
			// Operacion=2 	 ; Update de factura
			// Operacion=3	 ; Ingreso de un pago
			// Operacion=4	 ; Update de un pago	
			// Estado_pago=0 ; Factura impaga
			// Estado_pago=1 ; Factura con algun abono
			// Estado_pago=2 ; Factura pagada
			//================================================
			//     CODIGOS FORMA DE PAGO
			//================================================
			// 1  = Efectivo
			// 5  = Tarjeta Debito
			// 2  = Cheque
			// 3  = Tarjeta de Credito
			// 4  = Tarjeta G.Tiendas
			// 99 = Credito ( Cta Cte )
			//================================================
			//$codformapagof=$lafila["codformapagof"];
			if ( $codformapagof==99 OR $codformapagof==2 OR $codformapagof==0 OR $codformapagof=='' ) { 
				$rut_cli=$lafila["nif"];
				$codvendedor=$lafila["codven"];
				$fecha_impagas=date( "Y-m-d h:i:s" );
				$sel_busca_saldos =" SELECT * FROM pagos_saldos WHERE num_factura='$numfolio' and ( operacion=1 or operacion=2 ) ";
				$res_busca_saldos=mysql_query($sel_busca_saldos);
				if ( 0 < mysql_num_rows($res_busca_saldos) ) {
					if ( $abonos==0 ) { $estado_pago_factura=0; } 
					if ( $abonos>0 ) { $estado_pago_factura=1; } 
					if ( $MontoTotal-$abonos==0 ) { $estado_pago_factura=2; } 
					$sel_insert_saldos =" UPDATE pagos_saldos SET ";
					$sel_insert_saldos.=" operacion=2, ";
					$sel_insert_saldos.=" estado_pago=$estado_pago_factura, ";
					$sel_insert_saldos.=" monto_doc_coniva=$MontoTotal, ";
					$sel_insert_saldos.=" saldo_impago=$MontoTotal-$abonos, ";
					$sel_insert_saldos.=" observaciones='Re-Genera DTE', ";
					$sel_insert_saldos.=" fecha_de_ingreso='$fecha_impagas', ";
					$sel_insert_saldos.=" cod_usuario='$user_j' ";
					$sel_insert_saldos.=" WHERE num_factura='$numfolio' and ( operacion=1 or operacion=2 ) ";
				} else {	
					$sel_insert_saldos =" INSERT INTO pagos_saldos ( id, fecha_de_ingreso, operacion, estado_pago, cod_factura, num_factura, ";
					$sel_insert_saldos.=" cod_cliente, rut_cliente, nom_cliente, monto_abono_coniva, monto_doc_coniva, saldo_impago, cod_formapago, ";
					$sel_insert_saldos.=" fecha_de_abono, cod_usuario, cod_vendedor, observaciones ) ";
					$sel_insert_saldos.=" VALUES ( '', '$fecha_impagas', 1, 0, '$codigo_factura', '$numfolio', ";
					$sel_insert_saldos.=" $codcliente, '$rut_cli', '$RznSocialRecep', 0, $MontoTotal, $MontoTotal-$abonos, $codformapagof, ";
					$sel_insert_saldos.=" '0000-00-00', '$user_j', '$codvendedor', 'Ingreso Factura Credito' ) ";
				}	
				$rs_insertar_saldos=mysql_query($sel_insert_saldos);
			}
			
			//========================================================================
			//    SI ES UNA GUIA FACTURADA SE ACTUALIZA LIBRO DE GUIAS Y GUIA
			//========================================================================
			$num_guia=$lafila["guia"];
			$tipodte_fac=$lafila["tipodte"];
			$fecha_fac=$lafila["fecha"];
			if ( $num_guia>0 ) {
				$sel_act="UPDATE guias SET codfactura=$numfolio WHERE numdocimpreso=$num_guia ";
				$rs_act=mysql_query($sel_act);
			
				$sel_act="UPDATE libro_guias SET foliodocref=$numfolio, fchdocref='$fecha_fac', tpodocref=$tipodte_fac WHERE numdoc=$num_guia ";
				$rs_act=mysql_query($sel_act);
			}
			
		} else { 
			echo "No existe: $dir_doc".'/fm/xml_dte/dte/'.$nombre_doc_timbrado; 
		}
	
	}	

?> 

