<?php
	include ("../conectar.php");	
	include ("../funciones/fechas.php"); 
	
	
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
		if ( $campo=='valorivai' ) { 
			$lineas_detalle = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='imponiblei' ) { 
			$indice_filas = mysql_result($rs_comprobar,$contador,"x");			
		}		

		$contador=$contador+1;
	}	
	
	//======================================
	//   	SE BUSCA LA BOLETA
	//======================================
	$codfactura=$_GET["codfactura"];
	
	if ( $codfactura < 0 ) {
		// SACA LA ULTIMA BOLETA QUE ENCUENTRE PARA LA DEMO
		//=============================================================
		$consulta = "Select * from facturas, clientes where facturas.codcliente=clientes.codcliente and facturas.borrado=0 ORDER by facturas.codfactura DESC";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
		$codfactura=$lafila["codfactura"];	
	} else {
		$consulta = "Select * from facturas, clientes where facturas.codfactura=$codfactura and facturas.codcliente=clientes.codcliente";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
	}
	
	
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
				font:8pt helvetica;
				margin-left:0px;				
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
				<td colspan="6" align="right">			    
					FECHA :	<? echo "&nbsp;".$dia1."&nbsp;&nbsp;&nbsp;".$mes1."&nbsp;&nbsp;&nbsp;".$ano1; ?></td>
				<td>&nbsp;</td>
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
		
				$valorcampo=mysql_result($resultado_detalle,$contador,"cantidad");
			    ?> <td> <? echo $valorcampo; ?> </td> <?
				
				$codarticulo=mysql_result($resultado_detalle,$contador,"codigo");
				$codfamilia=mysql_result($resultado_detalle,$contador,"codfamilia");		
				$sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codarticulo' AND codfamilia='$codfamilia'";
				$rs_articulos=mysql_query($sel_articulos);
				
				$valorcampo = substr(mysql_result($rs_articulos,0,"referencia"), 0, 10);
			    ?> <td> <? echo $valorcampo; ?> </td> <?

				$valorcampo = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
			    ?> <td> <? echo $valorcampo; ?> </td> <?
				
				$precio_producto = mysql_result($resultado_detalle,$contador,"precio");	
				$precio_producto = $precio_producto + ( ($precio_producto*1)*($ivai/100) );
				$precio_producto = round($precio_producto);									
				$valorcampo= $precio_producto;
				
			    ?> <td align="right"> <? echo $valorcampo; ?> </td> <?

				if ( mysql_result($resultado_detalle,$contador,"dcto")==0 ) {
					$valorcampo=0; 
				} else { 
					$valorcampo=mysql_result($resultado_detalle,$contador,"dcto") . " %";
				}
			    ?> <td align="right"> <? echo "&nbsp;"; ?> </td> <?

				$importe_producto = mysql_result($resultado_detalle,$contador,"importe");	
				$importe_producto = $importe_producto + ( ($importe_producto*1)*($ivai/100) );
				$importe_producto = round($importe_producto);									
				$valorcampo= $importe_producto;
				
				//$valorcampo=mysql_result($resultado_detalle,$contador,"importe");
				$valorcampo=number_format($valorcampo,0,",",".");
			    ?> <td  align="right"> <? echo $valorcampo; ?> </td> <?

				//vamos acumulando el importe
				//$importe=$importe + mysql_result($resultado_detalle,$contador,"importe");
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
			//      RECUPERA TOTAL DE LA FACTURA 
			//===========================================
			$totasiniva=($importe*1)/(1+($ivai/100));	
			$valorcampo=$totasiniva;
			$valorcampo=number_format($valorcampo,0,",",".");
			
			//===========================================
			//     RECUPERA % DESCUENTO y MONTO DCTO.
			//===========================================		
			$descuentototal=$lafila["descuentototal"];
			$dcto=$totasiniva*($descuentototal/100);
			$dctoreal=$importe*($descuentototal/100);
			$subtot=$totasiniva-$dcto;	
			$subtot2=$totasiniva-$dcto;	
			
			$impo=$subtot*($ivai/100);	
			$preciosiniva=number_format($preciosiniva,0,",",".");	
			$valorcampo=$descuentototal;			
			$valorcampo2=$dcto;
			$valorcampo2=number_format($valorcampo2,0,",",".");

			//===========================================
			//               TOTAL BOLETA
			//===========================================
			$valorcampo=$impo+$subtot;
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

 