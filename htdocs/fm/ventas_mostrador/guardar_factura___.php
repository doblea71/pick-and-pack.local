<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	include ("../funciones/graba_stock.php");	
	include ("../funciones/trae_parametros.php");	

	$accion=$_GET["accion"];
	$codfacturatmp=$_GET["codfacturatmp"];
	$codcliente=valida_caracteres($_GET["codcliente"]);
	$codvendedor=valida_caracteres($_GET["codvendedor"]);
	$coddireccion=valida_caracteres($_GET["cboDireccion"]);
	$observacion=valida_caracteres($_GET["observacion"]);
	$dctofactura=$_GET["descuentotfactura"];
	$fecha=explota($_GET["fecha"]);
	$iva=valida_caracteres($_GET["iva"]);

	if ($accion=="alta") {
		
		$query_operacion = " INSERT INTO facturas ";
		$query_operacion.= " (codfactura, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal)";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ('', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0', '$observacion', '$dctofactura')";					
		$rs_operacion=mysql_query($query_operacion);
		$codfactura=mysql_insert_id();
		
		if ($rs_operacion) { $mensaje="La factura ha sido dada de alta correctamente"; }
		$query_tmp="SELECT * FROM factulineatmp WHERE codfactura='$codfacturatmp' ORDER BY numlinea ASC";
		$rs_tmp=mysql_query($query_tmp);
		$contador=0;
		$baseimponible=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			$precio=mysql_result($rs_tmp,$contador,"precio");
			$importe=mysql_result($rs_tmp,$contador,"importe");
			$dcto=mysql_result($rs_tmp,$contador,"dcto");
			$bodega=mysql_result($rs_tmp,$contador,"bodega");
			
			$preciosiniva=($importe*1)/(1+($iva/100));					

			$baseimponible=$baseimponible+$preciosiniva;
			
			$sel_insertar =" INSERT INTO factulinea ";
			$sel_insertar.=" (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega) ";
			$sel_insertar.=" VALUES "; 
			$sel_insertar.=" ('$codfactura','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto', $bodega)";
			$rs_insertar=mysql_query($sel_insertar);		
			
			if ( 1==param( 'facturaencaja', 'estado' ) ) {
				cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
			}			

			$contador++;
		}
		
		// CALCULO DE VALORES TOTALES
		$mondesc=$dctofactura;			
		$subtot=$baseimponible-$mondesc;
		$baseiva=$subtot*($iva/100);
		$preciototal=round($subtot+$baseiva); 

		$sel_act="UPDATE facturas SET totalfactura='$preciototal' WHERE codfactura='$codfactura'";
		$rs_act=mysql_query($sel_act);
		
		if ($rs_act) {
			?><script>
			
				function redondear(cantidad, decimales) {
					var cantidad = parseFloat(cantidad);
					var decimales = parseFloat(decimales);
					return Math.round(cantidad * Math.pow(10, decimales)) / Math.pow(10, decimales);
				}
			
				opener.document.getElementById("codfactura").value=<? echo $codfactura?>;	
				opener.document.getElementById("preciototal").value=<? echo $preciototal?>;
				opener.document.getElementById("mensajecaja").style.visibility="visible";	
				opener.document.getElementById("mensajecaja").style.position="relative";
				opener.document.getElementById("compraok").value="SI";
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
