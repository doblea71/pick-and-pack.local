<?php
	
	$Usuario_l="tuinvent_fmas";  
	$Password_l="Mp52523232!";
	$Servidor_l="www.tuinventario360.cl"; 
	$BaseDeDatos_l="tuinvent_fmas";
	
	// Conexión a la base de datos
	$mysqli = new mysqli($Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l);
	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}

	// Ejecución
	$nombreCAF = "FoliosSII7777634739120239172122.xml";
	$nombrePFX = "Haiying2023.pfx";
	$passwordPFX = "Mp52523232";
		
	$CAF = cargarCAF($nombreCAF);
	$certs = cargarCertificado($nombrePFX, $passwordPFX);
	$privateKey = $certs['pkey'];
	$certificado = $certs['cert'];

	// Parámetros
	$tipoDTE = 39; // Boleta Electrónica
	$folio = 26; // Número del documento
	$codFactura = 22; // Código de la factura

	// Consultas
	$factura = obtenerFactura($codFactura);
	$cliente = obtenerCliente($factura['codcliente']);
	$direccion = obtenerDireccion($factura['coddir']);
	$lineas = obtenerLineasDetalle($codFactura);

	// Generación de TED
	$TED = generarTED($factura, $cliente, $CAF, $factura['boleta'], $privateKey);

	// Generación del DTE firmado
	$DTE = generarDTEFirmado(
		$factura,
		$cliente,
		$direccion,
		$lineas,
		$TED,
		$factura['boleta'],
		param('RUT', 'valor') . '-' . param('DVRUT', 'valor'),
		param('RAZONSOCIAL', 'valor'),
		param('GIROEMISOR', 'valor'),
		param('ACTIVIDADECO', 'valor'),
		param('DIRECCION', 'valor'),
		param('COMUNAORIGEN', 'valor'),
		$certificado,
		$privateKey
	);

	// Guardar el archivo XML
	file_put_contents("DTE_{$factura['boleta']}.xml", $DTE);
	echo "DTE generado exitosamente.";

