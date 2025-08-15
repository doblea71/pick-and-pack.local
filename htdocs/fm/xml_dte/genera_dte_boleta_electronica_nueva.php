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
		
		//$GiroReceptor=utf8_decode($lafila["girocliente"]);
		$GiroReceptor=car_xml_b($lafila["girocliente"]);
		$GiroReceptor=substr( $GiroReceptor, 0, 40 );
		
		$RznSocialRecep=$lafila["nombre"];
		$RznSocialRecep=car_xml_b( $RznSocialRecep );
		$RznSocialRecep=strtoupper( substr( $RznSocialRecep, 0, 40 ) ) ;
		//$RznSocialRecep=utf8_decode($RznSocialRecep );  // de UTF-8 a ISO-8859-1
		//$RznSocialRecep=utf8_encode($RznSocialRecep );  // de ISO-8859-1 a UTF-8
		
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
		$mensaje = '<DD><RE>'.$RUTdelEmisor.'</RE><TD>'.$Tipo_de_DTE.'</TD><F>'.$Folio_DTE.'</F><FE>'.$FchEmisDoc.'</FE><RR>'.$RUTReceptor.'</RR><RSR>'.$RznSocialRecep.'</RSR><MNT>'.$MontoTotal.'</MNT><IT1>'.$descripcion_articulo.'</IT1>';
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
	
	
$ReferenciaDTE = 'EnlaceFactura_T'.$Tipo_de_DTE.'F'.$Folio_DTE;	
	
//$ReferenciaDTE = 'F'.$Folio_DTE.'T'.$Tipo_de_DTE;
$xml = '<Documento ID="'.$ReferenciaDTE.'">'."\n\t";
$xml .= '<Encabezado>'."\n\t\t";
$xml .= '<IdDoc>'."\n\t\t\t";
$xml .= '<TipoDTE>'.$Tipo_de_DTE.'</TipoDTE>'."\n\t\t\t";
$xml .= '<Folio>'.$Folio_DTE.'</Folio>'."\n\t\t\t";
$xml .= '<FchEmis>'.$FchEmisDoc.'</FchEmis>'."\n\t\t\t"; 
$xml .= '<IndServicio>3</IndServicio>'."\n\t\t"; 
$xml .= '</IdDoc>'."\n\t\t";
$xml .= '<Emisor>'."\n\t\t\t";
$xml .= '<RUTEmisor>'.$RUTdelEmisor.'</RUTEmisor>'."\n\t\t\t";  
$xml .= '<RznSocEmisor>'.$RznSocialEmisor.'</RznSocEmisor>'."\n\t\t\t";  
$xml .= '<GiroEmisor>'.$GiroEmisor.'</GiroEmisor>'."\n\t\t\t";  
$xml .= '<DirOrigen>'.$DireccionOrigen.'</DirOrigen>'."\n\t\t\t";
$xml .= '<CmnaOrigen>'.$ComunaOrigen.'</CmnaOrigen>'."\n\t\t";
$xml .= '</Emisor>'."\n\t\t";
$xml .= '<Receptor>'."\n\t\t\t";
$xml .= '<RUTRecep>1-9</RUTRecep>'."\n\t\t\t";
$xml .= '<RznSocRecep></RznSocRecep>'."\n\t\t\t";
$xml .= '<DirRecep></DirRecep>'."\n\t\t\t";
$xml .= '<CmnaRecep></CmnaRecep>'."\n\t\t";
$xml .= '</Receptor>'."\n\t\t";
$xml .= '<Totales>'."\n\t\t\t";
$xml .= '<MntTotal>'.$MontoTotal.'</MntTotal>'."\n\t\t";
$xml .= '</Totales>'."\n\t";
$xml .= '</Encabezado>'."\n\t";
	
								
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
				
				$nrodetalle=$contador+1;
				
$QtyItem=number_format( utf8_decode(mysql_result($resultado2,$contador,"cantidad")), 3, ".", "" );
$PrcItem=number_format( utf8_decode(mysql_result($resultado2,$contador,"pre_iva")), 2, ".", "" );				
$MontoItem=number_format(utf8_decode(mysql_result($resultado2,$contador,"importe_iva")),0,",","" );
				
