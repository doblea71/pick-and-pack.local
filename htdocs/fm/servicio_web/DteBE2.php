<?php    

    header('Content-type: text/plain; charset=ISO-8859-1');   
    date_default_timezone_set("America/Santiago");

	$Usuario_l="tuinvent_fmas";  
	$Password_l="Mp52523232!";
	$Servidor_l="www.tuinventario360.cl"; 
	$BaseDeDatos_l="tuinvent_fmas";
	
	// Conexión a la base de datos
	$mysqli = new mysqli($Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l);
	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}

	// Función para obtener parámetros desde la tabla parametros_fm
	function param($nombre_parametro, $campo)
	{
		global $mysqli;
		$query_param = "SELECT * FROM parametros_fm WHERE nombre = '$nombre_parametro'";
		$result = $mysqli->query($query_param);
		if ($result && $result->num_rows > 0) {
			$row = $result->fetch_assoc();
			return $row[$campo];
		} else {
			return "NO EXISTE PARAMETRO: $nombre_parametro";
		}
	}

	// Datos del emisor desde los parámetros
	$resolucion ='';
	$RUTdelEmisor = param('RUT', 'valor') . "-" . param('DVRUT', 'valor');
	$RUTdelEmisor = str_replace(".", "", $RUTdelEmisor);
	$RznSocialEmisor = param('RAZONSOCIAL', 'valor');
	$GiroEmisor = param('GIROEMISOR', 'valor');
	$Acteconomica = param('ACTIVIDADECO', 'valor');
	$CdgSIISucursal = param('SUCURSALSII', 'valor');
	$DireccionOrigen = trim(param('DIRECCION', 'valor'));
	$ComunaOrigen = trim(param('COMUNAORIGEN', 'valor'));
	$CiudadOrigenDoc = trim(param('CIUDADORIGEN', 'valor'));
	$FchResol = param('FECHARESOLUCION', 'valor');
    $FchResol = "2024-12-07";
	$resolucion = param('resolucion', 'valor');
	$RutEnvia = param('RUTENVIA', 'valor') . "-" . param('DVRUTENVIA', 'valor');

	// Parámetros de entrada
	$tipoDTE = 39; // Boleta Electrónica
	$folio = 30; // Número del documento
	$codFactura = 22; // Código de la factura

	// Consultar datos de la factura
	$sqlFactura = "SELECT * FROM facturas WHERE codfactura = $codFactura AND tipodte = $tipoDTE AND boleta = $folio";
	$resultFactura = $mysqli->query($sqlFactura);
	if ($resultFactura->num_rows == 0) {
		die("No se encontró la factura.");
	}
	$factura = $resultFactura->fetch_assoc();

	// Consultar cliente
	$sqlCliente = "SELECT * FROM clientes WHERE codcliente = {$factura['codcliente']}";
	$resultCliente = $mysqli->query($sqlCliente);
	if ($resultCliente->num_rows == 0) {
		die("No se encontró el cliente.");
	}
	$cliente = $resultCliente->fetch_assoc();

	// Consultar dirección
	$sqlDireccion = "SELECT * FROM direcciones WHERE coddireccion = {$factura['coddir']}";
	$resultDireccion = $mysqli->query($sqlDireccion);
	if ($resultDireccion->num_rows == 0) {
		die("No se encontró la dirección.");
	}
	$direccion = $resultDireccion->fetch_assoc();

	// Consultar líneas de la factura
	$sqlLineas = "SELECT * FROM factulinea WHERE codfactura = $codFactura";
	$resultLineas = $mysqli->query($sqlLineas);
	if ($resultLineas->num_rows == 0) {
		die("No se encontraron líneas en la factura.");
	}

    $Fecha = date("Y-m-d");
    $RutReceptor = "60803000-K";
    $NombreFirma = "Haiying2023.pfx";
    $ContrasenaFirma = "Mp52523232";
	$TSTED = $Fecha.'T'.date("H:i:s",time());
	$NombreFolio = "FoliosSII7777634739120239172122.xml";
	$ReferenciaDTE = 'EnlaceFactura_T'.$tipoDTE.'F'.$folio;
	
	if (file_exists($NombreFolio)) {
		$content = utf8_encode(file_get_contents($NombreFolio));
		$xmlTED = simplexml_load_string($content);
		$RSTED = (string) $xmlTED->CAF->DA->RS;
//		$RSTED = str_replace('&', '&amp;', $RSTED);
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
	
echo 'RSTED :'.$RSTED."\n\n"; 	
echo 'RETED :'.$RETED."\n\n"; 	
echo 'RNGDTED :'.$RNGDTED."\n\n"; 	
echo 'RNGHTED :'.$RNGHTED."\n\n"; 	
echo 'FATED :'.$FATED."\n\n"; 	
echo 'RSAPKMTED :'.$RSAPKMTED."\n\n"; 	
echo 'RSAPKETED :'.$RSAPKETED."\n\n"; 	
echo 'IDKTED :'.$IDKTED."\n\n"; 	
echo 'FRMATED :'.$FRMATED."\n\n"; 	
echo 'FirmaPKTED :'.$FirmaPKTED."\n\n"; 	
		
	
/*	
		if (!file_exists($NombreFolio)) {
			die("Error: El archivo CAF no existe: $NombreFolio");
		}
		$xmlCAF = simplexml_load_file($NombreFolio);
		if (!$xmlCAF) {
			die("Error: No se pudo cargar el archivo CAF. Verifique el formato XML.");
		}
//		echo "<pre>";
//		print_r($xmlCAF);
//		echo "</pre>";
		if (!isset($xmlCAF->CAF->DA)) {
			die("Error: El nodo <CAF> o <DA> no se encontró en el archivo CAF.");
		}	
*/	
	
	$montoiva = $factura['totalfactura']*0.19;
	$montoneto=$factura['totalfactura'] - $montoiva ;
	
	$RUTRecep = str_replace(".", "", $cliente['nif']);

	$xml = '<Documento ID="'.$ReferenciaDTE.'">'."\n\t";
	$xml .= '<Encabezado>'."\n\t\t";
	$xml .= '<IdDoc>'."\n\t\t\t";
	$xml .= '<TipoDTE>'.$tipoDTE.'</TipoDTE>'."\n\t\t\t";
	$xml .= '<Folio>'.$folio.'</Folio>'."\n\t\t\t";
	$xml .= '<FchEmis>'.$Fecha.'</FchEmis>'."\n\t\t\t"; 
	$xml .= '<IndServicio>3</IndServicio>'."\n\t\t\t"; 
	$xml .= '<FchVenc>'.$Fecha.'</FchVenc>'."\n\t\t"; 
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
    $xml .= '<Detalle>'."\n\t";                        
    $xml .= '<NroLinDet>1</NroLinDet>'."\n\t";
    $xml .= '<CdgItem>'."\n\t";
    $xml .= '<TpoCodigo>ALFA20</TpoCodigo>'."\n\t";
    $xml .= '<VlrCodigo>glosa</VlrCodigo>'."\n\t";
    $xml .= '</CdgItem>'."\n\t";
    $xml .= '<NmbItem>opc</NmbItem>'."\n\t";
    $xml .= '<QtyItem>1.000</QtyItem>'."\n\t";
    $xml .= '<PrcItem>5000.00</PrcItem>'."\n\t";
    $xml .= '<MontoItem>5000</MontoItem>'."\n\t";
    $xml .= '</Detalle>'."\n\t";
  
	$NombreProducto1 = "aaaa";
 
	// ---  TED ---
	$datos = '<DD><RE>'.$RETED.'</RE><TD>'.$tipoDTE.'</TD><F>'.$folio.'</F><FE>'.$Fecha.'</FE><RR>'.$RUTRecep.'</RR>';
	$datos .= '<RSR>'.$RSTED.'</RSR><MNT>'.$factura['totalfactura'].'</MNT><IT1>'.$NombreProducto1.'</IT1><CAF version="1.0"><DA>';
	$datos .= '<RE>'.$RUTdelEmisor.'</RE><RS>'.$RSTED.'</RS><TD>'.$tipoDTE.'</TD><RNG><D>'.$RNGDTED.'</D><H>'.$RNGHTED.'</H>';
	$datos .= '</RNG><FA>'.$FATED.'</FA><RSAPK><M>'.$RSAPKMTED.'</M><E>'.$RSAPKETED.'</E></RSAPK><IDK>'.$IDKTED.'</IDK></DA>';
	$datos .= '<FRMA algoritmo="SHA1withRSA">'.$FRMATED.'</FRMA></CAF><TSTED>'.$TSTED.'</TSTED></DD>';
  
	$resourcePrivateKey = openssl_get_privatekey($FirmaPKTED);

	if (!openssl_sign(utf8_decode($datos), $firma, $resourcePrivateKey, OPENSSL_ALGO_SHA1)) {
		echo openssl_error_string(); 
		exit;
	}
	$FirmaDTED = base64_encode($firma);
	
	echo 'FirmaDTED :'.$FirmaDTED."\n\n"; 
	
	$xml .= '<TED version="1.0">'.$datos.'<FRMT algoritmo="SHA1withRSA">'.$FirmaDTED.'</FRMT></TED>'."\n";
	$xml .= '<TmstFirma>'.$TSTED.'</TmstFirma></Documento>'; 
	
	$digest = base64_encode(sha1($xml, true));  
	
	echo 'digest :'.$digest."\n\n";
	
	$digestinfo = '<SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#"><CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"></CanonicalizationMethod><SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"></SignatureMethod><Reference URI="#'.$ReferenciaDTE.'"><Transforms><Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"></Transform></Transforms><DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"></DigestMethod><DigestValue>'.$digest.'</DigestValue></Reference></SignedInfo>';

	echo 'digestinfo :'.$digestinfo."\n\n";
  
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
	
	var_dump($info_cert['pkey']);
	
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
	
	$details = openssl_pkey_get_details(openssl_pkey_get_private($info_cert['pkey']));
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
	$SetDTE .= '<TpoDTE>'.$tipoDTE.'</TpoDTE>'."\n\t\t\t";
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
	$SetDTE2 .= '<TpoDTE>'.$tipoDTE.'</TpoDTE>'."\n\t\t\t";
	$SetDTE2 .= '<NroDTE>1</NroDTE>'."\n\t\t";
	$SetDTE2 .= '</SubTotDTE>'."\n\t";
	$SetDTE2 .= '</Caratula>'."\n\t";
	$SetDTE2 .= '<DTE version="1.0">'."\n";
	$SetDTE2 .= $xmlDTE2.'</DTE>'."\n\t";
	$SetDTE2 .= '</SetDTE>';
	
	$digestSetDTE = base64_encode(sha1($SetDTE, true));   
	echo 'digest :'.$digestSetDTE."\n\n";
	
	$digestinfoSetDTE = '<SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"><CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"></CanonicalizationMethod><SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"></SignatureMethod><Reference URI="#EnlaceFactura_SetDoc"><Transforms><Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"></Transform></Transforms><DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"></DigestMethod><DigestValue>'.$digestSetDTE.'</DigestValue></Reference></SignedInfo>';
	echo 'sgned info '.$digestinfoSetDTE."\n\n";
	
	if (!openssl_sign($digestinfoSetDTE, $firmaDOCSetDTE, $info_cert['pkey'], OPENSSL_ALGO_SHA1)) {
		echo openssl_error_string(); //en el caso que la función anterior de openssl arrojará algun error, este sería visualizado gracias a esta línea
		exit;
	}

	echo 'XML '.$xml."\n\n";


	$firmaDOCSetDTE = base64_encode($firmaDOCSetDTE);  
	$signatureSetDTE = wordwrap($firmaDOCSetDTE, 64, "\n", true);
	
	$FirmaPHPSetDTE = '<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">'.$digestinfoSetDTE.'<SignatureValue>'.$signatureSetDTE.'</SignatureValue><KeyInfo><KeyValue><RSAKeyValue><Modulus>'.$Modulo.'</Modulus><Exponent>'.$Exponente.'</Exponent></RSAKeyValue></KeyValue><X509Data><X509Certificate>'.$Certificado.'</X509Certificate></X509Data></KeyInfo></Signature>';
	
	$SetDTE2 .= $FirmaPHPSetDTE;
	
	$xmlFinal = '<?xml version="1.0" encoding="ISO-8859-1"?>'."\n";
	$xmlFinal .= '<EnvioBOLETA xmlns="http://www.sii.cl/SiiDte" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sii.cl/SiiDte EnvioBOLETA_v11.xsd" version="1.0">'."\n";
	$xmlFinal .= utf8_decode($SetDTE2).'</EnvioBOLETA>';
	
	$NombreDTE = dirname(__FILE__).'/Dte_'.$RUTdelEmisor.'_'.$tipoDTE.'_'.$folio.'.xml';
	$doc = new DOMDocument();
	$doc->formatOutput = FALSE; 
	$doc->preserveWhiteSpace = TRUE;
	$doc->loadXML($xmlFinal);
	$doc->save($NombreDTE);
	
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
  
?>