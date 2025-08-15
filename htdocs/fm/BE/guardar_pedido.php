<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	include ("../funciones/graba_stock.php");	
	include ("../funciones/ticket_pdf.php");	
	include ("../funciones/ticket_esc.php");	
	include ("../funciones/trae_parametros.php");		
	
	$codpedidotmp=$_GET["codpedidotmp"];
	$user_id=$_GET["user_id"];
	$local=$_GET["local"];
	$impresora=$_GET["impr"];
	
	$sel_clie="SELECT observacion FROM pedidostmp WHERE codpedido=$codpedidotmp";
	$rs_codcli=mysql_query($sel_clie);							

	if ( 0 < mysql_num_rows($rs_codcli) ) {

		$observacion=trim(mysql_result($rs_codcli,0,"observacion"));	

		$codcliente=$observacion;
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
			
			$observacion="Capturador";
			$dctofactura=0;
			$fecha=date("Y-m-d");
			$iva=$ivaimp;
			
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
					
				//$preciosiniva=($importe*1)/(1+($iva/100));					

				$baseimponible=$baseimponible+$importe_iva;			
					
				$sel_insertar = " INSERT INTO pedidolinea ";
				$sel_insertar.= " (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto,bodega,pre_iva,importe_iva) ";
				$sel_insertar.= " VALUES "; 
				$sel_insertar.= " ('$codpedido','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto',$bodega,$pre_iva,$importe_iva)";
				$rs_insertar=mysql_query($sel_insertar);		
					
				if ( 1==param( 'pedidotablet', 'estado' ) ) {
					cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
				}					

				$contador++;
			}
				
			//$mondesc=($baseimponible*(number_format($dctofactura,0,",",".")/100));

			//$subtot=$baseimponible-$mondesc;
			//$baseiva=$subtot*(number_format($iva,0,",",".")/100);
			//$preciototal=$subtot+$baseiva; 		

			$sel_act="UPDATE pedidos SET totalfactura='$baseimponible' WHERE codpedido=$codpedido";
			$rs_act=mysql_query($sel_act);	

			$cantidad=param( 'tickettablet', 'valor' );
			
			$si_imprime=param( 'tickettablet', 'estado' ); $i=0;
			if ( 1==$si_imprime ) {
				$habilitaticketpdf=param( 'habilitaticketpdf', 'estado' );
				if ( 1==$habilitaticketpdf ) {
					imprime_ticket( $codpedido, $cantidad );
				} else {
					imprime_ticket_esc( $codpedido, $cantidad );					
				}
			}			
			
			?><script>
				alert("PEDIDO: <? echo $codpedido ?>");
				location.href="index.php?parametro=NO&user_id=<? echo $user_id; ?>&local=<? echo $bodegau; ?>&impr=<? echo $impresora; ?>";
			</script><?	
			
		} else {
			?><script>
				alert("Seleccione un cliente ...");
				location.href="index.php?codpedidotmp=<? echo $codpedidotmp; ?>&parametro=SI&user_id=<? echo $user_id; ?>&local=<? echo $bodegau; ?>&impr=<? echo $impresora; ?>";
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
