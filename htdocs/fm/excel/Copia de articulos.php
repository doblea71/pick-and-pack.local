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

	$where="1=1 ";
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_campos=$_GET["cadena_campos"];
	$num_nom_campos = substr_count( $cadena_campos, '~');
	$nombre_campos = explode( '~', $cadena_campos );
	$valores_campos = explode( '~', $cadena_busqueda );
	
	if ( $num_nom_campos>0 ) {
		$cont_campos=0;
		while ( $cont_campos<$num_nom_campos ) {
			$where.= ' AND '.$nombre_campos[$cont_campos].'='.$valores_campos[$cont_campos];
			$cont_campos++;
		}
	}	

	if ($referencia <> "") { $where.=" AND articulos.referencia like '%".$referencia."%'"; }
	if ($codproproveedor <> "") { $where.=" AND articulos.descripcion_corta like '%".$codproproveedor."%'"; }
	if ($codoriginal <> "") { $where.=" AND articulos.observaciones like '%".$codoriginal."%'"; }
	if ($descripcion <> "") { $where.=" AND articulos.descripcion like '%".$descripcion."%'";  }
	if ($codfamilia <> 0) { $where.=" AND articulos.codfamilia='$codfamilia'"; }
	if ($codsubfamilia <> 0) { $where.=" AND articulos.codsubfamilia='$codsubfamilia'"; }	
	if ($codproveedor <> 0) { $where.=" AND (articulos.codproveedor1='$codproveedor' OR articulos.codproveedor2='$codproveedor')"; }
	if ($codpais <> 0) { $where.=" AND proveedores.codpais='$codpais'"; }	
	
	$where.=" ORDER BY referencia ASC";
	$busqueda="SELECT articulos.observaciones, articulos.descripcion_corta, articulos.xllegar, articulos.codarticulo, articulos.referencia, ";
	$busqueda.=" articulos.descripcion, articulos.precio_tienda, articulos.stock, articulos.stock_minimo,";
	$busqueda.=" articulos.precio_almacen, articulos.precio_pvp, articulos.precio_iva, articulos.codigobarras, articulos.excento,";
    $busqueda.=" familias.nombre as nomfam, subfamilias.nombre as nomsubfam, proveedores.codpais as codipas, paises.nombrepais as nompaisar,";
	$busqueda.=" proveedores.nombre as nompro1, familia_n3.nombre as subfn3, precio_catalogo, precio_cataiva, proveedores.nif as nifp, ";
	$busqueda.=" precio_compra, fechacompra, embalajes.nombre as nomembalaje, unidades_caja, imagen,  stock_productos.codubicacion, ";
	$busqueda.=" ubicaciones.nombre ";
    $busqueda.=" FROM articulos";
    $busqueda.=" LEFT JOIN familias ON articulos.codfamilia=familias.codfamilia";
    $busqueda.=" LEFT JOIN subfamilias ON articulos.codsubfamilia=subfamilias.codsubfamilia";
    $busqueda.=" LEFT JOIN familia_n3 ON articulos.subfamilia3=familia_n3.cod_familia_n3";
    $busqueda.=" LEFT JOIN proveedores ON articulos.codproveedor1=proveedores.codproveedor";
    $busqueda.=" LEFT JOIN paises ON proveedores.codpais=paises.codpais";
    $busqueda.=" LEFT JOIN embalajes ON embalajes.codembalaje=articulos.codembalaje";
    $busqueda.=" LEFT JOIN stock_productos ON stock_productos.codproducto=articulos.codarticulo";
    $busqueda.=" LEFT JOIN ubicaciones ON ubicaciones.codubicacion=stock_productos.codubicacion";
    $busqueda.=" Where articulos.borrado=0 AND ".$where;	
	
	echo $busqueda;
	
		?>
		<script language="javascript">
			alert (" Busqueda <? echo $busqueda; ?> ...");
		</script>		
		<?
	
	
