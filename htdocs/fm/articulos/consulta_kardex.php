<?php
 	header('Content-type: application/vnd.ms-excel');

	include ("../conectar.php");

	$fechahoy = date("Y-m-d");

	$fechainicio=$_GET["fechainicio"];
	$fechafin=$_GET["fechafin"];
	$id_registro=$_GET["id_registro"];
	
	$act_fac= " SELECT * FROM articulos WHERE codarticulo=$id_registro and borrado=0";
	$rs_fac=mysql_query($act_fac);
	$referencia= mysql_result($rs_fac,0,referencia);	
	
	header("Content-Disposition: attachment; filename=Kardex-$referencia-$fechahoy.xls");
	header('Content-type: text/html; charset=utf-8');
	header("Pragma: no-cache");
	header("Expires: 0");

	$busqueda =" INSERT INTO kardex_id ( id, fech ) VALUES ( '', '$fechahoy' ) ";
	$rs_agrega = mysql_query($busqueda);
	$id_kardex = mysql_insert_id();	
	
	$busqueda =" INSERT INTO kardex_tmp ";
	$busqueda.=" Select '', refe, descrip, coda, fech, codm, cant, bode, prov, user, $id_kardex, 0, 0, '', '' ";
	$busqueda.=" from kardex ";
    $busqueda.=" Where fech>='$fechainicio' and fech<='$fechafin' and refe='$referencia' ";
	$busqueda.=" Order by id ASC ";
	$rs_fac=mysql_query($busqueda);
	
	$busqueda =" INSERT INTO kardex_tmp ";
	$busqueda.=" Select '', a.referencia, a.descripcion, fl.codigo, f.fecha, 'BO', fl.cantidad, a.codubicacion, a.codproveedor1, 0, $id_kardex, f.tipodte, f.boleta, cl.nif, cl.nombre ";
	$busqueda.=" From facturas as f ";
	$busqueda.=" Left Join factulinea as fl On f.codfactura=fl.codfactura ";
    $busqueda.=" Left Join articulos  as a  On a.codarticulo=fl.codigo ";
	$busqueda.=" Left Join clientes   as cl On f.codcliente=cl.codcliente ";
	$busqueda.=" Where f.fecha>='$fechainicio' and f.fecha<='$fechafin' and a.referencia='$referencia' and f.borrado=0 and f.observacion='boleta' ";
	$rs_fac=mysql_query($busqueda);

	$busqueda =" INSERT INTO kardex_tmp ";
	$busqueda.=" Select '', a.referencia, a.descripcion, fl.codigo, f.fecha, 'FA', fl.cantidad, a.codubicacion, a.codproveedor1, 0, $id_kardex, f.tipodte, f.numfacturaimpresa, cl.nif, cl.nombre ";
	$busqueda.=" From facturas as f ";
	$busqueda.=" Left Join factulinea as fl On f.codfactura=fl.codfactura ";
    $busqueda.=" Left Join articulos  as a  On a.codarticulo=fl.codigo ";
	$busqueda.=" Left Join clientes   as cl On f.codcliente=cl.codcliente ";
	$busqueda.=" Where f.fecha>='$fechainicio' and f.fecha<='$fechafin' and a.referencia='$referencia' and f.borrado=0 and f.observacion='' ";
	$rs_fac=mysql_query($busqueda);

	$busqueda =" INSERT INTO kardex_tmp ";
	$busqueda.=" Select '', a.referencia, a.descripcion, ncl.codigo, nc.fecha, 'NC', ncl.cantidad, a.codubicacion, a.codproveedor1, 0, $id_kardex, 61, nc.numdocimpreso, cl.nif, cl.nombre ";
	$busqueda.=" From ncred as nc ";
	$busqueda.=" Left Join ncred_linea as ncl On nc.coddoc=ncl.coddoc ";
    $busqueda.=" Left Join articulos  as a  On a.codarticulo=ncl.codigo ";
	$busqueda.=" Left Join clientes   as cl On nc.codcliente=cl.codcliente ";
	$busqueda.=" Where nc.fecha>='$fechainicio' and nc.fecha<='$fechafin' and a.referencia='$referencia' and nc.borrado=0 ";
	$rs_fac=mysql_query($busqueda);

	$busqueda =" INSERT INTO kardex_tmp ";
	$busqueda.=" Select '', a.referencia, a.descripcion, ndl.codigo, nd.fecha, 'ND', ndl.cantidad, a.codubicacion, a.codproveedor1, 0, $id_kardex, 56, nd.numdocimpreso, cl.nif, cl.nombre ";
	$busqueda.=" From ndebito as nd ";
	$busqueda.=" Left Join ndebito_linea as ndl On nd.coddoc=ndl.coddoc ";
    $busqueda.=" Left Join articulos  as a  On a.codarticulo=ndl.codigo ";
	$busqueda.=" Left Join clientes   as cl On nd.codcliente=cl.codcliente ";
	$busqueda.=" Where nd.fecha>='$fechainicio' and nd.fecha<='$fechafin' and a.referencia='$referencia' and nd.borrado=0 ";
	$rs_fac=mysql_query($busqueda);
	
	$busqueda =" INSERT INTO kardex_tmp ";
	$busqueda.=" SELECT '', a.referencia, a.descripcion, fl.codigo, f.fecha, 'CO', fl.cantidad, a.codubicacion, a.codproveedor1, 0, $id_kardex, f.tipodte, f.numdocimpreso, pr.nif, pr.nombre, f.local ";
	$busqueda.=" FROM fact_prov f ";
	$busqueda.=" LEFT join proveedores pr ON pr.codproveedor=f.codcliente ";
    $busqueda.=" LEFT join fact_prov_linea fl ON f.coddoc=fl.coddoc ";
	$busqueda.=" LEFT join articulos a ON fl.codigo=a.codarticulo ";
	$busqueda.=" WHERE f.borrado=0 AND a.referencia='$referencia' AND f.fecha>='$fechainicio' AND f.fecha<='$fechafin' ";
	$rs_fac=mysql_query($busqueda);
	
	function nombre_mov( $dato ) {
		$salida='';
		if ( $dato=='CO' ) { $salida='COMPRA A PROVEEDOR'; }
		if ( $dato=='CA' ) { $salida='CARGA DE INVENTARIO'; }
		if ( $dato=='MO' ) { $salida='MODIFICACION DE INVENTARIO'; }
		if ( $dato=='FA' ) { $salida='FACTURA DE VENTA'; }
		if ( $dato=='BO' ) { $salida='BOLETA'; }
		if ( $dato=='NC' ) { $salida='NOTA DE CREDITO'; }
		if ( $dato=='ND' ) { $salida='NOTA DE DEBITO'; }
		return $salida;
	}
	