//	$DTEXml = file_get_contents("DTE_22.xml"); // Reemplaza con el nombre de tu archivo DTE XML
	$DTEXml = $DTE;

	// Cargar el certificado y clave privada
	$certs = cargarCertificado( $nombrePFX, $passwordPFX); // Ruta y contraseña de tu PFX
	$privateKey = $certs['pkey'];
	$certificado = $certs['cert'];

	// Generar el sobre firmado
	$envioFirmado = ensobrarFirmadoBoleta($DTEXml, $certificado, $privateKey);

	// Guardar el sobre firmado
	file_put_contents("EnvioDTE_22.xml", $envioFirmado);

	echo "Sobre firmado generado exitosamente.";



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

	// Función para cargar el archivo CAF
	function cargarCAF($nombreCAF)
	{
		if (!file_exists($nombreCAF)) {
			die("Error: El archivo CAF no existe: $nombreCAF");
		}

		// Cargar el XML
		$xmlCAF = simplexml_load_file($nombreCAF);
		if (!$xmlCAF) {
			die("Error: No se pudo cargar el archivo CAF. Verifique el formato XML.");
		}

		// Depuración: Mostrar la estructura completa del XML cargado
//		echo "<pre>";
//		print_r($xmlCAF);
//		echo "</pre>";

		// Verificar la existencia del nodo CAF y DA
		if (!isset($xmlCAF->CAF->DA)) {
			die("Error: El nodo <CAF> o <DA> no se encontró en el archivo CAF.");
		}

		return $xmlCAF;
	}

		

	// Función para cargar el certificado desde un archivo PFX
	function cargarCertificado($nombrePFX, $password)
	{
		if (!file_exists($nombrePFX)) {
			die("El archivo PFX no existe: $nombrePFX");
		}

		$certData = file_get_contents($nombrePFX);
		$certs = [];
		if (!openssl_pkcs12_read($certData, $certs, $password)) {
			die("Error al leer el archivo PFX: contraseña incorrecta o formato inválido.");
		}

		return $certs; // Retorna un array con 'cert', 'pkey' y 'extracerts'
	}

	// Función para obtener datos de la factura
	function obtenerFactura($codFactura)
	{
		global $mysqli;
		$sql = "SELECT * FROM facturas WHERE codfactura = $codFactura";
		$result = $mysqli->query($sql);
		if ($result->num_rows == 0) {
			die("No se encontró la factura con codfactura = $codFactura.");
		}
		return $result->fetch_assoc();
	}

		

	// Función para obtener datos del cliente
	function obtenerCliente($codCliente)
	{
		global $mysqli;
		$sql = "SELECT * FROM clientes WHERE codcliente = $codCliente";
		$result = $mysqli->query($sql);
		if ($result->num_rows == 0) {
			die("No se encontró el cliente con codcliente = $codCliente.");
		}
		return $result->fetch_assoc();
	}

	// Función para obtener la dirección del cliente
	function obtenerDireccion($codDireccion)
	{
		global $mysqli;
		$sql = "SELECT * FROM direcciones WHERE coddireccion = $codDireccion";
		$result = $mysqli->query($sql);
		if ($result->num_rows == 0) {
			die("No se encontró la dirección con coddireccion = $codDireccion.");
		}
		return $result->fetch_assoc();
	}


	// Función para obtener las líneas de detalle de la factura
	function obtenerLineasDetalle($codFactura)
	{
		global $mysqli;
		$sql = "SELECT * FROM factulinea WHERE codfactura = $codFactura";
		$result = $mysqli->query($sql);
		if ($result->num_rows == 0) {
			die("No se encontraron líneas de detalle para la factura con codfactura = $codFactura.");
		}
		$lineas = [];
		while ($row = $result->fetch_assoc()) {
			$lineas[] = $row;
		}
		return $lineas;
	}

	function generarTED($factura, $cliente, $CAF, $folio, $privateKey)
	{
		// Verificar acceso al nodo <RE>
		if (!isset($CAF->CAF->DA->RE)) {
			die("Error: El nodo <RE> no existe en el archivo CAF.");
		}

		$RUTEmisor = (string)$CAF->CAF->DA->RE;

		if (empty($RUTEmisor)) {
			die("Error: El RUT del emisor (RE) no se encontró en el CAF o está vacío.");
		}

		$TED = new DOMDocument('1.0', 'UTF-8');
		$TED->formatOutput = true;

		$tedRoot = $TED->createElement('TED');
		$tedRoot->setAttribute('version', '1.0');
		$TED->appendChild($tedRoot);

		$dd = $TED->createElement('DD');
		$tedRoot->appendChild($dd);

		$dd->appendChild($TED->createElement('RE', $RUTEmisor)); // RUT del emisor
		$dd->appendChild($TED->createElement('TD', $factura['tipodte'])); // Tipo DTE
		$dd->appendChild($TED->createElement('F', $folio)); // Folio
		$dd->appendChild($TED->createElement('FE', $factura['fecha'])); // Fecha de emisión
//		$dd->appendChild($TED->createElement('RR', $cliente['nif'])); // RUT receptor
		$dd->appendChild($TED->createElement('RR', '1-9' )); // RUT receptor
		$dd->appendChild($TED->createElement('RSR', substr($cliente['nombre'],0,30 ) )); // Razón social receptor
		$dd->appendChild($TED->createElement('MNT', $factura['totalfactura'])); // Monto total
		$dd->appendChild($TED->createElement('IT1', substr($factura['observacion'], 0, 40))); // Descripción (máx 40 caracteres)

		// Nodo CAF dentro del TED
		$cafNode = $TED->importNode(dom_import_simplexml($CAF->CAF), true);
		$dd->appendChild($cafNode);

		// Nodo TSTED (timestamp del TED)
		$TSTED = date('Y-m-d\TH:i:s');
		$dd->appendChild($TED->createElement('TSTED', $TSTED));

		// Firmar el TED
		$ddXML = $dd->C14N(); // Canonicalizar el contenido del nodo DD
		openssl_sign($ddXML, $signature, $privateKey, OPENSSL_ALGO_SHA1);
		$firmaBase64 = base64_encode($signature);

		$frmt = $TED->createElement('FRMT', $firmaBase64);
		$frmt->setAttribute('algoritmo', 'SHA1withRSA');
		$tedRoot->appendChild($frmt);

		return $TED->saveXML($tedRoot);
	}

