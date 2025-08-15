<?php 
	header('Content-Type: text/html; charset=UTF-8');
	//    		FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//		ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//		===================================================================================================
	
	include ("../conectar.php");

	$producton=$_POST["producton"];
	$descuentot=$_POST["descuentotdoc"];		
	$coddoctmp=$_POST["coddoctmp"];
	$lecturacampo=$_POST["lecturacampo"];
	$archivo_detalle_tmp=$_POST["archivo_detalle_tmp"];
	$bodega=$_POST["bodegal"];	
	$glosa=$_POST["descripcion"];	
	
	if (isset($producton)) {
		if ( $producton=="nuevo" ) {
			$codbarras=$_POST["codbarras"];	
			$cantidad=$_POST["cantidad"];
			$precio=$_POST["precio"];
			$descuento=$_POST["descuento"];
			$importe=$_POST["importe"];

			$sel_articulos="SELECT * FROM articulos WHERE codigobarras='$codbarras' AND borrado=0";
			$rs_articulos=mysql_query($sel_articulos);		
			
			$codfamilia=mysql_result($rs_articulos,0,"codfamilia");
			$codarticulo=mysql_result($rs_articulos,0,"codarticulo");
		
			$sel_insert = " INSERT INTO $archivo_detalle_tmp ";
			$sel_insert.= " (codfactura,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto,bodega,glosa) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ('$coddoctmp','','$codarticulo','$codfamilia','$cantidad','$precio','$importe','$descuento','$bodega','$glosa')";
			$rs_insert=mysql_query($sel_insert);	
		}
	} else {
		//    	EN CASO DE ELIMINACION DE UN ITEM DE LA FACTURA
		$coddoctmp=$_GET["coddoctmp"];	
		$descuentot=$_GET["descuentot"];		
		$archivo_detalle_tmp=$_GET["archivo_detalle_tmp"];		
	}
	
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<meta charset=utf-8">		
		<script language="javascript">
			function eliminar_linea(coddoctmp,numlinea)	{
				if (confirm(" Desea eliminar este item ?")) {
					descuentot=parent.document.getElementById("descuentotdoc").value;			
					archivo_detalle_tmp=parent.document.getElementById("archivo_detalle_tmp").value;			
					document.getElementById("frame_datos").src="eliminar_linea.php?coddoctmp="+coddoctmp+"&numlinea=" + numlinea+"&descuentot=" + descuentot+"&archivo_detalle_tmp=" + archivo_detalle_tmp;
				}
			}
			
			function foconuevo_item(monimpto,lecturacampo,lineas, simbolomoneda, baseimp, descuentot, mondesc, subtot, baseiva, preciotot ) {
			
				//alert( "monto impuesto: "+monimpto+"  Precio;"+ preciotot );
				parent.document.getElementById("precio").value="";
				parent.document.getElementById("importe").value="";
				parent.document.getElementById("cantidad").value="";
				parent.document.getElementById("descuento").value="";
				parent.document.getElementById("descripcion").value="";
				parent.document.getElementById("codbarras").value="";
				parent.document.getElementById("numitems").value=lineas;
				parent.document.getElementById("baseimponible").value=baseimp;				
				parent.document.getElementById("baseimpuestos").value=baseiva;				
				parent.document.getElementById("preciototal").value=preciotot;				
				parent.document.getElementById("descuentot").value=descuentot;				
				parent.document.getElementById("mondesc").value=mondesc;				
				parent.document.getElementById("descuentotdoc").value=mondesc;				
				parent.document.getElementById("subtot").value=subtot;		
				parent.document.getElementById("busqcaprod").value="";		
				parent.document.getElementById("pcompra").value="";		
				if (lecturacampo==0) {	
					parent.document.getElementById("codbarras").focus();
				}
				if (lecturacampo==1) {	
					parent.document.getElementById("busqcaprod").focus();
				}
			}
						
			function CambiaColor(esto,fondo,texto)
			{
				colorfondo=esto.style.background;
				esto.style.background=fondo;
				esto.style.color=texto;
				return colorfondo;
			}

			function CambiaColor2(esto,texto)
			{
				esto.style.background=colorfondo;
				esto.style.color=texto;
			}			
			
			function redondear(cantidad, decimales) {
				var cantidad = parseFloat(cantidad);
				var decimales = parseFloat(decimales);
				return Math.round(cantidad * Math.pow(10, decimales)) / Math.pow(10, decimales);
			} 				
			
		</script>
	</head>
	<body>
		<div id="xdetalle" align="center">
			<table class="fuente8" width="100%" cellspacing=1 cellpadding=3 border=1 ID="Table1">
				<?php 

				$where=" ORDER BY $archivo_detalle_tmp.numlinea DESC";
				$sel_lineas =" SELECT $archivo_detalle_tmp.*,articulos.* FROM $archivo_detalle_tmp ";
				$sel_lineas.=" LEFT join articulos ON $archivo_detalle_tmp.codigo=articulos.codarticulo ";
				$sel_lineas.=" WHERE $archivo_detalle_tmp.codfactura='$coddoctmp' ".$where;
				
				$baseimp=0;
				$rs_lineas=mysql_query($sel_lineas);
				$lineas=mysql_num_rows($rs_lineas); $totpreciosconiva=0; $totpreciosiniva=0;
				for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) {
					$numlinea=mysql_result($rs_lineas,$i,"numlinea");
					$codfamilia=mysql_result($rs_lineas,$i,"codfamilia");
					$codsubfamilia=mysql_result($rs_lineas,$i,"codsubfamilia");
					$codarticulo=mysql_result($rs_lineas,$i,"codarticulo");
					$referencia=mysql_result($rs_lineas,$i,"referencia");
					$descripcion=mysql_result($rs_lineas,$i,"descripcion");
					$cantidad=mysql_result($rs_lineas,$i,"cantidad");
					$precio=mysql_result($rs_lineas,$i,"precio");
					$importe=mysql_result($rs_lineas,$i,"importe");
					$descuento=mysql_result($rs_lineas,$i,"dcto");		
					$imptobencina=mysql_result($rs_lineas,$i,"impuesto");		
					
					if ( $referencia=='glosa' ) {
						$descripcion=mysql_result($rs_lineas,$i,"glosa");
					}				
					
					$preciosiniva = ($importe*1)/(1+($ivaimp/100));	
					$preciounitario = $preciosiniva/$cantidad;	

					$totpreciosiniva = $totpreciosiniva	+ $preciosiniva;
					$totpreciosconiva = $totpreciosconiva + $importe;

					if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; } ?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td width="3%" align="center" ><? echo $lineas?></td>
						<td width="11%"><? echo $referencia?></td>
						<td width="34%"><? echo $descripcion?></td>
						<td width="4%" class="aCentro"><? echo $cantidad?></td>
						<td width="9%" class="aCentro"><? echo number_format($precio,0,",",".");?></td>
						<td width="5%" class="aCentro"><? echo $descuento?></td>
						<td width="7%" class="aCentro"><? echo number_format($preciosiniva,0,",",".");?></td>
						<td width="9%" class="aCentro"><? echo number_format($importe,0,",",".");?></td>
						<td width="3%" align="center" ><a href="javascript:eliminar_linea(<?php echo $coddoctmp?>,<?php echo $numlinea?>)">
							<img src="../img/eliminar.png" border="0" ></a>
						</td>
					</tr>
					<? 
					$lineas=$lineas-1;
				} 
				//======================================
				// OBTENEMOS LOS VALORES PARA CALCULOS
				//======================================
				$baseimp = $totpreciosconiva;
				$mondesc = $descuentot;
				
				//======================================
				//     CALCULAMOS % DE DESCUENTOS
				//======================================
				if ( $baseimp>0 ) {
					$porc_desc = ( $mondesc * 100 ) / $baseimp;
				} else {	
					$porc_desc = 0;
				}
				$porc_desc = number_format($porc_desc,0,",",".");
				
				//======================================
				//  CALCULAMOS VALOR TOTAL - DESCUENTO
				//======================================
				$preciotot = $baseimp - $mondesc;

				//===============================================
				//    SI EL PRODUCTO TIENE DEFINIDO IMPUESTO 
				//    CALCULAMOS VALOR DEL IMP COMBUSTIBLE
				//===============================================
				if ( $imptobencina>0 ) {
					$sel_precio =" SELECT precio_pvp FROM articulos WHERE codarticulo=$codarticulo ";
					$rs_precio=mysql_query($sel_precio);
					$precio_combu=mysql_result($rs_precio,0,"precio_pvp");	
					
					$monto_impuesto = ( $importe/$precio_combu ) * $imptobencina;
					$subtot_impto = (( $importe-$monto_impuesto ) * 100 ) / 119;
					$iva_impto = ( $subtot_impto * $ivaimp ) / 100;

					?><script>
						alert (" Impuesto es: <? echo $monto_impuesto; ?>, neto :<? echo $subtot_impto; ?>, Iva :<? echo $iva_impto; ?> ...");
					</script><?							
					
				}	
				
				//======================================
				//       ACTUALIZAMOS SUB-TOTAL
				//======================================
				$subtot = ($preciotot*100)/119;
				$subtot = number_format($subtot,0,",","");

				//======================================
				//      ACTUALIZAMOS MONTO DEL IVA
				//======================================
				$baseiva = ($subtot*$ivaimp)/100;
				$baseiva = number_format($baseiva,0,",","");

				// ESTO FORMATEA EL TOTAL SIN DECIMALES Y SIN PUNTO DE MILES 
				// PARA QUE EL CALCULO DEL VUELTO NO TENGA PROBLEMAS	
				$preciotot=number_format($preciotot,0,"","");				
				
				echo "<script>foconuevo_item('$monto_impuesto','$lecturacampo','$i','$simbolomoneda','$baseimp','$porc_desc','$mondesc','$subtot','$baseiva','$preciotot')</script>";
				
				?>
			</table>
		</div>
		<iframe id="frame_datos" name="frame_datos" width="100%" height="100" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>

	</body>	
</html>	
