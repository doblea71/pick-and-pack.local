<?php 

	include ("../conectar.php");
	include ("../funciones/fechas.php"); 	

	$producton=$_POST["producton"];
	$observacion=$_POST["observacion"];		
	$codfacturatmp=$_POST["codfacturatmp"];	
	$llamada=$_POST["llamada"];	
	$tiponcred=$_POST["tiponcred"];		
	
	if (isset($producton)) {
		if ( $producton=="nuevoitem" || $producton=="nuevanota" ) {
			$codart=$_POST["cboitem"];	
			$estproducto=$_POST["cboestadop"];
			$cantidad=$_POST["cantidad"];
			$precio=$_POST["precio"];
			$descuento=$_POST["descuento"];
			$precioitem=$_POST["precioitem"];
			$descuentoitem=$_POST["descuentoitem"];
			$importe=$_POST["importe"];
			$codfacturatmp=$_POST["codfacturatmp"];
			$nfactura=$_POST["nfactura"];
			$ffactura=explota($_POST["ffactura"]);
			$diasfactura=$_POST["diasfactura"];
			
			// CALCULA LA DIFERENCIA DE PRECIO Y DESCUENTO SI ES POR UNA DIFERENCIA DE PRECIO
			if ( $tiponcred==2 ) {
				if ($precio<$precioitem) {
					$precio=$precioitem-$precio;

					// CALCULAMOS EL NUEVO IMPORTE					
					$descuentocalculo=$descuento;				
					$descuentocalculo=$descuentocalculo/100;
					$total=$precio*$cantidad;
					$valordescuento=$total*$descuentocalculo;
					$importe=$total-$valordescuento;					
				}
				if ($descuento>$descuentoitem) {
					// CALCULAMOS EL NUEVO IMPORTE				
					$descuento=$descuento-$descuentoitem;
					$descuentocalculo=$descuento/100;
					$precio=$precioitem*$descuentocalculo;
					$importe=$precio*$cantidad;
				}

			}
			
			if ( $nfactura > 0 ) {			
				
				// VALIDA LA CANTIDAD DE ITEMS QUE NO SEA MAYOR QUE LOS DE LA FACTURA
				$consulta =" SELECT codfactura ";
				$consulta.=" FROM facturas";
				$consulta.=" where numfacturaimpresa='$nfactura' and borrado=0 ";
				$rs_tabla = mysql_query($consulta);
				$codfactura=mysql_result($rs_tabla,0,"codfactura");				
				
				$consulta =" SELECT Sum(cantidad) as suma ";
				$consulta.=" FROM factulinea";
				$consulta.=" where codfactura='$codfactura' and codigo='$codart'";
				$consulta.=" GROUP BY codigo";
				$rs_tabla = mysql_query($consulta);
				$sumafactura=mysql_result($rs_tabla,0,"suma");

				$consulta2 =" SELECT Sum(cantidad) as suma ";
				$consulta2.=" FROM nc_factulineatmp";
				$consulta2.=" where codfactura='$codfacturatmp' and codigo='$codart'";
				$consulta2.=" GROUP BY codigo";
				$rs_dev = mysql_query($consulta2);
				$sumadev=0;			

				if ( 0 < mysql_num_rows($rs_dev) ) {
					$sumadev=mysql_result($rs_dev,0,"suma");
				}
				$sumadev=$sumadev+$cantidad;			
				
				if ( $sumafactura < $sumadev ) {
					?><script>
						alert ("\nExcede la cantidad de ese item indicado en la factura...");
					</script><?					
				} else {	
					$sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codart'";
					$rs_articulos=mysql_query($sel_articulos);		
						
					if ( 0 < mysql_num_rows($rs_articulos)) {			
						if ($diasfactura<90) {
							$codfamilia=mysql_result($rs_articulos,0,"codfamilia");
							$codarticulo=mysql_result($rs_articulos,0,"codarticulo");
							$sel_insert="INSERT INTO nc_factulineatmp (fechaitem, estadoproducto,factura,codfactura,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto) VALUES ('$ffactura','$estproducto','$nfactura','$codfacturatmp','','$codarticulo','$codfamilia','$cantidad','$precio','$importe','$descuento')";
							$rs_insert=mysql_query($sel_insert);	
						} else {
							?><script>
								alert ("\nExcede los 90 dias de plazo para notas de credito ...");
							</script><?						
						}
					}
				}
			}	
		}
	} else {
		//    	EN CASO DE ELIMINACION DE UN ITEM DE LA FACTURA
		$codfacturatmp=$_GET["codfacturatmp"];	
		$producton="eliminaitem";		
		$observacion=$_GET["observ"];
	}
