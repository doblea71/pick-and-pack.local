<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 

	// SE RECUPERAN LOS VALORES PASADOS POR PARAMETROS
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_elegidos=$_GET["cadena_elegidos"];
	$guias=substr($cadena_elegidos,1,strlen($cadena_elegidos)-2);
	$guias=str_replace("~",",",$guias);
	
	$where=" ORDER BY albaranes.codalbaran DESC";
	$busqueda =" SELECT albaranes.coddir, numguiaimpresa, clientes.codvendedor as codven, clientes.codtransporte as codtran,";
	$busqueda.=" codfactura, clientes.codformapago as codformap, codalbaran, clientes.nombre as nombre,";
	$busqueda.=" clientes.nif as arut, albaranes.fecha as fecha, totalalbaran, estado, albaranes.codcliente, tipoguia";
	$busqueda.=" FROM albaranes";
	$busqueda.=" LEFT JOIN clientes ON albaranes.codcliente=clientes.codcliente";
	$busqueda.=" WHERE albaranes.codalbaran IN (".$guias.")".$where;
	
	$rs_guias=mysql_query($busqueda);
	$registrosenc=mysql_num_rows($rs_guias);

	$codvendedor=mysql_result($rs_guias,0,"codven");
	$transportec=mysql_result($rs_guias,0,"codtran");
	$formaopagoc=mysql_result($rs_guias,0,"codformap");
	$coddireccion=mysql_result($rs_guias,0,"coddir");
	$codcliente=mysql_result($rs_guias,0,"codcliente");
	$observacion="Guias facturadas:".$cadena_elegidos;

	// VALIDACION QUE TODOS LAS GUIAS SEAN DEL MISMO CLIENTE  Y NO ESTEN FACTURADAS O ANULADAS
	$contador=0; $retorno=true; $retorno2=true; $retorno3=true;
	while ($contador < $registrosenc) {
		$clientelista=mysql_result($rs_guias,$contador,"codcliente");
		$estado=mysql_result($rs_guias,$contador,"estado");
		$tipoguia=mysql_result($rs_guias,$contador,"tipoguia");
		if ( $codcliente<>$clientelista ) { $retorno=false; }
		if ( $estado==2 or $estado==3 ) { $retorno2=false; }
		if ( $tipoguia=="I" ) { $retorno3=false; }
		$contador=$contador+1;
	}
	
	if ($retorno) {
		if ($retorno2) {
			if ($retorno3) {
					
				// SI LA VALIDACION ESTA OK, SE GUARDA LA FACTURA
				$iva=$ivaimp;
				$hoy=date("d/m/Y");
				$fecha=explota($hoy);
				$descuentototal=0;
				$query_operacion =" INSERT INTO facturas ";
				$query_operacion.=" (observacion, codfactura, fecha, iva, codcliente, coddir, codvendedor, ";
				$query_operacion.=" estado, borrado, codtransportef, codformapagof, descuentototal) ";
				$query_operacion.=" VALUES ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion',";
				$query_operacion.=" '$codvendedor', '1', '0', '$transportec', '$formaopagoc', '$descuentototal' )";					
				$rs_operacion=mysql_query($query_operacion);
				$codfactura=mysql_insert_id();
						
				// SE RECUPERAN LAS GUIAS DE DESPACHO	
				$where=" ORDER BY albaranes.codalbaran DESC";
				$query_tmp =" SELECT albaranes.coddir, numguiaimpresa, clientes.codvendedor as codven, clientes.codtransporte as codtran,";
				$query_tmp.=" codfactura, clientes.codformapago as codformap, codalbaran, clientes.nombre as nombre,";
				$query_tmp.=" clientes.nif as arut, albaranes.fecha as fecha, totalalbaran, estado, albaranes.codcliente";
				$query_tmp.=" FROM albaranes";
				$query_tmp.=" LEFT JOIN clientes ON albaranes.codcliente=clientes.codcliente";
				$query_tmp.=" WHERE albaranes.codalbaran IN (".$guias.") ".$where;	
				$rs_tmp=mysql_query($query_tmp);
				$contador=0;
				$baseimp=0;

				// SE GUARDAN LOS ARTICULOS DE LAS GUIAS EN FACTULINEA	
				while ($contador < mysql_num_rows($rs_tmp)) {

					// SE BUSCAN LOS ITEMS DE CADA GUIA DE DESPACHO	
					$codalbaran=mysql_result($rs_tmp,$contador,"codalbaran");
					$sel_lineas="SELECT * FROM albalinea WHERE codalbaran='$codalbaran'";
					$rs_lineas=mysql_query($sel_lineas);
						
					$contador2=0;
					while ($contador2 < mysql_num_rows($rs_lineas)) {
						$codfamilia=mysql_result($rs_lineas,$contador2,"codfamilia");
						$codigo=mysql_result($rs_lineas,$contador2,"codigo");
						$cantidad=mysql_result($rs_lineas,$contador2,"cantidad");
						$precio=mysql_result($rs_lineas,$contador2,"precio");
						$importe=mysql_result($rs_lineas,$contador2,"importe");
						$dcto=mysql_result($rs_lineas,$contador2,"dcto");

						// SE INSERTAN LOS ITEMS DE CADA GUIA DE DESPACHO EN LA FACTURA	
						$sel_insert = " INSERT INTO factulinea (codfactura, numlinea, codfamilia, codigo, cantidad,";
						$sel_insert.= "	precio, importe, dcto )";
						$sel_insert.= "	VALUES ('$codfactura','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
						$rs_insert=mysql_query($sel_insert); 		
						$contador2++;
					}

					$baseimp=$baseimp+$importe;		
					$contador++;
				}
						
				// CALCULO DE VALORES TOTALES
				$mondesc=($baseimp*(number_format($descuentototal,0,",",".")/100));
				$basedesc=$baseimp - $mondesc;
				$subtot=$baseimp-$mondesc;
				$baseiva=$subtot*(number_format($iva,0,",",".")/100);
				$preciotot=$subtot+$baseiva; 	

				// ACTUALIZA  VALORES TOTALES EN FACTURAS	
				$sel_act="UPDATE facturas SET totalfactura='$preciotot' WHERE codfactura='$codfactura'";
				$rs_act=mysql_query($sel_act);

				// SE ACTUALIZA EL NUMERO DE FACTURA EN CADA GUIA FACTURADA
				$act_alb="UPDATE albaranes SET codfactura='$codfactura',estado=2 WHERE codalbaran IN (".$guias.")";
				$rs_alb=mysql_query($act_alb);

				if ($rs_alb) { 
					?><script>
						alert ("Las Guias de Despacho han sido facturadas correctamente...");
						location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
					</script><?		
				}	
			} else {
				?><script>
					alert("Las guias internas no se facturan ...");
					location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				</script><?	
			}		
		} else {
			?><script>
				alert("No se puede facturar una guia ya Facturada o Anulada ...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}	
	} else {
		?><script>
			alert("Las Guias deben ser del mismo cliente para ser facturadas ...");
			location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
		</script><?		
	}	
?>

<html>
	<head> </head>
	<body> </body>
</html>