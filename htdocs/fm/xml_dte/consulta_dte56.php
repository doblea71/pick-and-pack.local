<?php

	include( "../conectar.php" ); 
	include ("../funciones/trae_parametros.php");		

	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from ndebito where coddoc=$codigo_factura";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$tipodte = $lafila["tipodte"];
	
	$servidor_envios=param( 'servidor_envios', 'valor' );
	
	if ( $tipodte==56 ) { 
		?><script>
			miPopup = window.open( "http://localhost:8080/fm/servicio_web/consulta_estado56.php?idtabla=<? echo $idtabla; ?>&codigo_factura=<? echo $codigo_factura; ?>&id_usuario=<? echo $id_usuario; ?>", "miwin", "width=700,height=80,scrollbars=yes" );
		</script><?
	}
	
?>

