<?
 
	$hostname = '{mail.facturemas.com/notls}INBOX';
	$username = 'sii@facturemas.com';
	$password = 'mp525232';
	 
	$inbox = imap_open($hostname,$username,$password) or die('Ha fallado la conexión: ' . imap_last_error());
	$emails = imap_search($inbox,'ALL');
	 
	if($emails) {
	   
		$salida = '';
	   
		foreach($emails as $email_number) {    
			$overview = imap_fetch_overview( $inbox, $email_number, 0 );
			$salida.= '<p-->Asunto : '.utf8_decode(imap_utf8($overview[0]->subject)).'<BR>';
			$salida.= 'De: '.$overview[0]->from.'<p></p>';    
			$salida.= 'Mensaje: '.$overview[0]->body.'<p></p>';    
		}
		echo $salida;
	 
	} 
	 
	imap_close($inbox);
 
?>

