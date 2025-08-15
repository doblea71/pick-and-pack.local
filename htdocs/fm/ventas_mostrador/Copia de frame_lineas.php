<?php 

	//    		FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//		ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//		===================================================================================================
	
	include ("../conectar.php");

	$producton=$_POST["producton"];
	$descuentot=$_POST["descuentotfactura"];		
	$codfacturatmp=$_POST["codfacturatmp"];
	$lecturacampo=$_POST["lecturacampo"];
			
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

			$sel_insert = " INSERT INTO factulineatmp ";
			$sel_insert.= " (codfactura,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ('$codfacturatmp','','$codarticulo','$codfamilia','$cantidad','$precio','$importe','$descuento')";
			$rs_insert=mysql_query($sel_insert);	
		}
	} else {
		//    	EN CASO DE ELIMINACION DE UN ITEM DE LA FACTURA
		$codfacturatmp=$_GET["codfacturatmp"];	
		$descuentot=$_GET["descuentot"];		
	}
	
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
			function eliminar_linea(codfacturatmp,numlinea)	{
				if (confirm(" Desea eliminar este item de la factura ? ")) {
					descuentot=parent.document.getElementById("descuentotfactura").value;			
					document.getElementById("frame_datos").src="eliminar_linea.php?codfacturatmp="+codfacturatmp+"&numlinea=" + numlinea+"&descuentot=" + descuentot;
				}
			}
			
			function foconuevo_item(lecturacampo,lineas, simbolomoneda, baseimp, descuentot, mondesc, subtot, baseiva, preciotot ) {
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
				parent.document.getElementById("subtot").value=subtot;		
				parent.document.getElementById("busqcaprod").value="";		
				parent.document.getElementById("pcompra").value="";		
				if (lecturacampo==0) {	
					parent.document.getElementById("codbarras").focus();
				}
				if (lecturacampo==1) {	
					parent.document.getElementById("busqcaprod").focus();
				}
				if (lecturacampo==2) {	
					parent.document.getElementById("cpedido").focus();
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
				
				$where=" ORDER BY factulineatmp.numlinea DESC";
				$sel_lineas =" SELECT factulineatmp.*,articulos.* FROM factulineatmp ";
				$sel_lineas.=" LEFT join articulos ON factulineatmp.codigo=articulos.codarticulo ";
				$sel_lineas.=" WHERE factulineatmp.codfactura='$codfacturatmp' ".$where;
				
				$baseimp=0;
				$rs_lineas=mysql_query($sel_lineas);
				$lineas=mysql_num_rows($rs_lineas);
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
					
					$preciosiniva=($importe*1)/(1+($ivaimp/100));					
					$preciounitario=$preciosiniva/$cantidad;					
					
					$baseimp=$preciosiniva+$baseimp;

					if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; } ?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td width="3%" align="center" ><? echo $lineas?></td>
						<td width="11%"><? echo $referencia?></td>
						<td width="34%"><? echo $descripcion?></td>
						<td width="4%" class="aCentro"><? echo $cantidad?></td>
						<td width="9%" class="aCentro"><? echo number_format($preciounitario,0,",",".");?></td>
						<td width="5%" class="aCentro"><? echo $descuento?></td>
						<td width="7%" class="aCentro"><? echo number_format($preciosiniva,0,",",".");?></td>
						<td width="9%" class="aCentro"><? echo number_format($importe,0,",",".");?></td>
						<td width="3%" align="center" ><a href="javascript:eliminar_linea(<?php echo $codfacturatmp?>,<?php echo $numlinea?>)">
							<img src="../img/eliminar.png" border="0" ></a>
						</td>
					</tr>
					<? 
					$lineas=$lineas-1;
				} 
				$mondesc = ($baseimp*(number_format($descuentot,0,",",".")/100));
				$basedesc = $baseimp - $mondesc;
				$subtot = $baseimp-$mondesc;
				$baseiva = $subtot*(number_format($ivaimp,0,",",".")/100);
				$preciotot = $subtot+$baseiva; 
		
				$baseimp=number_format($baseimp,0,",",".");				
				$mondesc=number_format($mondesc,0,",",".");				
				$subtot=number_format($subtot,0,",",".");				
				$baseiva=number_format($baseiva,0,",",".");			

				// ESTO FORMATEA EL TOTAL SIN DECIMALES Y SIN PUNTO DE MILES 
				// PARA QUE EL CALCULO DEL VUELTO NO TENGA PROBLEMAS	
				$preciotot=number_format($preciotot,0,"","");				
				
				echo "<script>foconuevo_item('$lecturacampo','$i','$simbolomoneda','$baseimp','$descuentot','$mondesc','$subtot','$baseiva','$preciotot')</script>";
				?>
			</table>
		</div>
		<iframe id="frame_datos" name="frame_datos" width="100%" height="100" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>

	</body>	
</html>	
