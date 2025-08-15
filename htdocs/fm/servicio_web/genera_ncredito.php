<?php    

	function genera_xml_ncredito( $numero_ncredito ) {

		//  file_put_contents ( 'log_crea_nc.txt', "Inicio : "."\n", FILE_APPEND );

		date_default_timezone_set('America/Santiago');
		include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );	
		
		$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
		if ($mysqli->connect_error) {
			die("Error de conexión: " . $mysqli->connect_error);
		}

		$tipodte = 61;
		$folio = $numero_ncredito;

		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
		$locempresa = $_SESSION['datos_sesion']['loc_emp'];	

        $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
        $rut_cli = substr($rut_cli, 0, -1);
		
		if ( $locempresa>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$locempresa; } else { $tab_articulos = 'articulos_'.$rut_cli; }

		$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
		$directorio_61  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/61/"; 

		$ambiente = paramx( "$rutempresa", $locempresa,'AMBIENTE', 'valor');

		$RutReceptor = "60803000-K";

		//=========================================================
		//		BUSCA NOMBRE ARCHIVO DE FOLIOS
		//=========================================================
		$query_folios = " SELECT * 
				FROM  sii_folios 
				WHERE rut_emi='$rutempresa' 
				AND   tipodte=$tipodte
				AND   ambiente=$ambiente
				AND   $folio BETWEEN inicio AND fin
		";
		$rs_consulta_fo = $mysqli->query($query_folios);
		if ( $rs_consulta_fo->num_rows > 0 ) {
			$lafila_fo = $rs_consulta_fo->fetch_assoc();
			$NombreFolio = $directorio_pfx.$lafila_fo["archivofolios"];
		}

//  file_put_contents ( 'log_crea_nc.txt', "query_folios : ".$query_folios."\n", FILE_APPEND );
//  file_put_contents ( 'log_crea_nc.txt', "NombreFolio : ".$NombreFolio."\n", FILE_APPEND );

		$NombreFirma = paramx( "$rutempresa", $locempresa, 'certificado', 'valor');
		$NombreFirma = $directorio_pfx.$NombreFirma;
		$ContrasenaFirma = paramx( "$rutempresa", $locempresa,'certificadolla', 'valor');
		$RUTdelEmisor = $rutempresa;
		$RznSocialEmisor = paramx( "$rutempresa", $locempresa,'RAZONSOCIAL', 'valor');
		$GiroEmisor = paramx( "$rutempresa", $locempresa,'GIROEMISOR', 'valor');
		$Acteconomica = paramx( "$rutempresa", $locempresa,'ACTIVIDADECO', 'valor');
		$CdgSIISucursal = paramx( "$rutempresa", $locempresa,'SUCURSALSII', 'valor');
		$DireccionOrigen = trim(paramx( "$rutempresa", $locempresa,'DIRECCION', 'valor'));
		$ComunaOrigen = trim(paramx( "$rutempresa", $locempresa,'COMUNAORIGEN', 'valor'));
		$CiudadOrigenDoc = trim(paramx( "$rutempresa", $locempresa,'CIUDADORIGEN', 'valor'));
		$FchResol = paramx( "$rutempresa", $locempresa,'FECHARESOLUCION', 'valor');
		$resolucion = paramx( "$rutempresa", $locempresa,'resolucion', 'valor');
		$RutEnvia = paramx( "$rutempresa", $locempresa,'RUTENVIA', 'valor') . "-" . paramx( "$rutempresa", $locempresa,'DVRUTENVIA', 'valor');

		//==================================================
		//                Datos del Cliente
		//==================================================
		$sqlNcredito = "
			Select *, 
				nc.codvendedor as codven
			from ncred_$rut_cli as nc, clientes_$rut_cli as cl 
			where 
				nc.borrado=0 and 
				nc.numdocimpreso=$folio and 
				nc.codcliente=cl.codcliente
		";
		$resultNcredito = $mysqli->query($sqlNcredito);
		if ($resultNcredito->num_rows == 0) {
			die("No se encontró la N. de Credito");
		}
		$ncreditos = $resultNcredito->fetch_assoc();
		$codfactura=$ncreditos['codfactura'];
		$coddoc=$ncreditos['coddoc'];

