<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 

	 
	$accion=$_POST["accion"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }

	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($cadena_busqueda)) { $cadena_busqueda=$_GET["cadena_busqueda"]; }

	$codfacturatmp=$_POST["codfacturatmp"];
	$codcliente=$_POST["codcliente"];
	$coddireccion=$_POST["cboDireccion"];
	$codvendedor=$_POST["codvendedor"];
	$transportec=$_POST["transportec"];
	$formaopagoc=$_POST["formaopagoc"];
	$fecha=explota($_POST["fecha"]);
	$iva=$_POST["iva"];
	$observacion=$_POST["observacion"];
	$estado=$_POST["estado"];

	if ( $accion=="nuevopedido" || $accion=="recuperapedido" ) {

		$query_operacion =" INSERT INTO pedidos (observacion, codpedido, fecha, iva, codcliente, coddir, codvendedor, ";
		$query_operacion.=" estado, borrado, codtransportef, codformapagof) ";
		$query_operacion.=" VALUES ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', ";
		$query_operacion.=" '1', '0', '$transportec', '$formaopagoc' )";					
		$rs_operacion=mysql_query($query_operacion);
		$codpedido=mysql_insert_id();

		$query_tmp="SELECT * FROM pedidoslineatmp WHERE codpedido='$codfacturatmp' ORDER BY numlinea ASC";
		$rs_tmp=mysql_query($query_tmp);
		$contador=0;
		$baseimp=0;

		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfamilia=1;
			$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			$precio=mysql_result($rs_tmp,$contador,"precio");
			$importe=mysql_result($rs_tmp,$contador,"importe");
			
			$sel_insertar="INSERT INTO pedidolinea (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe) VALUES ('$codpedido','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe')";
			$rs_insertar=mysql_query($sel_insertar);
			
			$sel_articulos="UPDATE articulos SET stock=(stock-'$cantidad') WHERE codarticulo='$codigo'";
			$rs_articulos=mysql_query($sel_articulos);

			$baseimp=$baseimp+$importe;		
			$contador++;
		}
		
		// CALCULO DE VALORES TOTALES
		$subtot=$baseimp;
		$baseiva=$subtot*(number_format($iva,0,",",".")/100);
		$preciotot=$subtot+$baseiva; 	

		$sel_act="UPDATE pedidos SET totalfactura='$preciotot' WHERE codpedido='$codpedido'";
		$rs_act=mysql_query($sel_act);
		
		if ($rs_operacion and $rs_insertar and $rs_act and $rs_articulos) { 
			?><script>
				alert ("El pedido ha sido dado de alta correctamente...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}	
	}

	if ($accion=="modificapedido") {

		$codpedido=$_POST["codpedido"];

		if ($estado==5) { 
			$act_fac =" UPDATE pedidos SET estado=1, observacion='$observacion', codcliente='$codcliente', coddir='$coddireccion',";
			$act_fac.=" codvendedor='$codvendedor', fecha='$fecha', iva='$iva', codtransportef='$transportec', codformapagof='$formaopagoc'";
			$act_fac.=" WHERE codpedido='$codpedido'";
		} else {
			$act_fac =" UPDATE pedidos SET observacion='$observacion', codcliente='$codcliente', coddir='$coddireccion',";
			$act_fac.=" codvendedor='$codvendedor', fecha='$fecha', iva='$iva', codtransportef='$transportec', codformapagof='$formaopagoc'";
			$act_fac.=" WHERE codpedido='$codpedido'";
		}
		
		$rs_fac=mysql_query($act_fac);
		$sel_lineas = "SELECT codigo, codfamilia, cantidad FROM pedidolinea WHERE codpedido='$codpedido' order by numlinea";
		$rs_lineas = mysql_query($sel_lineas);

		$contador=0;
		while ($contador < mysql_num_rows($rs_lineas)) {
			$codigo=mysql_result($rs_lineas,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
			$sel_actualizar="UPDATE articulos SET stock=(stock+'$cantidad') WHERE codarticulo='$codigo'";
			$rs_actualizar = mysql_query($sel_actualizar);
			$contador++;
		}
		$sel_borrar = "DELETE FROM pedidolinea WHERE codpedido='$codpedido'";
		$rs_borrar = mysql_query($sel_borrar);
		$sel_lineastmp = "SELECT * FROM pedidoslineatmp WHERE codpedido='$codfacturatmp' ORDER BY numlinea ASC";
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
		
			$sel_insert = " INSERT INTO pedidolinea (codpedido,numlinea,codigo,codfamilia,cantidad,precio,importe)";
			$sel_insert.= " VALUES ('$codpedido','','$codigo','$codfamilia','$cantidad','$precio','$importe')";
			$rs_insert = mysql_query($sel_insert);	
				
			$sel_actualiza="UPDATE articulos SET stock=(stock-'$cantidad') WHERE codarticulo='$codigo'";
			$rs_actualiza = mysql_query($sel_actualiza);	
			
			$baseimp=$baseimp+$importe;		
			$contador++;
		}
		
		// CALCULO DE VALORES TOTALES
		$subtot=$baseimp;
		$baseiva=$subtot*(number_format($iva,0,",",".")/100);
		$preciotot=$subtot+$baseiva; 		
		
		$sel_act="UPDATE pedidos SET totalfactura='$preciotot' WHERE codpedido='$codpedido'";
		$rs_act=mysql_query($sel_act);

		if ($rs_fac and $rs_insert and $rs_act and $rs_actualiza) { 
			?><script>
				alert ("Los datos del pedido han sido modificados correctamente...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}
	}

	if ($accion=="baja") {
		$codpedido=$_GET["codpedido"];
		$coddireccion=$_GET["coddir"];
		$query="UPDATE pedidos SET borrado=1 WHERE codpedido='$codpedido'";
		$rs_query=mysql_query($query);
		$query="SELECT * FROM pedidolinea WHERE codpedido='$codpedido' ORDER BY numlinea ASC";
		$rs_tmp=mysql_query($query);
		$contador=0;
		$baseimponible=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			$sel_articulos="UPDATE articulos SET stock=(stock+'$cantidad') WHERE codarticulo='$codigo'";
			$rs_articulos=mysql_query($sel_articulos);
			$contador++;
		}
		if ($rs_query and $rs_articulos) { 
			?><script>
				alert ("El pedido ha sido eliminado correctamente...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}		
	}

?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>