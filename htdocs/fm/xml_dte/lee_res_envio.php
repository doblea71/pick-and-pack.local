<? 	$dir_file = 'C:\xampplite\htdocs\fm\xml_dte\dte\\';	$result=file_get_contents($dir_file.'Resultado_envio.xml');	$pos1 = strpos( $result, '<TRACKID>' );	$pos2 = strpos( $result, '</TRACKID>' );		$parabuscar = substr( $result, $pos1, $pos2-$pos1 );	$trackid = substr( $parabuscar, 9 );?>
	
