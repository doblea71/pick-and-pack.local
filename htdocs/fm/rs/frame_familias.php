<?php 
	include ("../conectar.php");
	include ("tamanos2.php"); 
	
	$codpedido=$_GET["codpedido"];	
	$codpedidotmp=$_GET["codpedidotmp"];	
	$user_id=$_GET["user_id"];	
	$entrada=$_GET["entrada"];		
	$codmesa=$_GET["codmesa"];		
	
	
	//==========================================================
	//	SI NO ESTA CREADO EL PEDIDO EN PEDIDOSTMP SE CREA
	//==========================================================
	if ( $codpedidotmp<=0 and $codpedido>0 ) {
	
		$sel_alb="SELECT * FROM pedidos WHERE codpedido=$codpedido";
		$rs_alb=mysql_query($sel_alb);
		$filasf=mysql_num_rows($rs_alb);
		if ( $filasf > 0 ) {
			
			$codcliente=mysql_result($rs_alb,0,"codcliente");
			$coddireccion=mysql_result($rs_alb,0,"coddir");
			$codvendedor=mysql_result($rs_alb,0,"codvendedor");
			$transportec=mysql_result($rs_alb,0,"codtransportef");
			$formaopagoc=mysql_result($rs_alb,0,"codformapagof");		
			$descuentotdoc=mysql_result($rs_alb,0,"descuentototal");
			$observacion=mysql_result($rs_alb,0,"observacion");	
			$numfacturaimpresa=mysql_result($rs_alb,0,"numfacturaimpresa");	
				
			$fecha=mysql_result($rs_alb,0,"fecha");		

			$sel_cliente = " SELECT nombre, nif, tarifas.tarifa as tarifa, codcategoria ";
			$sel_cliente.= " FROM clientes ";
			$sel_cliente.= " LEFT JOIN tarifas ON clientes.codtarifa=tarifas.codtarifa ";
			$sel_cliente.= " WHERE codcliente=$codcliente ";			
			$rs_cliente=mysql_query($sel_cliente);
			$nombre=mysql_result($rs_cliente,0,"nombre");
			$arut=mysql_result($rs_cliente,0,"nif");
			$rut_clientei=mysql_result($rs_cliente,0,"nif");
			$tarifacliente=mysql_result($rs_cliente,0,"tarifa");			
			$codcategoria=mysql_result($rs_cliente,0,"codcategoria");			

			$fechahoy=date("Y-m-d");
			$observacion=$codcliente;	
			$sel_albaran="INSERT INTO pedidostmp (codpedido,fecha,observacion) VALUE ('','$fechahoy','$observacion')";
			$rs_albaran=mysql_query($sel_albaran);
			$codpedidotmp=mysql_insert_id();

			$sel_lineas="SELECT * FROM pedidolinea WHERE codpedido=$codpedido ORDER BY numlinea ASC";
			$rs_lineas=mysql_query($sel_lineas);
			$contador=0;
			while ($contador < mysql_num_rows($rs_lineas)) {
				$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
				$codigo=mysql_result($rs_lineas,$contador,"codigo");
				$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
				$precio=mysql_result($rs_lineas,$contador,"precio");
				$pre_iva=mysql_result($rs_lineas,$contador,"pre_iva");
				$importe=mysql_result($rs_lineas,$contador,"importe");
				$importe_iva=mysql_result($rs_lineas,$contador,"importe_iva");
					
				//==========================================================
				//    SE ELIMINAN LOS DECIMALES DE LA MULTIPLICACION DE:
				//    precio neto con decimales * cantidad sin decimales
				//==========================================================
				$importe=number_format($importe,0,"","");
				//==========================================================
				//==========================================================			
					
				$baseimponible=$baseimponible+$importe;
				$dcto=mysql_result($rs_lineas,$contador,"dcto");
				$bodega=mysql_result($rs_lineas,$contador,"bodega");
				$glosa=mysql_result($rs_lineas,$contador,"glosa");
					
				$cod_impto=mysql_result($rs_lineas,$contador,"cod_impto");
				$por_impto=mysql_result($rs_lineas,$contador,"por_impto");
				$ret_impto=mysql_result($rs_lineas,$contador,"ret_impto");
					
				$sel_tmp = " INSERT INTO pedidoslineatmp ";
				$sel_tmp.= " (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto,bodega,glosa,pre_iva,importe_iva,cod_impto,por_impto,ret_impto) ";
				$sel_tmp.= " VALUES ($codpedidotmp,'','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto',$bodega,'$glosa',$pre_iva,$importe_iva,$cod_impto,$por_impto,$ret_impto)";
				$rs_tmp=mysql_query($sel_tmp);
				$contador++;
			}	
		}
		
	} else {
	
		if ( $codpedidotmp<=0 ) {
			$fechahoy=date("Y-m-d");
			$sel_fact="INSERT INTO pedidostmp (codpedido, fecha, observacion) VALUE ('','$fechahoy', 'Pedido cliente...')";
			$rs_fact=mysql_query($sel_fact);
			$codpedidotmp=mysql_insert_id();
		}
	}
	
