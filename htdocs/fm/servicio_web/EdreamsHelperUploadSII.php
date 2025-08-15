<?php
/**
 * Clase Auxiliar para Upload de Documentos Tributarios al SII Chile
 * @author Rodrigo Vargas A. <rodrigo@edreams.cl>
 * @copyright 2014 Rodrigo Vargas A.
 * @link http://wwww.edreams.cl/
 * @version 1.0 
 * @internal A pedido de Oscar http://www.facturemas.com/
 */
class EdreamsHelperUploadSII{
	private $_url;
	private $_archivo_xml;
	private $_token;
	private $_rutSender;
	private $_dvSender;
	private $_rutCompany;
	private $_dvCompany;
	private $_tipoDte;

	public function __construct( $url, $archivo_xml, $token, $rutSender, $dvSender, $rutCompany, $dvCompany, $tipoDte ) {
		$this->_url = $url;
		$this->_archivo_xml = $archivo_xml;
		$this->_token = $token;
		$this->_rutSender = $rutSender;
		$this->_dvSender = $dvSender;
		$this->_rutCompany = $rutCompany;
		$this->_dvCompany = $dvCompany;
		$this->_tipoDte = $tipoDte;
	}
	
	public function uploadFileSII()	{
	
		// Esto es para ultima version de PHP	
		// $cfile = new CurlFile( getcwd() . '\\'. $this->_archivo_xml, 'text/xml', 'archivo');
		
		$dir_doc=$_SERVER['DOCUMENT_ROOT'];		
		
		// Esto es para versiones antiguas de PHP	
		//$filename = getcwd() . '\\'. $this->_archivo_xml;
		if ( $this->_tipoDte==33 ) { $filename = $dir_doc.'/fm/xml_dte/dte/'. $this->_archivo_xml; }
		if ( $this->_tipoDte==34 ) { $filename = $dir_doc.'/fm/xml_dte/dte/'. $this->_archivo_xml; }
		if ( $this->_tipoDte==52 ) { $filename = $dir_doc.'/fm/xml_dte/guias/'. $this->_archivo_xml; }
		if ( $this->_tipoDte==61 ) { $filename = $dir_doc.'/fm/xml_dte/ncredito/'. $this->_archivo_xml; }
		if ( $this->_tipoDte==56 ) { $filename = $dir_doc.'/fm/xml_dte/ndebito/'. $this->_archivo_xml; }
		if ( $this->_tipoDte==99 ) { $filename = $dir_doc.'/fm/xml_dte/libros/'. $this->_archivo_xml; }
		if ( $this->_tipoDte==98 ) { $filename = $dir_doc.'/fm/xml_dte/libros/'. $this->_archivo_xml; }
		if ( $this->_tipoDte==96 ) { $filename = $dir_doc.'/fm/xml_dte/libros/'. $this->_archivo_xml; }
		if ( $this->_tipoDte==97 ) { $filename = $dir_doc.'/fm/xml_dte/libros/'. $this->_archivo_xml; }
		if ( $this->_tipoDte==39 OR $this->_tipoDte==41 OR $this->_tipoDte==610 ) { 
			$filename = $dir_doc.'/fm/xml_dte/boletas/'. $this->_archivo_xml;
		}	
		
		$value = "@{$filename};filename=" . 'archivo';
		$value .= ';type=text/xml';

		$cabecera = array(
			"POST /cgi_dte/UPL/DTEUpload HTTP/1.0",
			"Accept: */*",
			"User-Agent: Mozilla/5.0",
			"Cookie: TOKEN=".$this->_token,
			"Content-Type: multipart/form-data"
		);
		
		$cuerpo = array(
			"rutSender" => $this->_rutSender,
			"dvSender" => $this-> _dvSender,
			"rutCompany" => $this->_rutCompany,
			"dvCompany" => $this->_dvCompany,
			"filename" => $value
		);
		
		
		$handler = curl_init();
		
		curl_setopt($handler, CURLOPT_URL, $this->_url);
		curl_setopt($handler, CURLOPT_PORT, 443);
		curl_setopt($handler, CURLOPT_VERBOSE, 1);
		curl_setopt($handler, CURLOPT_HTTPHEADER, $cabecera);
		curl_setopt($handler, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
		curl_setopt($handler, CURLOPT_FOLLOWLOCATION, 1);
		curl_setopt($handler, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($handler, CURLOPT_TIMEOUT, 90);
		
		curl_setopt($handler, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($handler, CURLOPT_SSL_VERIFYPEER, 0 );
	/*	
		curl_setopt($handler, CURLOPT_SSL_VERIFYHOST, 2);
		curl_setopt($handler, CURLOPT_SSL_VERIFYPEER, true );
*/
		curl_setopt($handler, CURLOPT_CAINFO, getcwd().'\ca-bundle.pem');
		curl_setopt($handler, CURLOPT_CAPATH, getcwd().'\ca-bundle.pem');
		curl_setopt($handler, CURLOPT_POSTFIELDS, $cuerpo);
		curl_setopt($handler, CURLOPT_HEADER, 1);
		//curl_setopt($handler, CURLINFO_HEADER_OUT, true);
		
		$ssl_codes = parse_ini_file("ssl_codes.ini");
		$http_codes = parse_ini_file("http_codes.ini");
		$result = curl_exec ($handler);
		
		if(!$result) print_r(curl_error($handler));
		$info = curl_getinfo($handler);
		//print_r(curl_getinfo($handler,CURLINFO_HEADER_OUT));
		curl_close ($handler);
		
		//echo "<br />SSL VERIFYRESULT<br />";
		//echo "Codigo SSL CODE:".$info['ssl_verify_result'] . "->" . $ssl_codes[$info['ssl_verify_result']];
		//echo "The server responded: <br />";
		//echo "Codigo HTTP CODE:" . $info['http_code'] . "->" . $http_codes[$info['http_code']];
		//echo "Info <br />";
		//print_r($info);
		//echo "<br /><br /> <h3>Result</h3> <br />";
		
		return $result;

	}

	
}
?>