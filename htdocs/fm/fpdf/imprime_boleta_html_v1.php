<?php

	include ("../conectar.php");	
	include ("../funciones/fechas.php"); 
	include ("Numbers/Words.php");	

	$direccionempresa=$direccion;

	//===================================================
	//   	SE OBTIENEN LAS POSICIONES DE LOS CAMPOS  
	//===================================================	
	$busqueda =" SELECT * FROM dibuja_factura Where doc='Boleta'";
	$busqueda.=" ORDER BY y ASC, x ASC ";
	$rs_comprobar=mysql_query($busqueda);

	$contador=0;
	$ancho_lin=4; $ancho_car=4;	$lcampo_numero=11; 
	
	//  AJUSTE DE LINEA
	//$offset_y=20; $offset_x=50;	
	$offset_y=-12; $offset_x=-2;

	while ( mysql_num_rows($rs_comprobar) > $contador ) {

		$campo = mysql_result($rs_comprobar,$contador,"campo");			
		
		if ( $campo=='facturai' ) { 
			$facturai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;	
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$facturai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;
			} else {
				$facturai_y = 0;
			}
		}		
		if ( $campo=='sresi' ) { 
			$sresi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$sresi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$sresi_y = 0;
			}
		}
		if ( $campo=='direccioni' ) { 
			$direccioni_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$direccioni_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$direccioni_y = 0;
			}
		}
		if ( $campo=='giroi' ) { 
			$giroi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$giroi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$giroi_y = 0;
			}
		}
		if ( $campo=='diai' ) { 
			$diai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$diai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$diai_y = 0;
			}
		}
		if ( $campo=='mesi' ) { 
			$mesi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$mesi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$mesi_y = 0;
			}
		}
		if ( $campo=='anoi' ) { 
			$anoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$anoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$anoi_y = 0;
			}
		}		
		if ( $campo=='aruti' ) { 
			$aruti_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$aruti_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$aruti_y = 0;
			}
		}	
		if ( $campo=='comunai' ) { 
			$comunai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$comunai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$comunai_y = 0;
			}
		}
		if ( $campo=='fonoi' ) { 
			$fonoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$fonoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$fonoi_y = 0;
			}
		}		
		if ( $campo=='fpagoi' ) { 
			$fpagoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$fpagoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$fpagoi_y = 0;
			}
		}		
		if ( $campo=='ciudadi' ) { 
			$ciudadi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$ciudadi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$ciudadi_y = 0;
			}
		}		
		if ( $campo=='cantidadi' ) { 
			$cantidadi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$cantidadi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$cantidadi_y = 0;
			}
		}
		if ( $campo=='codigoi' ) { 
			$codigoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$codigoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$codigoi_y = 0;
			}
		}
		if ( $campo=='descripcioni' ) { 
			$descripcioni_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$descripcioni_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$descripcioni_y = 0;
			}
		}
		if ( $campo=='precioi' ) { 
			$precioi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$precioi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$precioi_y = 0;
			}
		}
		if ( $campo=='dctoi' ) { 
			$dctoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$dctoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$dctoi_y = 0;
			}
		}
		if ( $campo=='totali' ) { 
			$totali_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$totali_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$totali_y = 0;
			}
		}
		if ( $campo=='totalsinivai' ) { 
			$totalsinivai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$totalsinivai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$totalsinivai_y = 0;
			}
		}
		if ( $campo=='descuentototali' ) { 
			$descuentototali_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$descuentototali_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$descuentototali_y = 0;
			}
		}
		if ( $campo=='valornetoi' ) { 
			$valornetoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$valornetoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$valornetoi_y = 0;
			}
		}
		if ( $campo=='dirempresai' ) { 
			$dirempresai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$dirempresai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$dirempresai_y = 0;
			}
		}
		if ( $campo=='diarecepcioni' ) { 
			$diarecepcioni_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$diarecepcioni_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$diarecepcioni_y = 0;
			}
		}
		if ( $campo=='mesrecepcioni' ) { 
			$mesrecepcioni_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$mesrecepcioni_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$mesrecepcioni_y = 0;
			}
		}
		if ( $campo=='anorecepcioni' ) { 
			$anorecepcioni_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$anorecepcioni_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$anorecepcioni_y = 0;
			}
		}
		if ( $campo=='etiquetaivai' ) { 
			$etiquetaivai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$etiquetaivai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$etiquetaivai_y = 0;
			}
		}
		if ( $campo=='valorivai' ) { 
			$valorivai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$valorivai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$valorivai_y = 0;
			}
		}
		if ( $campo=='imponiblei' ) { 
			$imponiblei_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$imponiblei_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$imponiblei_y = 0;
			}
		}
		if ( $campo=='totalfacturai' ) { 
			$totalfacturai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$totalfacturai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$totalfacturai_y = 0;
			}
		}
		if ( $campo=='mpalabras1i' ) { 
			$mpalabras1i_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$mpalabras1i_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$mpalabras1i_y = 0;
			}
		}
		if ( $campo=='mpalabras2i' ) { 
			$mpalabras2i_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$mpalabras2i_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$mpalabras2i_y = 0;
			}
		}
		if ( $campo=='montodctotali' ) { 
			$montodctotali_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$montodctotali_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$montodctotali_y = 0;
			}
		}		
		if ( $campo=='tamano_pagina' ) { 
			$ancho_pagina =  mysql_result($rs_comprobar,$contador,"x") / 4.074 ;			
			$alto_pagina =  mysql_result($rs_comprobar,$contador,"y") / 4.074 ;			
		}

		$contador=$contador+1;
	}	
	
	//======================================
	//   	SE BUSCA LA FACTURA
	//======================================
	$codfactura=$_GET["codfactura"];
	
	if ( $codfactura < 0 ) {
		// SACA LA PRIMERA FACTURA QUE ENCUENTRE PARA LA DEMO
		//=============================================================
		$consulta = "Select * from facturas, clientes where facturas.codcliente=clientes.codcliente and facturas.borrado=0 ORDER by facturas.codfactura ASC";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
		$codfactura=$lafila["codfactura"];		
	} else {
		$consulta = "Select * from facturas, clientes where facturas.codfactura='$codfactura' and facturas.codcliente=clientes.codcliente";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
	}

	if ( 0 < mysql_num_rows($resultado) ) {

		//======================================
		//   	SE BUSCA VENDEDOR
		//======================================	
		$codvendedor=$lafila["codvendedor"];
		if ($codvendedor<>0) {
			$query_vendedor="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
			$res_vendedor=mysql_query($query_vendedor);
			$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
		} else {
			$nombrevendedor="Sin determinar";						
		}
		
		//======================================
		//   	SE GENERA NUMERO DE FACTURA
		//======================================
		$numera=$_GET["numera"];	
		$numerofactura=$lafila["numfacturaimpresa"];	
		if ( $numerofactura==0 and $numera=="SI") {
			$fechanum=date("Y-m-d");	
			$query_numfac="INSERT INTO numerofacturas (factura, fechaimpresion, codfolio) VALUES ('', '$fechanum', '$codfactura' )";					
			$rs_numfac=mysql_query($query_numfac);
			$numerofactura=mysql_insert_id();	

			$sel_renum="UPDATE facturas SET numfacturaimpresa='$numerofactura', estado=4 WHERE codfactura='$codfactura'";
			$rs_renum=mysql_query($sel_renum);
			
			if ($setnumfac==1) {
				$setnumfac=0;
				$sel_renum="UPDATE facturas SET numfacturaimpresa='$numeracionfactura' WHERE codfactura='$codfactura'";
				$rs_renum=mysql_query($sel_renum);

				$sel_renum="TRUNCATE numerofacturas";
				$rs_renum=mysql_query($sel_renum);

				$query_numfac="INSERT INTO numerofacturas (factura, fechaimpresion, codfolio) VALUES ('$numeracionfactura', '$fechanum', '$codfactura' )";					
				$rs_numfac=mysql_query($query_numfac);			
				
				$sel_renum="UPDATE parametros SET setnumfac=0 WHERE indice=1";
				$rs_renum=mysql_query($sel_renum);
				$numerofactura=$numeracionfactura;
			}
		}
		$fecha = implota($lafila["fecha"]);
		$dia1=substr($fecha,0,2);
		$mes1=substr($fecha,3,2);
		$mes1=mes($mes1);
		$ano1=substr($fecha,6,4);	

		$salto=5;	
		$anchocaracter=2;	

		//$pdf=new PDF('P', 'mm', array($ancho_pagina,$alto_pagina));	

		
	} else {
		echo "No existe la boleta indicada ...";
	}

?>

<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<link href="../estilos/estilosventamostrador.css" type="text/css" rel="stylesheet">	
		<title>Impresion HTML</title>
		<script language="javascript">
			function imprimir() {
				//window.print();
				//window.close();
			}
		</script>
	</head>

	<body onLoad="imprimir()">
		<table width="100%" border="0">
		
			<? 
			$ancho_lin=5; $ancho_car=2;	
	
			$ancho_pagina = $ancho_pagina/$ancho_car;
			$alto_pagina = $alto_pagina/$ancho_lin;	
			
			$fila=0; 	
			while ( $fila<$alto_pagina ) { ?>
				<tr>
					<td><? 
					echo $fila;
					$columna=0; $i=0;
					while ( $columna<$ancho_pagina ) { 
						if ( $i==10 ) { $i=0; }
						echo $i;
						$i++;
						$columna++;
					} ?>
					</td>
				</tr>
			<? $fila++;
			} ?>
		
		</table>
	</body>
	
</html>

 