<?php 
	include ("../conectar.php"); 
	include ("tamanos2.php"); 
	require_once '../funciones/PHPPaging.lib.php';	
	include ("../funciones/trae_parametros.php");	
	
	$colorfondo='black';
	$colorletras='white';		

	$user_id=$_GET["user_id"];
	$codpedidotmp=$_GET["codped"];
	$codpedori=$_GET["codpedori"];
	$codmesa=$_GET["codmesa"];
	$entrada=$_GET["entrada"];
	
	if (!isset($codpedidotmp)) { 
		$codpedidotmp=88;
	}
	
	//===========================================
	//           BUSCA USUARIO
	//===========================================
	$busqueda="SELECT * FROM jos_users WHERE id=$user_id ";
	$rs_usu=mysql_query($busqueda);	
	if( 0 < mysql_num_rows($rs_usu) )  {
		$nombre_usu=mysql_result($rs_usu,0,"name");
	} else {
		$nombre_usu="Sin nombre (".$user_id.")";
	}
	
	//===========================================
	//           SUMA EL TOTAL PEDIDO
	//===========================================
	$busqueda="SELECT * FROM pedidoslineatmp WHERE codpedido='$codpedidotmp' ORDER BY codigo ASC";
	$rs_art=mysql_query($busqueda);	$cuenta=0; $total=0;
	while( $cuenta < mysql_num_rows($rs_art) )  {
		$importe=mysql_result($rs_art,$cuenta,"importe_iva");
		$glosa=mysql_result($rs_art,$cuenta,"glosa");
		if ( $glosa==0 OR $glosa=='' ) {
			$total=$total+$importe;
		}
		if ( $glosa=='3' ) {
			$total=$total-$importe;
		}
		$cuenta++;
	}
	$total=number_format($total,0,"",".");
	
	$paging = new PHPPaging;
	$paging->agregarConsulta($busqueda);
	$paging->porPagina(20);
	$paging->ejecutar();  

?>
<html>
	<head>
		<link href="../estilos/rs.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
			function inicio() {
				//	parent.document.getElementById("totalp").value="Detalle";
			}
			
			function nolocompra( codpedidotmp, numlinea ) {
				if ( document.getElementById(numlinea).checked == true ) {
					marca=1;
				} else {
					marca=0;
				}
				document.getElementById("frame_datos").src="marca_producto.php?codpedidotmp="+codpedidotmp+"&numlinea="+numlinea+"&marca="+marca+"&codpedori=<? echo $codpedori;?>&codmesa=<? echo $codmesa;?>&entrada=<? echo $entrada;?>";
			}
	
		</script>
	</head>
	<body onload=inicio(); >
		<div >
			<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=1 >
				<?php
				$contador=0; 
				while($datos = $paging->fetchResultado()) { 
					
					if ( $contador==0 ) { ?>
						<tr>
							<td width="9%" colspan=5 >
								<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								PEDIDO:<? echo $codpedori." " ?>- MOZO:<? echo $nombre_usu." " ?> - 
								<? 	if ( $entrada=='nmesa' ) { echo "MESA:".$codmesa; } 
									if ( $entrada=='ndeli' ) { echo "DELIVERY"; } 
									if ( $entrada=='nreti' ) { echo "RETIRA"; }  
									if ( $entrada=='nmodi' ) { echo "MODIFICA"; } ?> 
								- TOTAL > <input style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; " id="totalp" name="totalp" value='<? echo  $total; ?>' size="12" maxlength="12" >
								</div>
							</td>
						</tr>
						<tr>
							<td width="15%">
								<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
									PRODUCTO
								</div>
							</td>
							<td width="9%">
								<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
									CANT
								</div>
							</td>
							<td width="19%">
								<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
									UNITARIO
								</div>
							</td>
							<td width="19%">
								<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
									IMPORTE
								</div>
							</td>
							<td width="8%">
								<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
									NO
								</div>
							</td>
						</tr>
					<? } 
					$codarti=$datos['codigo'];
					$artic="SELECT descripcion, referencia from articulos WHERE codarticulo='$codarti'";
					$rs_art=mysql_query($artic);
					if ( 0 < mysql_num_rows($rs_art) ) {
						$descripcion=mysql_result($rs_art,0,"descripcion");
						$referencia=mysql_result($rs_art,0,"referencia");
					} ?>
					<tr>
						<td width="15%">
							<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<? echo $descripcion ?>
							</div>
						</td>
						<td width="9%">
							<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<? $cantidad = $datos['cantidad'];
								$valstring = strval($cantidad);
								$pos = strpos( $valstring, '.' ); 
								$decimales = substr( $valstring, $pos, 3 );
								if ( $decimales>0 ) { echo number_format($cantidad,3,",",".");
								} else { echo number_format($cantidad,0,",","."); } ?>
							</div>
						</td>
						<td width="19%">
							<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<? echo number_format($datos['pre_iva'],0,"",".") ?>
							</div>
						</td>
						<td width="19%">
							<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<? echo number_format($datos['importe_iva'],0,"",".") ?>
							</div>
						</td>
						<td width="8%">
							<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<a href="#">
									<input type="checkbox" style="width:30px; height:30px;" OnChange="nolocompra('<? echo $codpedidotmp;?>', '<? echo $datos['numlinea'];?>');" id="<? echo $datos['numlinea'];?>" <? if ( $datos['glosa']=='1' OR $datos['glosa']=='3' ) { echo 'checked'; } ?>  value="$datos['glosa']" >
								</a>
							</div>
						</td>
					</tr>				
					<?php $contador++;
				} ?>
			</table>
		</div>
		<iframe id="frame_datos" name="frame_datos" width="100%" height="100" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>	
</html>	
