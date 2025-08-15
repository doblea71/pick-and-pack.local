<?php 
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=ventas.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	include ("../conectar.php");
	include ("../funciones/fechas.php");
	include ("../funciones/trae_parametros.php");	

	$ventas_pedidos=param( 'ventas_pedidos', 'estado' );	

	$fpago=$_GET["fpago"];
	$fechainicio=$_GET["fechainicio"];
	$fechafin=$_GET["fechafin"];
	$vendedor=$_GET["vendedor"];
	$local=$_GET['local'];

	$where="1=1"; $where_tot="1=1";
	if ($fpago>0) { $where.=" AND f.codformapagof=$fpago"; }
	if ($vendedor>0) { $where.=" AND f.codvendedor=$vendedor"; }
	if ($vendedor>0) { $where_tot.=" AND f.codvendedor=$vendedor"; }
	if ($local>0) { $where.=" AND f.local=$local"; }
	if (($fechainicio<>"") and ($fechafin<>"")) {
		$where.=" AND fecha between '".explota($fechainicio)."' AND '".explota($fechafin)."'";
		$where_tot.=" AND fecha between '".explota($fechainicio)."' AND '".explota($fechafin)."'";
	} else {
		if ($fechainicio<>"") {
			$where.=" and fecha>='".explota($fechainicio)."'";
			$where_tot.=" and fecha>='".explota($fechainicio)."'";
		} else {
			if ($fechafin<>"") {
				$where.=" and fecha<='".explota($fechafin)."'";
				$where_tot.=" and fecha<='".explota($fechafin)."'";
			}
		}
	}

	if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) {
		$where.=" ORDER BY f.fecha DESC, f.boleta DESC, f.numfacturaimpresa DESC";
		$busqueda =" select "; 
		$busqueda.=" f.totalfactura, ";
		$busqueda.=" f.numfacturaimpresa, ";
		$busqueda.=" f.fecha, ";
		$busqueda.=" f.codformapagof, ";
		$busqueda.=" f.cuotas, ";
		$busqueda.=" f.boleta, ";
		$busqueda.=" f.codcliente, ";
		$busqueda.=" f.descuentototal, ";
		$busqueda.=" a.fechacompra, ";
		$busqueda.=" a.precio_compra, ";
		$busqueda.=" a.referencia, ";
		$busqueda.=" a.descripcion, ";
		$busqueda.=" fl.cantidad, ";
		$busqueda.=" fl.dcto, ";
		$busqueda.=" fl.precio, ";
		$busqueda.=" fl.importe, "; 
		$busqueda.=" fp.nombrefp, ";
		$busqueda.=" v.nombre ";
		$busqueda.=" from facturas f ";
		$busqueda.=" left join factulinea fl on f.codfactura=fl.codfactura ";
		$busqueda.=" left join articulos a on fl.codigo=a.codarticulo ";
		$busqueda.=" left join vendedores v on f.codvendedor=v.codvendedor ";
		$busqueda.=" left join formapago fp on f.codformapagof=fp.codformapago "; 
		//$busqueda.=" WHERE f.borrado = 0 and f.estado<>3 and f.estado<>1 and ".$where;
		$busqueda.=" WHERE f.borrado = 0 and ".$where;
	} else {	
		$where.=" ORDER BY f.fecha DESC, numfacturaimpresa DESC ";
		$busqueda =" SELECT f.totalfactura, ";
		$busqueda.=" f.codpedido as numfacturaimpresa, ";
		$busqueda.=" f.fecha, ";
		$busqueda.=" f.codformapagof, ";
		$busqueda.=" f.descuentototal, ";
		$busqueda.=" a.fechacompra, ";
		$busqueda.=" a.precio_compra, ";
		$busqueda.=" a.referencia, ";
		$busqueda.=" a.descripcion, ";
		$busqueda.=" fl.cantidad, ";
		$busqueda.=" fl.dcto, ";
		$busqueda.=" fl.precio, ";
		$busqueda.=" fl.importe, ";
		$busqueda.=" fp.nombrefp, ";
		$busqueda.=" v.nombre ";
		$busqueda.=" FROM pedidos f ";
		$busqueda.=" LEFT JOIN pedidolinea fl ON f.codpedido= fl.codpedido ";
		$busqueda.=" LEFT JOIN articulos a ON fl.codigo = a.codarticulo ";
		$busqueda.=" LEFT JOIN vendedores v ON f.codvendedor = v.codvendedor ";
		$busqueda.=" LEFT JOIN formapago fp ON 1 = fp.codformapago ";
		$busqueda.=" WHERE f.borrado = 0 and ".$where;
	}	
				
	$rs_totales = mysql_query($busqueda);
	$contador=0;

