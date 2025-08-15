<?php 
	header('Content-type: text/html; charset=utf-8');
	include ("../conectar.php");
	include ("../funciones/fechas.php");
	include ("../funciones/graba_stock.php");	
	include ("../funciones/trae_parametros.php");		
	
	$fechahoy=date("Y-m-d_H-i-s");
	if (isset($_POST['submit'])) {  
		if(is_uploaded_file($_FILES['archivo']['tmp_name'])) { // verifica haya sido cargado el archivo 
			if(move_uploaded_file($_FILES['archivo']['tmp_name'], "../xml_dte/pedidos/pedido_".$fechahoy.".csv")) { // se mueve a su lugar final 
				$nombredelarchivo="pedido_".$fechahoy.".csv";
				
				$directdatos='../xml_dte/pedidos/';
				//==============================================================
				//     SE LLENA TABLA DE PASO
				//==============================================================
				if (file_exists($directdatos.$nombredelarchivo))  {
					
					//=====================================
					//     SE LIMPIA  LA TABLA DE TRABAJO
					//=====================================
					//$sel_insertar =" TRUNCATE carga_pedidos ";
					//$rs_insertar=mysql_query($sel_insertar);
						
					//=================================================
					//     LEE ARCHIVO Y CARGA LA TABLA DE TRABAJO
					//=================================================
					$contador=0;
					$separador=';';
					$arc = fopen($directdatos.$nombredelarchivo, "r");
					while($linea = fgetcsv($arc,0,$separador)){				
							
						//=============================================
						// CARGA DATOS 
						//=============================================
						$lin0=$linea[0]; $lin1=limpia_var($linea[1]); $lin2=$linea[2]; $lin3=$linea[3];  
						
						if ( $contador>0 ) {
							$sel_insertar =" INSERT INTO carga_pedidos ";
							$sel_insertar.=" ( id, archivo, codigo, descripcion, cantidad, precio )";
							$sel_insertar.=" VALUES ";
							$sel_insertar.=" ( '', '$nombredelarchivo', '$lin0', '$lin1', $lin2 , $lin3 ) ";
							$rs_insertar=mysql_query($sel_insertar);
						}
						
						$contador=$contador+1;
					}
					fclose($arc);

					//copy ($directdatos.$nombredelarchivo, $directdatos.$nombredelarchivo.);
					//unlink($directdatos.$nombredelarchivo); 
					
					//==============================================================
					//     SE CREA EL PEDIDO
					//==============================================================
					
					echo "<br>Se inicia el proceso de carga de pedido ... <br><br>";	
					
					$query_tmp="SELECT * FROM clientes WHERE codcliente=2 ";
					$rs_tmp=mysql_query($query_tmp);
					if ( 0 < mysql_num_rows($rs_tmp)) {
						$codcliente=mysql_result($rs_tmp,0,"codcliente");	
						$codvendedor=mysql_result($rs_tmp,0,"codvendedor");	

						$query_tmp="SELECT * FROM direcciones WHERE codcliente=2 ";
						$rs_tmp=mysql_query($query_tmp);
						if ( 0 < mysql_num_rows($rs_tmp)) {
							$coddireccion=mysql_result($rs_tmp,0,"coddireccion");	
						}
					} 
					
					$fecha=date("Y-m-d");
					$iva=19;
					$observacion='Carga pedido desde excel';
					$dctofactura=0;
					$local=1;
					$impresora=1;
					
					$query_operacion = " INSERT INTO pedidos ";
					$query_operacion.= " (codpedido, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, local, impresora)";
					$query_operacion.= " VALUES ";
					$query_operacion.= " ('', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0', '$observacion', '$dctofactura', $local, $impresora)";					
					$rs_operacion=mysql_query($query_operacion);
					$codpedido=mysql_insert_id();
						
					$query_tmp="SELECT * FROM carga_pedidos WHERE archivo='$nombredelarchivo' ORDER BY id ASC";
					$rs_tmp=mysql_query($query_tmp);
					$contador=0;
					$totalconiva=0;
					$baseimponible=0;
					while ($contador < mysql_num_rows($rs_tmp)) {
						$codigo=trim(mysql_result($rs_tmp,$contador,"codigo"));
						$descripcion=mysql_result($rs_tmp,$contador,"descripcion");
						$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
						$precio_detalle=mysql_result($rs_tmp,$contador,"precio");

						$query_articulo="SELECT * FROM articulos WHERE trim(referencia)='$codigo' ";
						$rs_articulo=mysql_query($query_articulo);
						if ( 0 < mysql_num_rows($rs_articulo)) {
							$descripcion=mysql_result($rs_articulo,0,"descripcion");	

							//$precio_detalle=mysql_result($rs_articulo,0,"precio_almacen");	
							$precio_mayor=mysql_result($rs_articulo,0,"precio_pvp");	
							$precio_embalaje=mysql_result($rs_articulo,0,"precio_cataiva");	
							//$precio_detalle_neto=mysql_result($rs_articulo,0,"precio_tienda");	
							$precio_mayor_neto=mysql_result($rs_articulo,0,"precio_iva");	
							$precio_embalaje_neto=mysql_result($rs_articulo,0,"precio_catalogo");
							
							$codfamilia=mysql_result($rs_articulo,0,"codfamilia");	
							$codarticulo=mysql_result($rs_articulo,0,"codarticulo");	
							
							//$precio_detalle_neto=number_format($precio_detalle/1.19,3,",",".");
							$precio_detalle_neto=$precio_detalle/1.19;
							
							$precio=$precio_detalle_neto;
							$pre_iva=$precio_detalle;
							$importe=$precio*$cantidad;
							$importe_iva=$pre_iva*$cantidad;
							$dcto=0;
							$bodega=1;
							$glosa='';
								
							$baseimponible = $baseimponible + $importe;	 // Acumula el valor total sin IVA de productos NO excentos	
							$totalconiva = $totalconiva + $importe_iva;		

							$sel_insertar = " INSERT INTO pedidolinea ";
							$sel_insertar.= " (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega, glosa, pre_iva, importe_iva) ";
							$sel_insertar.= " VALUES "; 
							$sel_insertar.= " ('$codpedido','','$codfamilia','$codarticulo','$cantidad','$precio','$importe','$dcto', $bodega, '$glosa', '$pre_iva', $importe_iva)";
							$rs_insertar=mysql_query($sel_insertar);		
							
							if ( 1==param( 'emitepedido', 'estado' ) ) {
								cambia_stock( $codarticulo, $bodega, 'RESTA', $cantidad );			
							}	
							
						} else {
							echo "( $codigo - $descripcion ) No existe ... <br>";
						}
						$contador++;
					}
						
					$sel_act="UPDATE pedidos SET totalfactura='$totalconiva' WHERE codpedido='$codpedido'";
					$rs_act=mysql_query($sel_act);
					
					$query_tmp="DELETE from carga_pedidos WHERE archivo='$nombredelarchivo' ";
					$rs_tmp=mysql_query($query_tmp);

					echo "<br>Fin ingreso de pedido desde excel (CSV) ... <br>";
					
				} else {
					?><script>
						alert("No existe archivo ... ");
					</script><?	
				}				
			} 
		} else {
			?><script>
				alert("Seleccione un archivo de pedido en formato CSV... ");
			</script><?	
		}						
	} 
	
	function limpia_var( $columna )	{	
		//$limpiecita = str_replace('á','a',$columna);
		//$limpiecita = str_replace('é','e',$limpiecita);
		//$limpiecita = str_replace('í','i',$limpiecita);
		//$limpiecita = str_replace('ó','o',$limpiecita);
		//$limpiecita = str_replace('ú','u',$limpiecita);
		//$limpiecita = str_replace('ñ','n',$limpiecita);
		//$limpiecita = str_replace('Á','A',$limpiecita);
		//$limpiecita = str_replace('É','E',$limpiecita);
		//$limpiecita = str_replace('Í','I',$limpiecita);
		//$limpiecita = str_replace('Ó','O',$limpiecita);
		//$limpiecita = str_replace('Ú','U',$limpiecita);
		//$limpiecita = str_replace('Ñ','N',$limpiecita);
		$limpiecita = str_replace('"','',$columna);
		$limpiecita = str_replace('*','',$limpiecita);
		$limpiecita = str_replace('/','',$limpiecita);
		
		return $limpiecita;	
	}	
	
	function limpia_texto( $texl )	{	
		$ind=0;
		$largo_texto=mb_strlen($texl);
		while ( $ind<$largo_texto ) {
		
			$texto_limpio='';
			if ($texl[$ind]<>'a' and $texl[$ind]<>'b' and $texl[$ind]<>'c' and $texl[$ind]<>'d' and  $texl[$ind]<>'e' and $texl[$ind]<>'f' and 
				$texl[$ind]<>'g' and $texl[$ind]<>'h' and $texl[$ind]<>'i' and $texl[$ind]<>'j' and  $texl[$ind]<>'k' and $texl[$ind]<>'l' and
				$texl[$ind]<>'m' and $texl[$ind]<>'n' and $texl[$ind]<>'o' and $texl[$ind]<>'p' and  $texl[$ind]<>'q' and $texl[$ind]<>'r' and
				$texl[$ind]<>'s' and $texl[$ind]<>'t' and $texl[$ind]<>'u' and $texl[$ind]<>'v' and  $texl[$ind]<>'w' and $texl[$ind]<>'x' and
				$texl[$ind]<>'y' and $texl[$ind]<>'z' and 
				$texl[$ind]<>'A' and $texl[$ind]<>'B' and $texl[$ind]<>'C' and $texl[$ind]<>'D' and  $texl[$ind]<>'E' and $texl[$ind]<>'F' and
				$texl[$ind]<>'G' and $texl[$ind]<>'H' and $texl[$ind]<>'I' and $texl[$ind]<>'J' and  $texl[$ind]<>'K' and $texl[$ind]<>'L' and
				$texl[$ind]<>'M' and $texl[$ind]<>'N' and $texl[$ind]<>'O' and $texl[$ind]<>'P' and  $texl[$ind]<>'Q' and $texl[$ind]<>'R' and
				$texl[$ind]<>'S' and $texl[$ind]<>'T' and $texl[$ind]<>'U' and $texl[$ind]<>'V' and  $texl[$ind]<>'W' and $texl[$ind]<>'X' and
				$texl[$ind]<>'Y' and $texl[$ind]<>'Z' and 
				$texl[$ind]<>'0' and $texl[$ind]<>'1' and $texl[$ind]<>'2' and $texl[$ind]<>'3' and $texl[$ind]<>'4' and $texl[$ind]<>'5' and 
				$texl[$ind]<>'6' and $texl[$ind]<>'7' and $texl[$ind]<>'8' and $texl[$ind]<>'9' and  
				$texl[$ind]<>'ñ' and $texl[$ind]<>'Ñ' and   
				$texl[$ind]<>'á' and $texl[$ind]<>'é' and $texl[$ind]<>'í' and $texl[$ind]<>'ó' and $texl[$ind]<>'ú' and  
				$texl[$ind]<>'Á' and $texl[$ind]<>'É' and $texl[$ind]<>'Í' and $texl[$ind]<>'Ó' and $texl[$ind]<>'Ú' and  
				$texl[$ind]<>':' and $texl[$ind]<>'(' and $texl[$ind]<>')' and $texl[$ind]<>'-' and $texl[$ind]<>'_' and  
				$texl[$ind]<>':' and $texl[$ind]<>'+' and $texl[$ind]<>'*' ) {  
			
				$texto_limpio=$texto_limpio.'';	
			} else {
				$texto_limpio=$texto_limpio.$texl[$ind];
			}
			$ind=$ind+1;
		}
		return $texto_limpio;	
	}
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<meta charset=utf-8">	
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script language="javascript">
			var cursor;
			if (document.all) {
			// Está utilizando EXPLORER
			cursor='hand';
			} else {
			// Está utilizando MOZILLA/NETSCAPE
			cursor='pointer';
			}
			
			function inicio() {
			}			
			
		</script>			
	</head>
	<body onload=inicio() >
		<div id="tituloFormGrafico" class="header" align="center" >SELECCIONE EL ARCHIVO DEL PEDIDO PARA EL INGRESO</div>
		<div id="agregaimagen" align="center">		
			<form action="<?php echo $_SERVER['PHP_SELF'] ?>" id="formulario" name="formulario" method="post" enctype="multipart/form-data" align="center"> 
				<table width="577">
					<tr>
					  <td align="center">&nbsp;</td>
					  <td colspan="3" align="left">
				      <p>&nbsp;</p></td>
					  <td align="center">&nbsp;</td>
					  <td height="42" align="center">&nbsp;</td>
				  </tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td colspan="3"  align="left">Seleccione archivo 'CSV' ( CODIGO; DESCRIPCION; CANTIDAD; PRECIO C/IVA ) con titulo.</td>
					  <td align="center">&nbsp;</td>
						<td height="25" align="center">&nbsp;</td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
						<td align="left">
							<input name="archivo" type="file" onChange="GetDiretory()" id="archivo" accept="csv" align="right" onMouseOver="style.cursor=cursor" >
						</td>
						<td align="center">
							<input name="submit" type="submit" value="----- Ingresar Pedido desde Excel -----" class="cajaMediana" align="right" onMouseOver="style.cursor=cursor">
						</td>
					  <td align="left"></td>
                      <td align="left">&nbsp;</td>
					  <td align="center">&nbsp;</td>
				  </tr>
					<tr>
						<td align="center">&nbsp;</td>
						<td align="center">&nbsp;</td>
						<td align="center">&nbsp;</td>
						<td align="left"></td>
					  <td align="center">&nbsp;</td>
						<td align="center">&nbsp;</td>
					</tr>

				</table>
				<input type="hidden" id="Directory" name="Directory" value="">  
				<input type="hidden" id="nombre_archivo" name="nombre_archivo" value="<? echo $nombre_archivo?>" >  
			</form>
		</div>	
        <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>		
	</body>
</html>			
