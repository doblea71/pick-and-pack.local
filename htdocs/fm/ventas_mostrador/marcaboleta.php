<? 
	//=====================================================================
	//  GUARDA COMPRA CON FACTURA
	//=====================================================================
	
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	include ("../funciones/graba_stock.php");		
	require_once ("../funciones/trae_parametros.php");		

	//======================================================
	//                  SE GRABA LA FACTURA O BOLETA
	//======================================================
	$codfactura=$_GET["codfactura"];
	$codfacturatmp=$_GET["codfacturatmp"];
	$numboleta=$_GET["numboleta"];
	$fpago=$_GET["fpago"];
	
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
	$local=$_POST["local"];

	$paginasfactura=1; 
	$preciofinal=0; 
	
	$FilasDetalleFactura = param( 'FilasDetalleFactura', 'valor' );
		
	//===================================================
	//   SE CALCULA EL VALOR SIN IVA PARA GRABAR
	//===================================================		
	$dctofactura = number_format($dctofactura*100/119,0,",",".");
	
	//===================================================		
		
	while ( $paginasfactura>0 ) {
		
		$mondesc=$dctofactura;
		$query_operacion = " INSERT INTO facturas ";
		$query_operacion.= " (codfactura, codformapagof, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, cuotas, local, codfactmp)";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ('', '$formapago', '$fecha', '$iva', '$codcliente', '$coddireccion', $codvendedor, '0', '0', '$observacion', $mondesc, '$cuotas', $local, $codfacturatmp )";					
		$rs_operacion=mysql_query($query_operacion);
		$codfactura=mysql_insert_id();

		if ($paginasfactura==1) {
			$query_tmp="SELECT * FROM factulineatmp WHERE codfactura='$codfacturatmp' ORDER BY numlinea ASC";
			$rs_tmp=mysql_query($query_tmp);
			$contador=0;
			
			// CALCULA EL NUMERO DE PAGINAS DE LA FACTURA
			//=================================================
			$numeroprod=mysql_num_rows($rs_tmp);
			$numeropaginas = intval( $numeroprod/$FilasDetalleFactura );
			$numeropaginas_resto = $numeroprod % $FilasDetalleFactura ;
				
			if( $numeropaginas_resto>0 ) {
				$numeropaginas = $numeropaginas + 1;
			}							
		}	
		$totalconiva=0;
		$baseimponible=0;
		$subtot_excento=0;
		$cuentafilas=0;
			
		while ( $contador<$numeroprod AND $cuentafilas<$FilasDetalleFactura ) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			$precio=mysql_result($rs_tmp,$contador,"precio");
			$pre_iva=mysql_result($rs_tmp,$contador,"pre_iva");
			$importe=mysql_result($rs_tmp,$contador,"importe");
			$importe_iva=mysql_result($rs_tmp,$contador,"importe_iva");
			$dcto=mysql_result($rs_tmp,$contador,"dcto");
			$bodega=mysql_result($rs_tmp,$contador,"bodega");
			
			$sel_insertar =" INSERT INTO factulinea ";
			$sel_insertar.=" (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega, pre_iva, importe_iva) ";
			$sel_insertar.=" VALUES "; 
			$sel_insertar.=" ('$codfactura','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto', $bodega, '$pre_iva', $importe_iva)";
			$rs_insertar=mysql_query($sel_insertar);		
			
			if ( 1==param( 'boletaencaja', 'estado' ) ) {
				cambia_stock( $codigo, $bodega, 'RESTA', $cantidad );			
			}			

			$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codigo ";
			$rs_articulos=mysql_query($sel_articulos);
			$excento=mysql_result($rs_articulos,0,"excento");
			if ( $excento==1 ) {
				$subtot_excento = $subtot_excento + $importe;			// Acumula el valor total sin IVA de productos excentos	
			} else {
				$baseimponible = $baseimponible + $importe;				// Acumula el valor total sin IVA de productos NO excentos	
				$totalconiva = $totalconiva + $importe_iva;				// Acumula el valor total con IVA de productos NO excentos	
			}			
			
			$contador++;
			$cuentafilas++;
		}
		
		//======================================
		//  CALCULAMOS PRECIO TOTAL CON IVA
		//======================================
		$totaltotal = $totalconiva-$mondesc;
		
		//======================================
		//  CALCULAMOS EL NETO
		//======================================
		$baseneto = ( $totaltotal * 100 ) / 119;
		$subtot = number_format( ( $totaltotal * 100 ) / 119, 0, "", "" );
		
		//======================================
		//  CALCULAMOS EL IVA
		//======================================
		$totiva = number_format( ( $baseneto * $iva ) / 100, 0, "", "" );		
		
		//===========================================		
		// CALCULA TIPO DTE
		//===========================================		
		if ( $totalconiva>0 ) {
			$Tipo_de_DTE = '33';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
		} else {
			$Tipo_de_DTE = '34';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
			$subtot=0;
		}		
			
		//===========================================		
		// CALCULA 
		//===========================================		
		if ( $totaltotal<0 ) {
			$resto_desc = $mondesc - $totaltotal;
			$mondesc = $mondesc - $resto_desc;
			$dctofactura = $resto_desc;
			$totaltotal = 0;
		} else {
			$dctofactura = 0;
		}
			
		$sel_act="UPDATE facturas SET totalfactura=$totaltotal, descuentototal=$mondesc, tipodte=$Tipo_de_DTE WHERE codfactura=$codfactura";
		$rs_act=mysql_query($sel_act);
			
		if ($contador < mysql_num_rows($rs_tmp)) {
			$paginasfactura++;
		} else {
			$paginasfactura=0;
		}			

		$sel_act="UPDATE facturas SET tipodte=35, observacion='boleta', boleta=$numboleta, estado=0  WHERE codfactmp=$codfacturatmp";
		$rs_act=mysql_query($sel_act);

		//=========================================================================
		// REGISTRA LA FACTURA EN EL LIBRO DIARIO
		// QUEDA EN ESTADO 0, LUEGO CUANDO ES ENVIADA Y ACEPTADA OK
		// CAMBIA A ESTADO 1 ACEPTADA POR SII
		//=========================================================================
		$sel_insert2 = " INSERT INTO librodiario ";
		$sel_insert2.= " ( id,    codfactmp, fecha, tipodocumento,  coddocumento, codformapago,      total,  local, tipo, totalneto,  totaliva,     totalexento ) ";
		$sel_insert2.= " VALUES ";
		$sel_insert2.= " ( '', $codfacturatmp, '$fecha',  $Tipo_de_DTE, '$codfactura', '$formapago', '$totaltotal', $local,  'V',   $subtot, $totiva, $subtot_excento ) ";
		$rs_insert2 = mysql_query($sel_insert2);
		
	}	


	$sel_act="UPDATE librodiario SET tipodocumento=35, numdoc=$numboleta WHERE codfactmp=$codfacturatmp";
	$rs_act=mysql_query($sel_act);

	$sel_act="UPDATE numeroboletas SET boleta=$numboleta+1 ";
	$rs_act=mysql_query($sel_act);		
	
	//============================================
	//            SE GRABA EL COBRO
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
			
			
	//$sel_vended = "SELECT codvendedor FROM clientes WHERE codcliente='$codcliente'";
	//$rs_vended = mysql_query($sel_vended);
	//$codvendedor = mysql_result($rs_vended,0,"codvendedor");

	$sel_comision = "SELECT comision FROM vendedores WHERE codvendedor=$codvendedor LIMIT 1";
	$rs_comision = mysql_query($sel_comision);
	$comision = mysql_result($rs_comision,0,"comision");
	
	//=====================================================
	//  SI LA FORMA DE PAGO ES CON CHEQUE SE REGISTRAN
	//=====================================================
	if ( $formapago==2 ) {
		if ( $numdocumento<>"" AND $monto1<>"" ) {
			$sel_insert = " INSERT INTO cheques ";
			$sel_insert.= " ( id, nombre, fecha, hora, tipopago, monto, numdoc, codbeneficiario, banco, codfactura, borrado, local ) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ( '', '$nombre_cliente', '$fechacobro', hora, '$formapago','$monto1','$numdocumento', '$codcliente', '$banco1', '$codfactura', 0, $local )";
			$rs_insert = mysql_query($sel_insert);
		}
		if ( $numdocumento2<>"" AND $monto2<>"" ) {
			$sel_insert = " INSERT INTO cheques ";
			$sel_insert.= " ( id, nombre, fecha, hora, tipopago, monto, numdoc, codbeneficiario, banco, codfactura, borrado, local ) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ( '', '$nombre_cliente', '$fcobro2', hora, '$formapago','$monto2','$numdocumento2', '$codcliente', '$banco1', '$codfactura', 0, $local )";
			$rs_insert = mysql_query($sel_insert);
		}
		if ( $numdocumento3<>"" AND $monto3<>"" ) {
			$sel_insert = " INSERT INTO cheques ";
			$sel_insert.= " ( id, nombre, fecha, hora, tipopago, monto, numdoc, codbeneficiario, banco, codfactura, borrado, local ) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ( '', '$nombre_cliente', '$fechacobro3', hora, '$formapago','$monto3','$numdocumento3', '$codcliente', '$banco1', '$codfactura', 0, $local )";
			$rs_insert = mysql_query($sel_insert);
		}			
	}
		
	?>
	<script>
		parent.document.getElementById("bacept").disabled=true;
		//parent.document.getElementById("codfactura2").value=<? echo $codfacturatmp?>;
		parent.document.getElementById("codfactura2").value=<? echo $codfactura?>;
		parent.document.getElementById("imprtick").disabled=false;
		parent.document.getElementById("imprticket").disabled=false;
		//parent.document.getElementById("admfac").disabled=false;
		parent.document.getElementById("bcanc").style.visibility = "hidden";
		parent.document.getElementById("bboleta").style.visibility = "visible";
		parent.document.getElementById("bboleta").focus();
	</script>;<?
?>
