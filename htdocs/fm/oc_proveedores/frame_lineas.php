<?php 

	//    		FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//		ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//		===================================================================================================
	
	include ("../conectar.php");

	$producton=$_POST["producton"];
	$observacion=$_POST["observacion"];	
	$codguiatmp=$_POST["codguiatmp"];	
	$llamada=$_POST["llamada"];		
	$simbolomo=$_POST["simbolomo4"];
	$ivafinal=$_POST["ivafinal"];
	
	if (isset($producton)) {
		if ( $producton=="nuevoitem" || $producton=="nuevaoc" ) {
		
			$referencia=$_POST["referencia"];	
			
			if ( $referencia=='xx' ) {
				//  SE AGREGA ARTICULO
				//=========================
				$descripcion=$_POST["descripcion"];
			
				$query_operacion = " INSERT INTO articulos ";
				$query_operacion.= " ( codarticulo, referencia,	descripcion_corta, observaciones,  ";
				$query_operacion.= " descripcion, precio_catalogo, precio_cataiva ) ";
				$query_operacion.= " VALUES ";
				$query_operacion.= " ('', 'xx', '$descripcion', '$descripcion', ";
				$query_operacion.= " '$descripcion', 0, 0 )";
				$rs_operacion=mysql_query($query_operacion);
				$codarticulo=mysql_insert_id();			
				
				$referencia='xx'.$codarticulo;
				
				$query =" UPDATE articulos SET ";
				$query.=" referencia='$referencia' ";
				$query.=" WHERE codarticulo=$codarticulo";
				$rs_query=mysql_query($query);
			}
			
			$cantidad=$_POST["cantidad"];
			$precio=$_POST["precio"];
			$precio=number_format($precio,2,".","");			
			$importe=$_POST["importe"];
			$sel_articulos="SELECT * FROM articulos WHERE referencia='$referencia'";
			$rs_articulos=mysql_query($sel_articulos);		
				
			if ( 0 < mysql_num_rows($rs_articulos)) {			
				$codfamilia=mysql_result($rs_articulos,0,"codfamilia");
				$codarticulo=mysql_result($rs_articulos,0,"codarticulo");
				$sel_insert="INSERT INTO oc_albalineaptmp (codoc,numlinea,codigo,codfamilia,cantidad,precio,importe) VALUES ('$codguiatmp','','$codarticulo','$codfamilia','$cantidad','$precio','$importe')";
				$rs_insert=mysql_query($sel_insert);	
			}
			
		}
	} else {
		//    	EN CASO DE ELIMINACION DE UN ITEM DE LA FACTURA
		$codguiatmp=$_GET["codguiatmp"];
		$observacion=$_GET["observ"];		
		$producton="eliminaitem";
	}
