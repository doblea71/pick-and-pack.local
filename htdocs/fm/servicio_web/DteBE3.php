<?php    

function genera_xml_boleta( $numero_boleta ) {

	date_default_timezone_set('America/Santiago');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );	
	
	$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}
	
	$tipodte = 39;
	$folio = $numero_boleta;

	$debugcodigo=0;
	if ( $debugcodigo==0 ) {
		if ( file_exists( 'Log_Genera_Boleta.txt' ) ) {
			unlink( 'Log_Genera_Boleta.txt' );
		}
	}

	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
	$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$locempresa = $_SESSION['datos_sesion']['loc_emp'];	

	$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
	$rut_cli = substr($rut_cli, 0, -1);

	if ( $locempresa>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$locempresa; } else { $tab_articulos = 'articulos_'.$rut_cli; }

	$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
	$directorio_39  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/39/"; 

	$RutReceptor = "60803000-K";
	$TotalExento = 0;

	if ( $debugcodigo==1 ) {
		file_put_contents( 'Log_Genera_Boleta.txt', 'directorio_pfx : '.$directorio_pfx."\n", FILE_APPEND );
		file_put_contents( 'Log_Genera_Boleta.txt', 'directorio_39 : '.$directorio_39."\n", FILE_APPEND );
	}

	$ambiente = paramx( "$rutempresa", $locempresa, 'AMBIENTE', 'valor');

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
	if ( $debugcodigo==1 ) {
		file_put_contents( 'Log_Genera_Boleta.txt', 'query_folios : '.$query_folios."\n", FILE_APPEND );
	}

	$rs_consulta_fo = $mysqli->query($query_folios);
	if ( $rs_consulta_fo->num_rows > 0 ) {
		$lafila_fo = $rs_consulta_fo->fetch_assoc();
		$NombreFolio = $directorio_pfx.$lafila_fo["archivofolios"];
	}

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

	// Consultar datos de la factura
	$sqlFactura = "SELECT * FROM facturas_$rut_cli WHERE boleta=$folio AND tipodte=$tipodte and rut_emi='$rutempresa' and  loc_emi='$locempresa' and borrado=0 ";

	if ( $debugcodigo==1 ) {
		file_put_contents( 'Log_Genera_Boleta.txt', 'sqlFactura : '.$sqlFactura."\n", FILE_APPEND );
	}

	$resultFactura = $mysqli->query($sqlFactura);
	if ($resultFactura->num_rows == 0) {
		die("No se encontró la factura.");
	}
	$factura = $resultFactura->fetch_assoc();
	$codfactura=$factura['codfactura'];
	$Fecha=$factura['fecha'];

	// Consultar cliente
	$sqlCliente = "SELECT * FROM clientes_$rut_cli WHERE codcliente = {$factura['codcliente']}";

	if ( $debugcodigo==1 ) {
		file_put_contents( 'Log_Genera_Boleta.txt', 'sqlCliente : '.$sqlCliente."\n", FILE_APPEND );
	}

	$resultCliente = $mysqli->query($sqlCliente);
	if ($resultCliente->num_rows == 0) {
		die("No se encontró el cliente.");
	}
	$cliente = $resultCliente->fetch_assoc();

	// Consultar dirección
	$sqlDireccion = "SELECT * FROM direcciones_$rut_cli WHERE coddireccion = {$factura['coddir']}";

	if ( $debugcodigo==1 ) {
		file_put_contents( 'Log_Genera_Boleta.txt', 'sqlDireccion : '.$sqlDireccion."\n", FILE_APPEND );
	}

	$resultDireccion = $mysqli->query($sqlDireccion);
	if ($resultDireccion->num_rows == 0) {
		die("No se encontró la dirección.");
	}
	$direccion = $resultDireccion->fetch_assoc();

	$TSTED = $Fecha.'T'.date("H:i:s",time());
	$ReferenciaDTE = 'EnlaceFactura_T'.$tipodte.'F'.$folio;
	
	if ( $debugcodigo==1 ) {
		file_put_contents( 'Log_Genera_Boleta.txt', 'NombreFolio : '.$NombreFolio."\n", FILE_APPEND );
	}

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
	
	$montoiva  = $factura['totalfactura'] * 0.19;
	$montoiva  = number_format( $montoiva, 0, '', '' );
	$montoneto = $factura['totalfactura'] - $montoiva;
	$RUTRecep  = str_replace(".", "", $cliente['nif']);

	$xml = '<Documento ID="'.$ReferenciaDTE.'">'."\n\t";
	$xml .= '<Encabezado>'."\n\t\t";
	$xml .= '<IdDoc>'."\n\t\t\t";
	$xml .= '<TipoDTE>'.$tipodte.'</TipoDTE>'."\n\t\t\t";
	$xml .= '<Folio>'.$folio.'</Folio>'."\n\t\t\t";
	$xml .= '<FchEmis>'.$Fecha.'</FchEmis>'."\n\t\t\t"; 
	$xml .= '<IndServicio>3</IndServicio>'."\n\t\t\t"; 
	$xml .= '</IdDoc>'."\n\t\t";
	$xml .= '<Emisor>'."\n\t\t\t";
	$xml .= '<RUTEmisor>'.$RETED.'</RUTEmisor>'."\n\t\t\t";  
	$xml .= '<RznSocEmisor>'.$RSTED.'</RznSocEmisor>'."\n\t\t\t";  
	$xml .= '<GiroEmisor>'.$GiroEmisor.'</GiroEmisor>'."\n\t\t\t";  
	$xml .= '<DirOrigen>'.$DireccionOrigen.'</DirOrigen>'."\n\t\t\t";
	$xml .= '<CmnaOrigen>'.$ComunaOrigen.'</CmnaOrigen>'."\n\t\t";
	$xml .= '</Emisor>'."\n\t\t";
	$xml .= '<Receptor>'."\n\t\t\t";
	$xml .= '<RUTRecep>'.$RUTRecep.'</RUTRecep>'."\n\t\t\t";
	$xml .= '<RznSocRecep>'.substr($cliente['nombre'],0,39).'</RznSocRecep>'."\n\t\t\t";
	$xml .= '<DirRecep>'.trim($direccion['direccion']).'</DirRecep>'."\n\t\t\t";
	$xml .= '<CmnaRecep>'.trim($direccion['dirlocalidad']).'</CmnaRecep>'."\n\t\t";
	$xml .= '</Receptor>'."\n\t\t";
	$xml .= '<Totales>'."\n\t\t\t";
	$xml .= '<MntNeto>'.$montoneto.'</MntNeto>'."\n\t\t";
	if ($TotalExento>0) $xml .= '<MntExe>'.$TotalExento.'</MntExe>'."\n\t\t";
	$xml .= '<IVA>'.$montoiva.'</IVA>'."\n\t\t";
	$xml .= '<MntTotal>'.$factura['totalfactura'].'</MntTotal>'."\n\t\t";
	$xml .= '</Totales>'."\n\t";
	$xml .= '</Encabezado>'."\n\t";
	
	if ( $debugcodigo==1 ) {
		file_put_contents( 'Log_Genera_Boleta.txt', 'xml : '.$xml."\n", FILE_APPEND );
	}

	//==================================================================		
	//                SE GENERA DETALLE DE FACTURA
	//==================================================================	
	$contador=1;
	$consulta2 = "Select * from factulinea_$rut_cli where codfactura=$codfactura order by numlinea ASC";

	if ( $debugcodigo==1 ) {
		file_put_contents( 'Log_Genera_Boleta.txt', 'consulta2 : '.$consulta2."\n", FILE_APPEND );
	}

	$resultado2 = $mysqli->query($consulta2);
	while ( $det_boleta = $resultado2->fetch_assoc() ) {

		$codarticulo=$det_boleta['codigo'];
		$preciou=$det_boleta['precio'];
		$glosa_linea=$det_boleta['glosa'];
		$cantidad = number_format( $det_boleta['cantidad'], 3, ".", "" );
		$PrcItem = number_format( $det_boleta['pre_iva'], 2, ".", "" );
		$MontoItem = number_format( $det_boleta['importe_iva'], 0, ",", "" );
	
		$sel_articulos = " SELECT * FROM $tab_articulos WHERE codarticulo=$codarticulo ";
		$rs_articulos = $mysqli->query($sel_articulos);
		$articulos_det = $rs_articulos->fetch_assoc();
		
		$acotado = $articulos_det['descripcion'];			
		$acotado = substr( $acotado, 0, 40);
		$acotado = car_xml_b( $acotado );
		$referencia = car_xml_b($articulos_det['referencia']);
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
		$xml .= '<TpoCodigo>'.trim($referencia).'</TpoCodigo>'."\n\t";
		$xml .= '<VlrCodigo>'.trim($referencia).'</VlrCodigo>'."\n\t";
		$xml .= '</CdgItem>'."\n\t";
		$xml .= '<NmbItem>'.$NmbItem.'</NmbItem>'."\n\t";
		$xml .= '<QtyItem>'.$cantidad.'</QtyItem>'."\n\t";
		$xml .= '<PrcItem>'.$PrcItem.'</PrcItem>'."\n\t";
		$xml .= '<MontoItem>'.$MontoItem.'</MontoItem>'."\n\t";
		$xml .= '</Detalle>'."\n\t";	
	
		if ( $contador==1 ) { $NombreProducto1 = $NmbItem; }
		$contador++;
	}

	// ---  TED ---
	$datos = '<DD><RE>'.$RETED.'</RE><TD>'.$tipodte.'</TD><F>'.$folio.'</F><FE>'.$Fecha.'</FE><RR>'.$RUTRecep.'</RR>';
	$datos .= '<RSR>'.substr($cliente['nombre'],0,39).'</RSR><MNT>'.$factura['totalfactura'].'</MNT><IT1>'.$NombreProducto1.'</IT1><CAF version="1.0"><DA>';
	$datos .= '<RE>'.$RUTdelEmisor.'</RE><RS>'.$RSTED.'</RS><TD>'.$tipodte.'</TD><RNG><D>'.$RNGDTED.'</D><H>'.$RNGHTED.'</H>';
	$datos .= '</RNG><FA>'.$FATED.'</FA><RSAPK><M>'.$RSAPKMTED.'</M><E>'.$RSAPKETED.'</E></RSAPK><IDK>'.$IDKTED.'</IDK></DA>';
	$datos .= '<FRMA algoritmo="SHA1withRSA">'.$FRMATED.'</FRMA></CAF><TSTED>'.$TSTED.'</TSTED></DD>';
  
	if ( $debugcodigo==1 ) {
		file_put_contents( 'Log_Genera_Boleta.txt', 'datos : '.$datos."\n", FILE_APPEND );
	}

	$resourcePrivateKey = openssl_get_privatekey($FirmaPKTED);

	if (!openssl_sign(utf8_decode($datos), $firma, $resourcePrivateKey, OPENSSL_ALGO_SHA1)) {
		echo openssl_error_string(); 
		exit;
	}
	$FirmaDTED = base64_encode($firma);
	
	$xml .= '<TED version="1.0">'.$datos.'<FRMT algoritmo="SHA1withRSA">'.$FirmaDTED.'</FRMT></TED>'."\n";
	$xml .= '<TmstFirma>'.$TSTED.'</TmstFirma></Documento>'; 

	$nombre_doc_ted = $directorio_39.'DTE_'.$tipodte.'_'.$folio.'_'.$Fecha.'_TED.xml';
	$ted_para_pdf417 = '<TED version="1.0">'.$datos.'<FRMT algoritmo="SHA1withRSA">'.$FirmaDTED.'</FRMT></TED>';
	file_put_contents( $nombre_doc_ted, $ted_para_pdf417 );
	
	$digest = base64_encode(sha1($xml, true));  
	
	$digestinfo = '<SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#"><CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"></CanonicalizationMethod><SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"></SignatureMethod><Reference URI="#'.$ReferenciaDTE.'"><Transforms><Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"></Transform></Transforms><DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"></DigestMethod><DigestValue>'.$digest.'</DigestValue></Reference></SignedInfo>';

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
	
	$SetDTE = '<SetDTE xmlns="http://www.sii.cl/SiiDte" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" ID="EnlaceFactura_SetDoc">'."\n\t";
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
	
	$SetDTE2 = '<SetDTE ID="EnlaceFactura_SetDoc">'."\n\t";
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
	
	$digestinfoSetDTE = '<SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"><CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"></CanonicalizationMethod><SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"></SignatureMethod><Reference URI="#EnlaceFactura_SetDoc"><Transforms><Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"></Transform></Transforms><DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"></DigestMethod><DigestValue>'.$digestSetDTE.'</DigestValue></Reference></SignedInfo>';
	// echo  'sgned info '.$digestinfoSetDTE."<br>";
	
	if (!openssl_sign($digestinfoSetDTE, $firmaDOCSetDTE, $info_cert['pkey'], OPENSSL_ALGO_SHA1)) {
		echo openssl_error_string(); 
		exit;
	}

	$firmaDOCSetDTE = base64_encode($firmaDOCSetDTE);  
	$signatureSetDTE = wordwrap($firmaDOCSetDTE, 64, "\n", true);
	
	$FirmaPHPSetDTE = '<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">'.$digestinfoSetDTE.'<SignatureValue>'.$signatureSetDTE.'</SignatureValue><KeyInfo><KeyValue><RSAKeyValue><Modulus>'.$Modulo.'</Modulus><Exponent>'.$Exponente.'</Exponent></RSAKeyValue></KeyValue><X509Data><X509Certificate>'.$Certificado.'</X509Certificate></X509Data></KeyInfo></Signature>';
	
	$SetDTE2 .= $FirmaPHPSetDTE;
	
	$xmlFinal = '<?xml version="1.0" encoding="ISO-8859-1"?>'."\n";
	$xmlFinal .= '<EnvioBOLETA xmlns="http://www.sii.cl/SiiDte" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sii.cl/SiiDte EnvioBOLETA_v11.xsd" version="1.0">'."\n";
	$xmlFinal .= utf8_decode($SetDTE2).'</EnvioBOLETA>';
	
	$NombreDTE = $directorio_39.'/DTE'.'_'.$tipodte.'_'.$folio.'_'.$Fecha.'.xml';
	$doc = new DOMDocument();
	$doc->formatOutput = FALSE; 
	$doc->preserveWhiteSpace = TRUE;
	$doc->loadXML($xmlFinal);
	$doc->save($NombreDTE);

	return(1);

}
	
	function sanitize($txt)	{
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
	

  
?>