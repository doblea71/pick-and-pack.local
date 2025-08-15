<?php 
	header('Content-Type: text/html; charset=UTF-8');
	//    		FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//		ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//		===================================================================================================
	
	include ("../conectar.php");
	include ("../funciones/trae_parametros.php");		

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

			//==========================================================
			//    SE ELIMINAN LOS DECIMALES DE LA MULTIPLICACION DE:
			//    precio neto con decimales * cantidad sin decimales
			//==========================================================
//			$importe=number_format($importe,0,"","");
			//==========================================================
			//==========================================================
			
			$cant_lineas="SELECT * FROM $archivo_detalle_tmp WHERE codfactura=$coddoctmp ";
			$rs_cant_lineas=mysql_query($cant_lineas);	
			$num_articulos=mysql_num_rows($rs_cant_lineas)+1;
			$filasfacturas=param( 'filasdetallefactura', 'valor' ); 
			if ( $filasfacturas<$num_articulos ) {
				?><script>
				   alert (" No puede agregar más de <? echo $num_articulos-1 ?> líneas en la factura ...");
				</script><?		
			} else {	
			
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
			
				$sel_insert = " INSERT INTO $archivo_detalle_tmp ";
				$sel_insert.= " (codfactura,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto,bodega,glosa,cod_impto,por_impto,ret_impto) ";
				$sel_insert.= " VALUES ";
				$sel_insert.= " ('$coddoctmp','','$codarticulo','$codfamilia','$cantidad','$precio','$importe','$descuento','$bodega','$glosa',$impuesto,$porcentaje,$retencion)";
				$rs_insert=mysql_query($sel_insert);	
			}	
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
			
			function foconuevo_item(tot_impto,totexcento,lecturacampo,lineas, simbolomoneda, baseimp, descuentot, mondesc, subtot, baseiva, preciotot ) {
						
				parent.document.getElementById("precio").value="";
				parent.document.getElementById("preneto").value="";
				parent.document.getElementById("importe").value="";
				parent.document.getElementById("cantidad").value="";
				parent.document.getElementById("descuento").value="";
				parent.document.getElementById("descripcion").value="";
				parent.document.getElementById("codbarras").value="";
				parent.document.getElementById("numitems").value=lineas;
				parent.document.getElementById("baseimponible").value=subtot;				
				parent.document.getElementById("baseimpuestos").value=baseiva;				
				parent.document.getElementById("preciototal").value=preciotot;				
				parent.document.getElementById("descuentot").value=descuentot;				
				parent.document.getElementById("mondesc").value=mondesc;				
				parent.document.getElementById("descuentotdoc").value=mondesc;				
				parent.document.getElementById("subtot").value=baseimp;	
				// IMPTOS
				parent.document.getElementById("totimpadic").value=tot_impto;		
				parent.document.getElementById("busqcaprod").value="";		
				parent.document.getElementById("pcompra").value="";		
				parent.document.getElementById("excento").value=totexcento;		
				
				// ACTUALIZA CAMPO PORCENTAJE
				//parent.actualiza_porcentaje(19);		
				
				if (lecturacampo==0) {	
					parent.document.getElementById("codbarras").focus();
				}
				if (lecturacampo==1) {	
					parent.document.getElementById("busqcaprod").focus();
				}
				if (lecturacampo==2) {	
					parent.document.getElementById("descripcion").focus();
				}
			}
						
			function CambiaColor(esto,fondo,texto) {
				colorfondo=esto.style.background;
				esto.style.background=fondo;
				esto.style.color=texto;
				return colorfondo;
			}

			function CambiaColor2(esto,texto) {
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
				
				$baseimp=0; $tot_neto=0; $tot_impto=0;
				$rs_lineas=mysql_query($sel_lineas);
				$lineas=mysql_num_rows($rs_lineas); 
				$totpreciosconiva=0; $totsubtotal = 0; $totiva = 0; $totimpto_ben = 0; $totexcento = 0;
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
					$excento=mysql_result($rs_lineas,$i,"excento");		
					
					if ( $referencia=='glosa' or $referencia=='GLOSA' ) {
						$descripcion=mysql_result($rs_lineas,$i,"glosa");
					}				
					
					$cod_impto=mysql_result($rs_lineas,$i,"cod_impto");	
					$por_impto=mysql_result($rs_lineas,$i,"por_impto");	
					$ret_impto=mysql_result($rs_lineas,$i,"ret_impto");					
					
					/*
					LAS FACTURAS NO MANEJAN PRECIOS CON IVA EN ARCHICOS factulineatmp y factulinea
					*/
					
					//========================================================================
					// CALCULA EL MONTO DEL DESCUENTO DEL PRODUCTO A PARTIR DEL %
					//========================================================================
					$monto_dcto = number_format( $cantidad * $precio * ( $descuento/100 ),0,"","");
					
					//========================================================================
					// ACUMULA TOTAL EXCENTO O NETO CON DESCUENTO
					//========================================================================
					if ( $excento==1 ) {
						$totexcento = $totexcento + ( $cantidad * $precio ) - $monto_dcto;
					} else {
						$tot_neto = $tot_neto + ( $cantidad * $precio ) - $monto_dcto;
					}					
					
					//========================================================================
					// ACUMULA MONTO TOTAL DEL IMPUESTO CON DCTO AL ARTICULO PORQUE EL PRECIO
					// DEL ARTOICULO YA TIENE DCTO.
					//========================================================================
					if ( $cod_impto>0 ) {
						$tot_impto = $tot_impto + ( ( ( $cantidad * $precio ) * $por_impto ) / 100 );
					}						
					
					if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; } ?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td width="3%" align="center" ><? echo $lineas ?></td>
						<td width="11%"><? echo $referencia?></td>
						<td width="34%"><? echo $descripcion?></td>
						<td width="4%" class="aCentro"><? echo number_format($cantidad,3,",",".")?></td>
						<td width="9%" class="aCentro"><? echo number_format($precio,2,",",".");?></td>
						<td width="5%" class="aCentro"><? echo $descuento?></td>
						<td width="7%" class="aCentro"><? echo number_format($importe,0,",",".");?></td>
						<td width="9%" class="aCentro"><? echo number_format($importe,0,",",".");?></td>
						<td width="3%" align="center" ><a href="javascript:eliminar_linea(<?php echo $coddoctmp?>,<?php echo $numlinea?>)">
							<img src="../img/eliminar.png" border="0" ></a>
						</td>
					</tr>
					<? 
					$lineas=$lineas-1;
				} 
				
				//========================================================================
				//     CALCULAMOS EL PRECIO CON IVA A PARTIR DEL NETO MAS IMPTOS
				//========================================================================
				$totiva = ( $tot_neto * 119 / 100 ) + $tot_impto;
				
				//========================================================================
				//     CALCULAMOS % DE DESCUENTO GLOBAL RESPECTO TOTAL NETO
				//========================================================================
				$mondesc = $descuentot;
				if ( $tot_neto>0 ) {
					$porc_desc = ( $mondesc * 100 ) / $tot_neto;
				} else {	
					$porc_desc = 0;
				}

				//========================================================================
				//     CALCULAMOS IMPTOS MENOS DCTO GLOBAL
				//     
				//     NO MODIFICAR AFECTA AL CALCULO DEL NETO
				//     
				//========================================================================
				$tot_impto = number_format( $tot_impto - ( $tot_impto*$porc_desc/100 ), 0, "", "" );
				//========================================================================

				//========================================================================
				//  CALCULAMOS TOTAL CON IVA MENOS DCTO GLOBAL E IMPTO
				//========================================================================
				$totiva_sin = $totiva - ( $totiva*$porc_desc/100 ) - $tot_impto;	

				//========================================================================
				//  CALCULAMOS PRECIO TOTAL NETO A PARTIR DE PRECIO CONIVA
				//========================================================================
				$baseneto = $totiva_sin * 100 / 119;
				
				//========================================================================
				//  CALCULAMOS EL IVA
				//========================================================================
				$totiva = ( $baseneto * $ivaimp ) / 100;

				//========================================================================
				//  CALCULAMOS EL TOTAL SIN PRODUCTOS EXCENTOS
				//========================================================================
				$preciotot = $baseneto + $totiva + $tot_impto + $totexcento ;
				
				//========================================================================
				//  FORMATEA PARA PRESENTACION
				//========================================================================
				$porc_desc = number_format( $porc_desc, 0, "", "." );
				$totiva = number_format( $totiva, 0, "", "" );				
				$preciotot = number_format( $preciotot, 0, "", "" );				
				$baseneto = number_format( $baseneto, 0, "", "" );				
				//$mondesc = number_format( $mondesc, 0, "", "" );				
				$tot_neto = number_format( $tot_neto, 0, "", "" );				
				
				?><script>
					//alert ( " tot_neto: <? echo $tot_neto; ?> baseneto: <? echo $baseneto; ?> tot_impto: <? echo $tot_impto; ?> totiva: <? echo $totiva; ?> preciotot: <? echo $preciotot; ?>" );
				</script><?				
				

				echo "<script>foconuevo_item('$tot_impto','$totexcento','$lecturacampo','$i','$simbolomoneda','$baseneto','$porc_desc','$mondesc','$tot_neto','$totiva','$preciotot')</script>";
				
				?>
			</table>
		</div>
		<iframe id="frame_datos" name="frame_datos" width="100%" height="100" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>

	</body>	
</html>	
