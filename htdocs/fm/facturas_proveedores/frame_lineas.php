<?php 

	//    		FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//		ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//		===================================================================================================
	
	include ("../conectar.php");

	$producton=$_POST["producton"];
	$observacion=$_POST["observacion"];	
	$descuentototal=$_POST["descuentototal"];		
	$ajuste=$_POST["ajuste"];
	$codfacturatmp=$_POST["codfacturatmp"];	
	$llamada=$_POST["llamada"];		
	$simbolomo=$_POST["simbolomo4"];
	$facturaconiva=$_POST["facturaconiva"];	
	$caliva=$_POST["ivafinal"];	
		
	if (isset($producton)==true) {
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
				$sel_insert="INSERT INTO factulineaptmp (codfactura,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto) VALUES ('$codfacturatmp','','$codarticulo','$codfamilia','$cantidad','$precio','$importe','$descuento')";
				$rs_insert=mysql_query($sel_insert);	
			}
		}
	} else {
		// EN CASO DE ELIMINACION DE UN ITEM DE LA FACTURA O VER FACTURA
		$codfacturatmp=$_GET["codfacturatmp"];
		$observacion=$_GET["observ"];		
		$descuentototal=$_GET["descuentot"];
		$ajuste=$_GET["ajuste"];
		$producton="eliminaitem";
	} 
	