//  file_put_contents ( 'log_crea_nc.txt', "sqlNcredito : ".$sqlNcredito."\n", FILE_APPEND );
//  file_put_contents ( 'log_crea_nc.txt', "codfactura : ".$codfactura."\n", FILE_APPEND );

		$Fecha=$ncreditos['fecha'];
		$iva=$ncreditos['iva'];
		$codformapagof=$ncreditos["codformapagof"];
		$Razon_referencia = $ncreditos["observacion"];;
		$codref = $ncreditos["codref"];;

//  file_put_contents ( 'log_crea_nc.txt', "Razon_referencia : ".$Razon_referencia."\n", FILE_APPEND );
//  file_put_contents ( 'log_crea_nc.txt', "codref : ".$codref."\n", FILE_APPEND );

		if ( $codref==1 ) { $texto_razon_refe = 'Anula Factura de Referencia';  }
		if ( $codref==11 ) { $texto_razon_refe = 'Anula Nota de Debito de Referencia';  }
		if ( $codref==2 ) { $texto_razon_refe = 'Corrige Texto del Documento de Referencia';  }
		if ( $codref==3 ) { $texto_razon_refe = 'Corrige Montos factura electronica';  }
		if ( $codref==4 ) { $texto_razon_refe = 'Anula Boleta de Referencia';  }
		if ( $codref==5 ) { $texto_razon_refe = 'Corrige Montos boleta electronica';  }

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
		// 2: Credito;
		// 3: Sin costo (entrega gratuita) 

		$sqlFactura = "
			SELECT * 
			FROM facturas_$rut_cli 
			WHERE 
				codfactura=$codfactura AND 
				tipodte=33 and 
				rut_emi='$rutempresa' and
				loc_emi='$locempresa' and
				borrado=0 
		";
		$resultfactura = $mysqli->query($sqlFactura);
		if ($resultfactura->num_rows == 0) {
			die("No se encontró la N. de Credito");
		}
		$factura = $resultfactura->fetch_assoc();
		$fecha_doc = $factura["fecha"];
		$foliofactura = $factura["numfacturaimpresa"];

//  file_put_contents ( 'log_crea_nc.txt', "fecha_doc : ".$fecha_doc."\n", FILE_APPEND );
				
		$forma_de_pago=1;
		if ( $codformapagof==1 OR $codformapagof==5 ) { $forma_de_pago=1; }
		if ( $codformapagof==2 OR $codformapagof==3 OR $codformapagof==4 OR $codformapagof==99 ) { $forma_de_pago=2; }

		// Consultar cliente
		$sqlCliente = "SELECT * FROM clientes_$rut_cli WHERE codcliente = {$factura['codcliente']}";
		$resultCliente = $mysqli->query($sqlCliente);
		if ($resultCliente->num_rows == 0) {
			die("No se encontró el cliente.");
		}
		$cliente = $resultCliente->fetch_assoc();

//  file_put_contents ( 'log_crea_nc.txt', "cliente nif : ".$cliente['nif']."\n", FILE_APPEND );

		// Consultar dirección
		$sqlDireccion = "SELECT * FROM direcciones_$rut_cli WHERE coddireccion = {$factura['coddir']}";
		$resultDireccion = $mysqli->query($sqlDireccion);
		if ($resultDireccion->num_rows == 0) {
			die("No se encontró la dirección.");
		}
		$direccion = $resultDireccion->fetch_assoc();

//  file_put_contents ( 'log_crea_nc.txt', "direccion : ".$direccion['direccion']."\n", FILE_APPEND );

		$TSTED = $Fecha.'T'.date("H:i:s",time());
		$ReferenciaDTE = 'EnlaceNCredito_'.$tipodte.'F'.$folio;

