<?php

	include( "../conectar.php" ); 
	
	$dir_file="C:/xampplite/xmlsec/bin/";
	$archivo_folios=$_GET["archivo_folios"];

	if (file_exists( $dir_file.$archivo_folios )) {

		//============================================
		//                ESCRIBE CAF
		//============================================
		$caf='<CAF version="1.0"><DA><RE>';	
		$xml = XMLReader::open( $dir_file.$archivo_folios );
		while ($xml->read()) {
			if ( $xml->name == 'RE' and $xml->nodeType == XMLREADER::ELEMENT ) {
				$caf.=$xml->readString();
			}
			if ( $xml->name == 'RS' and $xml->nodeType == XMLREADER::ELEMENT ) {
				$caf.='</RE><RS>'.$xml->readString();
			}
			if ( $xml->name == 'TD' and $xml->nodeType == XMLREADER::ELEMENT ) {
				$TD=$xml->readString();
				$caf.='</RS><TD>'.$TD;
			}
			if ( $xml->name == 'D' and $xml->nodeType == XMLREADER::ELEMENT ) {
				$D=$xml->readString();
				$caf.='</TD><RNG><D>'.$D;
			}
			if ( $xml->name == 'H' and $xml->nodeType == XMLREADER::ELEMENT ) {
				$H=$xml->readString();
				$caf.='</D><H>'.$H;
			}
			if ( $xml->name == 'FA' and $xml->nodeType == XMLREADER::ELEMENT ) {
				$FA=$xml->readString();
				$caf.='</H></RNG><FA>'.$FA;
			}
			if ( $xml->name == 'M' and $xml->nodeType == XMLREADER::ELEMENT ) {
				$caf.='</FA><RSAPK><M>'.$xml->readString();
			}
			if ( $xml->name == 'E' and $xml->nodeType == XMLREADER::ELEMENT ) {
				$caf.='</M><E>'.$xml->readString();
			}
			if ( $xml->name == 'IDK' and $xml->nodeType == XMLREADER::ELEMENT ) {
				$caf.='</E></RSAPK><IDK>'.$xml->readString();
			}
			if ( $xml->name == 'FRMA' and $xml->nodeType == XMLREADER::ELEMENT ) {
				$caf.='</IDK></DA><FRMA algoritmo="SHA1withRSA">'.$xml->readString();
			}
			if ( $xml->name == 'CAF' and $xml->nodeType == XMLREADER::END_ELEMENT ) {
				$caf.='</FRMA></CAF>'.$xml->readString();
			}
			if ( $xml->name == 'RSASK' and $xml->nodeType == XMLREADER::ELEMENT ) {
				$llave_privada=$xml->readString();
				break;
			}
		}	
		$xml->close();

		$nombre_doc='caf_'.$TD.'_'.$D.'_'.$H.'_'.$FA.'_.xml';		
		file_put_contents( $dir_file.$nombre_doc, $caf );
		
		$nombre_llave='llave_privada_'.$TD.'_'.$D.'_'.$H.'_'.$FA.'_.pem';		
		file_put_contents( $dir_file.$nombre_llave, $llave_privada );
		
		?><script>
			self.close();
		</script><?				
		
	}	

?>