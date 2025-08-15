<?php 

	//===================================================================================================
	//		    		FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//			ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//===================================================================================================
	
	header('Content-type: text/html; charset=utf-8');
	include ("../conectar.php");

	$producton=$_POST["producton"];
	$descuentot=$_POST["descuentotfactura"];		
	$codfacturatmp=$_POST["codfacturatmp"];
	$lecturacampo=$_POST["lecturacampo"];
	$bodega=$_POST["bodegal"];	
	$glosa=$_POST["descripcion"];	
			
	if (isset($producton)) {
		if ( $producton=="nuevo" ) {			$codbarras=$_POST["codbarras"];				$cantidad=$_POST["cantidad"];			$precio=$_POST["precio"];			$pre_neto=$_POST["pre_neto"];						//==========================================================			//    PARA RICHARD PETERSEN SE ELIMINAN DECIMALES EN PRECIO NETO			//==========================================================			//$pre_neto=number_format($pre_neto,2,",","");			//==========================================================		
			$descuento=$_POST["descuento"];			$importe=$_POST["importe"];			$importe_neto=$_POST["importe_neto"];
			//==========================================================			//    SE ELIMINAN LOS DECIMALES DE LA MULTIPLICACION DE:			//    precio neto con decimales * cantidad sin decimales			//    parametros, cantidad decimales, separador de decimales, separador de miles 			//==========================================================			//$importe_neto=number_format($importe_neto,2,",","");			//==========================================================			//==========================================================			
			$sel_articulos="SELECT * FROM articulos WHERE codigobarras='$codbarras' AND borrado=0";
			$rs_articulos=mysql_query($sel_articulos);		
			$codfamilia=mysql_result($rs_articulos,0,"codfamilia");
			$codarticulo=mysql_result($rs_articulos,0,"codarticulo");
			
			//==========================================================
			//    BUSCA IMPUESTO
			//==========================================================
			$impuesto=mysql_result($rs_articulos,0,"impuesto");
			if ( $impuesto>0 ) {
				$sel_articulos="SELECT * FROM articulos_imptos WHERE cod_sii=$impuesto ";
				$rs_articulos=mysql_query($sel_articulos);		
				$porcentaje=mysql_result($rs_articulos,0,"porcentaje");
				$retencion=mysql_result($rs_articulos,0,"retencion");
			} else {
				$porcentaje=0;
				$retencion=0;
			}			

			$sel_insert = " INSERT INTO factulineatmp ";
			$sel_insert.= " (codfactura,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto,bodega,pre_iva,importe_iva,glosa,cod_impto,por_impto,ret_impto) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ('$codfacturatmp','','$codarticulo','$codfamilia','$cantidad','$pre_neto','$importe_neto','$descuento','$bodega',$precio,$importe,'$glosa',$impuesto,$porcentaje,$retencion)";
			$rs_insert=mysql_query($sel_insert);	
		}
	} else {
		//  EN CASO DE ELIMINACION DE UN ITEM DE LA FACTURA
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
			
			function foconuevo_item(tot_impto,lecturacampo,lineas, simbolomoneda, baseimp, descuentot, mondesc, subtot, baseiva, preciotot ) {
				
				parent.document.getElementById("precio").value="";
				parent.document.getElementById("importe").value="";
				parent.document.getElementById("cantidad").value="";
				parent.document.getElementById("descuento").value="0";
				parent.document.getElementById("descripcion").value="";
				parent.document.getElementById("codbarras").value="";
				parent.document.getElementById("numitems").value=lineas;
				// SUB-TOTAL	
				parent.document.getElementById("baseimponible").value=baseimp;				
				// IVA	
				parent.document.getElementById("baseimpuestos").value=baseiva;				
				// TOTAL	
				parent.document.getElementById("preciototal").value=preciotot;				
				// % DCTO	
				parent.document.getElementById("descuentot").value=descuentot;				
				// % MONTO DCTO	
				parent.document.getElementById("mondesc").value=mondesc;		
				// NETO
				parent.document.getElementById("subtot").value=subtot;		
				// IMPTOS
				parent.document.getElementById("totimpadic").value=tot_impto;		
				parent.document.getElementById("busqcaprod").value="";		
				parent.document.getElementById("pcompra").value="";		
				parent.document.getElementById("pre_neto").value="";
				
				if (lecturacampo==0) {	
					parent.document.getElementById("codbarras").focus();
				}
				if (lecturacampo==1) {	
					parent.document.getElementById("busqcaprod").focus();
				}
				if (lecturacampo==2) {	
					parent.document.getElementById("descripcion").focus();
				}
				if (lecturacampo==3) {	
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

			function render_ped( codfacturatmp, numlinea, cantidad ) {
				descuentot=parent.document.getElementById("descuentotfactura").value;			
				document.getElementById("frame_datos").src="cambia_cantidad.php?codpedidotmp="+codfacturatmp+"&numlinea=" + numlinea+"&cantidad=" + cantidad+"&descuentot=" + descuentot;
			}		
			
		</script>
	</head>
	<body>
		<div id="xdetalle" align="center">
			<table class="fuente8" width="100%" cellspacing=1 cellpadding=3 border=1 ID="Table1">
				<?php 
				
//				$where=" ORDER BY factulineatmp.numlinea DESC";				$where=" ORDER BY articulos.referencia ASC";
				$sel_lineas =" SELECT factulineatmp.*,articulos.* FROM factulineatmp ";
				$sel_lineas.=" LEFT join articulos ON factulineatmp.codigo=articulos.codarticulo ";
				$sel_lineas.=" WHERE factulineatmp.codfactura='$codfacturatmp' ".$where;
				
				$baseimp=0; $tot_neto=0; $tot_impto=0;
				$rs_lineas=mysql_query($sel_lineas);
				$lineas=mysql_num_rows($rs_lineas); $totpreciosconiva=0; $totsubtotal=0;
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
					$pre_iva=mysql_result($rs_lineas,$i,"pre_iva");		

					//=============================================================
					// OBTIENE PRECIO CON IVA, QUE CONTIENE EL IMPUESTO ADICIONAL
					// SI CORRESPONDE Y EL DESCUENTO AL PRODUCTO SI LO TIENE
					//=============================================================
					$importe_iva=mysql_result($rs_lineas,$i,"importe_iva");	

					//=============================================================
					//	OBTIENE LOS IMPUESTOS DEL ARTICULO SI ES QUE TIENE 
					//=============================================================
					$cod_impto=mysql_result($rs_lineas,$i,"cod_impto");	
					$por_impto=mysql_result($rs_lineas,$i,"por_impto");	
					$ret_impto=mysql_result($rs_lineas,$i,"ret_impto");	
					
					//=============================================================
					//	ACUMULA TOTAL NETO CON DECIMALES
					//=============================================================
					$tot_neto = $tot_neto + ( $cantidad * $precio );				
					
					//=============================================================
					//	ACUMULA TOTAL CON IVA SIN DECIMALES
					//=============================================================
					$totsubtotal = $totsubtotal	+ $importe_iva;
					
					//=============================================================
					//	ACUMULA IMPUESTO CON DECIMALES
					//=============================================================
					if ( $cod_impto>0 ) {
						$tot_impto = $tot_impto + ( ( $cantidad * $precio * $por_impto ) / 100 );
					}				

					
					if ( $referencia=='glosa' or $referencia=='GLOSA' ) {
						$descripcion=mysql_result($rs_lineas,$i,"glosa");
					}				
					
					$valstring = strval($cantidad);
					$pos = strpos( $valstring, '.' ); 
					$decimales = substr( $valstring, $pos, 3 );
					if ( $decimales>0 ) { $cantidad=number_format($cantidad,3,".",",");
					} else { $cantidad=number_format($cantidad,0,",","."); }

					if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; } ?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td width="3%" align="center" ><? echo $lineas?></td>
						<td width="11%"><? echo $referencia?></td>
						<td width="34%"><? echo $descripcion?></td>
						<td width="4%" class="aCentro">
							<input OnKeyup="if ( this.value<=0 ) { this.value=1; }" onChange="render_ped( <?php echo $codfacturatmp?>, <?php echo $numlinea?>, this.value );" value="<? echo $cantidad?>" class="cajaMinima" name="cant_det" type="text" id="cant_det" size="6" maxlength="6" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF'; render_ped( <?php echo $codfacturatmp?>, <?php echo $numlinea?>, this.value ); " >
						</td>
						<td width="9%" class="aCentro"><? echo number_format($precio,2,",",".");?></td>
						<td width="5%" class="aCentro"><? echo $descuento?></td>
						<td width="7%" class="aCentro"><? echo number_format($pre_iva,0,",",".");?></td>
						<td width="9%" class="aCentro"><? echo number_format($importe_iva,0,",",".");?></td>
						<td width="3%" align="center" ><a href="javascript:eliminar_linea(<?php echo $codfacturatmp?>,<?php echo $numlinea?>)">
							<img src="../img/eliminar.png" border="0" ></a>
						</td>
					</tr>
					<? 
					$lineas=$lineas-1;
				} 
				
				//==============================================================
				// CALCULAMOS % DESCUENTO RESPECTO AL TOTAL C/IVA (totsubtotal)
				//==============================================================
				$mondesc = $descuentot;
				if ( $totsubtotal>0 ) {
					$porc_desc = ( $mondesc * 100 ) / $totsubtotal;
				} else {	
					$porc_desc = 0;
				}

				//===================================================================
				//  CALCULAMOS TOTAL IMPUESTOS CON DESCUENTO
				//===================================================================
				$tot_impto = $tot_impto - (( $tot_impto * $porc_desc ) /100 );
				$tot_impto = number_format( $tot_impto, 0, "", "" );

				//===================================================================
				//  RESTAMOS EL DESCUENTO Y LOS IMPUESTOS AL PRECIO TOTAL CON IVA
				//===================================================================
				$preciotot = $totsubtotal - $descuentot - $tot_impto;
				
				//===================================================================
				//  CALCULAMOS PRECIO TOTAL NETO A PARTIR DEL TOTAL CON IVA
				//===================================================================
				$baseneto = ( $preciotot * 100 ) / 119;

				//===================================================================
				//  CALCULAMOS EL IVA A PARTIR DEL NETO
				//===================================================================
				$totiva = ( $baseneto * $ivaimp ) / 100;				
				
				//===================================================================
				//  SUMAMOS LOS IMPUESTOS AL PRECIO TOTAL CON IVA
				//===================================================================
				$preciotot = $preciotot + $tot_impto;
				
				//===================================================================
				//  FORMATEA SIN DECIMALES PARA PRESENTACION; LOS CALCULOS SE HACEN
				//  CON TODOS LOS DECIMALES
				//===================================================================
				$baseneto = number_format( $baseneto, 0, "", "" );
				$totiva = number_format( $totiva, 0, "", "" );
				$preciotot = number_format( $preciotot, 0, "", "" );
				$tot_impto = number_format( $tot_impto, 0, "", "" );
				
				echo "<script>foconuevo_item('$tot_impto','$lecturacampo','$i','$simbolomoneda','$totsubtotal','$porc_desc','$mondesc','$baseneto','$totiva','$preciotot')</script>";
				?>
			</table>
		</div>
		<iframe id="frame_datos" name="frame_datos" width="100%" height="100" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>

	</body>	
</html>	