$xml .= '<Detalle>'."\n\t\t";
$xml .= '<NroLinDet>'.$nrodetalle.'</NroLinDet>'."\n\t\t";
$xml .= '<NmbItem>'.$acotado.'</NmbItem>'."\n\t\t";
$xml .= '<QtyItem>'.$QtyItem.'</QtyItem>'."\n\t\t";
$xml .= '<PrcItem>'.$PrcItem.'</PrcItem>'."\n\t\t";
$xml .= '<MontoItem>'.$MontoItem.'</MontoItem>'."\n\t";
$xml .= '</Detalle>'."\n\t";     				
	
				$contador++;
			}

		//====================================================================
		//                     SE LEE TED
		//====================================================================		
		$fenvio = fopen( $dir_doc.'/fm/xml_dte/boletas//'.$nombre_doc_ted, "r+" );
		$formato_ted = fread( $fenvio, filesize($dir_doc.'/fm/xml_dte/boletas//'.$nombre_doc_ted) );
		fclose($fenvio);	
		
$xml .= $formato_ted; 
$xml .= '<TmstFirma>'.$timestamp.'</TmstFirma></Documento>';

		file_put_contents( $dir_doc.'/fm/xml_dte/'.$nombre_doc, $xml );	


$digest = base64_encode(sha1($xml, true));  

$digestinfo = '<SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#"><CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"></CanonicalizationMethod><SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"></SignatureMethod><Reference URI="#'.$ReferenciaDTE.'"><Transforms><Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"></Transform></Transforms><DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"></DigestMethod><DigestValue>'.$digest.'</DigestValue></Reference></SignedInfo>';


		$nombre_cert=param( 'certificado', 'valor' );
		$nombre_cert_clave=param( 'certificadolla', 'valor' );
  
if (!$almacen_cert = file_get_contents($dir_doc2.'/xmlsec/bin//'.$nombre_cert))
{
    echo "Error: No se puede leer el fichero del certificado\n";
    exit;
} 
 
$limpia_cert = array("-----BEGIN CERTIFICATE-----", "-----END CERTIFICATE-----"); 
 
if ( openssl_pkcs12_read( $almacen_cert, $info_cert, $nombre_cert_clave) ) 
{
    $Certificado = trim( str_replace( $limpia_cert, '', $info_cert['cert'] ) );
	
} else
{
    echo "Error: No se puede leer el almacén de certificados.\n";
    exit;
}

if (!openssl_sign( $digestinfo, $firmaDOC, $info_cert['pkey'], OPENSSL_ALGO_SHA1))
{
  echo openssl_error_string(); //en el caso que la función anterior de openssl arrojará algun error, este sería visualizado gracias a esta línea
  exit;
}

 
$firmaDOC = base64_encode($firmaDOC); 

$digestInfoXML = $digestinfo; 
$digestinfo = str_replace(' xmlns="http://www.w3.org/2000/09/xmldsig#"', '', $digestinfo); 
$signature = wordwrap($firmaDOC, 64, "\n", true);



$details = openssl_pkey_get_details(openssl_pkey_get_private($info_cert['pkey']));

file_put_contents( $dir_doc.'/fm/xml_dte/boletas/detallescert.txt', $details );	







$Modulo = wordwrap(base64_encode($details['rsa']['n']),64,"\n", true);

$details = openssl_pkey_get_details(openssl_pkey_get_private($info_cert['pkey']));
$Exponente = wordwrap(base64_encode($details['rsa']['e']), 64, "\n", true);

$FirmaPHP = '<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">'.$digestinfo.'<SignatureValue>'.$signature.'</SignatureValue><KeyInfo><KeyValue><RSAKeyValue><Modulus>'.$Modulo.'</Modulus><Exponent>'.$Exponente.'</Exponent></RSAKeyValue></KeyValue><X509Data><X509Certificate>'.$Certificado.'</X509Certificate></X509Data></KeyInfo></Signature>';

$FirmaPHP2 = '<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">'.$digestInfoXML.'<SignatureValue>'.$signature.'</SignatureValue><KeyInfo><KeyValue><RSAKeyValue><Modulus>'.$Modulo.'</Modulus><Exponent>'.$Exponente.'</Exponent></RSAKeyValue></KeyValue><X509Data><X509Certificate>'.$Certificado.'</X509Certificate></X509Data></KeyInfo></Signature>';


$xmlDTE = $xml."\n".$FirmaPHP;
$xmlDTE2 = $xml."\n".$FirmaPHP2;

$RutReceptor = "60803000-K";
$resolucion=param( 'resolucion', 'valor' );

