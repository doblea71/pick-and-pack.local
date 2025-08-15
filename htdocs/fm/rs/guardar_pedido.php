<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	include ("../funciones/graba_stock.php");
	include ("../funciones/ticket_pdf.php");	
	include ("../funciones/ticket_esc_rs.php");	
	include ("../funciones/trae_parametros.php");		
	
	$codpedido=$_GET["codpedido"];
	$codpedidotmp=$_GET["codpedidotmp"];
	$user_id=$_GET["user_id"];
	$local=$_GET["local"];
	$impresora=$_GET["impr"];
	$entrada=$_GET["entrada"];
	$codmesa=$_GET["codmesa"];
	
	$dctofactura=0;
	$fecha=date("Y-m-d");
	$iva=$ivaimp;	
	$impr=1;
	
	$codcliente=2;
	
	//===========================
	//	GRABA EL NUEVO PEDIDO
	//===========================
	if ( $entrada=='nmesa' OR $entrada=='ndeli' OR $entrada=='nreti' ) { 
	
		if ( $entrada=='nmesa' ) { $observacion='MESA:'.$codmesa; }
		if ( $entrada=='ndeli' ) { $observacion='DELIVERY'; }
		if ( $entrada=='nreti' ) { $observacion='RETIRA'; }

		?><script>
			//alert( "NUEVO PEDIDO --- codmesa: <? echo $codmesa ?> entrada: <? echo $entrada ?> impr: <? echo $impr ?> local: <? echo $local ?> codpedido: <? echo $codpedido ?> codpedidotmp: <? echo $codpedidotmp ?> user_id: <? echo $user_id ?>" );
		</script><?		
	
		$query_tmp="SELECT * FROM pedidoslineatmp WHERE codpedido=$codpedidotmp ";
		$rs_tmp=mysql_query($query_tmp);
		if ( 0 == mysql_num_rows($rs_tmp)) {
			echo '<script> parent.inicio(); </script>';
			return;
		}
			
		$sel_clie="SELECT * FROM clientes WHERE codcliente=$codcliente AND borrado=0";
		$rs_cli=mysql_query($sel_clie);		
							
		if ( 0 < mysql_num_rows($rs_cli) ) {

			//$codvendedor=mysql_result($rs_cli,0,"codvendedor");
			$codcliente=mysql_result($rs_cli,0,"codcliente");
			$nombre=strtoupper(mysql_result($rs_cli,0,"nombre"));
			$rut=mysql_result($rs_cli,0,"nif");
				
			$sel_clie="SELECT coddireccion FROM direcciones WHERE codcliente=$codcliente AND borrado=0";
			$rs_cli=mysql_query($sel_clie);		
			$coddireccion=mysql_result($rs_cli,0,"coddireccion");
				
			//========================================	
			//      Se busca el local del usuario
			//========================================	
			$busca_local = " SELECT * FROM locales_usuarios ";
			$busca_local.= " LEFT JOIN locales ON locales.codlocal=locales_usuarios.local ";
			$busca_local.= " WHERE locales_usuarios.usuario=$user_id AND locales.borrado=0 ";
			$rs_local=mysql_query($busca_local);
			if ( 0 < mysql_num_rows($rs_local) ) {
				$local=mysql_result($rs_local,0,"local");
			} else {
				$local=0;
			}			

			//========================================	
			//      Se busca la bodega del usuario
			//========================================				
			$busqueda_loc =" SELECT * FROM bodega_usuarios WHERE usuario=$user_id ";
			$rs_tmp_loc=mysql_query($busqueda_loc);
			if ( 0 < mysql_num_rows($rs_tmp_loc) ) {
				$bodegau=mysql_result($rs_tmp_loc,0,"ubicacion");
			}	
			//========================================	

			$query_operacion = " INSERT INTO pedidos ";
			$query_operacion.= " (codpedido, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, impresora, local)";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('', '$fecha', '$iva', '$codcliente', '$coddireccion', $user_id, '1', '0', '$observacion', '$dctofactura', $impresora, $local)";				
			$rs_operacion=mysql_query($query_operacion);
			$codpedido=mysql_insert_id($conexion);
					
			$query_tmp="SELECT * FROM pedidoslineatmp WHERE codpedido=$codpedidotmp ORDER BY numlinea ASC";
			$rs_tmp=mysql_query($query_tmp);
			$contador=0;
			$baseimponible=0;
			while ($contador < mysql_num_rows($rs_tmp)) {
				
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
				$glosa=mysql_result($rs_tmp,$contador,"glosa");
						
				//$preciosiniva=($importe*1)/(1+($iva/100));					

				$baseimponible=$baseimponible+$importe_iva;			
						
				$sel_insertar = " INSERT INTO pedidolinea ";
				$sel_insertar.= " (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto,bodega,pre_iva,importe_iva,glosa) ";
				$sel_insertar.= " VALUES "; 
				$sel_insertar.= " ('$codpedido','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto',$bodega,$pre_iva,$importe_iva,'$glosa')";
				$rs_insertar=mysql_query($sel_insertar);		
						
				if ( 1==param( 'pedidotablet', 'estado' ) ) {
					cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
				}					

				$contador++;
			}

			$sel_act="UPDATE pedidos SET totalfactura='$baseimponible' WHERE codpedido=$codpedido";
			$rs_act=mysql_query($sel_act);	

			$cantidad=param( 'tickettablet', 'valor' );
				
			$si_imprime=param( 'tickettablet', 'estado' ); 
			if ( 1==$si_imprime ) {
				$habilitaticketpdf=param( 'habilitaticketpdf', 'estado' );
				if ( 1==$habilitaticketpdf ) {
					imprime_ticket( $codpedido, $cantidad );
				} else {
					imprime_ticket_esc( $codpedido, $cantidad, $codmesa, $entrada );					
				}
			}			
				
			?><script>
				alert("PEDIDO: <? echo $codpedido ?>");
				parent.inicio();
			</script><?	
				
		} else {
			?><script>
				alert("Seleccione un cliente ...");
				location.href="index.php?codpedidotmp=<? echo $codpedidotmp; ?>&parametro=SI&user_id=<? echo $user_id; ?>&local=<? echo $bodegau; ?>&impr=<? echo $impresora; ?>";
			</script><?				
		}
	}
	
	//===========================
	//	ACTUALIZA EL PEDIDO
	//===========================
	if ( $entrada=='nmodi' ) { 

		?><script>
			//alert( "MODIFICA PEDIDO --- codmesa: <? echo $codmesa ?> entrada: <? echo $entrada ?> impr: <? echo $impr ?> local: <? echo $local ?> codpedido: <? echo $codpedido ?> codpedidotmp: <? echo $codpedidotmp ?> user_id: <? echo $user_id ?>" );
		</script><?		
		
		$sel_clie="SELECT observacion FROM pedidostmp WHERE codpedido=$codpedidotmp";
		$rs_codcli=mysql_query($sel_clie);							

		if ( 0 < mysql_num_rows($rs_codcli) ) {

			$observacion=trim(mysql_result($rs_codcli,0,"observacion"));	
			//$codcliente=$observacion;
			
			$sel_clie="SELECT * FROM clientes WHERE codcliente=$codcliente AND borrado=0";
			$rs_cli=mysql_query($sel_clie);		
		
			$codcliente=mysql_result($rs_cli,0,"codcliente");
			$nombre=strtoupper(mysql_result($rs_cli,0,"nombre"));
			$rut=mysql_result($rs_cli,0,"nif");
				
			$sel_clie="SELECT coddireccion FROM direcciones WHERE codcliente=$codcliente AND borrado=0";
			$rs_cli=mysql_query($sel_clie);		
			$coddireccion=mysql_result($rs_cli,0,"coddireccion");
		}
		
		$act_fac = " UPDATE pedidos SET ";
		$act_fac.= " observacion='MODIFICA', codcliente=$codcliente, coddir=$coddireccion, codvendedor=$user_id,";
		$act_fac.= " fecha='$fecha', iva=$iva, descuentototal=$dctofactura, local=$local, impresora=$impresora ";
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
		
			$cantidad=param( 'tickettablet', 'valor' );
				
			$si_imprime=param( 'tickettablet', 'estado' ); 
			if ( 1==$si_imprime ) {
				$habilitaticketpdf=param( 'habilitaticketpdf', 'estado' );
				if ( 1==$habilitaticketpdf ) {
					imprime_ticket( $codpedido, $cantidad );
				} else {
					imprime_ticket_esc( $codpedido, $cantidad, $codmesa, $entrada );					
				}
			}			
			?><script>
				alert("PEDIDO MODIFICADO: <? echo $codpedido ?>");
				parent.inicio();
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
