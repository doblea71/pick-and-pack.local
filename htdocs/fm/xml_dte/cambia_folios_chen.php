<?
	header('Content-Type: text/html; charset=UTF-8');
	
	include ("../conectar.php"); 

	//================================================================
	//  LUNES 05 DE JUNIO DE 2017
	//
	//  RUTINA QUE CAMBIA LOS FOLIOS EN FACTURAS Y LIBRO
	//  A CHEN LOCAL BODEGA (GORBEA), DADO QUE TRABAJO CON FOLIOS DE 
	//  DESARROLLO.
	//  LUEGO SE DEBE CAMBIAR ULTIMO FOLIO EN TABLA DE FOLIOS
	//  Y RE_PROCESAR TODAS LAS FACTURAS Y ENVIARLAS A SII
	//  FINALMENTE SE PUEDE HACER EL LIBRO DE MAYO
	//================================================================
	
	$folio_inicio=59;
	$folio_fin=59;
	$nuevo_folio=46;
	
	$sel_insert_saldos =" SELECT numfacturaimpresa, fecha, estado, totalfactura, tipodte ";
	$sel_insert_saldos.=" FROM facturas ";
	$sel_insert_saldos.=" WHERE numfacturaimpresa>=$folio_inicio and numfacturaimpresa<=$folio_fin and tipodte='33' and borrado='0' ";
	$sel_insert_saldos.=" ORDER BY numfacturaimpresa ASC ";
	$rs_query=mysql_query($sel_insert_saldos);		
	$cantidad_fac=mysql_num_rows($rs_query);

	echo "Cantidad de facturas: $cantidad_fac "."<BR><BR>";

	$contador=0;
	while ( $contador < $cantidad_fac ) {	
	
		$numfacturaimpresa=mysql_result($rs_query,$contador,"numfacturaimpresa");		

		$sel_update =" UPDATE facturas ";
		$sel_update.=" SET numfacturaimpresa=$nuevo_folio, estado='0' ";
		$sel_update.=" WHERE numfacturaimpresa=$numfacturaimpresa and tipodte='33' ";
		$upda_fact=mysql_query($sel_update);		
		
		$sel_update =" UPDATE librodiario ";
		$sel_update.=" SET numdoc=$nuevo_folio, enviada=5 ";
		$sel_update.=" WHERE numdoc=$numfacturaimpresa and tipodocumento='33' ";
		$upda_libr=mysql_query($sel_update);		

		echo "Ultimo folio utilizado: $nuevo_folio "."<BR>";
		
		$contador=$contador+1;
		$nuevo_folio=$nuevo_folio+1;
	}	
	
?>

<html>
	<head>		
		<meta charset=utf-8">	
	</head>
	<body>
	</body>
</html>