//  file_put_contents ( 'log_crea_nc.txt', "NombreFolio : ".$NombreFolio."\n", FILE_APPEND );
		
		if (file_exists($NombreFolio)) {
			$content = utf8_encode(file_get_contents($NombreFolio));
			$xmlTED = simplexml_load_string($content);
			$RSTED = (string) $xmlTED->CAF->DA->RS;
			$RSTED = str_replace('&', '&amp;', $RSTED);
			$RETED = (string) $xmlTED->CAF->DA->RE;
			$RNGDTED = (string) $xmlTED->CAF->DA->RNG->D;
			$RNGHTED = (string) $xmlTED->CAF->DA->RNG->H;
			$FATED = (string) $xmlTED->CAF->DA->FA;
			$RSAPKMTED = (string) $xmlTED->CAF->DA->RSAPK->M;
			$RSAPKETED = (string) $xmlTED->CAF->DA->RSAPK->E;
			$IDKTED = (string) $xmlTED->CAF->DA->IDK;
			$FRMATED = (string) $xmlTED->CAF->FRMA;
			$FirmaPKTED = (string) $xmlTED->RSASK;
		} 
		
		//====================================================================
		//                          Calcula Totales
		//====================================================================
		$contador=0;
		$consulta2 = "
			Select * 
			from ncred_linea_$rut_cli 
			where 
				coddoc=$coddoc
			order by numlinea ASC
		";

		//  file_put_contents ( 'log_crea_nc.txt', "consulta2 : ".$consulta2."\n", FILE_APPEND );

		$resultado2 = $mysqli->query($consulta2);
		while ( $det_ncredito = $resultado2->fetch_assoc() ) {

			$codarticulo = $det_ncredito["codigo"];

			//  file_put_contents ( 'log_crea_nc.txt', "codarticulo : ".$codarticulo."\n", FILE_APPEND );

			$sel_articulos="SELECT * FROM $tab_articulos WHERE codarticulo=$codarticulo ";
			$rs_articulos = $mysqli->query($sel_articulos);
			$det_articulos = $rs_articulos->fetch_assoc();
			$excento = $det_articulos["excento"];

			//  file_put_contents ( 'log_crea_nc.txt', "sel_articulos : ".$sel_articulos."\n", FILE_APPEND );

			if ( $contador==0 ) {
				$descripcion_articulo = $det_articulos["descripcion"];
			}		

			$descar    = $det_articulos["descripcion"];
			//  file_put_contents ( 'log_crea_nc.txt', "descar : ".$descar."\n", FILE_APPEND );

			$precio    = $det_ncredito["precio"];
			$cantidad  = $det_ncredito["cantidad"];
			$importe   = $det_ncredito["importe"];
			$cod_impto = $det_ncredito["cod_impto"];
			$por_impto = $det_ncredito["por_impto"];
			$ret_impto = $det_ncredito["ret_impto"];

			$dcto_prod = $det_ncredito["dcto"];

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
		$ivai=$ncreditos["iva"];		
		$dcto=$ncreditos["descuentototal"];

		// CALCULA PORCENTAJE DE DCTO 
		if ( $dcto>0 ) {
			$pdesc = ( $dcto * 100 ) / $subtot_noexcento;
		} else {
			$pdesc = 0;
		}		
		
		//======================================================================
		$tot_impto = $tot_impto - (( $tot_impto * $pdesc ) /100 );
		//======================================================================
	
		if ( $subtot_noexcento>0 ) {
			$subtot_noexcento_dcto = $subtot_noexcento - $dcto;
			$MontoNeto = $subtot_noexcento_dcto;		
		} else {
			$MontoNeto = 0;	
			$subtot_noexcento_dcto = 0;	
		}
		$totiva = $MontoNeto*($ivai/100);
		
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

		//  file_put_contents ( 'log_crea_nc.txt', "MontoTotal : ".$MontoTotal."\n", FILE_APPEND );
		//  file_put_contents ( 'log_crea_nc.txt', "ValorIVA : ".$totivaD."\n", FILE_APPEND );
		//  file_put_contents ( 'log_crea_nc.txt', "MontoNeto : ".$MontoNeto."\n", FILE_APPEND );

		$totalfactura = $MontoTotal;
		$montoiva     = $totivaD;
		$montoneto    = $MontoNeto;

//		$totalfactura = $factura['totalfactura'];
//		$montoneto    = number_format( $totalfactura / 1.19, 0, '', '' );
//		$montoiva     = number_format( $totalfactura - $montoneto, 0, '', '' );

		$RUTRecep  = str_replace(".", "", $cliente['nif']);

		$xml = '<Documento ID="'.$ReferenciaDTE.'">'."\n\t";
		$xml .= '<Encabezado>'."\n\t\t";
		$xml .= '<IdDoc>'."\n\t\t\t";
		$xml .= '<TipoDTE>'.$tipodte.'</TipoDTE>'."\n\t\t\t";
		$xml .= '<Folio>'.$folio.'</Folio>'."\n\t\t\t";
		$xml .= '<FchEmis>'.$Fecha.'</FchEmis>'."\n\t\t\t"; 
		$xml .= '<FmaPago>'.$forma_de_pago.'</FmaPago>'."\n\t\t\t"; 
		$xml .= '<FchCancel>'.$Fecha.'</FchCancel>'."\n\t\t"; 
		$xml .= '<FchVenc>'.$Fecha.'</FchVenc>'."\n\t\t"; 
		$xml .= '</IdDoc>'."\n\t\t";

		$xml .= '<Emisor>'."\n\t\t\t";
		$xml .= '<RUTEmisor>'.$RETED.'</RUTEmisor>'."\n\t\t\t";  
		$xml .= '<RznSoc>'.$RSTED.'</RznSoc>'."\n\t\t\t";  
		$xml .= '<GiroEmis>'.$GiroEmisor.'</GiroEmis>'."\n\t\t\t";  
		$xml .= '<Acteco>'.$Acteconomica.'</Acteco>'."\n\t\t\t";  
		$xml .= '<CdgSIISucur>'.$CdgSIISucursal.'</CdgSIISucur>'."\n\t\t\t";  
		$xml .= '<DirOrigen>'.$DireccionOrigen.'</DirOrigen>'."\n\t\t\t";
		$xml .= '<CmnaOrigen>'.$ComunaOrigen.'</CmnaOrigen>'."\n\t\t";
		$xml .= '<CiudadOrigen>'.$CiudadOrigenDoc.'</CiudadOrigen>'."\n\t\t";
		$xml .= '</Emisor>'."\n\t\t";

		$xml .= '<Receptor>'."\n\t\t\t";
		$xml .= '<RUTRecep>'.$RUTRecep.'</RUTRecep>'."\n\t\t\t";
		$xml .= '<RznSocRecep>'.substr($cliente['nombre'],0,39).'</RznSocRecep>'."\n\t\t\t";
		$xml .= '<GiroRecep>'.substr($cliente['girocliente'],0,39).'</GiroRecep>'."\n\t\t\t";
		$xml .= '<DirRecep>'.substr(trim($direccion['direccion']),0,60).'</DirRecep>'."\n\t\t\t";
		$xml .= '<CmnaRecep>'.substr(trim($direccion['dirlocalidad']),0,20).'</CmnaRecep>'."\n\t\t";
		$xml .= '<CiudadRecep>'.substr(trim($direccion['dirlocalidad']),0,20).'</CiudadRecep>'."\n\t\t";
		$xml .= '</Receptor>'."\n\t\t";

		$xml .= '<RUTSolicita>'.$RutEnvia.'</RUTSolicita>'."\n\t\t\t";

		$xml .= '<Totales>'."\n\t\t\t";
		$xml .= '<MntNeto>'.$montoneto.'</MntNeto>'."\n\t\t";
		$xml .= '<TasaIVA>'.$iva.'</TasaIVA>'."\n\t\t";
		$xml .= '<IVA>'.$montoiva.'</IVA>'."\n\t\t";
		$xml .= '<MntTotal>'.$totalfactura.'</MntTotal>'."\n\t\t";
		$xml .= '</Totales>'."\n\t";

		$xml .= '</Encabezado>'."\n\t";
		
		//  file_put_contents ( 'log_crea_nc.txt', "xml : ".$xml."\n", FILE_APPEND );

		//==================================================================		
		//            SE GENERA DETALLE DE LA NOTA DE CREDITO
		//==================================================================	
		$contador = 1;
		$consulta2 = "
			Select * 
			from ncred_linea_$rut_cli 
			where 
				coddoc=$coddoc
			order by numlinea ASC
		";
		$resultado2 = $mysqli->query($consulta2);
		while ( $det_ncrediro = $resultado2->fetch_assoc() ) {

			$codarticulo=$det_ncrediro['codigo'];
			$preciou=$det_ncrediro['precio'];       // Precio neto
			$glosa_linea=$det_ncrediro['glosa'];
			$cantidad = number_format( $det_ncrediro['cantidad'], 3, ".", "" );
			$PrcItem = number_format( $det_ncrediro['pre_iva'], 2, ".", "" );
			$MontoItem = number_format( $det_ncrediro['importe_iva'], 0, ",", "" );
			$importe = number_format( $det_ncrediro['importe'], 0, ",", "" );

			//  file_put_contents ( 'log_crea_nc.txt', "codarticulo : ".$codarticulo."\n", FILE_APPEND );
		
			$sel_articulos = " SELECT * FROM $tab_articulos WHERE codarticulo=$codarticulo ";
			$rs_articulos = $mysqli->query($sel_articulos);
			$articulos_det = $rs_articulos->fetch_assoc();
			$acotado = $articulos_det['descripcion'];			

			//  file_put_contents ( 'log_crea_nc.txt', "descripcion : ".$acotado."\n", FILE_APPEND );

			$acotado = substr( $acotado, 0, 40);
		//	$acotado = car_xml_b( $acotado );
			$referencia = $articulos_det['referencia'];
			$excento = utf8_decode($articulos_det['excento']);
			$codembalaje = utf8_decode($articulos_det['codembalaje']);
			
			if ( $referencia<>'GLOSA' and $referencia<>'glosa' ) {
				$NmbItem=$acotado;
			} else {
				$NmbItem=substr( $glosa_linea, 0, 79 );
			}
			
			$xml .= '<Detalle>'."\n\t";                        
			$xml .= '<NroLinDet>'.$contador.'</NroLinDet>'."\n\t"; 
			$xml .= '<CdgItem>'."\n\t";
			$xml .= '<TpoCodigo>INT1</TpoCodigo>'."\n\t";
			$xml .= '<VlrCodigo>'.trim($referencia).'</VlrCodigo>'."\n\t";
			$xml .= '</CdgItem>'."\n\t";
			$xml .= '<NmbItem>'.$NmbItem.'</NmbItem>'."\n\t";
			$xml .= '<DscItem>'.$NmbItem.'</DscItem>'."\n\t";
			$xml .= '<QtyItem>'.$cantidad.'</QtyItem>'."\n\t";
			$xml .= '<UnmdItem>Un</UnmdItem>'."\n\t";
			$xml .= '<PrcItem>'.$preciou.'</PrcItem>'."\n\t";
			$xml .= '<MontoItem>'.$importe.'</MontoItem>'."\n\t";
			$xml .= '</Detalle>'."\n\t";	
		
			if ( $contador==1 ) { $NombreProducto1 = $NmbItem; }
			$contador++;
			//  file_put_contents ( 'log_crea_nc.txt', "xml : ".$xml."\n", FILE_APPEND );

		}

		if ( $dcto>0 ) {
			$xml .= '<DscRcgGlobal>'."\n\t";                        
			$xml .= '<NroLinDR>1</NroLinDR>'."\n\t"; 
			$xml .= '<TpoMov>D</TpoMov>'."\n\t";
			$xml .= '<TpoValor>$</TpoValor>'."\n\t";
			$xml .= '<ValorDR>'.number_format( $dcto, 2, ".", "" ).'</ValorDR>'."\n\t";
			$xml .= '</DscRcgGlobal>'."\n\t";	
		}	

		$xml .= '<Referencia>'."\n\t";                        
		$xml .= '<NroLinRef>1</NroLinRef>'."\n\t"; 
		$xml .= '<TpoDocRef>33</TpoDocRef>'."\n\t";
		$xml .= '<FolioRef>'.$foliofactura.'</FolioRef>'."\n\t";
		$xml .= '<FchRef>'.$fecha_doc.'</FchRef>'."\n\t";
		$xml .= '<CodRef>1</CodRef>'."\n\t";
		$xml .= '<RazonRef>Anula Factura de Referencia</RazonRef>'."\n\t";
		$xml .= '</Referencia>'."\n\t";	

		// ---  TED ---
		$datos = '<DD><RE>'.$RETED.'</RE><TD>'.$tipodte.'</TD><F>'.$folio.'</F><FE>'.$Fecha.'</FE><RR>'.$RUTRecep.'</RR>';
		$datos .= '<RSR>'.substr($cliente['nombre'],0,39).'</RSR><MNT>'.$totalfactura.'</MNT><IT1>'.$NombreProducto1.'</IT1><CAF version="1.0"><DA>';
		$datos .= '<RE>'.$RUTdelEmisor.'</RE><RS>'.$RSTED.'</RS><TD>'.$tipodte.'</TD><RNG><D>'.$RNGDTED.'</D><H>'.$RNGHTED.'</H>';
		$datos .= '</RNG><FA>'.$FATED.'</FA><RSAPK><M>'.$RSAPKMTED.'</M><E>'.$RSAPKETED.'</E></RSAPK><IDK>'.$IDKTED.'</IDK></DA>';
		$datos .= '<FRMA algoritmo="SHA1withRSA">'.$FRMATED.'</FRMA></CAF><TSTED>'.$TSTED.'</TSTED></DD>';

		//  file_put_contents ( 'log_crea_nc.txt', "datos : ".$datos."\n", FILE_APPEND );
		
		$resourcePrivateKey = openssl_get_privatekey($FirmaPKTED);

		if (!openssl_sign(utf8_decode($datos), $firma, $resourcePrivateKey, OPENSSL_ALGO_SHA1)) {
			echo openssl_error_string(); 
			exit;
		}
		$FirmaDTED = base64_encode($firma);
		
		// echo  'FirmaDTED :'.$FirmaDTED."<br>"; 
		
		$xml .= '<TED version="1.0">'.$datos.'<FRMT algoritmo="SHA1withRSA">'.$FirmaDTED.'</FRMT></TED>'."\n";
		$xml .= '<TmstFirma>'.$TSTED.'</TmstFirma></Documento>'; 

		$nombre_doc_ted = $directorio_61.'DTE_'.$tipodte.'_'.$folio.'_'.$Fecha.'_TED.xml';
		$ted_para_pdf417 = '<TED version="1.0">'.$datos.'<FRMT algoritmo="SHA1withRSA">'.$FirmaDTED.'</FRMT></TED>';
		file_put_contents( $nombre_doc_ted, $ted_para_pdf417 );
		
		$digest = base64_encode(sha1($xml, true));  
		
		// echo  'digest :'.$digest."<br>";
		
		$digestinfo = '<SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#"><CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"></CanonicalizationMethod><SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"></SignatureMethod><Reference URI="#'.$ReferenciaDTE.'"><Transforms><Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"></Transform></Transforms><DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"></DigestMethod><DigestValue>'.$digest.'</DigestValue></Reference></SignedInfo>';

		// echo  'digestinfo :'.$digestinfo."<br>";
	
		if (!$almacen_cert = file_get_contents($NombreFirma)) {
			echo "Error: No se puede leer el fichero del certificado\n";
			exit;
		} 
		if (openssl_pkcs12_read($almacen_cert, $info_cert, $ContrasenaFirma)) {
			$Certificado = trim(str_replace(array('-----BEGIN CERTIFICATE-----', '-----END CERTIFICATE-----'), '', $info_cert['cert']));
		} else {
			echo "Error: No se puede leer el almacén de certificados.\n";
			exit;
		}
		
		// var_dump($info_cert['pkey']);
		
		if (!openssl_sign($digestinfo, $firmaDOC, $info_cert['pkey'], OPENSSL_ALGO_SHA1)) {
			echo openssl_error_string(); // En caso de error en la firma, se muestra el mensaje
			exit;
		}
		$firmaDOC = base64_encode($firmaDOC);
		
		$digestInfoXML = $digestinfo; 
		$digestinfo = str_replace(' xmlns="http://www.w3.org/2000/09/xmldsig#"', '', $digestinfo); 
		$signature = wordwrap($firmaDOC, 64, "\n", true);
		
		$details = openssl_pkey_get_details(openssl_pkey_get_private($info_cert['pkey']));
		$Modulo = wordwrap(base64_encode($details['rsa']['n']),64,"\n", true);
		$Exponente = wordwrap(base64_encode($details['rsa']['e']), 64, "\n", true);
		
		$FirmaPHP = '<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">'.$digestinfo.'<SignatureValue>'.$signature.'</SignatureValue><KeyInfo><KeyValue><RSAKeyValue><Modulus>'.$Modulo.'</Modulus><Exponent>'.$Exponente.'</Exponent></RSAKeyValue></KeyValue><X509Data><X509Certificate>'.$Certificado.'</X509Certificate></X509Data></KeyInfo></Signature>';
		
		$FirmaPHP2 = '<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">'.$digestInfoXML.'<SignatureValue>'.$signature.'</SignatureValue><KeyInfo><KeyValue><RSAKeyValue><Modulus>'.$Modulo.'</Modulus><Exponent>'.$Exponente.'</Exponent></RSAKeyValue></KeyValue><X509Data><X509Certificate>'.$Certificado.'</X509Certificate></X509Data></KeyInfo></Signature>';
		
		$xmlDTE = $xml."\n".$FirmaPHP;
		$xmlDTE2 = $xml."\n".$FirmaPHP2;
		
		$SetDTE  = '<SetDTE xmlns="http://www.sii.cl/SiiDte" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" ID="EnlaceFactura_SetDoc">'."\n\t";
		$SetDTE .= '<Caratula version="1.0">'."\n\t\t";
		$SetDTE .= '<RutEmisor>'.$RUTdelEmisor.'</RutEmisor>'."\n\t\t";
		$SetDTE .= '<RutEnvia>'.$RutEnvia.'</RutEnvia>'."\n\t\t";
		$SetDTE .= '<RutReceptor>'.$RutReceptor.'</RutReceptor>'."\n\t\t";
		$SetDTE .= '<FchResol>'.$FchResol.'</FchResol>'."\n\t\t";
		$SetDTE .= '<NroResol>'.$resolucion.'</NroResol>'."\n\t\t";
		$SetDTE .= '<TmstFirmaEnv>'.$TSTED.'</TmstFirmaEnv>'."\n\t\t";
		$SetDTE .= '<SubTotDTE>'."\n\t\t\t";
		$SetDTE .= '<TpoDTE>'.$tipodte.'</TpoDTE>'."\n\t\t\t";
		$SetDTE .= '<NroDTE>1</NroDTE>'."\n\t\t";
		$SetDTE .= '</SubTotDTE>'."\n\t";
		$SetDTE .= '</Caratula>'."\n\t";
		$SetDTE .= '<DTE version="1.0">'."\n";
		$SetDTE .= $xmlDTE.'</DTE>'."\n\t";
		$SetDTE .= '</SetDTE>';
		
		$SetDTE2  = '<SetDTE ID="EnlaceFactura_SetDoc">'."\n\t";
		$SetDTE2 .= '<Caratula version="1.0">'."\n\t\t";
		$SetDTE2 .= '<RutEmisor>'.$RUTdelEmisor.'</RutEmisor>'."\n\t\t";
		$SetDTE2 .= '<RutEnvia>'.$RutEnvia.'</RutEnvia>'."\n\t\t";
		$SetDTE2 .= '<RutReceptor>'.$RutReceptor.'</RutReceptor>'."\n\t\t";
		$SetDTE2 .= '<FchResol>'.$FchResol.'</FchResol>'."\n\t\t";
		$SetDTE2 .= '<NroResol>'.$resolucion.'</NroResol>'."\n\t\t";
		$SetDTE2 .= '<TmstFirmaEnv>'.$TSTED.'</TmstFirmaEnv>'."\n\t\t";
		$SetDTE2 .= '<SubTotDTE>'."\n\t\t\t";
		$SetDTE2 .= '<TpoDTE>'.$tipodte.'</TpoDTE>'."\n\t\t\t";
		$SetDTE2 .= '<NroDTE>1</NroDTE>'."\n\t\t";
		$SetDTE2 .= '</SubTotDTE>'."\n\t";
		$SetDTE2 .= '</Caratula>'."\n\t";
		$SetDTE2 .= '<DTE version="1.0">'."\n";
		$SetDTE2 .= $xmlDTE2.'</DTE>'."\n\t";
		$SetDTE2 .= '</SetDTE>';
		
		$digestSetDTE = base64_encode(sha1($SetDTE, true));   
		// echo  'digest :'.$digestSetDTE."<br>";
		
		$digestinfoSetDTE = '<SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"><CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"></CanonicalizationMethod><SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"></SignatureMethod><Reference URI="#EnlaceFactura_SetDoc"><Transforms><Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"></Transform></Transforms><DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"></DigestMethod><DigestValue>'.$digestSetDTE.'</DigestValue></Reference></SignedInfo>';
		// echo  'sgned info '.$digestinfoSetDTE."<br>";
		
		if (!openssl_sign($digestinfoSetDTE, $firmaDOCSetDTE, $info_cert['pkey'], OPENSSL_ALGO_SHA1)) {
			echo openssl_error_string(); 
			exit;
		}
		// echo  'XML '.$xml."<br>";

		$firmaDOCSetDTE = base64_encode($firmaDOCSetDTE);  
		$signatureSetDTE = wordwrap($firmaDOCSetDTE, 64, "\n", true);
		
		$FirmaPHPSetDTE = '<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">'.$digestinfoSetDTE.'<SignatureValue>'.$signatureSetDTE.'</SignatureValue><KeyInfo><KeyValue><RSAKeyValue><Modulus>'.$Modulo.'</Modulus><Exponent>'.$Exponente.'</Exponent></RSAKeyValue></KeyValue><X509Data><X509Certificate>'.$Certificado.'</X509Certificate></X509Data></KeyInfo></Signature>';
		
		$SetDTE2 .= $FirmaPHPSetDTE;
		
		$xmlFinal  = '<?xml version="1.0" encoding="ISO-8859-1"?>'."\n";
		$xmlFinal .= '<EnvioDTE xmlns="http://www.sii.cl/SiiDte" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sii.cl/SiiDte EnvioDTE_v10.xsd" version="1.0">'."\n";
		$xmlFinal .= utf8_decode($SetDTE2).'</EnvioDTE>';
		
		$NombreDTE = $directorio_61.'/DTE'.'_'.$tipodte.'_'.$folio.'_'.$Fecha.'.xml';
		$doc = new DOMDocument();
		$doc->formatOutput = FALSE; 
		$doc->preserveWhiteSpace = TRUE;
		$doc->loadXML($xmlFinal);
		$doc->save($NombreDTE);

		return(1);
	}
		
	function aaaasanitize($txt)	{
		// si no se pasó un texto o bien es un número no se hace nada
		if (!$txt || is_numeric($txt)) {
			return $txt;
		}
		
		// convertir "predefined entities" de XML
		$txt = str_replace(
			array('', '&#38;', '&lt;', '&#60;', '&gt;', '&#62', '&quot;', '&#34;', '&apos;', '&#39;'),
			array('&', '&', '<', '<', '>', '>', '"', '"', '\'', '\''),
			$txt
		);
		$txt = str_replace(
			array('&', '"', '\'', 'ñ', 'Ñ', 'Ã', '‘', 'Ã?', 'Ã‘', 'Á', 'É', 'Í', 'Ó', 'Ú', '/', '’’', '’', 'ª', '`', '<', '>', '/', '?', '¿', 'º', '°', '’', 'Â°', 'Ã‰', 'Ã', '‰', '?'),
			array('', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
			$txt
		);
		
		// entregar texto sanitizado
		return $txt;
	}
		
	function xxxxxcar_xml_b( $entrada ) {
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
  
?>