<?
	include ("../conectar.php");

	$numguia=$_POST["numguia"];

	// SE RECUPERAN LOS VALORES 
	$cadena_busqueda=$_POST["cadena_busqueda"];
	$cadena_elegidos=$_POST["cadena_elegidos"];
	$ocompra=substr($cadena_elegidos,1,strlen($cadena_elegidos)-2);
	$ocompra=str_replace("~",",",$ocompra);	
	
	$where=" ORDER BY oc_albaranesp.codoc DESC";
	$busqueda =" SELECT codoc, codguia, proveedores.nombre as nombre,";
	$busqueda.=" proveedores.nif as arut, oc_albaranesp.fecha as fecha, totaloc, estado, oc_albaranesp.codproveedor";
	$busqueda.=" FROM oc_albaranesp";
	$busqueda.=" LEFT JOIN proveedores ON oc_albaranesp.codproveedor=proveedores.codproveedor";
	$busqueda.=" WHERE oc_albaranesp.codoc IN (".$ocompra.") ".$where;
	
	$rs_guias=mysql_query($busqueda);
	$codproveedor=mysql_result($rs_guias,0,"codproveedor");

	// VALIDACION QUE TODAS LAS ORDENES DE COMPRA SEAN DEL MISMO PROVEEDOR  Y NO EXISTAN COMO GUIA
	$contador=0; $retorno=true; $retorno2=true; $retorno3=true;
	while ($contador < mysql_num_rows($rs_guias)) {
		$proveedorlista=mysql_result($rs_guias,$contador,"codproveedor");
		$estado=mysql_result($rs_guias,$contador,"estado");
		if ( $codproveedor<>$proveedorlista ) { $retorno=false; }
		if ( $estado==2 or $estado==3 ) { $retorno2=false; }
		$contador=$contador+1;
	}

	// VALIDACION QUE NO EXISTA EL NUMERO DE GUIA  DEL MISMO PROVEEDOR
	$query_comprobar="SELECT * FROM albaranesp WHERE codalbaran='$numguia' AND codproveedor='$codproveedor'";
	$rs_comprobar=mysql_query($query_comprobar);
	if (mysql_num_rows($rs_comprobar) > 0 ) {
		$retorno3=false; 
	}
?>
<html>
	<head>
		<title>Genera Guia Proveedor</title>
		<script language="javascript">
					
			function inicio(retorno,retorno2,retorno3) {
				if (retorno==false) {
					alert ("Las Ordenes de Compra deben ser del mismo cliente ...");
				}
				if (retorno2==false) {
					alert ("No se puede generar una guia nuevamente ...");
				}			
				if (retorno3==false) {
					alert ("No se puede dar de alta este numero de guia para este proveedor, ya existe una en el sistema...");
				}		
				if(retorno==true && retorno2==true && retorno3==true ) {
					location.href="genera_guias.php?cadena_busqueda=<? echo $cadena_busqueda?>&cadena_elegidos=<? echo $cadena_elegidos?>&numguia=<? echo $numguia?>";
				}
			}				

		</script>
	</head>
	<body onLoad="inicio('<?php echo $retorno ?>','<?php echo $retorno2 ?>','<?php echo $retorno3 ?>')">

	</body>
</html>
