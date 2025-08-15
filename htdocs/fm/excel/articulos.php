<?php
 	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=Listado_Articulos_Sistema_FactureMas.xls");
	header('Content-type: text/html; charset=utf-8');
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
	$cadena_busqueda=substr($cadena_busqueda,1,strlen($cadena_busqueda));
	$cadena_campos=$_GET["cadena_campos"];
	$num_nom_campos = substr_count( $cadena_campos, '~');
	
	//echo "cadena_busqueda: ".$cadena_busqueda." cadena_campos: ".$cadena_campos;	
	
	$nombre_campos = explode( '~', $cadena_campos );
	$valores_campos = explode( '~', $cadena_busqueda );
	if ( $num_nom_campos>0 ) {
		$cont_campos=0;
		while ( $cont_campos<=$num_nom_campos ) {
			if ( $nombre_campos[$cont_campos]=='descripcion' and $valores_campos[$cont_campos]<>'' AND $valores_campos[$cont_campos]<>'0' ) {
				$where.=" AND articulos.descripcion like '%".$valores_campos[$cont_campos]."%'"; 
			}
			if ( $nombre_campos[$cont_campos]=='referencia' and $valores_campos[$cont_campos]<>'' AND $valores_campos[$cont_campos]<>'0' ) {
				$where.=" AND articulos.referencia like '%".$valores_campos[$cont_campos]."%'"; 
			}
			if ( $nombre_campos[$cont_campos]=='codfamilia' and $valores_campos[$cont_campos]<>'' AND $valores_campos[$cont_campos]<>'0' ) {
				$where.=" AND articulos.codfamilia='".$valores_campos[$cont_campos]."'"; 
			}
			if ( $nombre_campos[$cont_campos]=='codproveedor1' and $valores_campos[$cont_campos]<>'' AND $valores_campos[$cont_campos]<>'0' ) {
				$where.=" AND articulos.codproveedor1='".$valores_campos[$cont_campos]."'"; 
			}
			if ( $nombre_campos[$cont_campos]=='codsubfamilia' and $valores_campos[$cont_campos]<>'' AND $valores_campos[$cont_campos]<>'0' ) {
				$where.=" AND articulos.codsubfamilia='".$valores_campos[$cont_campos]."'"; 
			}
			$cont_campos++;
		}
	}	
	
	/*
	SELECT articulos.observaciones, articulos.descripcion_corta, articulos.xllegar, articulos.codarticulo, articulos.referencia, 
	articulos.descripcion, articulos.precio_tienda, articulos.stock, articulos.stock_minimo,
	articulos.precio_almacen, articulos.precio_pvp, articulos.precio_iva, articulos.codigobarras, articulos.excento,
    familias.nombre as nomfam, subfamilias.nombre as nomsubfam, proveedores.codpais as codipas, paises.nombrepais as nompaisar,
	proveedores.nombre as nompro1, familia_n3.nombre as subfn3, precio_catalogo, precio_cataiva, proveedores.nif as nifp, 
	precio_compra, fechacompra, embalajes.nombre as nomembalaje, unidades_caja, imagen,  stock_productos.codubicacion, 
	ubicaciones.nombre 
    FROM articulos
    LEFT JOIN familias ON articulos.codfamilia=familias.codfamilia
    LEFT JOIN subfamilias ON articulos.codsubfamilia=subfamilias.codsubfamilia
    LEFT JOIN familia_n3 ON articulos.subfamilia3=familia_n3.cod_familia_n3
    LEFT JOIN proveedores ON articulos.codproveedor1=proveedores.codproveedor
    LEFT JOIN paises ON proveedores.codpais=paises.codpais
    LEFT JOIN embalajes ON embalajes.codembalaje=articulos.codembalaje
    LEFT JOIN stock_productos ON stock_productos.codproducto=articulos.codarticulo
    LEFT JOIN ubicaciones ON ubicaciones.codubicacion=stock_productos.codubicacion
    Where articulos.borrado=0 AND ubicaciones.borrado=0 ORDER BY referencia ASC;	
	*/
	
	$where.=" AND ubicaciones.borrado=0 ORDER BY referencia ASC";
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
	
	//echo $busqueda;
	
	/*
	INSERT INTO stock_productos (id, codproducto, codubicacion, cantidad, referencia, descripcion, codpro, nompro)
	SELECT '', articulos.codarticulo, articulos.codubicacion, articulos.stock, articulos.referencia, articulos.descripcion, articulos.codproveedor1, proveedores.nombre 
	FROM articulos
	LEFT JOIN proveedores ON articulos.codproveedor1=proveedores.codproveedor
	*/
	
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
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"referencia")?></div></td>
					<td width="20%"><div align="left"><? echo mysql_result($res_resultado,$contador,"descripcion")?></div></td>	
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nomfam")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nompro1")?></div></td>
					<td width="5%"><div align="center"><? echo number_format($stock,3,',','.'); ?></div></td>					
					<td width="5%"><div align="center"><? echo mysql_result($res_resultado,$contador,"stock_minimo")?></div></td>					
					<td width="11%"><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_pvp"),0,'','') ?></div></td>
					<td width="11%"><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_almacen"),0,'','') ?></div></td>
					<td width="11%"><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_cataiva"),0,'','') ?></div></td>
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nomsubfam")?></div></td>
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"subfn3")?></div></td>
					<td width="11%"><div align="left"><? echo number_format(mysql_result($res_resultado,$contador,"precio_compra"),0,'','')?></div></td>
					<td width="11%"><div align="left"><? echo $fechacompra ?></div></td>
					<td width="11%"><div align="left"><? echo $nomembalaje ?></div></td>
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"unidades_caja")?></div></td>
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"imagen")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"codarticulo")?></div></td>
					<td width="18%"><div align="left"><? echo $nifp ?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"ubicaciones.nombre") ?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"codigobarras").'_'?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"excento")?></div></td>
				</tr>
				<? $contador++;
			} ?>			
		</table>
	</body>
</html>
