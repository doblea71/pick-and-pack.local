<?php    

    header('Content-type: text/plain; charset=ISO-8859-1');   
    date_default_timezone_set("America/Santiago");

    $Numero = 32;
    $Rut_Empresa = "77776347-4";
    $Id = 39;
    $Rut = "";
    $RutReceptor = "60803000-K";
    $RutEnviaSII = "";
    $NombreCliente = "";
    $Giro = "";
    $Direccion = "";
    $Comuna = "";
    $Ciudad = "";
    $Mail = "";
    $Fono = "";
    $DescuentoGlobal = 0;
    $PorcentajeDSCTO = 0;
    $Total = 0;
    $TotalExento = 0;
    $Neto = 0;
    $Iva = 0;
    $ImpuestoE = 0;
    $Comentarios = "";
    $TasaIVA = 19;
    $NombreEmpresa = "";
    $DireccionEmpresa = "";
    $GiroEmpresa = "";
    $CiudadEmpresa = "";
    $ComunaEmpresa = "";
    $Estado = 0;
    $FchResolV = "";
    $ActecoV = 0;
    $CdgSIISucurV = 0;
    $Resolucion = 0;
    $NombreFirma = '';
    $ContrasenaFirma = '';
    $TotalAbonado = 0;
    $FormaDePago = 2;
    $NombreEmpresa = "IMPORTADORA Y EXPORTADORA HAOBAO LIMITADA";
    $DireccionEmpresa = "UNION LATINOAMERICANA 28 LOC 4";
    $GiroEmpresa = "VENTA AL POR MENOR DE ARTICULOS DE FERRETERIA";
    $CiudadEmpresa = "SANTIAGO";
    $ComunaEmpresa = "SANTIAGO"; 
    $RutEnviaSII = "21962820-K";        
    $ActecoV = "1234567";
    $FchResolV = "2024-12-07";
    $Resolucion = 0;
    $CdgSIISucurV = 665;
    $NombreFirma = "Haiying2023.pfx";
    $ContrasenaFirma = "Mp52523232";
    $Estado = 1;
    $Rut = "1-9";
    $Fecha = "2024-12-07";
    $Responsable = "OPC";
    $Total = 5000;
    $TotalAbonado = 0;
    $TotalExento = 0;
    $ImpuestoE = 0;
    $Neto = 4202;
    $Iva = 798;
    $DescuentoGlobal = 0;
    $PorcentajeDSCTO = 0;
    $Comentarios = "";
    $Tipo = 39;
 	$FormaDePago = 1;
	$TSTED = $Fecha.'T'.date("H:i:s",time());
    $NombreCliente = "OscarPizarro";
    $Giro = "Ferreteria";
    $Direccion = "Antuhuenu 7277";
    $Cod_Comuna = "Huechuraba";
    $Comuna = "Santiago";
    $Ciudad = "Santiago";
    $Mail = "a@.cl";
    $Fono = "14234234234";
	$RNGDTED = 0;
	$RNGHTED = 0;
	$FATED = "";
	$RSAPKMTED = "";
	$RSAPKETED = "";
	$IDKTED = "";
	$FRMATED = "";
	$FirmaPKTED = "";
	
	$NombreFolio = "";
	$RutaXML = "";
	$CodigoFolio = 0;
	
	$NombreFolio = "FoliosSII7777634739120239172122.xml";
	
	if (file_exists($NombreFolio)) {
		$content = utf8_encode(file_get_contents($NombreFolio));
		$xmlTED = simplexml_load_string($content);
		$RSTED = (string) $xmlTED->CAF->DA->RS;
		$RSTED = str_replace('&', '&amp;', $RSTED);
		$RNGDTED = (string) $xmlTED->CAF->DA->RNG->D;
		$RNGHTED = (string) $xmlTED->CAF->DA->RNG->H;
		$FATED = (string) $xmlTED->CAF->DA->FA;
		$RSAPKMTED = (string) $xmlTED->CAF->DA->RSAPK->M;
		$RSAPKETED = (string) $xmlTED->CAF->DA->RSAPK->E;
		$IDKTED = (string) $xmlTED->CAF->DA->IDK;
		$FRMATED = (string) $xmlTED->CAF->FRMA;
		$FirmaPKTED = (string) $xmlTED->RSASK;
	} 

	$ReferenciaDTE = 'EnlaceFactura_T'.$Id.'F'.$Numero;
	
	$xml = '<Documento ID="'.$ReferenciaDTE.'">'."\n\t";
	$xml .= '<Encabezado>'."\n\t\t";
	$xml .= '<IdDoc>'."\n\t\t\t";
	$xml .= '<TipoDTE>'.$Id.'</TipoDTE>'."\n\t\t\t";
	$xml .= '<Folio>'.$Numero.'</Folio>'."\n\t\t\t";
	$xml .= '<FchEmis>'.$Fecha.'</FchEmis>'."\n\t\t\t"; 
	$xml .= '<IndServicio>3</IndServicio>'."\n\t\t\t"; 
	$xml .= '<FchVenc>'.$Fecha.'</FchVenc>'."\n\t\t"; 
	$xml .= '</IdDoc>'."\n\t\t";
	$xml .= '<Emisor>'."\n\t\t\t";
	$xml .= '<RUTEmisor>'.$Rut_Empresa.'</RUTEmisor>'."\n\t\t\t";  
	$xml .= '<RznSocEmisor>'.$RSTED.'</RznSocEmisor>'."\n\t\t\t";  
	$xml .= '<GiroEmisor>'.$GiroEmpresa.'</GiroEmisor>'."\n\t\t\t";  
	$xml .= '<DirOrigen>'.$DireccionEmpresa.'</DirOrigen>'."\n\t\t\t";
	$xml .= '<CmnaOrigen>'.$ComunaEmpresa.'</CmnaOrigen>'."\n\t\t";
	$xml .= '</Emisor>'."\n\t\t";
	$xml .= '<Receptor>'."\n\t\t\t";
	$xml .= '<RUTRecep>'.$Rut.'</RUTRecep>'."\n\t\t\t";
	$xml .= '<RznSocRecep>'.$NombreCliente.'</RznSocRecep>'."\n\t\t\t";
	$xml .= '<DirRecep>'.$Direccion.'</DirRecep>'."\n\t\t\t";
	$xml .= '<CmnaRecep>'.$Comuna.'</CmnaRecep>'."\n\t\t";
	$xml .= '</Receptor>'."\n\t\t";
	$xml .= '<Totales>'."\n\t\t\t";
	$xml .= '<MntNeto>'.$Neto.'</MntNeto>'."\n\t\t";
	if ($TotalExento>0) $xml .= '<MntExe>'.$TotalExento.'</MntExe>'."\n\t\t";
	$xml .= '<IVA>'.$Iva.'</IVA>'."\n\t\t";
	$xml .= '<MntTotal>'.$Total.'</MntTotal>'."\n\t\t";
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
	
		$datos = '<DD><RE>'.$Rut_Empresa.'</RE><TD>'.$Id.'</TD><F>'.$Numero.'</F><FE>'.$Fecha.'</FE><RR>'.$Rut.'</RR>';
		$datos .= '<RSR>'.$NombreCliente.'</RSR><MNT>'.$Total.'</MNT><IT1>'.$NombreProducto1.'</IT1><CAF version="1.0"><DA>';
		$datos .= '<RE>'.$Rut_Empresa.'</RE><RS>'.$RSTED.'</RS><TD>'.$Id.'</TD><RNG><D>'.$RNGDTED.'</D><H>'.$RNGHTED.'</H>';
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

	// ---  FIN TED ---

	// ---  SE CALCULA HASH DEL XML  ---

		$digest = base64_encode(sha1($xml, true));  
		echo 'digest :'.$digest."\n\n";

		$digestinfo = '<SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#"><CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"></CanonicalizationMethod><SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"></SignatureMethod><Reference URI="#'.$ReferenciaDTE.'"><Transforms><Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"></Transform></Transforms><DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"></DigestMethod><DigestValue>'.$digest.'</DigestValue></Reference></SignedInfo>';

		echo 'digestinfo :'.$digestinfo."\n\n";

	// ---  FIN HASH DEL XML  ---

	// ---  SE LEE EL CERTIFICADO  ---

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

	// ---  FIN LEE EL CERTIFICADO  ---

	// ---  SE FIRMA DIGESTINFO  ---

		if (!openssl_sign($digestinfo, $firmaDOC, $info_cert['pkey'], OPENSSL_ALGO_SHA1)) {
			echo openssl_error_string(); 
			exit;
		}
		$firmaDOC = base64_encode($firmaDOC);

	// ---  FIN FIRMA DIGESTINFO  ---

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
	$SetDTE .= '<RutEmisor>'.$Rut_Empresa.'</RutEmisor>'."\n\t\t";
	$SetDTE .= '<RutEnvia>'.$RutEnviaSII.'</RutEnvia>'."\n\t\t";
	$SetDTE .= '<RutReceptor>'.$RutReceptor.'</RutReceptor>'."\n\t\t";
	$SetDTE .= '<FchResol>'.$FchResolV.'</FchResol>'."\n\t\t";
	$SetDTE .= '<NroResol>'.$Resolucion.'</NroResol>'."\n\t\t";
	$SetDTE .= '<TmstFirmaEnv>'.$TSTED.'</TmstFirmaEnv>'."\n\t\t";
	$SetDTE .= '<SubTotDTE>'."\n\t\t\t";
	$SetDTE .= '<TpoDTE>'.$Id.'</TpoDTE>'."\n\t\t\t";
	$SetDTE .= '<NroDTE>1</NroDTE>'."\n\t\t";
	$SetDTE .= '</SubTotDTE>'."\n\t";
	$SetDTE .= '</Caratula>'."\n\t";
	$SetDTE .= '<DTE version="1.0">'."\n";
	$SetDTE .= $xmlDTE.'</DTE>'."\n\t";
	$SetDTE .= '</SetDTE>';
	
	$SetDTE2 = '<SetDTE ID="EnlaceFactura_SetDoc">'."\n\t";
	$SetDTE2 .= '<Caratula version="1.0">'."\n\t\t";
	$SetDTE2 .= '<RutEmisor>'.$Rut_Empresa.'</RutEmisor>'."\n\t\t";
	$SetDTE2 .= '<RutEnvia>'.$RutEnviaSII.'</RutEnvia>'."\n\t\t";
	$SetDTE2 .= '<RutReceptor>'.$RutReceptor.'</RutReceptor>'."\n\t\t";
	$SetDTE2 .= '<FchResol>'.$FchResolV.'</FchResol>'."\n\t\t";
	$SetDTE2 .= '<NroResol>'.$Resolucion.'</NroResol>'."\n\t\t";
	$SetDTE2 .= '<TmstFirmaEnv>'.$TSTED.'</TmstFirmaEnv>'."\n\t\t";
	$SetDTE2 .= '<SubTotDTE>'."\n\t\t\t";
	$SetDTE2 .= '<TpoDTE>'.$Id.'</TpoDTE>'."\n\t\t\t";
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
	
	$NombreDTE = dirname(__FILE__).'/Dte_'.$Rut_Empresa.'_'.$Id.'_'.$Numero.'.xml';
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