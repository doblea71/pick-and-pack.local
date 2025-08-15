<?php 

	//    		FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//		ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//		===================================================================================================
	
	include ("../conectar.php");

	$producton=$_POST["producton"];
	$observacion=$_POST["observacion"];	
	$descuentototal=$_POST["descuentototal"];		
	$codfacturatmp=$_POST["codfacturatmp"];	
	$llamada=$_POST["llamada"];		

	if (isset($producton)) {
		if ( $producton=="nuevoitem" || $producton=="nuevaguia" ) {
			$referencia=$_POST["referencia"];	
			$cantidad=$_POST["cantidad"];
			$precio=$_POST["precio"];
			$descuento=$_POST["descuento"];
			$importe=$_POST["importe"];
			$sel_articulos="SELECT * FROM articulos WHERE referencia='$referencia'";
			$rs_articulos=mysql_query($sel_articulos);		
			
			if ( 0 < mysql_num_rows($rs_articulos)) {			
				$codfamilia=mysql_result($rs_articulos,0,"codfamilia");
				$codarticulo=mysql_result($rs_articulos,0,"codarticulo");
				$sel_insert="INSERT INTO albalineatmp (codalbaran,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto) VALUES ('$codfacturatmp','','$codarticulo','$codfamilia','$cantidad','$precio','$importe','$descuento')";
				$rs_insert=mysql_query($sel_insert);	
			}
		}
	} else {
		//    	EN CASO DE ELIMINACION DE UN ITEM DE LA FACTURA
		$codfacturatmp=$_GET["codfacturatmp"];
		$observacion=$_GET["observ"];		
		$descuentototal=$_GET["descuentot"];
		$producton="eliminaitem";
	}
