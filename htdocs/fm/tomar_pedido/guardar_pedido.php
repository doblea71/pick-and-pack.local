<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	include ("../funciones/graba_stock.php");		
	include ("../funciones/trae_parametros.php");		
	
	$accion=$_GET["accion"];
	$local=$_GET["local"];
	$codpedido=$_GET["codpedido"];
	$codpedidotmp=$_GET["codpedidotmp"];
	$codcliente=valida_caracteres($_GET["codcliente"]);
	$codvendedor=valida_caracteres($_GET["codvendedor"]);
	$coddireccion=valida_caracteres($_GET["cboDireccion"]);
	$observacion=valida_caracteres($_GET["observacion"]);
	$dctofactura=$_GET["dctofactura"];
	$fecha=explota($_GET["fecha"]);
	$iva=valida_caracteres($_GET["iva"]);
	$impresora=$_GET["impresora"];
	if ($accion=="alta") {
		$query_operacion = " INSERT INTO pedidos ";		$query_operacion.= " (codpedido, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, local, impresora)";		$query_operacion.= " VALUES ";		$query_operacion.= " ('', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0', '$observacion', '$dctofactura', $local, $impresora)";							$rs_operacion=mysql_query($query_operacion);		$codpedido=mysql_insert_id();		$query_tmp="SELECT * FROM pedidoslineatmp WHERE codpedido='$codpedidotmp' ORDER BY numlinea ASC";		$rs_tmp=mysql_query($query_tmp);		$contador=0;		$baseimponible=0;		while ($contador < mysql_num_rows($rs_tmp)) {			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");			$numlinea=mysql_result($rs_tmp,$contador,"numlinea");			$codigo=mysql_result($rs_tmp,$contador,"codigo");			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");			$precio=mysql_result($rs_tmp,$contador,"precio");			$pre_iva=mysql_result($rs_tmp,$contador,"pre_iva");			$importe=mysql_result($rs_tmp,$contador,"importe");			$importe_iva=mysql_result($rs_tmp,$contador,"importe_iva");			$dcto=mysql_result($rs_tmp,$contador,"dcto");			$bodega=mysql_result($rs_tmp,$contador,"bodega");			$glosa=mysql_result($rs_tmp,$contador,"glosa");						$descripcion_cod=str_replace( '"', "@", $glosa);			$glosa=str_replace( "'", "¬", $descripcion_cod);						$cod_impto=mysql_result($rs_tmp,$contador,"cod_impto");			$por_impto=mysql_result($rs_tmp,$contador,"por_impto");			$ret_impto=mysql_result($rs_tmp,$contador,"ret_impto");
			//$baseimponible=$baseimponible+$preciosiniva;	
			$baseimponible = $baseimponible + $importe;				// Acumula el valor total sin IVA de productos NO excentos				$totalconiva = $totalconiva + $importe_iva;						$sel_insertar = " INSERT INTO pedidolinea ";			$sel_insertar.= " (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega, glosa, pre_iva, importe_iva,cod_impto,por_impto,ret_impto) ";			$sel_insertar.= " VALUES "; 			$sel_insertar.= " ('$codpedido','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto', $bodega, '$glosa', '$pre_iva', $importe_iva,$cod_impto,$por_impto,$ret_impto)";			$rs_insertar=mysql_query($sel_insertar);					if ( 1==param( 'emitepedido', 'estado' ) ) {				cambia_stock( $codigo, $bodega, 'RESTA', $cantidad );						}						$contador++;		}
		//======================================		//  CALCULAMOS EL NETO A PARTIR DEL		//  TOTAL CON IVA		//======================================		$baseneto = ( $totalconiva * 100 ) / 119;		$subtot = number_format( ( $totalconiva * 100 ) / 119, 0, "", "" );
		//======================================		//  CALCULAMOS EL IVA
		//======================================
		$totiva = number_format( ( $baseneto * $iva ) / 100, 0, "", "" );		
			
		$sel_act="UPDATE pedidos SET totalfactura='$totalconiva' WHERE codpedido='$codpedido'";
		$rs_act=mysql_query($sel_act);
		
		if ($rs_act) {
			?>
			<script>
				opener.document.getElementById("mensajepedido").innerHTML="Pedido <? echo $codpedido;?> ingresado correctamente ...";				
				opener.document.getElementById("codpedido").value=<? echo $codpedido;?>;	
				opener.document.getElementById("preciototal").value='<? echo number_format($preciototal,0,",",".");?>';
				opener.document.getElementById("mensajecaja").style.visibility="visible";	
				opener.document.getElementById("mensajecaja").style.position="relative";
				opener.document.getElementById("compraok").value="SI";
			</script>
			<?			
		}
	}
	
	if ($accion=="modifica") {
	
		$act_fac = " UPDATE pedidos SET ";
		$act_fac.= " observacion='$observacion', codcliente='$codcliente', coddir='$coddireccion', codvendedor='$codvendedor',";
		$act_fac.= " fecha='$fecha', iva='$iva', descuentototal=$dctofactura, local=$local, impresora=$impresora ";
		$act_fac.= " WHERE codpedido=$codpedido";
		$rs_fac=mysql_query($act_fac);

		$sel_lineas = "SELECT codigo, codfamilia, cantidad, bodega FROM pedidolinea WHERE codpedido=$codpedido order by numlinea";
		$rs_lineas = mysql_query($sel_lineas);

		$contador=0;
		while ($contador < mysql_num_rows($rs_lineas)) {
			$codigo=mysql_result($rs_lineas,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
			$bodega=mysql_result($rs_lineas,$contador,"bodega");

			if ( 1==param( 'emitepedido', 'estado' ) ) {
				cambia_stock($codigo, $bodega, 'SUMA', $cantidad );			
			}	

			$contador++;
		}
		$sel_borrar = "DELETE FROM pedidolinea WHERE codpedido=$codpedido";
		$rs_borrar = mysql_query($sel_borrar);
		$sel_lineastmp = "SELECT * FROM pedidoslineatmp WHERE codpedido=$codpedidotmp ORDER BY numlinea ASC";
		$rs_lineastmp = mysql_query($sel_lineastmp);
		$contador=0;
		$baseimp=0;
		while ($contador < mysql_num_rows($rs_lineastmp)) {
			$numlinea=mysql_result($rs_lineastmp,$contador,"numlinea");
			$codigo=mysql_result($rs_lineastmp,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineastmp,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineastmp,$contador,"cantidad");
			$precio=mysql_result($rs_lineastmp,$contador,"precio");
			$pre_iva=mysql_result($rs_lineastmp,$contador,"pre_iva");
			$importe=mysql_result($rs_lineastmp,$contador,"importe");
			$importe_iva=mysql_result($rs_lineastmp,$contador,"importe_iva");
			$dcto=mysql_result($rs_lineastmp,$contador,"dcto");			
			$bodega=mysql_result($rs_lineastmp,$contador,"bodega");			
			$glosa=mysql_result($rs_lineastmp,$contador,"glosa");		

			$descripcion_cod=str_replace( '"', "@", $glosa);
			$glosa=str_replace( "'", "¬", $descripcion_cod);			
			
			$cod_impto=mysql_result($rs_lineastmp,$contador,"cod_impto");
			$por_impto=mysql_result($rs_lineastmp,$contador,"por_impto");
			$ret_impto=mysql_result($rs_lineastmp,$contador,"ret_impto");
	
			$sel_insertar = " INSERT INTO pedidolinea ";
			$sel_insertar.= " (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega, glosa,pre_iva,importe_iva,cod_impto,por_impto,ret_impto) ";
			$sel_insertar.= " VALUES "; 
			$sel_insertar.= " ('$codpedido','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto', $bodega, '$glosa',$pre_iva,$importe_iva,$cod_impto,$por_impto,$ret_impto)";
			$rs_insert = mysql_query($sel_insertar);	
			
			if ( 1==param( 'emitepedido', 'estado' ) ) {
				cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
			}	
			
			$baseimp=$baseimp+$importe_iva;		
			$contador++;
		}
		
		$mondesc=$dctodoc;			
		$subtot=$baseimp-$mondesc;
		
		$sel_act="UPDATE pedidos SET totalfactura=$subtot WHERE codpedido=$codpedido";
		$rs_act=mysql_query($sel_act);

		if ($rs_fac and $rs_insert and $rs_act ) { 
			?>
			<script>
				opener.document.getElementById("mensajepedido").innerHTML="El pedido <? echo $codpedido;?> fue modificado correctamente ...";				
				opener.document.getElementById("codpedido").value=<? echo $codpedido;?>;	
				opener.document.getElementById("preciototal").value='<? echo number_format($preciototal,0,",",".");?>';
				opener.document.getElementById("mensajecaja").style.visibility="visible";	
				opener.document.getElementById("mensajecaja").style.position="relative";
				opener.document.getElementById("compraok").value="SI";
			</script>
			<?		
		}
	}	

?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
