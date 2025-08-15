<?php
	include ("../conectar.php");	
	include ("../funciones/fechas.php"); 
	include ("../funciones/trae_parametros.php");
	include ("../tcpdf/tcpdf_barcodes_2d.php");	
	
	$tamanoletra=param( 'letraboleta', 'valor' );
	if ( $tamanoletra=='' ) {
		$tamanoletra=8;			
	}		
	$lineas_detalle=param( 'FilasDetalleBoleta', 'valor' );
	if ( $lineas_detalle=='' ) {
		$lineas_detalle=10;			
	}		

	$largo_fila_boleta=param( 'largo_fila_boleta', 'valor' );
	if ( trim($largo_fila_boleta)=='NO EXISTE PARAMETRO :largo_fila_boleta' ) {
		$largo_fila_boleta=45;			
	}		
	
	$numero_decimales=param( 'NUMERO_DECIMALES_PDF', 'valor' );	
	if ( trim($numero_decimales)=='NO EXISTE PARAMETRO :NUMERO_DECIMALES_PDF' ) {
		$numero_decimales=2;			
	}		
	
	//======================================
	//   	SE BUSCA PARAMETROS
	//======================================
	$busqueda =" SELECT * FROM dibuja_factura Where doc='Boleta'";

	$rs_comprobar=mysql_query($busqueda);
	$contador=0;
	while ( mysql_num_rows($rs_comprobar) > $contador ) {

		$campo = mysql_result($rs_comprobar,$contador,"campo");			
		
		if ( $campo=='montodctotali' ) { 
			$cantidad = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totalsinivai' ) { 
			$descripcion = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='descuentototali' ) { 
			$codigo = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='valornetoi' ) { 
			$precio = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='dirempresai' ) { 
			$dcto = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='diarecepcioni' ) { 
			$total = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='mesrecepcioni' ) { 
			$altofecha = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='anorecepcioni' ) { 
			$margeni = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='etiquetaivai' ) { 
			$margend = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='imponiblei' ) { 
			$indice_filas = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totalfacturai' ) { 
			$con_descuento = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='mpalabras1i' ) { 
			$alin_fecha = mysql_result($rs_comprobar,$contador,"x");			
		}		
	
		$contador=$contador+1;
	}	
	
	//======================================
	//   	SE BUSCA LA BOLETA
	//======================================
	$codfactura=$_GET["codfactura"];
	
	if ( $codfactura <= 0 ) {
		// SACA LA ULTIMA BOLETA QUE ENCUENTRE PARA LA DEMO
		//=============================================================
		$consulta = "Select fa.codfactura, fa.boleta, fa.codvendedor as codv, cl.nif, fa.iva, fa.fecha, fa.descuentototal from facturas fa, clientes cl where fa.codcliente=cl.codcliente and fa.borrado=0 ORDER by fa.codfactura DESC";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
		$codfactura=$lafila["codfactura"];	
	} else {
		$consulta = "Select fa.boleta, fa.codvendedor as codv, cl.nif, fa.iva, fa.fecha, fa.descuentototal from facturas fa, clientes cl where fa.codfactura=$codfactura and fa.codcliente=cl.codcliente";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
	}
	$boleta=$lafila["boleta"];
	$codvendedor=$lafila["codv"];
	
	if ( 0 < mysql_num_rows($resultado) ) {

		$rut=$lafila["nif"];
		$ivai=$lafila["iva"];
		
		$fecha = implota($lafila["fecha"]);
		$dia1=substr($fecha,0,2);
		$mes1=substr($fecha,3,2);
		$mes1=mes($mes1);
		$ano1=substr($fecha,6,4);		
		
	} else {
		echo "No existe la boleta indicada ...";
	}

?>

