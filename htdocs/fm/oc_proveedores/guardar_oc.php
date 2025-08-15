<?php

	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	 
	$accion=$_POST["accion"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }

	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($cadena_busqueda)) { $cadena_busqueda=$_GET["cadena_busqueda"]; }

	$codguiatmp=$_POST["codguiatmp"];
	$codproveedor=$_POST["codcliente"];
	$fecha=explota($_POST["fecha"]);
	$iva=$_POST["iva"];
	$observacion=valida_caracteres($_POST["observacion"]);
	$codmoneda=$_POST["codmoneda"];

	if ( $accion=="nuevaoc" || $accion=="recuperaoc" ) {

		$query_operacion="INSERT INTO oc_albaranesp ( codmoneda, observacion, codoc, fecha, iva, codproveedor, estado ) VALUES ('$codmoneda', '$observacion', '', '$fecha', '$iva', '$codproveedor', '1' )";					
		$rs_operacion=mysql_query($query_operacion);
		$codoc=mysql_insert_id();

		$query_tmp="SELECT * FROM oc_albalineaptmp WHERE codoc='$codguiatmp' ORDER BY numlinea ASC";
		$rs_tmp=mysql_query($query_tmp);
		$contador=0;
		$baseimp=0;

		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			$precio=mysql_result($rs_tmp,$contador,"precio");
			$importe=mysql_result($rs_tmp,$contador,"importe");
			$dcto=mysql_result($rs_tmp,$contador,"dcto");
			
			$sel_insertar="INSERT INTO oc_albalineap (codoc,codproveedor,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) VALUES ('$codoc','$codproveedor','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
			$rs_insertar=mysql_query($sel_insertar);

			// SE AGREGAN LOS ARTICULOS A LOS PRODUCTOS POR LLEGAR
			$sel_articulos="UPDATE articulos SET xllegar=xllegar+$cantidad WHERE codarticulo='$codigo'";
			$rs_articulos=mysql_query($sel_articulos);			
			
			$baseimp=$baseimp+$importe;		
			$contador++;
		}
			
		// CALCULO DE VALORES TOTALES
		$subtot=$baseimp;
		$baseiva=$subtot*(number_format($iva,0,",",".")/100);
		$preciotot=$subtot+$baseiva; 	

		$sel_act="UPDATE oc_albaranesp SET totaloc='$preciotot' WHERE codoc='$codoc'";
		$rs_act=mysql_query($sel_act);

		if ($rs_operacion and $rs_insertar and $rs_act) { 
			?><script>
				alert ("La Orden de Compra ha sido dada de alta correctamente...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}
				
	}

	if ($accion=="modificaoc") {

		$codoc=$_POST["codoc"];
		
		$act_fac="UPDATE oc_albaranesp SET codmoneda='$codmoneda', observacion='$observacion', codproveedor='$codproveedor', fecha='$fecha', iva='$iva' WHERE codoc='$codoc'";
		$rs_fac=mysql_query($act_fac);

		// SE ELIMINAN LOS ITEMS DESDE ALBALINEA
		$sel_lineas = "SELECT codigo, codfamilia, cantidad FROM oc_albalineap WHERE codoc='$codoc' order by numlinea";
		$rs_lineas = mysql_query($sel_lineas);
		$contador=0;
		while ($contador < mysql_num_rows($rs_lineas)) {
			$codigo=mysql_result($rs_lineas,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineas,$contador,"cantidad");

			// SE DEVUELVE UNIDADES POR LLEGAR
			$sel_actualizar="UPDATE articulos SET xllegar=(xllegar-'$cantidad') WHERE codarticulo='$codigo' AND codfamilia='$codfamilia'";
			$rs_actualizar = mysql_query($sel_actualizar);
			$contador++;
		}
		$sel_borrar = "DELETE FROM oc_albalineap WHERE codoc='$codoc'";
		$rs_borrar = mysql_query($sel_borrar);

		// SE AGREGAN LOS ITEMS A ALBALINEA
		$sel_lineastmp = "SELECT * FROM oc_albalineaptmp WHERE codoc='$codguiatmp' ORDER BY numlinea ASC";
		$rs_lineastmp = mysql_query($sel_lineastmp);
		$contador=0;
		$baseimp=0;
		while ($contador < mysql_num_rows($rs_lineastmp)) {
			$numlinea=mysql_result($rs_lineastmp,$contador,"numlinea");
			$codigo=mysql_result($rs_lineastmp,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineastmp,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineastmp,$contador,"cantidad");
			$precio=mysql_result($rs_lineastmp,$contador,"precio");
			$importe=mysql_result($rs_lineastmp,$contador,"importe");
		
			$sel_insert = " INSERT INTO oc_albalineap (codoc,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ('$codoc','','$codigo','$codfamilia','$cantidad','$precio','$importe','$dcto')";
			$rs_insert = mysql_query($sel_insert);	

			// SE AGREGAN LOS ARTICULOS A LOS PRODUCTOS POR LLEGAR
			$sel_articulos="UPDATE articulos SET xllegar=xllegar+$cantidad WHERE codarticulo='$codigo'";
			$rs_articulos=mysql_query($sel_articulos);
			
			$baseimp=$baseimp+$importe;		
			$contador++;
		}
		
		// CALCULO DE VALORES TOTALES
		$subtot=$baseimp;
		$baseiva=$subtot*(number_format($iva,0,",",".")/100);
		$preciotot=$subtot+$baseiva; 		
		
		$sel_act="UPDATE oc_albaranesp SET totaloc='$preciotot' WHERE codoc='$codoc'";
		$rs_act=mysql_query($sel_act);
			
		if ( $rs_fac and $rs_insert and $rs_act ) { 
			?><script>
				alert ("La Orden de Compra ha sido modificada correctamente...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}
	}

	if ($accion=="baja") {
		$codoc=$_GET["codoc"];
		
		$query_operacion="SELECT * FROM oc_albaranesp WHERE codoc='$codoc'";
		$rs_operacion=mysql_query($query_operacion);
		$estado=mysql_result($rs_operacion,0,"estado");		

		if ( $estado==1 ) {	
			$query="UPDATE oc_albaranesp SET borrado=1 WHERE codoc='$codoc'";
			$rs_query=mysql_query($query);
			
			// SE ELIMINAN LOS ITEMS DESDE ALBALINEA
			$sel_lineas = "SELECT codigo, codfamilia, cantidad FROM oc_albalineap WHERE codoc='$codoc' order by numlinea";
			$rs_lineas = mysql_query($sel_lineas);
			$contador=0;
			while ($contador < mysql_num_rows($rs_lineas)) {
				$codigo=mysql_result($rs_lineas,$contador,"codigo");
				$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
				$cantidad=mysql_result($rs_lineas,$contador,"cantidad");

				// SE DEVUELVE UNIDADES POR LLEGAR
				$sel_actualizar="UPDATE articulos SET xllegar=(xllegar-'$cantidad') WHERE codarticulo='$codigo' AND codfamilia='$codfamilia'";
				$rs_actualizar = mysql_query($sel_actualizar);
				$contador++;
			}
			$sel_borrar = "DELETE FROM oc_albalineap WHERE codoc='$codoc'";
			$rs_borrar = mysql_query($sel_borrar);			

			if ($rs_query) { 
				?><script>
					alert ("La Orden de Compra ha sido eliminada correctamente...");
					location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				</script><?		
			}
		} else {
			?><script>
				alert ("No puede eliminar una Orden de Compra con Guia generada ...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}	
	}
?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body>
	</body>
</html>