?>
<html>
	<head>
		<link href="../estilos/rs.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
			function presiona_boton( codfamilia ) {
				if ( codfamilia>0 ) {
					user_id=document.getElementById("user_id").value;		
					codmesa=document.getElementById("codmesa").value;		
					entrada=document.getElementById("entrada").value;	
					//alert("Entrada :"+entrada);					
					codpedido=document.getElementById("codpedido").value;
					codpedidotmp=document.getElementById("codpedidotmp").value;
					document.getElementById("frame_datos").src="busca_familia.php?codfamilia="+codfamilia+"&user_id="+user_id+"&codmesa="+codmesa+"&entrada="+entrada+"&codpedido="+codpedido+"&codpedidotmp="+codpedidotmp;
				} 				
				if ( codfamilia==-1 ) {
					var r = confirm( "\nPerderá el pedido...\n\nPresione CANCELAR y luego GUARDAR ...\n\n\n\n" );
					if (r == true) {
						parent.inicio();					
					}
				}
			}
			
			function guardap() {
				codmesa=document.getElementById("codmesa").value;		
				entrada=document.getElementById("entrada").value;		
				codpedidotmp=document.getElementById("codpedidotmp").value;
				codpedido=document.getElementById("codpedido").value;
				user_id=document.getElementById("user_id").value;
				location.href="guardar_pedido.php?codpedidotmp="+codpedidotmp+"&codmesa="+codmesa+"&entrada="+entrada+"&codpedido="+codpedido+"&user_id="+user_id+"&local=1&impr=1";		
			}				
			
			function inicio( codpedidotmp, codpedido, codmesa, entrada ) {
				//alert("Entrada frame familia :"+entrada);
				parent.muestra_detalle(codpedidotmp, codpedido, codmesa, entrada );
			}
		
		</script>
	</head>
	<body onload=inicio("<? echo $codpedidotmp;?>","<? echo $codpedido;?>","<? echo $codmesa;?>","<? echo $entrada;?>"); >
		<div align="left"  >
			<input id="pedidos" type="button" onClick="presiona_boton(-1)" value="SALIR" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
			<input id="guardar" type="button" onClick="guardap()" value='<? echo "GUARDAR"; ?>' style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
			<?						
			$cons_stock =" SELECT * FROM familias WHERE borrado=0 ORDER BY nombre ASC ";
			$rs_cstok=mysql_query($cons_stock);				
			$numproductos=mysql_num_rows($rs_cstok); 
			$contador=0;
			while ( $contador < $numproductos ) { 

				$nombre_familia=mysql_result($rs_cstok,$contador,nombre);
				$numblan=substr_count($nombre_familia, ' ');
				$partes=split( ' ', $nombre_familia, $numblan+1 );
				$texto_boton='';
				for ( $i=0; $i<=$numblan; $i++ ) {
					$texto_boton=$texto_boton.$partes[$i];
					if ( $i<$numblan ) { $texto_boton=$texto_boton."\n"; }
				}
				$texto_boton=$nombre_familia;
				
				?>
				<input id="<? echo mysql_result($rs_cstok,$contador,codfamilia);?>" type="button" onClick="presiona_boton(<? echo mysql_result($rs_cstok,$contador,codfamilia);?>);" value="<? echo $texto_boton; ?>" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
				<?
				$contador++;
			} ?>							
		</div>
		<input id="codmesa" name="codmesa" value="<? echo $codmesa?>" type="hidden" >						
		<input id="codpedido" name="codpedido" value="<? echo $codpedido?>" type="hidden" >						
		<input id="codpedidotmp" name="codpedidotmp" value="<? echo $codpedidotmp?>" type="hidden" >						
		<input id="entrada" name="entrada" value="<? echo $entrada?>" type="hidden" >						
		<input id="user_id" name="user_id" value="<? echo $user_id?>" type="hidden" >				   
		<iframe id="frame_datos" name="frame_datos" width="100%" height="100" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>	
</html>	
