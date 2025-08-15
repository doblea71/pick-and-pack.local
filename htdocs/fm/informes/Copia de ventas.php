<?php 
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=ventas.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	include ("../conectar.php");
	include ("../funciones/fechas.php");

	$fpago=$_GET["fpago"];
	$fechainicio=$_GET["fechainicio"];
	$fechafin=$_GET["fechafin"];
	$vendedor=$_GET["vendedor"];

	$where="1=1";
	if ($fpago>0) { $where.=" AND f.codformapagof=$fpago"; }
	if ($vendedor>0) { $where.=" AND f.codvendedor=$vendedor"; }
	if (($fechainicio<>"") and ($fechafin<>"")) {
		$where.=" AND fecha between '".explota($fechainicio)."' AND '".explota($fechafin)."'";
	} else {
		if ($fechainicio<>"") {
			$where.=" and fecha>='".explota($fechainicio)."'";
		} else {
			if ($fechafin<>"") {
				$where.=" and fecha<='".explota($fechafin)."'";
			}
		}
	}

	$where.=" ORDER BY f.fecha DESC, f.boleta DESC, f.numfacturaimpresa DESC";
	$busqueda =" select "; 
	$busqueda.=" f.totalfactura, ";
	$busqueda.=" f.numfacturaimpresa, ";
	$busqueda.=" f.fecha, ";
	$busqueda.=" f.codformapagof, ";
	$busqueda.=" f.cuotas, ";
	$busqueda.=" f.boleta, ";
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
	$busqueda.=" v.name ";
	$busqueda.=" from facturas f ";
	$busqueda.=" left join factulinea fl on f.codfactura=fl.codfactura ";
	$busqueda.=" left join articulos a on fl.codigo=a.codarticulo ";
	$busqueda.=" left join jos_users v on f.codvendedor=v.id ";
	$busqueda.=" left join formapago fp on f.codformapagof=fp.codformapago "; 
    $busqueda.=" WHERE f.estado<>3 and f.estado<>1 and ".$where;		
	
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
				<td width="7%">FECHA FACTURA</td>
				<td width="6%">FACTURA</td>		
				<td width="6%">BOLETA</td>
				<td width="6%">TOTAL FACTURA</td>
				<td width="6%">DCTO$</td>
				<td width="14%">CODIGO PRODUCTO</td>
				<td width="25%">DESCRIPCION</td>
				<td width="9%">PRECIO UNITARIO</td>
				<td width="7%">CANTIDAD</td>
				<td width="7%">DCTO%</td>
				<td width="7%">TOTAL</td>
				<td width="7%">FORMA PAGO</td>
				<td width="6%">CUOTAS</td>
				<td width="12%">VENDEDOR</td>
				<td width="12%">PRECIO COMPRA</td>
				<td width="12%">FECHA COMPRA</td>
			</tr>
			<?	
			$contador=0;					
			$total_efectivo = 0; $total_cheques = 0; $total_tar_cred = 0;
			$total_tar_tien = 0; $total_tar_debi = 0; $total_tar_cred = 0;					
			
			while ($contador < mysql_num_rows($rs_totales)) { ?> 
				<tr>
					<td width="7%"><div align="center"><? echo implota(mysql_result( $rs_totales, $contador, "fecha" ))?></div></td>
					<td width="6%"><div align="center"><? echo mysql_result( $rs_totales, $contador, "numfacturaimpresa" )?></div></td>	
					<td width="10%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "boleta" )?></div></td>
					<td width="6%"><div align="center"><? echo mysql_result( $rs_totales, $contador, "totalfactura" ) ?></div></td>
					<td width="6%"><div align="center"><? echo mysql_result( $rs_totales, $contador, "descuentototal" ) ?></div></td>
					<td width="14%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "referencia" )?></div></td>
					<td width="31%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "descripcion" ) ?></div></td>
					<td width="9%"><div align="left"><? echo number_format(mysql_result( $rs_totales, $contador, "precio" ),0,",","") ?></div></td>
					<td width="7%"><div align="center"><? echo mysql_result( $rs_totales, $contador, "cantidad" )?></div></td>
					<td width="7%"><div align="center"><? echo mysql_result( $rs_totales, $contador, "dcto" )?></div></td>
					<td width="10%"><div align="left"><? echo number_format(mysql_result( $rs_totales, $contador, "importe" ),0,",","") ?></div></td>
					<td width="10%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "nombrefp" )?></div></td>
					<td width="10%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "cuotas" )?></div></td>
					<td width="12%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "name" )?></div></td>
					<td width="12%"><div align="left"><? echo number_format(mysql_result( $rs_totales, $contador, "precio_compra" ),0,",","")?></div></td>
					<td width="12%"><div align="left"><? echo mysql_result( $rs_totales, $contador, "fechacompra" )?></div></td>
				</tr>
				<? 
				$codformapagof = mysql_result( $rs_totales, $contador, "codformapagof" );
				$totalfactura = mysql_result( $rs_totales, $contador, "totalfactura" );
				$importe = mysql_result( $rs_totales, $contador, "importe" );
				
				if ( $codformapagof==1 ) { $total_efectivo = $total_efectivo + $importe; }	
				if ( $codformapagof==2 ) { $total_cheques = $total_cheques + $importe; }	
				if ( $codformapagof==3 ) { $total_tar_cred = $total_tar_cred + $importe; }	
				if ( $codformapagof==4 ) { $total_tar_tien = $total_tar_tien + $importe; }	
				if ( $codformapagof==5 ) { $total_tar_debi = $total_tar_debi + $importe; }	
				if ( $codformapagof==99 ) { $total_cred = $total_cred + $importe; }	
				
				$contador++;			
			}
			
			$totaltotal = $total_efectivo + $total_cheques + $total_tar_cred +
			$total_tar_tien + $total_tar_debi			+ $total_cred;
						
			$totaltotal = number_format( $totaltotal ,0,",","");	
			$total_efectivo = number_format( $total_efectivo ,0,",","");	
			$total_cheques = number_format( $total_cheques ,0,",","");	
			$total_tar_cred = number_format( $total_tar_cred ,0,",","");	
			$total_tar_tien = number_format( $total_tar_tien ,0,",","");	
			$total_tar_debi = number_format( $total_tar_debi ,0,",","");	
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
				<td width="7%">TOTAL T.CRED</td>
				<td width="7%"><? echo $total_tar_cred ?></td>
			</tr>	
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="14%">TOTAL T.G.TIENDAS</td>
				<td width="7%"><? echo $total_tar_tien ?></td>
			</tr>	
			<tr bgcolor="#FFBFFE" font color="#FFFF66">
				<td width="31%">TOTAL DEBITO</td>
				<td width="7%"><? echo $total_tar_debi ?></td>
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