?>
<html>
	<head>
		<link href="../estilos/estilosnotac.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<script language="javascript">

			function eliminar_linea(codfacturatmp,numlinea)	{
				if (confirm(" Desea eliminar este item de la Nota de Credito ? ")) {
					var observ=document.getElementById("observ").value;	
					document.getElementById("frame_datos").src="eliminar_linea.php?codfacturatmp="+codfacturatmp + "&numlinea="+numlinea + "&observ="+observ;
				}
			}

			function foconuevo_item(ingreso,numeroitems) {
				parent.document.getElementById("precio").value="";
				parent.document.getElementById("importe").value="";
				parent.document.getElementById("cantidad").value="";
				parent.document.getElementById("descuento").value="";
				parent.document.getElementById("cboestadop").options[0].selected = true;	
				parent.document.getElementById("cboitem").options[0].selected = true;	
				parent.document.getElementById("numeroitems").value=numeroitems;				

				// Se habilitan los campos segun tipo de NC en editar nota de credito
				if (parent.document.getElementById("tiponcred").value==2) { // DIFERENCIA DE PRECIO
					parent.document.getElementById("cboestadop").options[1].selected = true;
					parent.document.getElementById("cboestadop").disabled=true;
					parent.document.getElementById("cantidad").readOnly=true;
				}
				if (parent.document.getElementById("tiponcred").value==1) { // DEVOLUCION
					parent.document.getElementById("descuento").readOnly=true;
					parent.document.getElementById("precio").readOnly=true;
				}
				if (parent.document.getElementById("tiponcred").value==4) { // ERROR EN GLOSA
					parent.document.getElementById("cboestadop").options[1].selected = true;
					parent.document.getElementById("cboestadop").disabled=true;
					parent.document.getElementById("cantidad").readOnly=true;
					parent.document.getElementById("descuento").readOnly=true;
					parent.document.getElementById("precio").readOnly=true;
					parent.document.getElementById("cboitem").disabled=true;
				}				
				if (parent.document.getElementById("tiponcred").value==3) { // ERROR EN DESPACHO
					parent.document.getElementById("cboestadop").options[1].selected = true;
					parent.document.getElementById("cboestadop").disabled=true;
					parent.document.getElementById("descuento").readOnly=true;
					parent.document.getElementById("precio").readOnly=true;
				}				
				if (parent.document.getElementById("tiponcred").value==5) { // STOCK AGOTADO
					parent.document.getElementById("cboestadop").options[1].selected = true;
					parent.document.getElementById("cboestadop").disabled=true;
					parent.document.getElementById("descuento").readOnly=true;
					parent.document.getElementById("precio").readOnly=true;
				}					
				
				// Se pone el foco segun tipo de NC
				if (ingreso=="nuevanota") { parent.document.getElementById("arut").focus(); }
				if (ingreso=="nuevoitem") { parent.document.getElementById("cboitem").focus(); }
				if (ingreso=="modificacion" || ingreso=="eliminaitem") { parent.document.getElementById("nfactura").focus(); }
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
					<td width="3%">I</td>
					<td width="6%">FACTURA</td>
					<td width="10%">FECHA</td>
					<td width="8%">CODIGO</td>					
					<td width="31%">DESCRIPCION</td>
					<td width="5%">ESTADO</td>
					<td width="4%">CANT</td>
					<td width="9%">PRECIO</td>
					<td width="5%">DCTO %</td>
					<td width="8%">IMPORTE</td>
					<td width="8%">TOTAL</td>							
					<td width="3%">&nbsp;</td>
				</tr>
			</table>
			<table class="fuente8" width="100%" cellspacing=1 cellpadding=3 border=1 ID="Table1">

				<?php 
				$sel_lineas = " SELECT fechaitem, numlinea, codarticulo, articulos.referencia as referencia, factura, nc_factulineatmp.codfamilia, cantidad, precio, importe, dcto, estadoproducto, articulos.descripcion as descripcion, familias.nombre as nombrefamilia"; 
				$sel_lineas.= " FROM nc_factulineatmp"; 
				$sel_lineas.= " LEFT JOIN articulos ON nc_factulineatmp.codigo=articulos.codarticulo AND nc_factulineatmp.codfamilia=articulos.codfamilia";
				$sel_lineas.= " LEFT JOIN familias ON nc_factulineatmp.codfamilia=familias.codfamilia";
				$sel_lineas.= " WHERE nc_factulineatmp.codfactura='$codfacturatmp' ORDER BY nc_factulineatmp.numlinea ASC";
				
				$rs_lineas=mysql_query($sel_lineas);
				for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) {
					$numlinea=mysql_result($rs_lineas,$i,"numlinea");
					$factura=mysql_result($rs_lineas,$i,"factura");
					$codfamilia=mysql_result($rs_lineas,$i,"codfamilia");
					$estadopro=mysql_result($rs_lineas,$i,"estadoproducto");
					$nombrefamilia=mysql_result($rs_lineas,$i,"nombrefamilia");
					$codarticulo=mysql_result($rs_lineas,$i,"codarticulo");
					$referencia=mysql_result($rs_lineas,$i,"referencia");
					$descripcion=mysql_result($rs_lineas,$i,"descripcion");
					$fechaitem=mysql_result($rs_lineas,$i,"fechaitem");
					$cantidad=mysql_result($rs_lineas,$i,"cantidad");
					$precio=mysql_result($rs_lineas,$i,"precio");
					$importe=mysql_result($rs_lineas,$i,"importe");
										
					// solicitado por Arturo
					$itemimpuesto=$importe + ( $importe * (number_format($ivaimp,0,",",".")/100) );					
						
					$estadop="";
					if ($estadopro==1) { $estadop="Bueno"; }
					if ($estadopro==2) { $estadop="Malo"; }
					
					$baseimp=$importe+$baseimp;
					$descuento=mysql_result($rs_lineas,$i,"dcto");
					
					if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td align="center" width="3%"><? echo $i+1?></td>
						<td width="6%" align="center" ><? echo $factura?></td>
						<td width="10%" align="center" ><? echo implota($fechaitem)?></td>
						<td width="8%"><? echo $referencia?></td>		
						<td width="31%"><? echo $descripcion?></td>						
						<td width="5%" align="center" ><? echo $estadop?></td>
						<td width="4%" class="aCentro"><? echo $cantidad?></td>
						<td width="9%" align="right"><? echo number_format($precio,0,",",".");?></td>
						<td width="5%" class="aCentro"><? echo number_format($descuento,0,",",".")?></td>
						<td width="8%" align="right"><? echo number_format($importe,0,",",".");?></td>
						<td width="8%" align="right"><? echo number_format($itemimpuesto,0,",",".");?></td>
						<?php if ($llamada=="vernota") { ?>
							<td width="3%" align="center" ><img src="../img/eliminar.png" border="0" ></td>
						<?php } else { ?>
							<td width="3%" align="center" ><a href="javascript:eliminar_linea(<?php echo $codfacturatmp?>,<?php echo $numlinea?>)"><img src="../img/eliminar.png" border="0"  ></a></td>
						<?php } ?>
					</tr>
				<? } 
				$baseiva=$baseimp*(number_format($ivaimp,0,",",".")/100);
				$preciotot=$baseimp+$baseiva; 
				echo "<script>foconuevo_item('$producton','$i')</script>";
				?>
			</table>
		</div>
		<div id="ztotales" align="center">
			<table style="font-size:0.8em" width="100%" border=0 align="center" cellpadding=3 cellspacing=0 class="fuente8">
				<tr>
					<td width="6" class="busqueda">&nbsp;</td>
					<td width="466" rowspan="3" align="left" valign="middle" class="busqueda">
						<?php if ($llamada=="vernota") { ?>
							<textarea readonly onKeyUp="observaciondev();" name="observ" cols="40" rows="2" id="observ" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $observacion?></textarea>
						<?php } else { ?>
							<textarea onkeypress="return isNumber(event);" onKeyUp="observaciondev();" name="observ" cols="40" rows="2" id="observ" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $observacion?></textarea>
						<?php } ?>
					</td>
					<td width="194" class="busqueda">&nbsp;</td>
					<td width="15" class="busqueda">&nbsp;</td>
					<td width="111" class="busqueda"><b>Sub-total</b></td>
					<td width="156" align="right">
						<div align="right"><? echo $simbolomoneda ?>
							<input class="cajaTotales" name="baseimponible" type="text" id="baseimponible" size="12" value="<?echo number_format($baseimp,0,",",".");?>" align="right" readonly> 
						</div>
					</td>																					 
				</tr>
				<tr>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda">&nbsp;</td>
					<td class="busqueda"><b>IVA</b></td>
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
					<td align="right">
						<div align="right"><? echo $simbolomoneda ?>
							<input class="cajaTotales" name="preciototal" type="text" id="preciototal" size="12" align="right" value="<? echo number_format($preciotot,0,",",".");?>" readonly> 
						</div>
					</td>
				</tr>
			</table>
		</div>
		<iframe id="frame_datos" name="frame_datos" width="100%" height="350" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>	
</html>	