?>
<html>
	<head>
		<title>Articulos</title>
		<meta charset=utf-8">				
	    <style type="text/css">
        </style>
	</head>

	<body>	
		<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr valign="middle" bgcolor="#FFCC6F" font color="#000000">		
				<td width="18%"><div align="left" class="Estilo1">CODIGO</div></td>							
				<td width="20%"><div align="left" class="Estilo1">DESCRIPCION</div></td>
				<td width="11%"><div align="left" class="Estilo1">FAMILIA</div></td>
				<td width="20%"><div align="left" class="Estilo1">PROVEEDOR</div></td>
				<td width="5%"><div align="center" class="Estilo1">STOCK</div></td>
				<td width="5%"><div align="center" class="Estilo1">STOCK MINIMO</div></td>
				<td width="11%"><div align="left" class="Estilo1">PRECIO x MAYOR CON IVA</div></td>
				<td width="11%"><div align="left" class="Estilo1">PRECIO x DETALLE CON IVA</div></td>
				<td width="11%"><div align="left" class="Estilo1">PRECIO x CATALOGO CON IVA</div></td>
				<td width="11%"><div align="left" class="Estilo1">SUB FAMILIA</div></td>
				<td width="11%"><div align="left" class="Estilo1">SUB FAMILIA NIVEL 3</div></td>
				
				<td width="11%"><div align="left" class="Estilo1">PRECIO COMPRA</div></td>
				<td width="11%"><div align="left" class="Estilo1">FECHA COMPRA</div></td>
				<td width="11%"><div align="left" class="Estilo1">EMBALAJE</div></td>
				<td width="11%"><div align="left" class="Estilo1">UNIDADES X EMBALAJE</div></td>
				<td width="11%"><div align="left" class="Estilo1">IMAGEN</div></td>
				<td width="18%"><div align="left" class="Estilo1">FOLIO ARTICULO</div></td>							
				<td width="18%"><div align="left" class="Estilo1">RUT PROVEEDOR1</div></td>							
				<td width="18%"><div align="left" class="Estilo1">BODEGA</div></td>							
				<td width="18%"><div align="left" class="Estilo1">CODIGO BARRAS</div></td>							
				<td width="18%"><div align="left" class="Estilo1">EXCENTO</div></td>							
			</tr>
			<?	$res_resultado=mysql_query($busqueda);
				$contador=0;
			 while ( $contador < mysql_num_rows($res_resultado) ) {

				$codarticulo=mysql_result($res_resultado,$contador,"codarticulo");
				$codubicacion=mysql_result($res_resultado,$contador,"stock_productos.codubicacion");
				// ===============================
				//      CALCULA EL STOCK
				// ===============================
				$con_stock =" SELECT cantidad FROM stock_productos ";
				$con_stock.=" WHERE stock_productos.codubicacion=$codubicacion AND stock_productos.codproducto='$codarticulo' LIMIT 1";
				$rs_stock=mysql_query($con_stock);
				if ( $rs_stock==true ) { $stock=mysql_result($rs_stock,0,"cantidad"); } else { $stock=0; }		

				$fechacompra=mysql_result($res_resultado,$contador,"fechacompra");
				if ( trim($fechacompra)=='0000-00-00' or trim($fechacompra)=='' ) { $fechacompra=date("Y-m-d"); }		

				$nomembalaje=mysql_result($res_resultado,$contador,"nomembalaje");
				if ( trim($nomembalaje)=='' ) { $nomembalaje='CAJA'; }		
				
				$nifp = mysql_result($res_resultado,$contador,"nifp");
				//$nifp = str_replace('.','',$nifp);
				//$nifp = str_replace('-','',$nifp);
				
			 ?>
				<tr>
					<td width="18%"><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"referencia"))?></div></td>
					<td width="20%"><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"descripcion"))?></div></td>	
					<td width="11%"><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"nomfam"))?></div></td>
					<td width="18%"><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"nompro1"))?></div></td>
					<td width="5%"><div align="center"><? echo $stock; ?></div></td>					
					<td width="5%"><div align="center"><? echo mysql_result($res_resultado,$contador,"stock_minimo")?></div></td>					
					<td width="11%"><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_pvp"),0,'','') ?></div></td>
					<td width="11%"><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_almacen"),0,'','') ?></div></td>
					<td width="11%"><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_cataiva"),0,'','') ?></div></td>
					<td width="11%"><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"nomsubfam"))?></div></td>
					<td width="11%"><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"subfn3"))?></div></td>
					<td width="11%"><div align="left"><? echo number_format(mysql_result($res_resultado,$contador,"precio_compra"),0,'','')?></div></td>
					<td width="11%"><div align="left"><? echo $fechacompra ?></div></td>
					<td width="11%"><div align="left"><? echo strtoupper($nomembalaje)?></div></td>
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"unidades_caja")?></div></td>
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"imagen")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"codarticulo")?></div></td>
					<td width="18%"><div align="left"><? echo $nifp ?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"ubicaciones.nombre") ?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"codigobarras")."-"?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"excento")?></div></td>
				</tr>
				<? $contador++;
			} ?>			
		</table>
	</body>
</html>
