<?php

	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 

	// SE RECUPERAN LOS VALORES PASADOS POR PARAMETROS
	$numguia=$_GET["numguia"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_elegidos=$_GET["cadena_elegidos"];
	$ocompra=substr($cadena_elegidos,1,strlen($cadena_elegidos)-2);

	// SE AGREGAN COMILLAS PARA LAS ORDENES DE COMPRA CON CODIGO ALFANUMERICO
	$ocompra="'".$ocompra."'";
	$ocompra=str_replace("~","','",$ocompra);

	// SE RECUPERAN LAS  ORDENES DE COMPRA		
	$where=" ORDER BY oc_albaranesp.codoc DESC";
	$busqueda =" SELECT codoc, codguia, proveedores.nombre as nombre, oc_albaranesp.codmoneda as cmon, proveedores.codpais as codipas, ";
	$busqueda.=" proveedores.nif as arut, oc_albaranesp.fecha as fecha, totaloc, estado, oc_albaranesp.codproveedor as codpro, proveedores.factorprecio as ivaproveedor ";
	$busqueda.=" FROM oc_albaranesp";
	$busqueda.=" LEFT JOIN proveedores ON oc_albaranesp.codproveedor=proveedores.codproveedor";
	$busqueda.=" WHERE oc_albaranesp.codoc IN (".$ocompra.") ".$where;
	$rs_guias=mysql_query($busqueda);

	// SE GUARDA LA GUIA	
	$codproveedor=mysql_result($rs_guias,0,"codpro");
	$codmoneda=mysql_result($rs_guias,0,"cmon");
	$codipas=mysql_result($rs_guias,0,"codipas");
	$ivaproveedor=mysql_result($rs_guias,0,"ivaproveedor");
	$observacion="Guia generada por el sistema a partir de las OC:".$cadena_elegidos;

	if ( $codipas<>1 ) {
		$iva=$ivaproveedor; 
	} else {
		$iva=$ivacompra;
	} 
	
	$hoy=date("d/m/Y");
	$fecha=explota($hoy);
	
	$query_operacion =" INSERT INTO albaranesp ";					
	$query_operacion.=" ( codmoneda, observacion, codalbaran, fecha, iva, codproveedor, estado ) VALUES ";					
	$query_operacion.=" ('$codmoneda', '$observacion', '$numguia', '$fecha', '$iva', '$codproveedor', '1' )";					
	$rs_operacion=mysql_query($query_operacion);
	
	// SE GUARDAN LOS ARTICULOS DE LAS ORDENES DE COMPRA EN OC_ALBALINEASP	
	$contador=0; $baseimp=0;
	while ($contador < mysql_num_rows($rs_guias)) {

		// SE BUSCAN LOS ITEMS DE CADA GUIA DE DESPACHO	
		$codoc=mysql_result($rs_guias,$contador,"codoc");
		$sel_lineas="SELECT * FROM oc_albalineap WHERE codoc='$codoc'";
		$rs_lineas=mysql_query($sel_lineas);
		
		$contador2=0;
		while ($contador2 < mysql_num_rows($rs_lineas)) {
		
			$codfamilia=mysql_result($rs_lineas,$contador2,"codfamilia");
			$numlinea=mysql_result($rs_lineas,$contador2,"numlinea");
			$codigo=mysql_result($rs_lineas,$contador2,"codigo");
			$cantidad=mysql_result($rs_lineas,$contador2,"cantidad");
			$precio=mysql_result($rs_lineas,$contador2,"precio");
			$importe=mysql_result($rs_lineas,$contador2,"importe");
			$dcto=mysql_result($rs_lineas,$contador2,"dcto");
			
			$sel_insertar =" INSERT INTO albalineap ";
			$sel_insertar.=" (codalbaran,codproveedor,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) VALUES ";
			$sel_insertar.=" ('$numguia','$codproveedor','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto') ";
			$rs_insertar=mysql_query($sel_insertar);
			
			// SE AGREGAN LOS ARTICULOS AL STOCK y DISMINUYE LOS POR LLEGAR
			$sel_articulos="UPDATE articulos SET xllegar=xllegar-$cantidad, stock=stock+$cantidad WHERE codarticulo='$codigo'";
			$rs_articulos=mysql_query($sel_articulos);			
			
			$baseimp=$baseimp+$importe;					
			$contador2++;
		}

		$contador++;
	}
		
	// CALCULO DE VALORES TOTALES
	$subtot=$baseimp;
	$baseiva=$subtot*(number_format($iva,2,",",".")/100);
	$preciotot=$subtot+$baseiva; 	

	// ACTUALIZA  VALORES TOTALES EN GUIAS	
	$sel_act="UPDATE albaranesp SET totalalbaran='$preciotot' WHERE codalbaran='$numguia'";
	$rs_act=mysql_query($sel_act);

	// SE ACTUALIZA EL NUMERO DE GUIA EN CADA ORDEN DE COMPRA
	$act_alb="UPDATE oc_albaranesp SET codguia='$numguia', estado=2 WHERE codoc IN (".$ocompra.")";
	$rs_alb=mysql_query($act_alb);

	if ($rs_alb) { 
		?><script>
			alert ("La Guia ha sido generada correctamente ...");
		</script><?		
	}	
?>


<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body>
	</body>
</html>