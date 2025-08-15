<?php

	include( "../conectar.php" ); 
	include ("../funciones/trae_parametros.php");		

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================

	$numset=1;	
	
	$consulta = "SELECT * FROM sii_envio WHERE setdte=$numset ORDER BY id ASC, folio ASC";
	$res_envio = mysql_query($consulta);
	if ( 0 < mysql_num_rows($res_envio) ) {		
		
		$tipodte=mysql_result($res_envio,0,"tipodte");
		$folio=mysql_result($res_envio,0,"folio");
	
		if ( $tipodte==33 OR $tipodte==34 ) {
			$busca_dte = " SELECT * FROM facturas WHERE numfacturaimpresa=$folio ";
			$res_dte = mysql_query($busca_dte);
			$FechaEmision = mysql_result($res_dte,0,"fecha");
		}
		if ( $tipodte==52 ) {
			$busca_dte = " SELECT * FROM guias WHERE numdocimpreso=$folio ";
			$res_dte = mysql_query($busca_dte);
			$FechaEmision = mysql_result($res_dte,0,"fecha");
		}
		if ( $tipodte==61 ) {
			$busca_dte = " SELECT * FROM ncred WHERE numdocimpreso=$folio ";
			$res_dte = mysql_query($busca_dte);
			$FechaEmision = mysql_result($res_dte,0,"fecha");
		}
		if ( $tipodte==56 ) {
			$busca_dte = " SELECT * FROM ndebito WHERE numdocimpreso=$folio ";
			$res_dte = mysql_query($busca_dte);
			$FechaEmision = mysql_result($res_dte,0,"fecha");
		}
		$nombre_doc_empacado = 'Envio_masivo_'.$tipodte.'_'.$folio.'_'.$FechaEmision.'_empacado.xml';
		if ( $tipodte==99 ) {
			//$nombre_doc_empacado = 'Librodiario_201506_firmado.xml';
			$nombre_doc_empacado = 'Libro_de_Compras_opc_firmado.xml';
			$nombre_doc_empacado = 'Libro_Ventas_2015-10_firmado.xml';
		}
		
		//=================================================================
		//       SE ENVIA DTE A SII EN EL OTRO APACHE PUERTO 8080
		//=================================================================
		$servidor_envios=param( 'servidor_envios', 'valor' );
		?><script>
			miPopup = window.open( "http://<? echo $servidor_envios; ?>:8080/fm/servicio_web/cliente_sii_masivo.php?file_url=<? echo $nombre_doc_empacado; ?>&tipodte=<? echo $tipodte; ?>&numero_factura=<? echo $folio; ?>&FechaEmision=<? echo $FechaEmision; ?>", "miwin", "scrollbars=yes" );
		</script><?		 
		
	}
	
?>



