<?php

	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
 	include ("../conectar.php"); 

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	
	$busqueda = " SELECT DISTINCT codcliente FROM guias WHERE parafacturar='S' AND borrado=0 AND numdocimpreso>0 AND codfactura=0 ";
	$rs_guias=mysql_query($busqueda);
	$registros=mysql_num_rows($rs_guias);
	if ( $registros==1 ) {

		$busqueda = " SELECT * FROM guias WHERE parafacturar='S' AND borrado=0 AND numdocimpreso>0 AND codfactura=0 ";
		$rs_guias=mysql_query($busqueda);
		$registros=mysql_num_rows($rs_guias);

		$contador=0;
		if ( $contador < $registros ) {
		
			$busqu_local = " SELECT * FROM locales_usuarios WHERE usuario=$id_usuario ";
			$rs_local=mysql_query($busqu_local);
			if ( 0 < mysql_num_rows($rs_local) ) {
				$local=mysql_result( $rs_local, 0, "local" );
			}		

			$iva=$ivaimp;
			$fecha=date("Y-m-d");
			$observacion='Guias facturadas...';
			$codcliente=mysql_result( $rs_guias, 0, "codcliente" );		
			$coddir=mysql_result( $rs_guias, 0, "coddir" );		
			$codvendedor=mysql_result( $rs_guias, 0, "codvendedor" );		
			$codtransporte=mysql_result( $rs_guias, 0, "codtransporte" );		
			$codformapago=mysql_result( $rs_guias, 0, "codformapago" );		
			$descuentototal=mysql_result( $rs_guias, 0, "descuentototal" );		
				
			$query_operacion =" INSERT INTO facturas ";
			$query_operacion.=" ( observacion, codfactura, fecha, iva, codcliente, coddir, codvendedor, ";
			$query_operacion.=" estado, borrado, codtransportef, codformapagof, descuentototal, cuotas, local, tipodte ) ";
			$query_operacion.=" VALUES ('$observacion', '', '$fecha', $iva, $codcliente, $coddir, $codvendedor, ";
			$query_operacion.="  '1', '0', $codtransporte, 1, 0, 0, $local, 33 )";					
			$rs_operacion=mysql_query($query_operacion);
			$codfactura=mysql_insert_id();

			$busqu_articulo = " SELECT * FROM articulos WHERE UPPER(referencia)='GLOSA' LIMIT 1 ";
			$rs_articulo=mysql_query($busqu_articulo);
			if ( 0 < mysql_num_rows($rs_articulo) ) {
				$codarticulo=mysql_result( $rs_articulo, 0, "codarticulo" );
				$codfamilia=mysql_result( $rs_articulo, 0, "codfamilia" );
			}
			
			$baseimp=0;
			$totdcto=0;
			$totalneto=0;
			while ( $contador < $registros ) {

				$totaldoc=mysql_result( $rs_guias, $contador, "totaldoc" );
				$numdocimpreso=mysql_result( $rs_guias, $contador, "numdocimpreso" );
				$descuentototal=mysql_result( $rs_guias, $contador, "descuentototal" );
				$descuentototal=0;
				
				$baseneto = ( $totaldoc * 100 ) / 119;
				
				$glosa='Según guía despacho '.$numdocimpreso;
				
				$sel_insert = " INSERT INTO factulinea ( codfactura, numlinea, codfamilia, codigo, cantidad,";
				$sel_insert.= "	precio, importe, pre_iva, importe_iva, dcto, glosa, cod_impto, por_impto )";
				$sel_insert.= "	VALUES ( $codfactura, $contador+1, $codfamilia, '$codarticulo', 1, ";
				$sel_insert.= "	$baseneto, $baseneto, $totaldoc, $totaldoc, 0, '$glosa', 0, 0 )";
				$rs_insert=mysql_query($sel_insert); 		
				
				$totalneto=$totalneto+$baseneto;				
				$baseimp=$baseimp+$totaldoc;				
				$totdcto=$totdcto+$descuentototal;				
				$contador=$contador+1;
			
			}	
			$totiva=$baseimp-$totalneto;
			
			// ACTUALIZA  VALORES TOTALES EN FACTURAS Y ESTADO	
			$sel_act="UPDATE facturas SET totalfactura=$baseimp, estado=0 WHERE codfactura=$codfactura ";
			$rs_act=mysql_query($sel_act);
			
			// SE ACTUALIZA EL NUMERO DE FACTURA EN CADA GUIA FACTURADA
			$act_alb="UPDATE guias SET codfactura=$codfactura, parafacturar='N' WHERE parafacturar='S' AND borrado=0 AND numdocimpreso>0 ";
			$rs_alb=mysql_query($act_alb);
			
			//================================================
			//     BUSCA CLIENTE
			//================================================
			$busqu_cliente = " SELECT * FROM clientes WHERE codcliente=$codcliente ";
			$rs_cliente=mysql_query($busqu_cliente);
			if ( 0 < mysql_num_rows($rs_cliente) ) {
				$nombre_cli=mysql_result( $rs_cliente, 0, "nombre" );
				$nif_cli=mysql_result( $rs_cliente, 0, "nif" );
			}
			
			//================================================
			//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
			//================================================
			$sel_insertar =" INSERT INTO librodiario ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, total, local, tipo, rutdoc, rznsoc ) ";
			$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '33', '$codfactura', $codformapago, 0, $totalneto, $totiva, $baseimp, $local, 'V', '$nif_cli', '$nombre_cli' ) ";
			$rs_insertar=mysql_query($sel_insertar);

			?><script language="javascript">
				alert ( "Se facturaron las guias correctamente..." );
				window.close();
			</script> <?	
			
		}	
	} else {
		?> <script language="javascript">
			alert ( "Selecciones las guías...\n\nTodas deben ser del mismo cliente\n\nNo deben estar facturadas\n\nY deben estar impresas...\n\n" );
			window.close();
		</script> <?	
	}
	
?> 
<html>
	<head></head>
	<body></body>
</html>