?>
<html>
	<head>
		<link href="../estilos/estilosfacturasclientes.css" type="text/css" rel="stylesheet">
		<script language="javascript">
			function eliminar_linea(codfacturatmp,numlinea)	{
				if (confirm(" Desea eliminar este item de la guia de despacho ? ")) {
					var observ=document.getElementById("observ").value;	
					var descuentot=document.getElementById("descuentot").value;	
					document.getElementById("frame_datos").src="eliminar_linea.php?codfacturatmp="+codfacturatmp + "&numlinea="+numlinea + "&observ="+observ + "&descuentot="+descuentot;
				}
			}
			function foconuevo_item(ingreso,numeroitems) {
				parent.document.getElementById("producton").value="nuevo";			
				parent.document.getElementById("precio").value="";
				parent.document.getElementById("importe").value="";
				parent.document.getElementById("cantidad").value="";
				parent.document.getElementById("descuento").value="";
				parent.document.getElementById("descripcion").value="";
				parent.document.getElementById("referencia").value="";
				parent.document.getElementById("numeroitems").value=numeroitems;
				if (ingreso=="nuevafactura") { parent.document.getElementById("arut").focus(); }
				if (ingreso=="nuevoitem") { parent.document.getElementById("referencia").focus(); }
				if (ingreso=="modificacion") { parent.document.getElementById("referencia").focus(); }
				if (ingreso=="eliminaitem") { parent.document.getElementById("referencia").focus(); }				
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
			
			function actualizatotal(iva) {
				parent.document.getElementById("descuentototal").value=document.getElementById("descuentot").value;
				
				var base = document.getElementById("baseimponible").value;
				var desc = document.getElementById("descuentot").value;
				var mondesc = document.getElementById("mondesc").value;
				var subtot = document.getElementById("subtot").value;
				var impu = document.getElementById("baseimpuestos").value;
				var ptot = document.getElementById("preciototal").value;

				base=base.replace(".","");
				desc=desc.replace(".","");
				mondesc=mondesc.replace(".","");
				subtot=subtot.replace(".","");
				impu=impu.replace(".","");
				ptot=ptot.replace(".","");
				document.getElementById("baseimponible").value=base;				
				
				// CALCULAMOS EL DESCUENTO A LA BASE
				desc = desc / 100;
				basedesc = base * desc;
				basedesc = Math.round(basedesc);
				document.getElementById("mondesc").value=basedesc;

				// ACTUALIZAMOS LA NUEVA BASE
				subtot=base-basedesc;
				document.getElementById("subtot").value=subtot;				

				// ACTUALIZAMOS EL VALOR DEL MONTO DEL IVA
				impu = (subtot*iva)/100;
				impu = Math.round(impu);
				document.getElementById("baseimpuestos").value=impu;
				
				// CALCULAMOS EL VALOR TOTAL
				ptot = subtot + impu;	
				ptot = Math.round(ptot);
				document.getElementById("preciototal").value=ptot;
			}			

			function observaciondev() {
				var observ=document.getElementById("observ").value;			
				parent.document.getElementById("observacion").value=observ;
			}			
		</script>
	</head>
	<body>
		<div id="xdetalle" align="center">
			<table class="fuente7" width="100%" cellspacing=1 cellpadding=3 border=1 ID="Table1">
				<tr class="cabeceraTabla">
					<td width="3%">ITEM</td>
					<td width="11%">CODIGO</td>
					<td width="33%">DESCRIPCION</td>
					<td width="16%">FAMILIA</td>
					<td width="4%">CANT</td>
					<td width="9%">PRECIO</td>
					<td width="5%">DCTO %</td>
					<td width="7%">IMPORTE</td>
					<td width="9%">TOTAL</td>							
					<td width="3%">&nbsp;</td>
				</tr>
			</table>
			<table class="fuente8" width="100%" cellspacing=1 cellpadding=3 border=1 ID="Table1">
				<?php $sel_lineas="SELECT albalineatmp.*,articulos.*,familias.nombre as nombrefamilia FROM albalineatmp,articulos,familias WHERE albalineatmp.codalbaran='$codfacturatmp' AND albalineatmp.codigo=articulos.codarticulo AND albalineatmp.codfamilia=articulos.codfamilia AND articulos.codfamilia=familias.codfamilia ORDER BY albalineatmp.numlinea ASC";
				$rs_lineas=mysql_query($sel_lineas); $i=0;
				for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) {
					$numlinea=mysql_result($rs_lineas,$i,"numlinea");
					$codfamilia=mysql_result($rs_lineas,$i,"codfamilia");
					$codsubfamilia=mysql_result($rs_lineas,$i,"codsubfamilia");
					$nombrefamilia=mysql_result($rs_lineas,$i,"nombrefamilia");
					$codarticulo=mysql_result($rs_lineas,$i,"codarticulo");
					$referencia=mysql_result($rs_lineas,$i,"referencia");
					$descripcion=mysql_result($rs_lineas,$i,"descripcion");
					$cantidad=mysql_result($rs_lineas,$i,"cantidad");
					$precio=mysql_result($rs_lineas,$i,"precio");
					$importe=mysql_result($rs_lineas,$i,"importe");
					
					// solicitado por Arturo
					$itemimpuesto=$importe + $importe*(number_format($ivaimp,0,",",".")/100);					
					//
					
					$baseimp=$importe+$baseimp;
					$descuento=mysql_result($rs_lineas,$i,"dcto");
					
					if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td align="center" width="3%"><? echo $i+1?></td>
						<td width="11%"><? echo $referencia?></td>
						<td width="33%"><? echo $descripcion?></td>
						<td width="16%"><? echo $nombrefamilia?></td>
						<?php						 
							$query_subfamilia="SELECT nombre FROM subfamilias WHERE codsubfamilia='$codsubfamilia' AND borrado=0";
							$res_familia=mysql_query($query_subfamilia);
							$nombresubfamilia=mysql_result($res_familia,0,"nombre");
						?>
						<td width="4%" class="aCentro"><? echo $cantidad?></td>
						<td width="9%" class="aCentro"><? echo number_format($precio,0,",",".");?></td>
						<td width="5%" class="aCentro"><? echo $descuento?></td>
						<td width="7%" class="aCentro"><? echo number_format($importe,0,",",".");?></td>
						<td width="9%" class="aCentro"><? echo number_format($itemimpuesto,0,",",".");?></td>
						
						<?php if ($llamada=="verguia") { ?>
							<td width="3%" align="center" ><a><img src="../img/eliminar.png" border="0"  ></a></td>
						<?php } else { ?>
							<td width="3%" align="center" ><a href="javascript:eliminar_linea(<?php echo $codfacturatmp?>,<?php echo $numlinea?>)"><img src="../img/eliminar.png" border="0" ></a></td>
						<?php } ?>						
						
						
					</tr>
				<? } 
				// CALCULO DE VALORES TOTALES
				$mondesc=($baseimp*(number_format($descuentototal,0,",",".")/100));
				$basedesc=$baseimp - $mondesc;
				$subtot=$baseimp-$mondesc;
				$baseiva=$subtot*(number_format($ivaimp,0,",",".")/100);
				$preciotot=$subtot+$baseiva; 
				echo "<script>foconuevo_item('$producton','$i')</script>";
				?>
			</table>
		</div>
		<div id="ztotales" align="center">
			<table style="font-size:0.8em" width="100%" border=0 align="center" cellpadding=3 cellspacing=0 class="fuente8">
			    <tr>
				    <td class="busqueda">&nbsp;</td>
			        <td width="35%" rowspan="5" class="busqueda">
						<?php if ($llamada=="verguia") { ?>
							<textarea readonly onKeyUp="observaciondev();" name="observ" cols="40" rows="4" id="observ" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $observacion?></textarea>
						<?php } else { ?>
							<textarea onKeyUp="observaciondev();" name="observ" cols="40" rows="4" id="observ" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $observacion?></textarea>
						<?php } ?>					
					</td>
				    <td class="busqueda">&nbsp;</td>
				    <td class="busqueda">&nbsp;</td>
					<td class="busqueda"><b>Sub-total</b></td>
				    <td class="busqueda">&nbsp;</td>
				    <td align="right"><? echo $simbolomoneda ?>
						<input class="cajaTotales" name="baseimponible" type="text" id="baseimponible" size="12" value="<?echo number_format($baseimp,0,",",".");?>" align="right" readonly>
					</td>
				</tr>
			    <tr>
					<td width="1%" class="busqueda">&nbsp;</td>
					<td width="16%" class="busqueda">&nbsp;</td>
					<td width="16%" class="busqueda">&nbsp;</td>
					<td width="12%" class="busqueda"><b>Descuento %</b></td>
					<td width="5%" class="busqueda">
						<?php if ($llamada=="verguia") { ?>
							<input readonly onKeyUp="actualizatotal(<? echo $ivaimp ?>);" name="descuentot" type="text" id="descuentot" size="2" value="<? echo $descuentototal?>" maxlength="2" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						<?php } else { ?>
							<input onKeyUp="actualizatotal(<? echo $ivaimp ?>);" name="descuentot" type="text" id="descuentot" size="2" value="<? echo $descuentototal?>" maxlength="2" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						<?php } ?>
					</td>
					<td width="15%" align="right"><? echo $simbolomoneda ?>
						<input class="cajaTotales" name="mondesc" type="text" id="mondesc" size="12" align="right" value="<? echo number_format($mondesc,0,",",".");?>" readonly> 
					</td>																					 
				</tr>
				<tr>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda"><b>Sub-total</b></td>
					<td class="busqueda">&nbsp;</td>
					<td align="right">
						<div align="right"><? echo $simbolomoneda ?>
							<input class="cajaTotales" name="subtot" type="text" id="subtot" size="12" align="right" value="<? echo number_format($subtot,0,",",".");?>" readonly> 
						</div>
					</td>
				</tr>
				<tr>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda"><b>IVA</b></td>
					<td class="busqueda">&nbsp;</td>
					<td align="right">
						<div align="right"><? echo $simbolomoneda ?>
							<input class="cajaTotales" name="baseimpuestos" type="text" id="baseimpuestos" size="12" align="right" value="<? echo number_format($baseiva,0,",",".");?>" readonly> 
						</div>
					</td>
				</tr>
				<tr>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda"><b>Precio Total</b></td>
					<td class="busqueda">&nbsp;</td>
					<td align="right">
						<div align="right"><? echo $simbolomoneda ?>
							<input class="cajaTotales" name="preciototal" type="text" id="preciototal" size="12" align="right" value="<? echo number_format($preciotot,0,",",".");?>" readonly> 
						</div>
					</td>
				</tr>
			</table>
		</div>
		<iframe id="frame_datos" name="frame_datos" width="100%" height="400" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>	
</html>	
