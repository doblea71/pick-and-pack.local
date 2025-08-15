<?php 
	//   FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//   ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//===================================================================================================
	
	include ("../conectar.php");

	$producton=$_POST["producton"];
	$observacion=$_POST["observacion"];	
	$descuentototal=$_POST["descuentototalf"];		
	$codfacturatmp=$_POST["codfacturatmp"];	
	$llamada=$_POST["llamada"];		

	if (isset($producton)) {
		if ( $producton=="nuevoitem" || $producton=="nuevafactura" ) {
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
				$sel_insert="INSERT INTO factulineatmp (codfactura,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto) VALUES ('$codfacturatmp','','$codarticulo','$codfamilia','$cantidad','$precio','$importe','$descuento')";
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
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<script language="javascript">
			function eliminar_linea(codfacturatmp,numlinea)	{
				if (confirm(" Desea eliminar este item de la factura ? ")) {
					var observ=document.getElementById("observ").value;	
					var descuentot=document.getElementById("descuentot").value;	
					document.getElementById("frame_datos").src="eliminar_linea.php?codfacturatmp="+codfacturatmp + "&numlinea="+numlinea + "&observ="+observ + "&descuentot="+descuentot;
				}
			}
			function foconuevo_item(ingreso,numeroitems) {
				parent.document.getElementById("producton").value="nuevo";			
				parent.document.getElementById("precio").value="";
				parent.document.getElementById("preciosiva").value="";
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
			
			function actualizatotal(e, iva, campo) {
			
				var e=window.event || e;
				var letra = e.keyCode;
				
				var base = document.getElementById("baseimponible").value;
				var desc = document.getElementById("descuentot").value;
				var mondesc = document.getElementById("mondesc").value;
				var subtot = document.getElementById("subtot").value;
				var impu = document.getElementById("baseimpuestos").value;
				var ptot = document.getElementById("preciototal").value;

				// SACAMOS LOS PUNTOS DE LOS VALORES				
				base=base.replace(".","");
				desc=desc.replace(".","");
				mondesc=mondesc.replace(".","");
				subtot=subtot.replace(".","");
				impu=impu.replace(".","");
				ptot=ptot.replace(".","");
				
				// CALCULAMOS EL DESCUENTO 
				if (campo=="p") {
					basedesc = ( base * desc ) / 100;
					basedesc = Math.round(basedesc);
					document.getElementById("mondesc").value=basedesc;
					mondesc=basedesc;
				}  
				if (campo=="m") {
					desc = ( mondesc * 100 ) / base;
					desc = Math.round(desc);					
					document.getElementById("descuentot").value=desc;
				}  
				
				// CALCULAMOS VALOR TOTAL
				ptot = base - mondesc;	
				document.getElementById("preciototal").value=ptot;

				// ACTUALIZAMOS SUB-TOTAL
				subtot = (ptot*100)/119;
				subtot = Math.round(subtot);
				document.getElementById("subtot").value=subtot;				

				// ACTUALIZAMOS MONTO DEL IVA
				impu = (subtot*iva)/100;
				impu = Math.round(impu);
				document.getElementById("baseimpuestos").value=impu;
				
				parent.document.getElementById("descuentototalf").value=document.getElementById("mondesc").value;				
				parent.document.getElementById("descuentototal").value=document.getElementById("mondesc").value;				
				
				if (letra==13) {
					parent.document.getElementById('referencia').focus();
				}
				
			}			
						
			function act_dcto(e, iva) {
				var e=window.event || e;
				var letra = e.keyCode;
		
				var base = document.getElementById("baseimponible").value;
				var desc = document.getElementById("descuentot").value;
				var mondesc = document.getElementById("mondesc").value;
				var subtot = document.getElementById("subtot").value;
				var impu = document.getElementById("baseimpuestos").value;
				var ptot = document.getElementById("preciototal").value;

				// SACAMOS LOS PUNTOS DE LOS VALORES				
				base=base.replace(".","");
				desc=desc.replace(".","");
				mondesc=mondesc.replace(".","");
				subtot=subtot.replace(".","");
				impu=impu.replace(".","");
				ptot=ptot.replace(".","");
				
				// CALCULAMOS EL SUBTOTAL 
				subtot = (ptot*100)/119;
				subtot = Math.round(subtot);
				document.getElementById("subtot").value=subtot;		

				// CALCULAMOS EL IVA 
				impu = (subtot*iva)/100;
				impu = Math.round(impu);
				document.getElementById("baseimpuestos").value=impu;	

				// CALCULAMOS EL MONTO DEL DESCUENTO 
				mondesc = base-ptot;
				document.getElementById("mondesc").value=mondesc;				
				
				// CALCULAMOS EL MONTO DEL DESCUENTO EN %
				basedesc = mondesc;
				desc = ( mondesc * 100 ) / base;
				desc = Math.round(desc);					
				document.getElementById("descuentot").value=desc;
				
				parent.document.getElementById("descuentototalf").value=document.getElementById("mondesc").value;				
				parent.document.getElementById("descuentototal").value=document.getElementById("mondesc").value;				
			}
			
			function observaciondev() {
				var observ=document.getElementById("observ").value;			
				parent.document.getElementById("observacion").value=observ;
			}			
			
			function isNumber(e) {
				k = (document.all) ? e.keyCode : e.which;
				if (k==8 || k==0) return true;
				patron =/^[\s-\w]*$/;
				n = String.fromCharCode(k);
				return patron.test(n);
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
				<?php 
				
				$where=" ORDER BY factulineatmp.numlinea ASC";
				$sel_lineas =" SELECT factulineatmp.*,articulos.*,familias.nombre as nombrefamilia FROM factulineatmp ";
				$sel_lineas.=" LEFT join articulos ON factulineatmp.codigo=articulos.codarticulo ";
				$sel_lineas.=" LEFT join familias ON factulineatmp.codfamilia=familias.codfamilia ";
				$sel_lineas.=" WHERE factulineatmp.codfactura='$codfacturatmp' ".$where;

				$rs_lineas=mysql_query($sel_lineas); $i=0; $totpreciosconiva=0; $totpreciosiniva=0;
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
					$descuento=mysql_result($rs_lineas,$i,"dcto");		
					
					$preciosiniva = ($importe*1)/(1+($ivaimp/100));	
					$preciounitario = $preciosiniva/$cantidad;	

					$totpreciosiniva = $totpreciosiniva	+ $preciosiniva;
					$totpreciosconiva = $totpreciosconiva + $importe;
				
					if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td align="center" width="3%"><? echo $i+1?></td>
						<td width="11%"><? echo $referencia?></td>
						<td width="33%"><? echo $descripcion?></td>
						<td width="16%"><? echo $nombrefamilia?></td>
						<td width="4%" class="aCentro"><? echo $cantidad?></td>
						<td width="9%" class="aCentro"><? echo number_format($preciounitario,0,",",".");?></td>
						<td width="5%" class="aCentro"><? echo $descuento?></td>
						<td width="7%" class="aCentro"><? echo number_format($preciosiniva,0,",",".");?></td>
						<td width="9%" class="aCentro"><? echo number_format($importe,0,",",".");?></td>
						
						<?php if ($llamada=="verfactura") { ?>
							<td width="3%" align="center" ><a><img src="../img/eliminar.png" border="0"  ></a></td>
						<?php } else { ?>
							<td width="3%" align="center" ><a href="javascript:eliminar_linea(<?php echo $codfacturatmp?>,<?php echo $numlinea?>)"><img src="../img/eliminar.png" border="0" ></a></td>
						<?php } ?>						
					</tr>
				<? } 
				// OBTENEMOS LOS VALORES PARA CALCULOS
				$baseimp = $totpreciosconiva;
				$mondesc = $descuentototal;
				
				// CALCULAMOS % DE DESCUENTOS
				if ( $baseimp>0 ) {
					$porc_desc = ( $mondesc * 100 ) / $baseimp;
				} else {	
					$porc_desc = 0;
				}
				$porc_desc = number_format($porc_desc,0,",",".");
				
				// CALCULAMOS VALOR TOTAL
				$preciotot = $baseimp - $mondesc;

				// ACTUALIZAMOS SUB-TOTAL
				$subtot = ($preciotot*100)/119;

				// ACTUALIZAMOS MONTO DEL IVA
				$baseiva = ($subtot*$ivaimp)/100;

				echo "<script>foconuevo_item('$producton','$i')</script>";
				?>
			</table>
		</div>
		<div id="ztotales" align="center">
			<table style="font-size:0.8em" width="100%" border=0 align="center" cellpadding=3 cellspacing=0 class="fuente8">
			    <tr>
				    <td class="busqueda">&nbsp;</td>
			        <td width="35%" rowspan="5" class="busqueda">
						<?php if ($llamada=="verfactura") { ?>
							<textarea readonly onKeyUp="observaciondev();" name="observ" cols="40" rows="4" id="observ" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $observacion?></textarea>
						<?php } else { ?>
							<textarea onkeypress="return isNumber(event);" onKeyUp="observaciondev();" name="observ" cols="40" rows="4" id="observ" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $observacion?></textarea>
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
						<?php if ($llamada=="verfactura") { ?>
							<input readonly name="descuentot" type="text" id="descuentot" size="2" value="<? echo $porc_desc?>" maxlength="2" align="right" >
						<?php } else { ?>
							<input onKeyUp="actualizatotal(event,<? echo $ivaimp ?>,'p');" name="descuentot" type="text" id="descuentot" size="2" value="<? echo $porc_desc?>" maxlength="2" align="right" >
						<?php } ?>
					</td>
					<td width="15%" align="right"><? echo $simbolomoneda ?>
						<?php if ($llamada=="verfactura") { ?>
							<input readonly class="cajaTotales" name="mondesc" type="text" id="mondesc" size="12" align="right" value="<? echo number_format($mondesc,0,",",".");?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" > 
						<?php } else { ?>
							<input onKeyUp="actualizatotal(event,<? echo $ivaimp ?>,'m');" class="cajaTotales" name="mondesc" type="text" id="mondesc" size="12" align="right" value="<? echo number_format($mondesc,0,",",".");?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" > 
						<?php } ?>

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
							<?php if ($llamada<>"verfactura" ) { ?>
								<input class="cajaTotales" name="preciototal" onKeyUp="act_dcto(event,<? echo $ivaimp ?>);" type="text" id="preciototal" size="12" align="right" value="<? echo number_format($preciotot,0,",",".");?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" > 
							<?php } else {?>
								<input readonly class="cajaTotales" name="preciototal" type="text" id="preciototal" size="12" align="right" value="<? echo number_format($preciotot,0,",",".");?>" > 
							<?php } ?>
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