?>
<html>
	<head>
		<link href="../estilos/estilosfacturasproveedores.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<script language="javascript">
			function eliminar_linea(codfacturatmp,numlinea)	{
				if (confirm(" Desea eliminar este item de la factura ? ")) {
					var observ=document.getElementById("observ").value;	
					var descuentot=document.getElementById("descuentot").value;	
					var ajuste=document.getElementById("ajuste").value;	
					document.getElementById("frame_datos").src="eliminar_linea.php?codfacturatmp="+codfacturatmp + "&numlinea="+numlinea + "&observ="+observ + "&descuentot="+descuentot+ "&ajuste="+ajuste;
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
			
			function actualizatotal(ivasx) {
			
				var desc = document.getElementById("descuentot").value;
				var ajuste = document.getElementById("ajuste").value;				
				if ( desc>=0 ) {
					// SE ACTUALIZAN LOS VALORES NUEVOS EN EDITAR_FACTURA
					parent.document.getElementById("descuentototal").value=desc;
					parent.document.getElementById("ajuste").value=ajuste;
					parent.document.getElementById("descuentototalx").value=desc;
					parent.document.getElementById("ajustex").value=ajuste;
					iva=parent.document.getElementById("iva").value;
					
					var base = document.getElementById("baseimponible").value;
					var mondesc = document.getElementById("mondesc").value;
					var subtot = document.getElementById("subtot").value;
					var impu = document.getElementById("baseimpuestos").value;
					
					document.getElementById("baseimponible").value=base;				
					
					// CALCULAMOS EL DESCUENTO A LA BASE
					desc = (desc / 100).toFixed( 2 );
					basedesc = (base * desc).toFixed( 2 );
					document.getElementById("mondesc").value=basedesc;

					// ACTUALIZAMOS LA NUEVA BASE
					subtot=(base-basedesc).toFixed( 2 );
					document.getElementById("subtot").value=subtot;				

					// APLICAMOS EL AJUSTE
					subtot=(subtot-ajuste).toFixed( 2 );
					document.getElementById("subtot").value=subtot;				
					
					// ACTUALIZAMOS EL VALOR DEL MONTO DEL IVA
					
					impu = ((subtot*iva)/100).toFixed( 2 );
					document.getElementById("baseimpuestos").value=impu;
					
					// CALCULAMOS EL VALOR TOTAL
					// OJO, LA SUMA JAVASCRIPT LA TOMA COMO CONCATENACION DE STRING POR LO CUAL LA MULTIPLICAMOS POR 1
					ptot = (subtot*1 + impu*1).toFixed( 2 );	
					document.getElementById("preciototal").value=ptot;
					
				} else {
					alert("El descuento debe cero o mayor ...");
					document.getElementById("descuentot").value=0;
				}
			}			

			function observaciondev() {
				var observ=document.getElementById("observ").value;			
				parent.document.getElementById("observacion").value=observ;
				parent.document.getElementById("observacionx").value=observ;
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
					<td width="44%">DESCRIPCION</td>
					<td width="4%">CANT</td>
					<td width="10%">PRECIO</td>
					<td width="5%">DCTO %</td>
					<td width="10%">IMPORTE</td>
					<td width="10%">TOTAL</td>							
					<td width="3%">&nbsp;</td>
				</tr>
			</table>
			<table class="fuente8" width="100%" cellspacing=1 cellpadding=3 border=1 ID="Table1">
				<?php 
				
				$where=" ORDER BY factulineaptmp.numlinea ASC";
				$sel_lineas =" SELECT factulineaptmp.*, articulos.*, familias.nombre as nombrefamilia FROM factulineaptmp ";
				$sel_lineas.=" LEFT join articulos ON factulineaptmp.codigo=articulos.codarticulo ";
				$sel_lineas.=" LEFT join familias ON factulineaptmp.codfamilia=familias.codfamilia ";
				$sel_lineas.=" WHERE factulineaptmp.codfactura='$codfacturatmp' ".$where;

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
					$itemimpuesto=$importe + $importe*(number_format($caliva,2,",",".")/100);					
					//
					
					$baseimp=$importe+$baseimp;
					$descuento=mysql_result($rs_lineas,$i,"dcto");
					
					if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td align="center" width="3%"><? echo $i+1?></td>
						<td width="11%"><? echo $referencia?></td>
						<td width="44%"><? echo $descripcion?></td>
						<td width="4%" class="aCentro"><? echo $cantidad?></td>
						<td width="10%" class="aCentro"><? echo number_format($precio,2,",",".");?></td>
						<td width="5%" class="aCentro"><? echo $descuento?></td>
						<td width="10%" class="aCentro"><? echo number_format($importe,2,",",".");?></td>
						<td width="10%" class="aCentro"><? echo number_format($itemimpuesto,2,",",".");?></td>
						
						<?php if ($llamada=="verfactura") { ?>
							<td width="3%" align="center" ><a><img src="../img/eliminar.png" border="0"  ></a></td>
						<?php } else { ?>
							<td width="3%" align="center" ><a href="javascript:eliminar_linea(<?php echo $codfacturatmp?>,<?php echo $numlinea?>)"><img src="../img/eliminar.png" border="0" ></a></td>
						<?php } ?>						
					</tr>
				<? } 
				// CALCULO DE VALORES TOTALES
				$mondesc=($baseimp*(number_format($descuentototal,2,",",".")/100));
				$basedesc=$baseimp - $mondesc;
				$subtot=$baseimp-$mondesc;
				$subtot=$subtot-$ajuste;
				$baseiva=$subtot*(number_format($caliva,2,",",".")/100);
				$preciotot=$subtot+$baseiva; 
				echo "<script>foconuevo_item('$producton','$i')</script>";
				?>
			</table>
		</div>
		<div id="ztotales" align="center">
			<table style="font-size:0.8em" width="100%" border=0 align="center" cellpadding=3 cellspacing=0 class="fuente8">
			    <tr>
				    <td class="busqueda">&nbsp;</td>
			        <td width="35%" rowspan="6" class="busqueda">
						<?php if ($llamada=="verfactura") { ?>
							<textarea readonly onKeyUp="observaciondev();" name="observ" cols="40" rows="5" id="observ" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $observacion?></textarea>
						<?php } else { ?>
						  <textarea onkeypress="return isNumber(event);" onKeyUp="observaciondev();" name="observ" cols="40" rows="5" id="observ" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $observacion?></textarea>
						<?php } ?>						
					</td>		
				    <td class="busqueda">&nbsp;</td>
				    <td class="busqueda">&nbsp;</td>
					<td class="busqueda"><b>Sub-total</b></td>
				    <td class="busqueda">&nbsp;</td>
				    <td align="right"><? echo $simbolomo ?>
						<input class="cajaTotales" name="baseimponible" type="text" id="baseimponible" size="12" value="<?echo number_format($baseimp,2,".","");?>" align="right" readonly>
					</td>
				</tr>
			    <tr>
					<td width="1%" class="busqueda">&nbsp;</td>
					<td width="16%" class="busqueda">&nbsp;</td>
					<td width="16%" class="busqueda">&nbsp;</td>
					<td width="12%" class="busqueda"><b>Descuento %</b></td>
					<td width="5%" class="busqueda">
						<input <?php if ($llamada=="verfactura") { echo "readonly"; }?> onKeyUp="actualizatotal(<? echo $caliva ?>);" name="descuentot" type="text" id="descuentot" size="2" value="<? echo $descuentototal?>" maxlength="2" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
					</td>
					<td width="15%" align="right"><? echo $simbolomo ?>
						<input class="cajaTotales" name="mondesc" type="text" id="mondesc" size="12" align="right" value="<? echo number_format($mondesc,2,".","");?>" readonly> 
					</td>																					 
				</tr>
				
				<tr>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda"><b>Ajuste</b></td>
					<td class="busqueda">&nbsp;</td>
					<td align="right">
						<div align="right"><? echo $simbolomo ?>
							<input onKeyUp="actualizatotal(<? echo $caliva ?>);" class="cajaTotales" name="ajuste" type="text" id="ajuste" size="12" align="right" value="<? echo number_format($ajuste,2,".","");?>" <?php if ($llamada=="verfactura") { echo "readonly"; }?> > 
						</div>
					</td>
				</tr>				
				
				
				<tr>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda"><b>Sub-total</b></td>
					<td class="busqueda">&nbsp;</td>
					<td align="right">
						<div align="right"><? echo $simbolomo ?>
							<input class="cajaTotales" name="subtot" type="text" id="subtot" size="12" align="right" value="<? echo number_format($subtot,2,".","");?>" readonly> 
						</div>
					</td>
				</tr>
				<tr>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda"><b>IVA</b></td>
					<td class="busqueda"></td>
					<td align="right">
						<div align="right"><? echo $simbolomo ?>
							<input class="cajaTotales" name="baseimpuestos" type="text" id="baseimpuestos" size="12" align="right" value="<? echo number_format($baseiva,2,".","");?>" readonly> 
						</div>
					</td>
				</tr>
				<tr>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda"><b>Precio Total</b></td>
					<td align="right">	</td>
                    <td align="right">
						<div align="right"><? echo $simbolomo ?>
							<input class="cajaTotales" name="preciototal" type="text" id="preciototal" size="12" align="right" value="<? echo number_format($preciotot,2,".","");?>" readonly> 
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
