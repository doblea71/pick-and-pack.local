<? 
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	include ("../funciones/graba_stock.php");		

	//============================================
	//                  SE GRABA LA FACTURA
	//============================================
	$codfacturatmp=$_POST["codfacturatmp"];
	$codvendedor=valida_caracteres($_POST["codvendedor"]);
	$coddireccion=valida_caracteres($_POST["coddireccion"]);
	$observacion=valida_caracteres($_POST["observacion"]);
	$dctofactura=$_POST["dctofactura"];
	$fecha=explota($_POST["fecha"]);
	$iva=valida_caracteres($_POST["iva"]);	
	$codcliente=$_POST["codcliente"];	
	$formapago=$_POST["formapago"];
	$cuotas=$_POST["cuotas"];
	$numboleta=$_POST["numboleta"];

	$paginasfactura=1; 
	$preciofinal=0; 
		
	while ( $paginasfactura>0 ) {
		
		$query_operacion = " INSERT INTO facturas ";
		$query_operacion.= " (codfactura, codformapagof, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, cuotas)";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ('', '$formapago', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0', '$observacion', '$dctofactura', '$cuotas')";					
		$rs_operacion=mysql_query($query_operacion);
		$codfactura=mysql_insert_id();

		if ($paginasfactura==1) {
			$query_tmp="SELECT * FROM factulineatmp WHERE codfactura='$codfacturatmp' ORDER BY numlinea ASC";
			$rs_tmp=mysql_query($query_tmp);
			$contador=0;
		}	
		$baseimponible=0;
		$cuentafilas=0;
			
		while ( $contador < mysql_num_rows($rs_tmp) AND $cuentafilas<$FilasDetalleFactura ) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			$precio=mysql_result($rs_tmp,$contador,"precio");
			$importe=mysql_result($rs_tmp,$contador,"importe");
			$dcto=mysql_result($rs_tmp,$contador,"dcto");
				
			$preciosiniva=($importe*1)/(1+($iva/100));					
			$baseimponible=$baseimponible+$importe;
				
			$sel_insertar =" INSERT INTO factulinea ";
			$sel_insertar.=" (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto)";
			$sel_insertar.=" VALUES "; 
			$sel_insertar.=" ('$codfactura','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
			$rs_insertar=mysql_query($sel_insertar);		
			
			cambia_stock($codigo, 2, 'RESTA', $cantidad );			

			$contador++;
			$cuentafilas++;
		}
			
		// CALCULO DE VALORES TOTALES
		$mondesc=$dctofactura;			
		$subtot=$baseimponible-$mondesc;
		//$baseiva=$subtot*($iva/100);
		//$preciototal=round($subtot+$baseiva); 
			
		$sel_act="UPDATE facturas SET totalfactura='$subtot', estado=2 WHERE codfactura='$codfactura'";
		$rs_act=mysql_query($sel_act);
			
		if ($contador < mysql_num_rows($rs_tmp)) {
			$paginasfactura++;
			$preciofinal=$preciofinal+$preciototal;
		} else {
			$preciofinal=$preciofinal+$preciototal;			
			$paginasfactura=0;
		}				
	}	

	//       SE GRABA EL COBRO
	//============================================
	$importe=$_POST["importe"];
	$importevale=$_POST["importevale"];
	$importe=$importe-$importevale;
	$numdocumento=$_POST["numdocumento"];
	$formapago=$_POST["formapago"];
	$nombre_cliente=$_POST["nombre_cliente"];
	$banco1=strtoupper($_POST["banco1"]);
	$apagar=number_format($_POST["apagar"],0,"","");

	$numdocumento=$_POST["numdocumento"];
	$monto1=$_POST["monto1"];
	$fechacobro=explota($_POST["fechacobro"]);	
	
	$numdocumento2=$_POST["numdocumento2"];
	$monto2=$_POST["monto2"];
	$fcobro2=explota($_POST["fcobro2"]);	
	
	$numdocumento3=$_POST["numdocumento3"];
	$monto3=$_POST["monto3"];
	$fechacobro3=explota($_POST["fechacobro3"]);	

	$sel_insert = " INSERT INTO cobros ";
	$sel_insert.= " (id,codfactura,codcliente,importe,codformapago,numdocumento,fechacobro,observaciones) ";
	$sel_insert.= " VALUES ";
	$sel_insert.= " ('','$codfactura','$codcliente','$importe','$formapago','$numdocumento','$fechacobro','' )";
	$rs_insert = mysql_query($sel_insert);
			
			
	$sel_vended = "SELECT codvendedor FROM clientes WHERE codcliente='$codcliente'";
	$rs_vended = mysql_query($sel_vended);
	$codvendedor = mysql_result($rs_vended,0,"codvendedor");

	$sel_comision = "SELECT comision FROM vendedores WHERE codvendedor='$codvendedor'";
	$rs_comision = mysql_query($sel_comision);
	$comision = mysql_result($rs_comision,0,"comision");
			
	$sel_insert2 = " INSERT INTO librodiario ";
	$sel_insert2.= " (id,fecha,tipodocumento,coddocumento,codcomercial,codformapago,numpago,comision,total) ";
	$sel_insert2.= " VALUES ";
	$sel_insert2.= " ('','$fecha','2','$codfactura','$codcliente','$formapago','$numdocumento','$comision','$importe')";
	$rs_insert2 = mysql_query($sel_insert2);
		
	// SI LA FORMA DE PAGO ES CON CHEQUE SE REGISTRAN
	if ( $formapago==2 ) {
		if ( $numdocumento<>"" AND $monto1<>"" ) {
			$sel_insert = " INSERT INTO cheques ";
			$sel_insert.= " ( id, nombre, fecha, hora, tipopago, monto, numdoc, codbeneficiario, banco, codfactura, borrado ) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ( '', '$nombre_cliente', '$fechacobro', hora, '$formapago','$monto1','$numdocumento', '$codcliente', '$banco1', '$codfactura', 0 )";
			$rs_insert = mysql_query($sel_insert);
		}
		if ( $numdocumento2<>"" AND $monto2<>"" ) {
			$sel_insert = " INSERT INTO cheques ";
			$sel_insert.= " ( id, nombre, fecha, hora, tipopago, monto, numdoc, codbeneficiario, banco, codfactura, borrado ) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ( '', '$nombre_cliente', '$fcobro2', hora, '$formapago','$monto2','$numdocumento2', '$codcliente', '$banco1', '$codfactura', 0 )";
			$rs_insert = mysql_query($sel_insert);
		}
		if ( $numdocumento3<>"" AND $monto3<>"" ) {
			$sel_insert = " INSERT INTO cheques ";
			$sel_insert.= " ( id, nombre, fecha, hora, tipopago, monto, numdoc, codbeneficiario, banco, codfactura, borrado ) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ( '', '$nombre_cliente', '$fechacobro3', hora, '$formapago','$monto3','$numdocumento3', '$codcliente', '$banco1', '$codfactura', 0 )";
			$rs_insert = mysql_query($sel_insert);
		}			
	}
		
	?>
	<script>
		parent.document.getElementById("bacept").disabled=true;
		parent.document.getElementById("codfactura2").value=<? echo $codfactura?>;
		parent.document.getElementById("imprtick").disabled=false;
		parent.document.getElementById("imprticket").disabled=false;
		parent.document.getElementById("admfac").disabled=false;
		parent.document.getElementById("bcanc").style.visibility = "hidden";
		parent.document.getElementById("bboleta").style.visibility = "visible";
		parent.document.getElementById("bboleta").focus();
	</script>;<?
?>
