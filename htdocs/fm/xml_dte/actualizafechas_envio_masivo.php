<?php

	include( "../conectar.php" ); 

	$numset=1;
	$consulta = "SELECT * FROM sii_envio WHERE setdte=$numset ORDER BY id ASC";
	$res_envio = mysql_query($consulta);
	$contador=0;
	$hoy=date( "Y-m-d" );
	While ( $contador < mysql_num_rows($res_envio) ) {		
		
		$Tipo_de_DTE=mysql_result($res_envio,$contador,"tipodte");
		$folio=mysql_result($res_envio,$contador,"folio");
	
		if ( $Tipo_de_DTE==33 OR $Tipo_de_DTE==34 ) {
			//$busca_dte = " UPDATE facturas SET fecha='$hoy', estado=0, numfacturaimpresa=0 WHERE numfacturaimpresa=$folio ";
			$busca_dte = " UPDATE facturas SET fecha='$hoy', estado=0 WHERE numfacturaimpresa=$folio ";
			$res_dte = mysql_query($busca_dte);
		}
		if ( $Tipo_de_DTE==52 ) {
			//$busca_dte = " UPDATE guias SET fecha='$hoy', estado=0, numdocimpreso=0 WHERE numdocimpreso=$folio ";
			$busca_dte = " UPDATE guias SET fecha='$hoy', estado=0 WHERE numdocimpreso=$folio ";
			$res_dte = mysql_query($busca_dte);
		}
		if ( $Tipo_de_DTE==61 ) {
			//$busca_dte = " UPDATE ncred SET fecha='$hoy', estado=0, numdocimpreso=0 WHERE numdocimpreso=$folio ";
			$busca_dte = " UPDATE ncred SET fecha='$hoy', estado=0 WHERE numdocimpreso=$folio ";
			$res_dte = mysql_query($busca_dte);
		}
		if ( $Tipo_de_DTE==56 ) {
			//$busca_dte = " UPDATE ndebito SET fecha='$hoy', estado=0, numdocimpreso=0 WHERE numdocimpreso=$folio ";
			$busca_dte = " UPDATE ndebito SET fecha='$hoy', estado=0 WHERE numdocimpreso=$folio ";
			$res_dte = mysql_query($busca_dte);
		}
		$contador=$contador+1;
	}		
	
?> 