?>
<html>
	<head>
		<link href="../estilos/estilosguiasclientes.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<script language="javascript">
			function eliminar_linea(codguiatmp,numlinea)	{
				if (confirm(" Desea eliminar este item de la Orden de Compra ? ...")) {
					var observ=document.getElementById("observ").value;	
					document.getElementById("frame_datos").src="eliminar_linea.php?codguiatmp="+codguiatmp + "&numlinea="+numlinea + "&observ="+observ;
				}
			}
			function foconuevo_item(ingreso,numeroitems) {
				parent.document.getElementById("producton").value="nuevo";			
				parent.document.getElementById("precio").value="";
				parent.document.getElementById("importe").value="";
				parent.document.getElementById("cantidad").value="";
				parent.document.getElementById("descripcion").value="";
				parent.document.getElementById("referencia").value="";
				parent.document.getElementById("numeroitems").value=numeroitems;
				if (ingreso=="nuevaoc") { parent.document.getElementById("arut").focus(); }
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
					<td width="5%">ITEM</td>
					<td width="11%">CODIGO</td>
					<td width="43%">DESCRIPCION</td>
					<td width="4%">CANT</td>
					<td width="11%">PRECIO</td>
					<td width="11%">IMPORTE</td>
					<td width="11%">TOTAL</td>							
					<td width="5%">&nbsp;</td>
				</tr>
			</table>
			<table class="fuente8" width="100%" cellspacing=1 cellpadding=3 border=1 ID="Table1">
				<?php 
				
				$where=" ORDER BY oc_albalineaptmp.numlinea ASC";
				$sel_lineas =" SELECT oc_albalineaptmp.*, articulos.* FROM oc_albalineaptmp ";
				$sel_lineas.=" LEFT join articulos ON oc_albalineaptmp.codigo=articulos.codarticulo ";
				$sel_lineas.=" WHERE oc_albalineaptmp.codoc='$codguiatmp' ".$where;
					
				$rs_lineas=mysql_query($sel_lineas); $i=0;
				for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) {
					$numlinea=mysql_result($rs_lineas,$i,"numlinea");
					$codarticulo=mysql_result($rs_lineas,$i,"codarticulo");
					$referencia=mysql_result($rs_lineas,$i,"referencia");
					$descripcion=mysql_result($rs_lineas,$i,"descripcion");
					$cantidad=mysql_result($rs_lineas,$i,"cantidad");
					$precio=mysql_result($rs_lineas,$i,"precio");
					$importe=mysql_result($rs_lineas,$i,"importe");
					
		
					// solicitado por Arturo
					$itemimpuesto=$importe + $importe*(number_format($ivafinal,2,",",".")/100);					
					//
					$baseimp=$importe+$baseimp;
					
					if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td align="center" width="5%"><? echo $i+1?></td>
						<td width="11%"><? echo $referencia?></td>
						<td width="43%"><? echo $descripcion?></td>
						<td width="4%" class="aCentro"><? echo $cantidad?></td> 
						<td width="11%" class="aCentro"><? echo number_format($precio,2,",",".");?></td>
						<td width="11%" class="aCentro"><? echo number_format($importe,2,",",".");?></td>
						<td width="11%" class="aCentro"><? echo number_format($itemimpuesto,2,",",".");?></td>
						
						<?php if ($llamada=="veroc") { ?>
							<td width="5%" align="center" ><a><img src="../img/eliminar.png" border="0"  ></a></td>
						<?php } else { ?>
							<td width="5%" align="center" ><a href="javascript:eliminar_linea(<?php echo $codguiatmp?>,<?php echo $numlinea?>)"><img src="../img/eliminar.png" border="0" ></a></td>
						<?php } ?>						
						
						
					</tr>
				<? } 
				// CALCULO DE VALORES TOTALES
				$subtot=$baseimp;
				$baseiva=$subtot*(number_format($ivafinal,2,",",".")/100);
				$preciotot=$subtot+$baseiva; 
				echo "<script>foconuevo_item('$producton','$i')</script>";
				?>
			</table>
		</div>
		<div id="ztotales" align="center">
			<table style="font-size:0.8em" width="100%" border=0 align="center" cellpadding=3 cellspacing=0 class="fuente8">
			    <tr>
					<td width="1%" class="busqueda">&nbsp;</td>
					<td width="35%" rowspan="3" class="busqueda">
						<?php if ($llamada=="veroc") { ?>
							<textarea readonly onKeyUp="observaciondev();" name="observ" cols="40" rows="3" id="observ" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $observacion?></textarea>
						<?php } else { ?>
						  <textarea onkeypress="return isNumber(event);" onKeyUp="observaciondev();" name="observ" cols="40" rows="3" id="observ" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $observacion?></textarea>
						<?php } ?>					
					</td>
					<td width="16%" class="busqueda">&nbsp;</td>
					<td width="16%" class="busqueda">&nbsp;</td>
					<td width="12%" class="busqueda"><b>Sub-total</b></td>
					<td width="5%" class="busqueda">&nbsp;</td>
					<td width="15%" align="right">
						<div align="right"><? echo $simbolomo ?>
							<input class="cajaTotales" name="subtot" type="text" id="subtot" size="12" align="right" value="<? echo number_format($subtot,2,",",".");?>" readonly> 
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
						<div align="right"><? echo $simbolomo ?>
							<input class="cajaTotales" name="baseimpuestos" type="text" id="baseimpuestos" size="12" align="right" value="<? echo number_format($baseiva,2,",",".");?>" readonly> 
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
						<div align="right"><? echo $simbolomo ?>
							<input class="cajaTotales" name="preciototal" type="text" id="preciototal" size="12" align="right" value="<? echo number_format($preciotot,2,",",".");?>" readonly> 
						</div>
					</td>
				</tr>
			</table>
		</div>
		<iframe id="frame_datos" name="frame_datos" width="100%" height="340" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>	
</html>	
