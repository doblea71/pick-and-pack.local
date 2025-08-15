<?php
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=Listado_Articulos_Sistema_FactureMas.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
 	
	include ("../conectar.php");

	$referencia=$_GET["referencia"];
	$codproproveedor=$_GET["codproproveedor"];
	$codoriginal=$_GET["codoriginal"];
	$descripcion=$_GET["descripcion"];
	$codfamilia=$_GET["codfamilia"];
	$codsubfamilia=$_GET["codsubfamilia"];
	$codproveedor=$_GET["codproveedor"];
	$codpais=$_GET["codpais"];

	$cadena_busqueda=$_GET["cadena_busqueda"];

	$where="1=1";
	if ($referencia <> "") { $where.=" AND articulos.referencia like '%".$referencia."%'"; }
	if ($codproproveedor <> "") { $where.=" AND articulos.descripcion_corta like '%".$codproproveedor."%'"; }
	if ($codoriginal <> "") { $where.=" AND articulos.observaciones like '%".$codoriginal."%'"; }
	if ($descripcion <> "") { $where.=" AND articulos.descripcion like '%".$descripcion."%'";  }
	if ($codfamilia <> 0) { $where.=" AND articulos.codfamilia='$codfamilia'"; }
	if ($codsubfamilia <> 0) { $where.=" AND articulos.codsubfamilia='$codsubfamilia'"; }	
	
	$where.=" ORDER BY referencia ASC";
	$busqueda="SELECT articulos.observaciones, articulos.descripcion_corta, articulos.xllegar, articulos.codarticulo, articulos.referencia, ";
	$busqueda.=" articulos.descripcion, articulos.precio_tienda, articulos.stock, articulos.stock_minimo,";
	$busqueda.=" articulos.precio_almacen, articulos.precio_pvp, articulos.precio_iva,";
    $busqueda.=" familias.nombre as nomfam, subfamilias.nombre as nomsubfam, ";
	$busqueda.=" precio_compra, fechacompra, embalajes.nombre as nomembalaje, unidades_caja, imagen ";
    $busqueda.=" FROM articulos";
    $busqueda.=" LEFT JOIN familias ON articulos.codfamilia=familias.codfamilia";
    $busqueda.=" LEFT JOIN subfamilias ON articulos.codsubfamilia=subfamilias.codsubfamilia";
    $busqueda.=" LEFT JOIN embalajes ON embalajes.codembalaje=articulos.codembalaje";
    $busqueda.=" Where articulos.borrado=0 AND ".$where;	
?>
<html>
	<head>
		<title>Articulos</title>
	    <style type="text/css">
        </style>
	</head>

	<body>	
		<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr valign="middle" bgcolor="#FFCC6F" font color="#000000">		
				<td width="18%"><div align="left" class="Estilo1">CODIGO</div></td>							
				<td width="20%"><div align="left" class="Estilo1">DESCRIPCION</div></td>
				<td width="11%"><div align="left" class="Estilo1">IMAGEN</div></td>
				<td width="18%"><div align="left" class="Estilo1">FOLIO ARTICULO</div></td>		
				<td width="11%"><div align="left" class="Estilo1">FAMILIA</div></td>
				<td width="11%"><div align="left" class="Estilo1">PRECIO x MAYOR CON IVA</div></td>
				<td width="11%"><div align="left" class="Estilo1">PRECIO x DETALLE CON IVA</div></td>
				<td width="11%"><div align="left" class="Estilo1">SUB FAMILIA</div></td>
				<td width="11%"><div align="left" class="Estilo1">PRECIO COMPRA</div></td>
				<td width="11%"><div align="left" class="Estilo1">FECHA COMPRA</div></td>
				<td width="11%"><div align="left" class="Estilo1">EMBALAJE</div></td>
				<td width="11%"><div align="left" class="Estilo1">UNIDADES X EMBALAJE</div></td>
					
			</tr>
			<?	$res_resultado=mysql_query($busqueda);
				$contador=0;
			 while ($contador < mysql_num_rows($res_resultado)) {

				$codarticulo=mysql_result($res_resultado,$contador,"codarticulo");

				$fechacompra=mysql_result($res_resultado,$contador,"fechacompra");
				if ( trim($fechacompra)=='0000-00-00' or trim($fechacompra)=='' ) { $fechacompra=date("Y-m-d"); }		

				$nomembalaje=mysql_result($res_resultado,$contador,"nomembalaje");
				if ( trim($nomembalaje)=='' ) { $nomembalaje='CAJA'; }
				
				$imagen=trim(mysql_result($res_resultado,$contador,"imagen"));
				if ( trim($imagen)=='' ) { 
					$imagen='foto'.$codarticulo.'.jpg'; 
					$act_imagen = " UPDATE articulos SET imagen='$imagen' WHERE codarticulo=$codarticulo ";
					$res_act_imagen=mysql_query($act_imagen);
				}
				
				?>
				<tr>
					<td width="18%"><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"referencia"))?></div></td>
					<td width="20%"><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"descripcion"))?></div></td>	
					<td width="11%"><div align="left"><? echo $imagen ?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"codarticulo")?></div></td>
					<td width="11%"><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"nomfam"))?></div></td>
					<td width="11%"><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_pvp"),0,'','') ?></div></td>
					<td width="11%"><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_almacen"),0,'','') ?></div></td>
					<td width="11%"><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"nomsubfam"))?></div></td>
					<td width="11%"><div align="left"><? echo number_format(mysql_result($res_resultado,$contador,"precio_compra"),0,'','')?></div></td>
					<td width="11%"><div align="left"><? echo $fechacompra ?></div></td>
					<td width="11%"><div align="left"><? echo strtoupper($nomembalaje)?></div></td>
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"unidades_caja")?></div></td>
				</tr>
				<? $contador++;
			} ?>			
		</table>
	</body>
</html>