function generarDTEFirmado($factura, $cliente, $direccion, $lineas, $TED, $folio, $RUTdelEmisor, $RznSocialEmisor, $GiroEmisor, $Acteconomica, $DireccionOrigen, $ComunaOrigen, $certificado, $privateKey)
{
    $doc = new DOMDocument('1.0', 'UTF-8');
    $doc->formatOutput = true;

    // Nodo raíz
    $DTE = $doc->createElement('DTE');
    $DTE->setAttribute('version', '1.0');
    $doc->appendChild($DTE);

    // Nodo Documento
    $Documento = $doc->createElement('Documento');
    $Documento->setAttribute('ID', "EnlaceFactura_T{$factura['tipodte']}F{$folio}");
    $DTE->appendChild($Documento);

    // Encabezado
    $Encabezado = $doc->createElement('Encabezado');
    $Documento->appendChild($Encabezado);

    // IdDoc
    $IdDoc = $doc->createElement('IdDoc');
    $Encabezado->appendChild($IdDoc);
    $IdDoc->appendChild($doc->createElement('TipoDTE', $factura['tipodte']));
    $IdDoc->appendChild($doc->createElement('Folio', $folio));
    $IdDoc->appendChild($doc->createElement('FchEmis', $factura['fecha']));
    $IdDoc->appendChild($doc->createElement('IndServicio', '3')); // Servicio afecto
//    $IdDoc->appendChild($doc->createElement('FchVenc', $factura['fecha'])); // Fecha de vencimiento

    // Emisor
    $Emisor = $doc->createElement('Emisor');
    $Encabezado->appendChild($Emisor);
    $Emisor->appendChild($doc->createElement('RUTEmisor', $RUTdelEmisor));
    $Emisor->appendChild($doc->createElement('RznSocEmisor', $RznSocialEmisor));
    $Emisor->appendChild($doc->createElement('GiroEmisor', $GiroEmisor));
//    $Emisor->appendChild($doc->createElement('Acteco', $Acteconomica));
    $Emisor->appendChild($doc->createElement('DirOrigen', $DireccionOrigen));
    $Emisor->appendChild($doc->createElement('CmnaOrigen', $ComunaOrigen));

    // Receptor
    $Receptor = $doc->createElement('Receptor');
    $Encabezado->appendChild($Receptor);
//    $Receptor->appendChild($doc->createElement('RUTRecep', $cliente['nif'] ));
    $Receptor->appendChild($doc->createElement('RUTRecep', '1-9'));
    $Receptor->appendChild($doc->createElement('RznSocRecep', $cliente['nombre']));
    $Receptor->appendChild($doc->createElement('DirRecep', $direccion['direccion']));
    $Receptor->appendChild($doc->createElement('CmnaRecep', $direccion['dirlocalidad']));

    // Totales
    $Totales = $doc->createElement('Totales');
    $Encabezado->appendChild($Totales);
    $Totales->appendChild($doc->createElement('MntTotal', $factura['totalfactura']));

    // Detalle
    foreach ($lineas as $linea) {
        $Detalle = $doc->createElement('Detalle');
        $Documento->appendChild($Detalle);
        $Detalle->appendChild($doc->createElement('NroLinDet', $linea['numlinea']));
        $Detalle->appendChild($doc->createElement('NmbItem', $linea['glosa']));
        $Detalle->appendChild($doc->createElement('QtyItem', number_format($linea['cantidad'], 3, '.', '') ));
        $Detalle->appendChild($doc->createElement('PrcItem', number_format($linea['precio'], 2, '.', '') ));
        $Detalle->appendChild($doc->createElement('MontoItem', number_format($linea['importe'], 0, '.', '') ));
    }

    // Nodo TED
    $TEDDoc = new DOMDocument();
    if (!$TEDDoc->loadXML($TED)) {
        die("Error: El XML del TED no se pudo cargar correctamente.");
    }
    $TEDNode = $doc->importNode($TEDDoc->documentElement, true);
    $Documento->appendChild($TEDNode);

	// TmstFirma
    $Documento->appendChild($doc->createElement('TmstFirma', date('Y-m-d\TH:i:s')));



    // Firmar el documento completo
    $documentoXML = $Documento->C14N();
    if (!$documentoXML) {
        die("Error: No se pudo generar la canonicalización del nodo Documento.");
    }

    // Generar la firma
 //   if (!openssl_sign($documentoXML, $signature, $privateKey, OPENSSL_ALGO_SHA1)) {
 //       die("Error: No se pudo firmar el documento con la clave privada.");
 //   }
  //  $firmaBase64 = base64_encode($signature);

    // Nodo Signature
    $Signature = $doc->createElement('Signature');
    $Signature->setAttribute('xmlns', 'http://www.w3.org/2000/09/xmldsig#');
    $Documento->appendChild($Signature);

    // Nodo SignedInfo
    $SignedInfo = $doc->createElement('SignedInfo');
    $Signature->appendChild($SignedInfo);

    // Método de canonicalización
    $CanonicalizationMethod = $doc->createElement('CanonicalizationMethod');
    $CanonicalizationMethod->setAttribute('Algorithm', 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315');
    $SignedInfo->appendChild($CanonicalizationMethod);

    // Método de firma
    $SignatureMethod = $doc->createElement('SignatureMethod');
    $SignatureMethod->setAttribute('Algorithm', 'http://www.w3.org/2000/09/xmldsig#rsa-sha1');
    $SignedInfo->appendChild($SignatureMethod);

    // Nodo Reference
    $Reference = $doc->createElement('Reference');
    $Reference->setAttribute('URI', "#EnlaceFactura_T{$factura['tipodte']}F{$folio}");
    $SignedInfo->appendChild($Reference);

    // Transforms
    $Transforms = $doc->createElement('Transforms');
    $Reference->appendChild($Transforms);

    $Transform = $doc->createElement('Transform');
    $Transform->setAttribute('Algorithm', 'http://www.w3.org/2000/09/xmldsig#enveloped-signature');
    $Transforms->appendChild($Transform);

    // DigestMethod
    $DigestMethod = $doc->createElement('DigestMethod');
    $DigestMethod->setAttribute('Algorithm', 'http://www.w3.org/2000/09/xmldsig#sha1');
    $Reference->appendChild($DigestMethod);

    // DigestValue
    $DigestValue = base64_encode(sha1($documentoXML, true));
    $Reference->appendChild($doc->createElement('DigestValue', $DigestValue));

    // SignatureValue
    $Signature->appendChild($doc->createElement('SignatureValue', $firmaBase64));

    // KeyInfo
    $KeyInfo = $doc->createElement('KeyInfo');
    $Signature->appendChild($KeyInfo);

    $X509Data = $doc->createElement('X509Data');
    $KeyInfo->appendChild($X509Data);

    // Limpiar el certificado para el formato correcto en XMLDSIG
    $certificadoLimpio = str_replace([
        "-----BEGIN CERTIFICATE-----", 
        "-----END CERTIFICATE-----", 
        "\r", 
        "\n"
    ], "", $certificado);

    $X509Data->appendChild($doc->createElement('X509Certificate', $certificadoLimpio));

    return $doc->saveXML();
}


function ensobrarFirmadoBoleta($DTEXml, $certificado, $privateKey)
{
    $doc = new DOMDocument('1.0', 'ISO-8859-1');
    $doc->formatOutput = true;

    // Nodo raíz "EnvioBOLETA"
    $EnvioBOLETA = $doc->createElement('EnvioBOLETA');
    $EnvioBOLETA->setAttribute('xmlns', 'http://www.sii.cl/SiiDte');
    $EnvioBOLETA->setAttribute('xmlns:xsi', 'http://www.w3.org/2001/XMLSchema-instance');
    $EnvioBOLETA->setAttribute('xsi:schemaLocation', 'http://www.sii.cl/SiiDte EnvioBOLETA_v11.xsd');
    $EnvioBOLETA->setAttribute('version', '1.0');
    $doc->appendChild($EnvioBOLETA);

    // Nodo "SetDTE"
    $SetDTE = $doc->createElement('SetDTE');
    $SetDTE->setAttribute('ID', 'EnlaceFactura_SetDoc');
    $EnvioBOLETA->appendChild($SetDTE);

    // Nodo "Caratula"
    $Caratula = $doc->createElement('Caratula');
    $Caratula->setAttribute('version', '1.0');
    $SetDTE->appendChild($Caratula);

    // Elementos de la carátula
    $Caratula->appendChild($doc->createElement('RutEmisor', param('RUT', 'valor') . '-' . param('DVRUT', 'valor')));
    $Caratula->appendChild($doc->createElement('RutEnvia', param('RUTENVIA', 'valor') . '-' . param('DVRUTENVIA', 'valor')));
    $Caratula->appendChild($doc->createElement('RutReceptor', '60803000-K'));
    $Caratula->appendChild($doc->createElement('FchResol', param('FECHARESOLUCION', 'valor')));
    $Caratula->appendChild($doc->createElement('NroResol', param('resolucion', 'valor')));
    $Caratula->appendChild($doc->createElement('TmstFirmaEnv', date('Y-m-d\TH:i:s')));

    // SubTotDTE
    $SubTotDTE = $doc->createElement('SubTotDTE');
    $SubTotDTE->appendChild($doc->createElement('TpoDTE', '39'));
    $SubTotDTE->appendChild($doc->createElement('NroDTE', '1'));
    $Caratula->appendChild($SubTotDTE);

    // Agregar el DTE
    $DocumentoDTE = new DOMDocument();
    if (!$DocumentoDTE->loadXML($DTEXml)) {
        die("Error: No se pudo cargar el DTE para ensobrar.");
    }
    $DTEImported = $doc->importNode($DocumentoDTE->documentElement, true);
    $SetDTE->appendChild($DTEImported);

    // Canonicalización de SetDTE
    $SetDTECanonical = $SetDTE->C14N();

    // Firmar el SetDTE
    if (!openssl_sign($SetDTECanonical, $signature, $privateKey, OPENSSL_ALGO_SHA1)) {
        die("Error: No se pudo firmar el SetDTE con la clave privada.");
    }
    $firmaBase64 = base64_encode($signature);

    // Nodo "Signature"
    $Signature = $doc->createElement('Signature');
    $Signature->setAttribute('xmlns', 'http://www.w3.org/2000/09/xmldsig#');
    $EnvioBOLETA->appendChild($Signature);

    // Nodo "SignedInfo"
    $SignedInfo = $doc->createElement('SignedInfo');
    $Signature->appendChild($SignedInfo);

    // CanonicalizationMethod
    $CanonicalizationMethod = $doc->createElement('CanonicalizationMethod');
    $CanonicalizationMethod->setAttribute('Algorithm', 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315');
    $SignedInfo->appendChild($CanonicalizationMethod);

    // SignatureMethod
    $SignatureMethod = $doc->createElement('SignatureMethod');
    $SignatureMethod->setAttribute('Algorithm', 'http://www.w3.org/2000/09/xmldsig#rsa-sha1');
    $SignedInfo->appendChild($SignatureMethod);

    // Reference
    $Reference = $doc->createElement('Reference');
    $Reference->setAttribute('URI', '#EnlaceFactura_SetDoc');
    $SignedInfo->appendChild($Reference);

    // Transforms
    $Transforms = $doc->createElement('Transforms');
    $Reference->appendChild($Transforms);

    $Transform = $doc->createElement('Transform');
    $Transform->setAttribute('Algorithm', 'http://www.w3.org/2000/09/xmldsig#enveloped-signature');
    $Transforms->appendChild($Transform);

    // DigestMethod
    $DigestMethod = $doc->createElement('DigestMethod');
    $DigestMethod->setAttribute('Algorithm', 'http://www.w3.org/2000/09/xmldsig#sha1');
    $Reference->appendChild($DigestMethod);

    // DigestValue
    $DigestValue = base64_encode(sha1($SetDTECanonical, true));
    $Reference->appendChild($doc->createElement('DigestValue', $DigestValue));

    // SignatureValue
    $Signature->appendChild($doc->createElement('SignatureValue', $firmaBase64));

    // KeyInfo
    $KeyInfo = $doc->createElement('KeyInfo');
    $Signature->appendChild($KeyInfo);

    $KeyValue = $doc->createElement('KeyValue');
    $KeyInfo->appendChild($KeyValue);

    $RSAKeyValue = $doc->createElement('RSAKeyValue');
    $KeyValue->appendChild($RSAKeyValue);

    // Modulus y Exponent
    $keyDetails = openssl_pkey_get_details(openssl_pkey_get_private($privateKey));
    $modulus = base64_encode($keyDetails['rsa']['n']);
    $exponent = base64_encode($keyDetails['rsa']['e']);

    $RSAKeyValue->appendChild($doc->createElement('Modulus', $modulus));
    $RSAKeyValue->appendChild($doc->createElement('Exponent', $exponent));

    $X509Data = $doc->createElement('X509Data');
    $KeyInfo->appendChild($X509Data);

    // Procesar el certificado para el formato correcto en XMLDSIG
    $certificadoLimpio = str_replace([
        "-----BEGIN CERTIFICATE-----",
        "-----END CERTIFICATE-----",
        "\r",
        "\n"
    ], "", $certificado);

    $X509Data->appendChild($doc->createElement('X509Certificate', $certificadoLimpio));

    return $doc->saveXML();
}

?>