$SetDTE = '<SetDTE xmlns="http://www.sii.cl/SiiDte" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" ID="EnlaceFactura_SetDoc">'."\n\t";
$SetDTE .= '<Caratula version="1.0">'."\n\t\t";
$SetDTE .= '<RutEmisor>'.$RUTdelEmisor.'</RutEmisor>'."\n\t\t";
$SetDTE .= '<RutEnvia>'.$RutEnvia.'</RutEnvia>'."\n\t\t";
$SetDTE .= '<RutReceptor>'.$RutReceptor.'</RutReceptor>'."\n\t\t";
$SetDTE .= '<FchResol>'.$FchResol.'</FchResol>'."\n\t\t";
$SetDTE .= '<NroResol>'.$resolucion.'</NroResol>'."\n\t\t";
$SetDTE .= '<TmstFirmaEnv>'.$timestamp.'</TmstFirmaEnv>'."\n\t\t";
$SetDTE .= '<SubTotDTE>'."\n\t\t\t";
$SetDTE .= '<TpoDTE>'.$tipo_dte.'</TpoDTE>'."\n\t\t\t";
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
$SetDTE2 .= '<TmstFirmaEnv>'.$timestamp.'</TmstFirmaEnv>'."\n\t\t";
$SetDTE2 .= '<SubTotDTE>'."\n\t\t\t";
$SetDTE2 .= '<TpoDTE>'.$tipo_dte.'</TpoDTE>'."\n\t\t\t";
$SetDTE2 .= '<NroDTE>1</NroDTE>'."\n\t\t";
$SetDTE2 .= '</SubTotDTE>'."\n\t";
$SetDTE2 .= '</Caratula>'."\n\t";
$SetDTE2 .= '<DTE version="1.0">'."\n";
$SetDTE2 .= $xmlDTE2.'</DTE>'."\n\t";
$SetDTE2 .= '</SetDTE>';



$digestSetDTE = base64_encode(sha1($SetDTE, true));   
 
$digestinfoSetDTE = '<SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"><CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"></CanonicalizationMethod><SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"></SignatureMethod><Reference URI="#EnlaceFactura_SetDoc"><Transforms><Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"></Transform></Transforms><DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"></DigestMethod><DigestValue>'.$digestSetDTE.'</DigestValue></Reference></SignedInfo>';

if (!openssl_sign($digestinfoSetDTE, $firmaDOCSetDTE, $info_cert['pkey'], OPENSSL_ALGO_SHA1))
{
  echo openssl_error_string(); //en el caso que la función anterior de openssl arrojará algun error, este sería visualizado gracias a esta línea
  exit;
}

$firmaDOCSetDTE = base64_encode($firmaDOCSetDTE);  
$signatureSetDTE = wordwrap($firmaDOCSetDTE, 64, "\n", true);

$FirmaPHPSetDTE = '<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">'.$digestinfoSetDTE.'<SignatureValue>'.$signatureSetDTE.'</SignatureValue><KeyInfo><KeyValue><RSAKeyValue><Modulus>'.$Modulo.'</Modulus><Exponent>'.$Exponente.'</Exponent></RSAKeyValue></KeyValue><X509Data><X509Certificate>'.$Certificado.'</X509Certificate></X509Data></KeyInfo></Signature>';

$SetDTE2 .= $FirmaPHPSetDTE;

$xmlFinal = '<?xml version="1.0" encoding="ISO-8859-1"?>'."\n";
$xmlFinal .= '<EnvioBOLETA xmlns="http://www.sii.cl/SiiDte" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sii.cl/SiiDte EnvioBOLETA_v11.xsd" version="1.0">'."\n";
$xmlFinal .= utf8_decode($SetDTE2).'</EnvioBOLETA>';


		file_put_contents( $dir_doc.'/fm/xml_dte/boletas/certificado.txt', $Certificado );	
		file_put_contents( $dir_doc.'/fm/xml_dte/boletas/info_certificado.txt', $info_cert['cert'] );	
		file_put_contents( $dir_doc.'/fm/xml_dte/boletas/firmaDOC.txt', $firmaDOC );
		
		file_put_contents( $dir_doc.'/fm/xml_dte/boletas/xmlDTE.xml', $xmlDTE );	
		
		file_put_contents( $dir_doc.'/fm/xml_dte/'.$nombre_doc_firmado, $xmlFinal );	


/*


		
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
		$xml->save( $nombre_doc );
		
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
		
*/		
		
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