?>
<html>
	<head>
		<title>Kardex</title>
		<meta charset=utf-8">				
	    <style type="text/css">
        </style>
	</head>

	<body>	
		<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr valign="middle" bgcolor="#FFCC6F" font color="#000000">		
				<td width="18%"><div align="left" class="Estilo1">BODEGA</div></td>							
				<td width="18%"><div align="left" class="Estilo1">CODIGO DE PRODUCTO</div></td>							
				<td width="20%"><div align="left" class="Estilo1">DESCRIPCION</div></td>
				<td width="11%"><div align="left" class="Estilo1">FECHA DE MOVIMIENTO</div></td>
				<td width="20%"><div align="left" class="Estilo1">TIPO DE MOVIMIENTO</div></td>
				<td width="5%"><div align="center" class="Estilo1">CANTIDAD</div></td>
				<td width="5%"><div align="center" class="Estilo1">OPERACION</div></td>
				<td width="5%"><div align="center" class="Estilo1">STOCK</div></td>
				<td width="5%"><div align="center" class="Estilo1">TIPO DE DTE</div></td>
				<td width="11%"><div align="left" class="Estilo1">FOLIO</div></td>
				<td width="11%"><div align="left" class="Estilo1">RUT CLIENTE</div></td>
				<td width="11%"><div align="left" class="Estilo1">RAZON SOCIAL</div></td>
			</tr>
			<?	
			$busqueda= " SELECT * FROM kardex_tmp WHERE id_k=$id_kardex order by bode asc, fech asc";
			$res_resultado=mysql_query($busqueda);
			$contador=0;	$cantidad=0;
			while ( $contador < mysql_num_rows($res_resultado) ) { 
				$cod_mov=mysql_result($res_resultado,$contador,"codm");
				$cant_prod=mysql_result($res_resultado,$contador,"cant");
				if ( $cod_mov=='FA' OR $cod_mov=='BO' ) { $cantidad=$cantidad-$cant_prod; $operacion='RESTA'; }
				if ( $cod_mov=='CA' ) { $cantidad=$cant_prod; $operacion='CARGA'; }
				if ( $cod_mov=='MO' ) { $cantidad=$cant_prod; $operacion='MODIFICACION'; }
				if ( $cod_mov=='CO' OR $cod_mov=='NC' ) { $cantidad=$cantidad+$cant_prod;  $operacion='SUMA'; }
				if ( $cod_mov=='ND' ) { $cantidad=$cantidad-$cant_prod;  $operacion='RESTA';}
				?>
				<tr>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"bode")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"refe")?></div></td>
					<td width="20%"><div align="left"><? echo mysql_result($res_resultado,$contador,"descrip")?></div></td>	
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"fech")?></div></td>
					<td width="18%"><div align="left"><? echo nombre_mov($cod_mov)?></div></td>
					<td width="5%"><div align="center"><? echo $cant_prod ?></div></td>	
					<td width="5%"><div align="center"><? echo $operacion ?></div></td>	
					<td width="5%"><div align="center"><? echo $cantidad ?></div></td>	
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"tipodte")?></div></td>
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"folio")?></div></td>
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"rut")?></div></td>
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"razonsocial")?></div></td>
				</tr>
				<? $contador++;
			} ?>			
		</table>
	</body>
</html>