?>
<html>
	<head>
		<title>Clientes</title>
		<meta charset=utf-8">				
	    <style type="text/css"></style>
	</head>
	<body>		
		<table width="100%" cellspacing=0 cellpadding=3 border=0 >
			<tr bgcolor="#FFDC7F" font color="#FFFF66">
				<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>
					<td width="7%">FECHA FACTURA</td>
				<? } else { ?>
					<td width="7%">FECHA PEDIDO</td>
				<? } ?>
				
				<td width="7%">NOMBRE</td>
				<td width="7%">RUT</td>
				
				<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>
					<td width="6%">FACTURA</td>		
				<? } else { ?>
					<td width="6%">PEDIDO</td>		
				<? } ?>
				<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>
					<td width="6%">BOLETA</td>
				<? } ?>
				<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>
					<td width="6%">TOTAL FACTURA</td>
				<? } else { ?>
					<td width="6%">TOTAL PEDIDO</td>
				<? } ?>
				<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>
					<td width="6%">DCTO$</td>
				<? } ?>
				<td width="14%">CODIGO PRODUCTO</td>
				<td width="25%">DESCRIPCION</td>
				<td width="9%">PRECIO UNITARIO</td>
				<td width="7%">CANTIDAD</td>
				<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>
					<td width="7%">DCTO%</td>
				<? } ?>
				<td width="7%">TOTAL</td>
				<td width="7%">FORMA PAGO</td>
				<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>
					<td width="6%">CUOTAS</td>
				<? } ?>
				<td width="12%">VENDEDOR</td>
				<td width="12%">PRECIO COMPRA</td>
				<td width="12%">FECHA COMPRA</td>
			</tr>
			<?	
			$contador=0;					
			$total_efectivo = 0; $total_cheques = 0; $total_tar_cred = 0;
			$total_tar_tien = 0; $total_tar_debi = 0; $total_tar_cred = 0;					
			
			while ( $contador < mysql_num_rows($rs_totales) ) { 
			
				$cod_clie = mysql_result( $rs_totales, $contador, "codcliente" );	
				$busqueda_clien = " select * from clientes WHERE codcliente=$cod_clie ";	
				$res_clie = mysql_query($busqueda_clien); $numreg = mysql_num_rows($res_clie);
				if ( $numreg > 0 ) { 
					$nombre_clie = mysql_result( $res_clie, 0, "nombre" ); 	
					$rut_clie = mysql_result( $res_clie, 0, "nif" ); 
				} else {
					$nombre_clie = "Sin nombre"; 	
					$rut_clie = "Sin rut"; 
				}	
			
				?> 
				<tr>
					<td width="7%"><div align="center"><? echo implota(mysql_result( $rs_totales, $contador, "fecha" ))?></div></td>

					<td width="7%"><div align="center"><? echo $nombre_clie; ?></div></td>
					<td width="7%"><div align="center"><? echo $rut_clie; ?></div></td>

					<td width="6%"><div align="center"><? echo mysql_result( $rs_totales, $contador, "numfacturaimpresa" )?></div></td>	
					<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>
						<td width="10%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "boleta" )?></div></td>
					<? } ?>
					<td width="6%"><div align="center"><? echo mysql_result( $rs_totales, $contador, "totalfactura" ) ?></div></td>
					<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>
						<td width="6%"><div align="center"><? echo mysql_result( $rs_totales, $contador, "descuentototal" ) ?></div></td>
					<? } ?>
					<td width="14%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "referencia" )?></div></td>
					<td width="31%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "descripcion" ) ?></div></td>
					<td width="9%"><div align="left"><? echo number_format(mysql_result( $rs_totales, $contador, "precio" ),0,",","") ?></div></td>
					<td width="7%"><div align="center"><? echo mysql_result( $rs_totales, $contador, "cantidad" )?></div></td>
					<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>
						<td width="7%"><div align="center"><? echo mysql_result( $rs_totales, $contador, "dcto" )?></div></td>
					<? } ?>
					<td width="10%"><div align="left"><? echo number_format(mysql_result( $rs_totales, $contador, "importe" ),0,",","") ?></div></td>
					<td width="10%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "nombrefp" )?></div></td>
					<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>
						<td width="10%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "cuotas" )?></div></td>
					<? } ?>
					<td width="12%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "nombre" )?></div></td>
					<td width="12%"><div align="left"><? echo number_format(mysql_result( $rs_totales, $contador, "precio_compra" ),0,",","")?></div></td>
					<td width="12%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "fechacompra" )?></div></td>
				</tr>
				<? 
				$totalfactura = mysql_result( $rs_totales, $contador, "totalfactura" );
				$importe = mysql_result( $rs_totales, $contador, "importe" );
				
				if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) {				
					$codformapagof = mysql_result( $rs_totales, $contador, "codformapagof" );
				} else {
					$codformapagof = 1;
				}
				
				if ( $codformapagof==1 ) { $total_efectivo = $total_efectivo + $importe; }	
				if ( $codformapagof==2 ) { $total_cheques = $total_cheques + $importe; }	
				if ( $codformapagof==3 ) { $total_tar_cred = $total_tar_cred + $importe; }	
				if ( $codformapagof==4 ) { $total_tar_tien = $total_tar_tien + $importe; }	
				if ( $codformapagof==5 ) { $total_tar_debi = $total_tar_debi + $importe; }

				if ( $codformapagof==6 ) { $total_transbank = $total_transbank + $importe; }
				if ( $codformapagof==7 ) { $total_Webpay = $total_Webpay + $importe; }
				if ( $codformapagof==8 ) { $total_Sumup = $total_Sumup + $importe; }
				
				if ( $codformapagof==99 ) { $total_cred = $total_cred + $importe; }	
				
				$contador++;			
			}
		
			$busqueda_total =" select sum(f.totalfactura) as totalventas from facturas f ";
			$busqueda_total.=" WHERE f.borrado = 0 and ". $where_tot ."AND f.codformapagof=1";	
			$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
			if ( $numreg > 0 ) { $total_efectivo = mysql_result( $tot_efec, 0, "totalventas" ); }	
			
			$busqueda_total =" select sum(f.totalfactura) as totalventas from facturas f ";
			$busqueda_total.=" WHERE f.borrado = 0 and ". $where_tot ."AND f.codformapagof=2";	
			$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
			if ( $numreg > 0 ) { $total_cheques = mysql_result( $tot_efec, 0, "totalventas" ); }	

			$busqueda_total =" select sum(f.totalfactura) as totalventas from facturas f ";
			$busqueda_total.=" WHERE f.borrado = 0 and ". $where_tot ."AND f.codformapagof=3";	
			$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
			if ( $numreg > 0 ) { $total_tar_cred = mysql_result( $tot_efec, 0, "totalventas" ); }	

			$busqueda_total =" select sum(f.totalfactura) as totalventas from facturas f ";
			$busqueda_total.=" WHERE f.borrado = 0 and ". $where_tot ."AND f.codformapagof=4";	
			$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
			if ( $numreg > 0 ) { $total_tar_tien = mysql_result( $tot_efec, 0, "totalventas" ); }	
			
			$busqueda_total =" select sum(f.totalfactura) as totalventas from facturas f ";
			$busqueda_total.=" WHERE f.borrado = 0 and ". $where_tot ."AND f.codformapagof=5";	
			$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
			if ( $numreg > 0 ) { $total_tar_debi = mysql_result( $tot_efec, 0, "totalventas" ); }	
			
			$busqueda_total =" select sum(f.totalfactura) as totalventas from facturas f ";
			$busqueda_total.=" WHERE f.borrado = 0 and ". $where_tot ."AND f.codformapagof=99";	
			$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
			if ( $numreg > 0 ) { $total_cred = mysql_result( $tot_efec, 0, "totalventas" ); }	


			$busqueda_total =" select sum(f.totalfactura) as totalventas from facturas f ";
			$busqueda_total.=" WHERE f.borrado = 0 and ". $where_tot ."AND f.codformapagof=6";	
			$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
			if ( $numreg > 0 ) { $total_cred = mysql_result( $tot_efec, 0, "totalventas" ); }	

			$busqueda_total =" select sum(f.totalfactura) as totalventas from facturas f ";
			$busqueda_total.=" WHERE f.borrado = 0 and ". $where_tot ."AND f.codformapagof=7";	
			$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
			if ( $numreg > 0 ) { $total_cred = mysql_result( $tot_efec, 0, "totalventas" ); }	

			$busqueda_total =" select sum(f.totalfactura) as totalventas from facturas f ";
			$busqueda_total.=" WHERE f.borrado = 0 and ". $where_tot ."AND f.codformapagof=8";	
			$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
			if ( $numreg > 0 ) { $total_cred = mysql_result( $tot_efec, 0, "totalventas" ); }	

			
			$totaltotal = $total_efectivo + $total_cheques + $total_tar_cred + $total_tar_tien + $total_tar_debi + $total_cred + $total_transbank + $total_Webpay + $total_Sumup;
			
			$totaltotal = number_format( $totaltotal ,0,",","");	
			$total_efectivo = number_format( $total_efectivo ,0,",","");	
			$total_cheques = number_format( $total_cheques ,0,",","");	
			$total_tar_cred = number_format( $total_tar_cred ,0,",","");	
			$total_tar_tien = number_format( $total_tar_tien ,0,",","");	
			$total_tar_debi = number_format( $total_tar_debi ,0,",","");	
			
			$total_transbank = number_format( $total_transbank ,0,",","");	
			$total_Webpay = number_format( $total_Webpay ,0,",","");	
			$total_Sumup = number_format( $total_Sumup ,0,",","");	
			
			$total_cred = number_format( $total_cred ,0,",",""); 
			
			//===========================================
			//     BUSCA MONTO DEPOSITO
			//===========================================
			$hoy=date("Y/m/d");
			$bus_inicaja =" select * from caja WHERE fecha='$hoy' ";	
			$rs_inicaja = mysql_query($bus_inicaja);	
			if ( 0 < mysql_num_rows($rs_inicaja) ) {
				$monto_deposito = mysql_result( $rs_inicaja, 0, "monto_deposito" );
			} else {
				$monto_deposito = 0;
			}
			
			?>			
		</table>
		<table width="100%" cellspacing=0 cellpadding=3 border=0 >
			<tr>
			</tr>	
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="7%">TOTAL EFECTIVO</td>
				<td width="7%"><? echo $total_efectivo ?></td>
			</tr>	
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="7%">TOTAL CHEQUES</td>
				<td width="7%"><? echo $total_cheques ?></td>
			</tr>	
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="7%">TOTAL MERCADO PAGO</td>
				<td width="7%"><? echo $total_tar_cred ?></td>
			</tr>	
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="14%">TOTAL GETNET</td>
				<td width="7%"><? echo $total_tar_tien ?></td>
			</tr>	
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="31%">TOTAL TRANSFERENCIA</td>
				<td width="7%"><? echo $total_tar_debi ?></td>
			</tr>	


			
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="31%">TOTAL TRANSBANK</td>
				<td width="7%"><? echo $total_transbank ?></td>
			</tr>	
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="31%">TOTAL WEBPAY</td>
				<td width="7%"><? echo $total_Webpay ?></td>
			</tr>	
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="31%">TOTAL SUMUP</td>
				<td width="7%"><? echo $total_Sumup ?></td>
			</tr>	
		
			
			
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="9%">TOTAL TOTAL</td>
				<td width="7%"><? echo $totaltotal ?></td>
			</tr>				
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="9%">MONTO DEPOSITO</td>
				<td width="7%"><? echo $monto_deposito ?></td>
			</tr>
		</table>		
	</body>
</html>