<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<link href="../estilos/estilosventamostrador.css" type="text/css" rel="stylesheet">	
		<title>Boleta</title>
		<script language="javascript">
		
			function imprime() {
				window.print();
				//window.close();		 
			}
		
		</script>
		<style type="text/css">
			.texto{
				font:<? echo $tamanoletra ?>pt helvetica;
				letter-spacing: 2px;		
				margin-left:0px;
				font-style: normal;				
				top:0px;
			}
		</style>		
	</head>

	<body onLoad="imprime()">
	
		<table border="0" class="texto"  id="dos">
	
			<col id="margenibb" style="width: <? echo $margeni;?>px;" align="left" />
			<col id="cantidadbb" style="width: <? echo $cantidad;?>px;" align="left" />
			<col id="codigobb" style="width: <? echo $codigo;?>px;" align="left" />
			<col id="descripcionbb" style="width: <? echo $descripcion;?>px;" align="left" />
			<col id="preciobb" style="width: <? echo $precio;?>px;" align="right" />
			<col id="dctobb" style="width: <? echo $dcto;?>px;" align="right" />
			<col id="totalbb" style="width: <? echo $total;?>px;" align="right" />
			<col id="margendbb" style="width: <? echo $margend;?>px;" align="right" />
			
			<tr valign="bottom">
				<td><? if ( $indice_filas==1 ) { echo "1"; } else { echo "&nbsp;"; } ?></td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
			</tr>
			<tr id="fechabb" valign="bottom" style="height: <? echo $altofecha;?>px;" >
				<td><? if ( $indice_filas==1 ) { echo "2"; } else { echo "&nbsp;"; } ?></td>
				<td colspan="6" <? if ( $alin_fecha==1 ) { echo 'align="left"'; } else { echo 'align="right"'; } ?> >
					FECHA: <? echo "&nbsp;".$dia1."&nbsp;&nbsp;&nbsp;".$mes1."&nbsp;&nbsp;&nbsp;".$ano1; ?>
				</td>
				<td>&nbsp;</td>
			</tr>
			<tr id="venybol" valign="bottom" >
				<td><? if ( $indice_filas==1 ) { echo "2"; } else { echo "&nbsp;"; } ?></td>
				<td colspan="6" <? if ( false ) { echo 'align="left"'; } else { echo 'align="right"'; } ?> >
					VENDEDOR:<? echo "(".$codvendedor.")&nbsp;&nbsp;&nbsp;".$boleta; ?>
				</td>
				<td></td>
			</tr>
			<tr valign="bottom">
				<td><? if ( $indice_filas==1 ) { echo "3"; } else { echo "&nbsp;"; } ?></td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
			</tr>
		  
		  <?
			//===============================
			//    SE RECUPERA EL DETALLE
			//===============================
			$consulta_detalle = "Select * from factulinea where codfactura=$codfactura order by numlinea";
			$resultado_detalle = mysql_query($consulta_detalle);
			
			$contador=0; $importe=0; 
			
			while ( $contador < mysql_num_rows($resultado_detalle) AND $contador<$lineas_detalle )
			{
				?> <tr valign="bottom"> <td> <? if ( $indice_filas==1 ) { echo $contador+4; } else { echo "&nbsp;"; } ?></td> <?
				
				$codarticulo=mysql_result($resultado_detalle,$contador,"codigo");
				$codfamilia=mysql_result($resultado_detalle,$contador,"codfamilia");		
				$sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codarticulo' AND codfamilia='$codfamilia'";
				$rs_articulos=mysql_query($sel_articulos);
				
				$valorcampo = substr(mysql_result($rs_articulos,0,"referencia"), 0, 10);
			    ?> <td> <? echo $valorcampo; ?> </td> <?

				$valorcampo=mysql_result($resultado_detalle,$contador,"cantidad");
				$valorcampo=number_format($valorcampo,$numero_decimales,",",".");
			    ?> <td> <? echo $valorcampo; ?> </td> <?
				
				$valorcampo = substr(mysql_result($rs_articulos,0,"descripcion"), 0, $largo_fila_boleta);
			    ?> <td> <? echo $valorcampo; ?> </td> <?
				
				//$precio_producto = mysql_result($resultado_detalle,$contador,"precio");	
				$precio_producto = mysql_result($resultado_detalle,$contador,"pre_iva");	
				//$precio_producto = $precio_producto + ( ($precio_producto*1)*($ivai/100) );
				//$precio_producto = round($precio_producto);									
				$valorcampo= number_format($precio_producto,0,",",".");
				
			    ?> <td align="right"> <? echo $valorcampo; ?> </td> <?

				if ( mysql_result($resultado_detalle,$contador,"dcto")==0 ) {
					$valorcampo=0; 
				} else { 
					$valorcampo=mysql_result($resultado_detalle,$contador,"dcto") . " %";
				}
				
				if ( $con_descuento==1 ) { ?>					
					<td align="right"> <? echo $valorcampo; ?> </td>
				<? } else { ?>
					<td align="right"> <? echo "&nbsp;"; ?> </td>
				<? } 					

				$importe_producto = mysql_result($resultado_detalle,$contador,"importe_iva");	
				//$importe_producto = mysql_result($resultado_detalle,$contador,"importe");	
				//$importe_producto = $importe_producto + ( ($importe_producto*1)*($ivai/100) );
				//$importe_producto = round($importe_producto);									
				$valorcampo= number_format($importe_producto,0,",",".");
				
			    ?> <td  align="right"> <? echo $valorcampo; ?> </td> <?

				//vamos acumulando el importe
				$importe=$importe + $importe_producto;
				
			    ?> <td>&nbsp;</td></tr> <?

				$contador++; 
			}		  
		  
			while ( $contador<$lineas_detalle ) { ?> 
				<tr valign="bottom">
					<td><? if ( $indice_filas==1 ) { echo $contador+4; } else { echo "&nbsp;"; } ?></td>
					<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
				</tr> <?
				$contador++; 
			} 
			$contador=$contador+4; 
		  
			//===========================================
			//      RECUPERA TOTAL DE LA BOLETA 
			//===========================================
			$totasiniva=($importe*1)/(1+($ivai/100));	
			$valorcampo=$totasiniva;
			$descuentototal=$lafila["descuentototal"];

			if ( $con_descuento==1 ) { 
				$valorcampo=$importe-$descuentototal;
				$valorcampo=number_format($valorcampo,0,",","."); ?>	
				<tr valign="bottom">
					<td><? if ( $indice_filas==1 ) { echo $contador++; } else { echo "&nbsp;"; } ?></td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right"><? echo $valorcampo; ?></td>
					<td>&nbsp;</td>
				</tr> <?
			}		
			
			//===========================================
			//     RECUPERA % DESCUENTO y MONTO DCTO.
			//===========================================		
			if ( $importe>0 ) {
				$porc_desc = ( $descuentototal * 100 ) / $importe;
			} else {	
				$porc_desc = 0;
			}
			$valorcampo2=number_format($descuentototal,0,",",".");
			
			if ( $valorcampo2>0 ) { 
			
				?><tr valign="bottom">
					<td><? if ( $indice_filas==1 ) { echo $contador++; } else { echo "&nbsp;"; } ?></td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">Dcto:</td>
					<td align="right"></td>
					<td align="right"><? echo "-".$valorcampo2; ?></td>
					<td>&nbsp;</td>
				</tr> <?			
			}
			
			if ( $con_descuento==1 ) { 
			
				$valorcampo=$porc_desc;			
				$valorcampo=number_format($valorcampo,0,",","."); ?>					

				<tr valign="bottom">
					<td><? if ( $indice_filas==1 ) { echo $contador++; } else { echo "&nbsp;"; } ?></td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">DCTO :</td>
					<td align="right"><? echo $valorcampo; ?> %</td>
					<td align="right">- <? echo $valorcampo2; ?></td>
					<td>&nbsp;</td>
				</tr> <?
				
				//===========================================
				//      		IMPRIME NETO - DCTO
				//===========================================
				$valorcampo = (($importe-$descuentototal)*100)/119;		
				$valorcampo2=number_format($valorcampo,0,",",".");
				?>	<tr valign="bottom">
						<td><? if ( $indice_filas==1 ) { echo $contador++; } else { echo "&nbsp;"; } ?></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td align="right">&nbsp;</td>
						<td align="right">&nbsp;</td>
						<td align="right"><? echo $valorcampo2; ?></td>
						<td>&nbsp;</td>
					</tr> <?
					
				//===========================================
				//      		IMPRIME IVA 
				//===========================================
				//$valorcampo=$impo;
				$valorcampo=$valorcampo*($ivai/100);	
				$valorcampo=number_format($valorcampo,0,",",".");
				?>	<tr valign="bottom">
						<td><? if ( $indice_filas==1 ) { echo $contador++; } else { echo "&nbsp;"; } ?></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td align="right">IVA</td>
						<td align="right"><? echo $lafila["iva"]; ?> %</td>
						<td align="right">+ <? echo $valorcampo; ?></td>
						<td>&nbsp;</td>
					</tr> 

			<? } 				

			//===========================================
			//               TOTAL BOLETA
			//===========================================
			$valorcampo=$importe-$descuentototal;
			$valorcampo=number_format($valorcampo,0,",",".");
			?>	<tr valign="bottom">
					<td><? if ( $indice_filas==1 ) { echo $contador++; } else { echo "&nbsp;"; } ?></td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">&nbsp;</td>
					<td align="right">&nbsp;</td>
					<td align="right"><? echo $valorcampo; ?></td>
					<td>&nbsp;</td>
				</tr> 
				
		</table>
	</body>
	
</html>

 